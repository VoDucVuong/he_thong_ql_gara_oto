<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GarageServiceService
{
    /**
     * Lấy danh sách dịch vụ kèm phân trang và tìm kiếm
     */
    public function getList(int $perPage = 15, ?string $search = null, ?string $tab = 'all', ?string $category = null): LengthAwarePaginator
    {
        $query = Service::query()->latest('id');

        if ($tab === 'trashed') {
            $query->onlyTrashed();
        } elseif ($tab === 'active') {
            $query->where('status', 'active');
        } elseif ($tab === 'inactive') {
            $query->where('status', 'inactive');
        }

        if ($category) {
            $query->where(function ($q) use ($category) {
                $q->where('category', $category)
                    ->orWhere('category', 'LIKE', "{$category} >%")
                    ->orWhere('category', 'LIKE', "{$category} /%");
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Lấy số lượng theo các tab
     */
    public function getCounts(?string $search = null, ?string $category = null): array
    {
        $baseQuery = fn () => Service::when($category, function ($q) use ($category) {
            $q->where(function ($cq) use ($category) {
                $cq->where('category', $category)
                    ->orWhere('category', 'LIKE', "{$category} >%")
                    ->orWhere('category', 'LIKE', "{$category} /%");
            });
        })->when($search, function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%");
        });

        return [
            'all' => $baseQuery()->count(),
            'active' => $baseQuery()->where('status', 'active')->count(),
            'inactive' => $baseQuery()->where('status', 'inactive')->count(),
            'trashed' => $baseQuery()->onlyTrashed()->count(),
        ];
    }

    /**
     * Lấy danh sách các danh mục dịch vụ hiện có
     */
    public function getCategories(): array
    {
        return Service::distinct()->pluck('category')->filter()->values()->toArray();
    }

    /**
     * Tạo mới dịch vụ
     */
    public function create(array $data): Service
    {
        return Service::create([
            'name' => trim($data['name']),
            'category' => ! empty($data['category']) ? trim($data['category']) : 'Bảo dưỡng chung',
            'description' => ! empty($data['description']) ? trim($data['description']) : null,
            'price' => (float) $data['price'],
            'estimated_minutes' => ! empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
            'status' => $data['status'] ?? 'active',
        ]);
    }

    /**
     * Cập nhật dịch vụ
     */
    public function update(Service $service, array $data): Service
    {
        $service->update([
            'name' => trim($data['name']),
            'category' => ! empty($data['category']) ? trim($data['category']) : ($service->category ?? 'Bảo dưỡng chung'),
            'description' => ! empty($data['description']) ? trim($data['description']) : null,
            'price' => (float) $data['price'],
            'estimated_minutes' => ! empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
            'status' => $data['status'] ?? $service->status,
        ]);

        return $service->fresh();
    }

    /**
     * Ẩn mềm (Soft delete)
     */
    public function hide(Service $service): void
    {
        $service->delete();
    }

    /**
     * Khôi phục dịch vụ đã ẩn
     */
    public function restore(int $id): Service
    {
        $service = Service::onlyTrashed()->findOrFail($id);
        $service->restore();

        return $service;
    }
}
