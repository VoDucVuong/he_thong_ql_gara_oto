<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

class VehiclePolicy
{
    /**
     * Admin và staff xem danh sách
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Admin, staff, hoặc customer chủ xe
     */
    public function view(User $user, Vehicle $vehicle): bool
    {
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        // Customer chỉ xem xe của mình
        return $user->isCustomer() && $user->customer?->id === $vehicle->customer_id;
    }

    /**
     * Admin, staff và customer có thể tạo xe
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff() || $user->isCustomer();
    }

    /**
     * Chỉ admin sửa xe
     */
    public function update(User $user, Vehicle $vehicle): bool
    {
        return $user->isAdmin();
    }

    /**
     * Chỉ admin ẩn xe
     */
    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin và staff đổi chủ xe
     */
    public function transferOwner(User $user, Vehicle $vehicle): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }
}
