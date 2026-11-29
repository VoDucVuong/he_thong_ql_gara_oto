<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\RepairOrder;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\Log;
use Throwable;

class NotificationService
{
    /**
     * Tạo thông báo cho khách hàng khi trạng thái phiếu sửa chữa thay đổi.
     * Bọc try/catch để lỗi thông báo chỉ ghi log, không làm ảnh hưởng/rollback phiếu.
     */
    public function notifyRepairOrderStatusChanged(RepairOrder $order, string $toStatus): void
    {
        try {
            $order->loadMissing(['customer', 'vehicle']);
            $customer = $order->customer;

            if (! $customer || empty($customer->user_id)) {
                return;
            }

            $plate = $order->vehicle?->license_plate ?? 'N/A';
            [$title, $message, $type] = $this->buildStatusNotificationContent($order, $toStatus, $plate);

            $this->createNotification(
                userId: (int) $customer->user_id,
                title: $title,
                message: $message,
                type: $type
            );
        } catch (Throwable $e) {
            Log::error('Failed to create repair order status notification', [
                'repair_order_id' => $order->id,
                'to_status' => $toStatus,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Tách riêng bước ghi DB để dễ kiểm thử/mô phỏng lỗi thông báo.
     */
    protected function createNotification(int $userId, string $title, string $message, string $type): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'read_at' => null,
            'created_at' => now(),
        ]);
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc.
     */
    public function markAsRead(Notification $notification, User $user): Notification
    {
        if ($notification->user_id !== $user->id) {
            throw new DomainException('Bạn không có quyền thao tác trên thông báo này.');
        }

        if (! $notification->isRead()) {
            $notification->markAsRead();
        }

        return $notification->fresh();
    }

    /**
     * Đánh dấu tất cả thông báo chưa đọc của người dùng là đã đọc.
     */
    public function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    protected function buildStatusNotificationContent(RepairOrder $order, string $toStatus, string $plate): array
    {
        return match ($toStatus) {
            'in_progress' => [
                'Xe đang được sửa chữa',
                "Phiếu {$order->code} cho xe {$plate} đã được tiếp nhận vào xưởng và đang tiến hành sửa chữa.",
                'repair_order_in_progress',
            ],
            'waiting_parts' => [
                'Phiếu đang chờ phụ tùng',
                "Phiếu {$order->code} cho xe {$plate} đang tạm chờ phụ tùng thay thế.",
                'repair_order_waiting_parts',
            ],
            'completed' => [
                'Xe sẵn sàng bàn giao',
                "Phiếu {$order->code} cho xe {$plate} đã hoàn tất sửa chữa, xe sẵn sàng bàn giao. Kính mời quý khách tới nhận xe.",
                'repair_order_completed',
            ],
            'delivered' => [
                'Đã bàn giao xe',
                "Phiếu {$order->code} cho xe {$plate} đã hoàn tất thanh toán và bàn giao xe. Cảm ơn quý khách!",
                'repair_order_delivered',
            ],
            'cancelled' => [
                'Phiếu sửa chữa đã hủy',
                "Phiếu {$order->code} cho xe {$plate} đã được hủy. Lý do: {$order->cancel_reason}",
                'repair_order_cancelled',
            ],
            default => [
                'Cập nhật trạng thái phiếu sửa chữa',
                "Phiếu {$order->code} cho xe {$plate} đã chuyển sang trạng thái {$order->statusLabel()}.",
                'repair_order_updated',
            ],
        };
    }
}
