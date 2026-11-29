<?php

namespace App\Services;

use App\Models\SymptomKnowledgeBase;
use Illuminate\Support\Facades\DB;

class SymptomKnowledgeBaseService
{
    public const CATEGORIES = [
        'engine' => 'Động cơ & Nhiên liệu',
        'brake' => 'Hệ thống Phanh',
        'electrical' => 'Hệ thống Điện & Điện tử',
        'suspension' => 'Hệ thống Treo & Gầm',
        'air_conditioning' => 'Điều hòa & Không khí',
        'transmission' => 'Hộp số & Truyền động',
    ];

    public const SEVERITIES = [
        'low' => 'Thấp',
        'medium' => 'Trung bình',
        'high' => 'Cao',
    ];

    /**
     * Tạo mới bản ghi tri thức triệu chứng và gắn dịch vụ liên quan.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): SymptomKnowledgeBase
    {
        return DB::transaction(function () use ($data) {
            $serviceIds = $data['service_ids'] ?? [];
            unset($data['service_ids']);

            $knowledge = SymptomKnowledgeBase::create($data);
            $knowledge->services()->sync($serviceIds);

            return $knowledge->load('services');
        });
    }

    /**
     * Cập nhật bản ghi tri thức triệu chứng và đồng bộ dịch vụ liên quan.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(SymptomKnowledgeBase $knowledge, array $data): SymptomKnowledgeBase
    {
        return DB::transaction(function () use ($knowledge, $data) {
            $serviceIds = $data['service_ids'] ?? [];
            unset($data['service_ids']);

            $knowledge->update($data);
            $knowledge->services()->sync($serviceIds);

            return $knowledge->load('services');
        });
    }

    /**
     * Xóa bản ghi tri thức triệu chứng.
     */
    public function delete(SymptomKnowledgeBase $knowledge): void
    {
        DB::transaction(function () use ($knowledge) {
            $knowledge->services()->detach();
            $knowledge->delete();
        });
    }
}
