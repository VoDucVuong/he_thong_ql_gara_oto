<?php

namespace App\Services;

use App\AI\AIProviderInterface;
use App\Models\AiConsultation;
use App\Models\Customer;
use App\Models\Service;
use App\Models\SymptomKnowledgeBase;
use App\Models\User;
use App\Models\Vehicle;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Throwable;

class AiConsultationService
{
    public const MAX_REQUESTS_PER_HOUR = 5;

    public const DISCLAIMER = 'Kết quả AI chỉ mang tính tham khảo, cần kiểm tra thực tế tại gara.';

    public function __construct(
        protected AIProviderInterface $aiProvider
    ) {}

    /**
     * Thực hiện tư vấn triệu chứng bằng AI (có rate limit, lọc PII, fallback từ knowledge base).
     */
    public function consult(Customer $customer, User $user, string $question, ?int $vehicleId = null): AiConsultation
    {
        $vehicle = null;
        if ($vehicleId !== null) {
            $vehicle = Vehicle::find($vehicleId);
            if (! $vehicle || $vehicle->customer_id !== $customer->id) {
                throw new DomainException('Xe được chọn không thuộc quyền sở hữu của bạn.');
            }
        }

        $matchedKnowledge = $this->findMatchingKnowledge($question);
        $availableServices = $this->extractAvailableServices($matchedKnowledge);

        $payload = $this->buildSanitizedPayload($question, $vehicle, $matchedKnowledge, $availableServices);
        $contextSummary = $this->buildContextSummary($vehicle, $matchedKnowledge);

        try {
            $rawResponse = $this->aiProvider->consult($payload);
            $structuredResponse = $this->validateAndNormalizeResponse($rawResponse, $availableServices);
            $structuredResponse['is_fallback'] = false;
        } catch (Throwable $e) {
            Log::error('AI Consultation failed', [
                'user_id' => $user->id,
                'customer_id' => $customer->id,
                'error' => $e->getMessage(),
            ]);

            $structuredResponse = $this->buildFallbackResponse($question, $matchedKnowledge, $availableServices);
        }

        return AiConsultation::create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle?->id,
            'question' => trim($question),
            'context' => $contextSummary,
            'ai_response' => $structuredResponse,
            'created_at' => now(),
        ]);
    }

    /**
     * Lưu đánh giá hữu ích / không hữu ích của khách hàng.
     */
    public function submitFeedback(AiConsultation $consultation, Customer $customer, string $feedback, ?string $comment = null): AiConsultation
    {
        if ($consultation->customer_id !== $customer->id) {
            throw new DomainException('Bạn không có quyền đánh giá lượt tư vấn này.');
        }

        $consultation->update([
            'feedback' => $feedback,
            'comment' => $comment !== null ? trim($comment) : null,
        ]);

        return $consultation->fresh();
    }

    /**
     * Số lượt hỏi còn lại trong giờ hiện tại.
     */
    public function remainingAttempts(User $user): int
    {
        return RateLimiter::remaining("ai-consult:{$user->id}", self::MAX_REQUESTS_PER_HOUR);
    }

    /**
     * Chuẩn hóa câu hỏi và tìm các bản ghi phù hợp trong symptom_knowledge_base.
     *
     * @return Collection<int, SymptomKnowledgeBase>
     */
    public function findMatchingKnowledge(string $question): Collection
    {
        $normalized = $this->normalizeText($question);
        if ($normalized === '') {
            return collect();
        }

        $records = SymptomKnowledgeBase::query()
            ->where('status', 'active')
            ->with(['services' => fn ($q) => $q->active()->orderBy('name')])
            ->get();

        $scored = $records->map(function (SymptomKnowledgeBase $item) use ($normalized) {
            $score = 0;

            $keywords = preg_split('/[,;\r\n]+/', (string) $item->keywords) ?: [];
            foreach ($keywords as $keyword) {
                $kw = $this->normalizeText($keyword);
                if ($kw !== '' && mb_strpos($normalized, $kw) !== false) {
                    $score += 10;
                }
            }

            $symptomTokens = array_filter(
                explode(' ', $this->normalizeText((string) $item->symptom)),
                fn (string $token) => mb_strlen($token) >= 3
            );
            foreach (array_unique($symptomTokens) as $token) {
                if (mb_strpos($normalized, $token) !== false) {
                    $score += 2;
                }
            }

            return [
                'item' => $item,
                'score' => $score,
            ];
        })->filter(fn (array $entry) => $entry['score'] > 0)
            ->sortByDesc('score')
            ->take(5)
            ->pluck('item')
            ->values();

        return $scored;
    }

    /**
     * Lấy danh sách dịch vụ thật từ bảng symptom_services (chỉ dịch vụ đang hoạt động).
     *
     * @param  Collection<int, SymptomKnowledgeBase>  $matchedKnowledge
     * @return Collection<int, Service>
     */
    protected function extractAvailableServices(Collection $matchedKnowledge): Collection
    {
        return $matchedKnowledge
            ->flatMap(fn (SymptomKnowledgeBase $item) => $item->services)
            ->unique('id')
            ->values();
    }

    /**
     * Tạo payload gửi AI: CHỈ gửi triệu chứng, hãng/mẫu/năm xe, tri thức phù hợp và tên dịch vụ liên quan.
     * TUYỆT ĐỐI KHÔNG gửi biển số, VIN, số điện thoại, địa chỉ, thanh toán hay tên khách hàng.
     *
     * @param  Collection<int, SymptomKnowledgeBase>  $matchedKnowledge
     * @param  Collection<int, Service>  $availableServices
     * @return array<string, mixed>
     */
    public function buildSanitizedPayload(
        string $question,
        ?Vehicle $vehicle,
        Collection $matchedKnowledge,
        Collection $availableServices
    ): array {
        return [
            'symptom' => trim($question),
            'vehicle' => $vehicle ? [
                'brand' => $vehicle->brand,
                'model' => $vehicle->model,
                'year' => $vehicle->year,
            ] : null,
            'knowledge_base' => $matchedKnowledge->map(fn (SymptomKnowledgeBase $item) => [
                'id' => $item->id,
                'symptom' => $item->symptom,
                'possible_cause' => $item->possible_cause,
                'recommended_service' => $item->recommended_service,
                'category' => $item->category,
                'severity' => $item->severity,
                'notes' => $item->notes,
            ])->values()->all(),
            'available_services' => $availableServices->map(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
            ])->values()->all(),
        ];
    }

    /**
     * Kiểm tra cấu trúc JSON trả về từ AI và ánh xạ suggested_services về dịch vụ thật trong DB.
     *
     * @param  array<string, mixed>  $raw
     * @param  Collection<int, Service>  $availableServices
     * @return array<string, mixed>
     */
    protected function validateAndNormalizeResponse(array $raw, Collection $availableServices): array
    {
        $requiredKeys = ['summary', 'possible_causes', 'recommended_checks', 'suggested_services', 'severity', 'warning'];
        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $raw)) {
                throw new RuntimeException("Phản hồi AI thiếu trường bắt buộc: {$key}");
            }
        }

        if (! is_string($raw['summary']) || trim($raw['summary']) === '') {
            throw new RuntimeException('Trường summary từ AI không hợp lệ.');
        }

        if (! is_array($raw['possible_causes']) || ! is_array($raw['recommended_checks']) || ! is_array($raw['suggested_services'])) {
            throw new RuntimeException('Các trường danh sách từ AI không đúng định dạng mảng.');
        }

        if (! is_string($raw['warning'])) {
            throw new RuntimeException('Trường warning từ AI không hợp lệ.');
        }

        $severity = in_array($raw['severity'], ['low', 'medium', 'high'], true) ? $raw['severity'] : 'medium';

        $servicesById = $availableServices->keyBy('id');
        $matchedServices = collect($raw['suggested_services'])
            ->map(function ($entry) use ($servicesById) {
                $id = is_array($entry) ? ($entry['id'] ?? null) : $entry;

                return is_numeric($id) ? $servicesById->get((int) $id) : null;
            })
            ->filter()
            ->unique('id')
            ->values();

        if ($matchedServices->isEmpty() && $availableServices->isNotEmpty()) {
            $matchedServices = $availableServices;
        }

        return [
            'summary' => trim($raw['summary']),
            'possible_causes' => array_values(array_filter(array_map('strval', $raw['possible_causes']))),
            'recommended_checks' => array_values(array_filter(array_map('strval', $raw['recommended_checks']))),
            'suggested_services' => $matchedServices->map(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
                'price' => (float) $service->price,
            ])->all(),
            'severity' => $severity,
            'warning' => trim($raw['warning']),
        ];
    }

    /**
     * Dữ liệu dự phòng tĩnh từ symptom_knowledge_base khi AI lỗi/timeout/JSON sai.
     *
     * @param  Collection<int, SymptomKnowledgeBase>  $matchedKnowledge
     * @param  Collection<int, Service>  $availableServices
     * @return array<string, mixed>
     */
    protected function buildFallbackResponse(string $question, Collection $matchedKnowledge, Collection $availableServices): array
    {
        $severityRank = ['low' => 1, 'medium' => 2, 'high' => 3];
        $highestSeverity = 'medium';

        if ($matchedKnowledge->isNotEmpty()) {
            $highestSeverity = $matchedKnowledge
                ->sortByDesc(fn (SymptomKnowledgeBase $item) => $severityRank[$item->severity] ?? 2)
                ->first()
                ->severity ?? 'medium';

            $summary = 'Hệ thống tra cứu nhanh theo triệu chứng phù hợp trong cơ sở tri thức kỹ thuật của gara.';
            $possibleCauses = $matchedKnowledge->pluck('possible_cause')->filter()->unique()->values()->all();
            $recommendedChecks = $matchedKnowledge->flatMap(function (SymptomKnowledgeBase $item) {
                $items = [$item->recommended_service];
                if (! empty($item->notes)) {
                    $items[] = $item->notes;
                }

                return $items;
            })->filter()->unique()->values()->all();
            $recommendedChecks[] = 'Kiểm tra trực tiếp bằng thiết bị chẩn đoán OBD-II / kiểm tra thực tế tại xưởng trước khi thay thế phụ tùng.';
        } else {
            $summary = 'Chưa tìm thấy triệu chứng khớp trực tiếp trong cơ sở tri thức cho mô tả: "'.trim($question).'".';
            $possibleCauses = [
                'Cần kiểm tra trực tiếp bằng thiết bị chẩn đoán tại xưởng để xác định chính xác nguyên nhân.',
                'Có thể liên quan đến hao mòn tự nhiên của phụ tùng theo số km vận hành hoặc hệ thống điện/cảm biến.',
            ];
            $recommendedChecks = [
                'Kiểm tra tổng quát khoang máy, mức dầu nhớt, nước làm mát và các giắc cắm cảm biến.',
                'Quét mã lỗi hệ thống điện tử bằng máy chẩn đoán chuyên dụng OBD-II.',
                'Chạy thử xe cùng kỹ thuật viên để tái hiện đúng tiếng ồn/triệu chứng và khoanh vùng hư hỏng.',
            ];
        }

        return [
            'is_fallback' => true,
            'fallback_message' => 'Trợ lý AI tạm thời không khả dụng',
            'summary' => $summary,
            'possible_causes' => $possibleCauses,
            'recommended_checks' => $recommendedChecks,
            'suggested_services' => $availableServices->map(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
                'price' => (float) $service->price,
            ])->all(),
            'severity' => $highestSeverity,
            'warning' => $highestSeverity === 'high'
                ? 'Mức độ cảnh báo cao: Nên hạn chế vận hành xe và kiểm tra ngay tại gara.'
                : 'Vui lòng đưa xe tới gara để kỹ thuật viên kiểm tra thực tế.',
        ];
    }

    protected function buildContextSummary(?Vehicle $vehicle, Collection $matchedKnowledge): string
    {
        $parts = [];
        if ($vehicle) {
            $parts[] = trim("{$vehicle->brand} {$vehicle->model} ({$vehicle->year})");
        }
        if ($matchedKnowledge->isNotEmpty()) {
            $parts[] = 'KB #'.$matchedKnowledge->pluck('id')->implode(', #');
        }

        return implode(' | ', $parts);
    }

    protected function normalizeText(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');

        return (string) preg_replace('/\s+/u', ' ', $text);
    }
}
