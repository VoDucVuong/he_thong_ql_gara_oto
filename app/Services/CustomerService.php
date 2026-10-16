<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    /**
     * Danh sách khách hàng có phân trang + tìm kiếm + lọc theo tab đang dùng / đã xóa
     */
    public function getList(int $perPage = 15, ?string $search = null, string $tab = 'active'): LengthAwarePaginator
    {
        $query = $tab === 'trashed' ? Customer::onlyTrashed() : Customer::query();

        return $query
            ->when($search, fn($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Đếm số lượng khách hàng theo từng tab
     */
    public function getCounts(?string $search = null): array
    {
        $filter = function ($query) use ($search) {
            $query->when($search, fn($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }));
        };

        $activeQuery = Customer::query();
        $filter($activeQuery);

        $trashedQuery = Customer::onlyTrashed();
        $filter($trashedQuery);

        return [
            'active'  => $activeQuery->count(),
            'trashed' => $trashedQuery->count(),
        ];
    }

    /**
     * Danh sách khách hàng chưa bị ẩn (cho staff)
     */
    public function getActiveList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Customer::when($search, fn($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Tạo khách hàng mới
     */
    public function create(array $data): Customer
    {
        return Customer::create([
            'code'    => $this->codeGenerator->generateCustomerCode(),
            'name'    => $data['name'],
            'phone'   => $data['phone'],
            'address' => $data['address'] ?? null,
        ]);
    }

    /**
     * Cập nhật thông tin khách hàng
     */
    public function update(Customer $customer, array $data): Customer
    {
        $customer->update([
            'name'    => $data['name'],
            'phone'   => $data['phone'],
            'address' => $data['address'] ?? null,
        ]);

        return $customer;
    }

    /**
     * Ẩn (soft delete) khách hàng: kiểm tra nếu còn xe đang dùng thì chặn
     */
    public function hide(Customer $customer): void
    {
        if ($customer->vehicles()->exists()) {
            throw new \DomainException('Khách hàng còn xe. Hãy chuyển xe sang khách hàng khác trước.');
        }

        $customer->delete();
    }

    /**
     * Khôi phục khách hàng đã ẩn
     */
    public function restore(Customer $customer): void
    {
        $customer->restore();
    }
}
