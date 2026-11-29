<?php

namespace App\Policies;

use App\Models\RepairOrder;
use App\Models\User;

class RepairOrderPolicy
{
    /**
     * Xem danh sách phiếu
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Xem chi tiết phiếu
     */
    public function view(User $user, RepairOrder $order): bool
    {
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        if ($user->isCustomer()) {
            return (int) $order->customer?->user_id === (int) $user->id;
        }

        return false;
    }

    /**
     * Tạo phiếu tiếp nhận (Staff & Admin)
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Cập nhật thông tin phiếu (chẩn đoán, ghi chú)
     */
    public function update(User $user, RepairOrder $order): bool
    {
        if ($order->isTerminal()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            // Staff chỉ sửa phiếu được gán (hoặc phiếu ở hàng chờ chưa gán)
            return $order->technician_id === $user->id || empty($order->technician_id);
        }

        return false;
    }

    /**
     * Chuyển trạng thái
     */
    public function changeStatus(User $user, RepairOrder $order): bool
    {
        if ($order->isTerminal()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            // Nếu chưa có technician và đang ở received, bất kỳ staff nào cũng có thể nhận / tiếp nhận
            if ($order->status === 'received' && empty($order->technician_id)) {
                return true;
            }

            // Ngược lại, chỉ technician được gán mới được thao tác
            return $order->technician_id === $user->id;
        }

        return false;
    }

    /**
     * Hủy phiếu
     */
    public function cancel(User $user, RepairOrder $order): bool
    {
        if ($order->isTerminal()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $order->technician_id === $user->id || ($order->status === 'received' && empty($order->technician_id));
        }

        return false;
    }
}
