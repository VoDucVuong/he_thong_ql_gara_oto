<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Part;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PartService
{
    /**
     * Lấy danh sách phụ tùng kèm phân trang và bộ lọc
     */
    public function getList(
        int $perPage = 15,
        ?string $search = null,
        ?string $tab = 'all',
        ?string $category = null
    ): LengthAwarePaginator {
        $query = Part::query()->latest('id');

        if ($tab === 'trashed') {
            $query->onlyTrashed();
        } elseif ($tab === 'low_stock') {
            $query->lowStock();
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
                $q->where('code', 'LIKE', "%{$search}%")
                    ->orWhere('name', 'LIKE', "%{$search}%")
                    ->orWhere('supplier', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Lấy số lượng theo các tab
     */
    public function getCounts(?string $search = null, ?string $category = null): array
    {
        $baseQuery = fn () => Part::when($search, function ($q) use ($search) {
            $q->where('code', 'LIKE', "%{$search}%")
                ->orWhere('name', 'LIKE', "%{$search}%")
                ->orWhere('supplier', 'LIKE', "%{$search}%");
        })->when($category, fn ($q) => $q->where(function ($cq) use ($category) {
            $cq->where('category', $category)
                ->orWhere('category', 'LIKE', "{$category} >%")
                ->orWhere('category', 'LIKE', "{$category} /%");
        }));

        return [
            'all' => $baseQuery()->count(),
            'active' => $baseQuery()->where('status', 'active')->count(),
            'low_stock' => $baseQuery()->lowStock()->count(),
            'inactive' => $baseQuery()->where('status', 'inactive')->count(),
            'trashed' => $baseQuery()->onlyTrashed()->count(),
        ];
    }

    /**
     * Lấy danh sách các phụ tùng có lượng tồn thấp
     */
    public function getLowStockParts(int $limit = 10): Collection
    {
        return Part::active()->lowStock()->orderBy('stock_quantity', 'asc')->limit($limit)->get();
    }

    /**
     * Lấy danh sách các danh mục phụ tùng hiện có
     */
    public function getCategories(): array
    {
        return Part::distinct()->pluck('category')->filter()->values()->toArray();
    }

    /**
     * Tạo mới phụ tùng
     */
    public function create(array $data, ?int $creatorId = null): Part
    {
        return DB::transaction(function () use ($data, $creatorId) {
            $initialStock = isset($data['initial_stock']) ? (int) $data['initial_stock'] : 0;

            $part = Part::create([
                'code' => strtoupper(trim($data['code'])),
                'name' => trim($data['name']),
                'category' => trim($data['category']),
                'supplier' => ! empty($data['supplier']) ? trim($data['supplier']) : null,
                'price' => (float) $data['price'],
                'stock_quantity' => $initialStock > 0 ? $initialStock : 0,
                'minimum_stock' => (int) ($data['minimum_stock'] ?? 0),
                'unit' => trim($data['unit']),
                'status' => $data['status'] ?? 'active',
            ]);

            // Nếu có tồn kho ban đầu khi tạo, ghi nhận một giao dịch nhập kho
            if ($initialStock > 0) {
                InventoryTransaction::create([
                    'part_id' => $part->id,
                    'type' => 'import',
                    'quantity' => $initialStock,
                    'reference_type' => null,
                    'reference_id' => null,
                    'note' => 'Nhập kho khởi tạo khi thêm phụ tùng mới',
                    'created_by' => $creatorId ?? auth()->id() ?? 1,
                    'created_at' => now(),
                ]);
            }

            return $part;
        });
    }

    /**
     * Cập nhật thông tin phụ tùng
     */
    public function update(Part $part, array $data): Part
    {
        $updateData = [
            'name' => trim($data['name']),
            'category' => trim($data['category']),
            'supplier' => ! empty($data['supplier']) ? trim($data['supplier']) : null,
            'price' => (float) $data['price'],
            'minimum_stock' => (int) ($data['minimum_stock'] ?? 0),
            'unit' => trim($data['unit']),
            'status' => $data['status'] ?? $part->status,
        ];

        if (! empty($data['code'])) {
            $updateData['code'] = strtoupper(trim($data['code']));
        }

        $part->update($updateData);

        return $part->fresh();
    }

    /**
     * Ẩn mềm phụ tùng
     */
    public function hide(Part $part): void
    {
        $part->delete();
    }

    /**
     * Khôi phục phụ tùng đã ẩn
     */
    public function restore(int $id): Part
    {
        $part = Part::onlyTrashed()->findOrFail($id);
        $part->restore();

        return $part;
    }
}
