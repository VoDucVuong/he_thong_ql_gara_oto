<?php

namespace App\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIProvider implements AIProviderInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model = 'gpt-4o-mini',
        protected int $timeout = 10,
    ) {}

    public function consult(array $payload): array
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('OPENAI_API_KEY chưa được cấu hình.');
        }

        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $response = Http::withToken($this->apiKey)
            ->timeout($this->timeout)
            ->acceptJson()
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'temperature' => 0.3,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenAI API error: HTTP '.$response->status());
        }

        $content = $response->json('choices.0.message.content');
        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException('OpenAI trả về nội dung rỗng.');
        }

        $decoded = json_decode($content, true);
        if (! is_array($decoded)) {
            throw new RuntimeException('OpenAI trả về JSON không hợp lệ.');
        }

        return $decoded;
    }

    protected function buildSystemPrompt(): string
    {
        return implode("\n", [
            'Bạn là trợ lý kỹ thuật chẩn đoán sơ bộ triệu chứng ô tô cho gara.',
            'CHỈ trả về một đối tượng JSON hợp lệ bằng tiếng Việt, không kèm markdown hay văn bản ngoài JSON.',
            'Cấu trúc JSON bắt buộc:',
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
            '- "suggested_services" CHỈ được chứa các ID số nguyên lấy từ danh sách "available_services" được cung cấp. KHÔNG tự bịa tên dịch vụ mới, phụ tùng, giá tiền hay hóa đơn.',
            '- "severity" chỉ được là một trong: "low", "medium", "high".',
        ]);
    }
}
