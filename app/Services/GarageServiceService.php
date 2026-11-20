<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GarageServiceService
{
    /**
     * Lấy danh sách dịch vụ kèm phân trang và tìm kiếm
     */
    public function getList(int $perPage = 15, ?string $search = null, ?string $tab = 'all'): LengthAwarePaginator
    {
        $query = Service::query()->latest('id');

        if ($tab === 'trashed') {
            $query->onlyTrashed();
        } elseif ($tab === 'active') {
            $query->where('status', 'active');
        } elseif ($tab === 'inactive') {
            $query->where('status', 'inactive');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Lấy số lượng theo các tab
     */
    public function getCounts(?string $search = null): array
    {
        $baseQuery = fn () => Service::when($search, function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
        });

        return [
            'all'      => $baseQuery()->count(),
            'active'   => $baseQuery()->where('status', 'active')->count(),
            'inactive' => $baseQuery()->where('status', 'inactive')->count(),
            'trashed'  => $baseQuery()->onlyTrashed()->count(),
        ];
    }

    /**
     * Tạo mới dịch vụ
     */
    public function create(array $data): Service
    {
        return Service::create([
            'name'              => trim($data['name']),
            'description'       => !empty($data['description']) ? trim($data['description']) : null,
            'price'             => (float) $data['price'],
            'estimated_minutes' => !empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
            'status'            => $data['status'] ?? 'active',
        ]);
    }

    /**
     * Cập nhật dịch vụ
     */
    public function update(Service $service, array $data): Service
    {
        $service->update([
            'name'              => trim($data['name']),
            'description'       => !empty($data['description']) ? trim($data['description']) : null,
            'price'             => (float) $data['price'],
            'estimated_minutes' => !empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
            'status'            => $data['status'] ?? $service->status,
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
