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
     * Danh sách khách hàng có phân trang + tìm kiếm
     */
    public function getList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Customer::withTrashed()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Danh sách khách hàng chưa bị ẩn (cho staff)
     */
    public function getActiveList(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return Customer::when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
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
     * Ẩn (soft delete) khách hàng
     */
    public function hide(Customer $customer): void
    {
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
