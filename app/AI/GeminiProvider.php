<?php

namespace App\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiProvider implements AIProviderInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model = 'gemini-4-hydrogen',
        protected int $timeout = 10,
        protected ?string $fallbackModel = 'gemini-3-flash-preview',
    ) {}

    public function consult(array $payload): array
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('GEMINI_API_KEY chưa được cấu hình.');
        }

        $prompt = $this->buildPrompt($payload);
        $modelsToTry = array_values(array_unique(array_filter([
            $this->model,
            $this->fallbackModel,
        ])));

        $lastException = null;
        foreach ($modelsToTry as $model) {
            try {
                return $this->requestModel($model, $prompt);
            } catch (RuntimeException $e) {
                $lastException = $e;
            }
        }

        throw $lastException ?? new RuntimeException('Không thể kết nối Gemini API.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function requestModel(string $model, string $prompt): array
    {
        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            $model,
            $this->apiKey
        );

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'responseMimeType' => 'application/json',
                    ],
                ]);
        } catch (\Throwable $e) {
            throw new RuntimeException("Gemini ({$model}) error: ".$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            throw new RuntimeException("Gemini ({$model}) API error: HTTP ".$response->status());
        }

        $content = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException("Gemini ({$model}) trả về nội dung rỗng.");
        }

        $decoded = json_decode($content, true);
        if (! is_array($decoded)) {
            throw new RuntimeException("Gemini ({$model}) trả về JSON không hợp lệ.");
        }

        return $decoded;
    }

    protected function buildPrompt(array $payload): string
    {
        $instructions = implode("\n", [
            'Bạn là trợ lý kỹ thuật chẩn đoán sơ bộ triệu chứng ô tô cho gara.',
            'CHỈ trả về một đối tượng JSON hợp lệ bằng tiếng Việt với đúng các khóa sau:',
            '{',
            '  "summary": "Tóm tắt ngắn gọn tình trạng xe",',
            '  "possible_causes": ["Nguyên nhân có thể 1", "Nguyên nhân có thể 2"],',
            '  "recommended_checks": ["Hạng mục cần kiểm tra thực tế 1", "Hạng mục 2"],',
            '  "suggested_services": [1, 2],',
            '  "severity": "low|medium|high",',
            '  "warning": "Cảnh báo an toàn nếu có"',
            '}',
            'Quy tắc:',
            '- Đưa ra 3-5 nguyên nhân có thể ("possible_causes") rõ ràng, thực tế theo dòng xe.',
            '- Đưa ra 4-6 giải pháp kiểm tra và hướng đề xuất sửa chữa chi tiết ("recommended_checks"), nêu rõ bước kiểm tra sơ bộ, phương án vệ sinh/bảo dưỡng hoặc thay thế cần thiết.',
            '- "suggested_services" CHỈ được chứa các ID số nguyên lấy từ danh sách "available_services" trong dữ liệu đầu vào. KHÔNG tự tạo dịch vụ mới, phụ tùng, giá tiền hay hóa đơn.',
            '- "severity" chỉ được là một trong: "low", "medium", "high".',
            '',
            'Dữ liệu đầu vào:',
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        ]);

        return $instructions;
    }
}
