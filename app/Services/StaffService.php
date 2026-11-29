<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class StaffService
{
    /**
     * Lấy danh sách nhân viên staff kèm phân trang
     */
    public function getStaffList(int $perPage = 10): LengthAwarePaginator
    {
        return User::where('role', 'staff')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Tạo tài khoản nhân viên mới
     */
    public function createStaff(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'staff',
            'status' => $data['status'] ?? 'active',
        ]);
    }

    /**
     * Cập nhật thông tin nhân viên
     */
    public function updateStaff(User $staff, array $data): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $staff->update($payload);

        return $staff;
    }

    /**
     * Đổi trạng thái nhân viên (khóa / mở khóa)
     */
    public function toggleStatus(User $staff): User
    {
        $newStatus = $staff->status === 'active' ? 'locked' : 'active';
        $staff->update(['status' => $newStatus]);

        return $staff;
    }
}
