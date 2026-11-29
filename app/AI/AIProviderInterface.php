<?php

namespace App\AI;

interface AIProviderInterface
{
    /**
     * Gửi dữ liệu triệu chứng đã lọc (không chứa thông tin nhạy cảm) tới AI
     * và trả về mảng JSON đã chuẩn hóa.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function consult(array $payload): array;
}
