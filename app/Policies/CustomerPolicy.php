<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    /**
     * Admin và staff đều xem được danh sách
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Admin và staff xem chi tiết
     */
    public function view(User $user, Customer $customer): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Chỉ staff/admin mới tạo được
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Chỉ admin mới được sửa
     */
    public function update(User $user, Customer $customer): bool
    {
        return $user->isAdmin();
    }

    /**
     * Chỉ admin mới được ẩn/xóa
     */
    public function delete(User $user, Customer $customer): bool
    {
        return $user->isAdmin();
    }

    /**
     * Chỉ admin mới khôi phục
     */
    public function restore(User $user, Customer $customer): bool
    {
        return $user->isAdmin();
    }
}
