<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\RepairOrderPart;
use App\Models\RepairOrderService as OrderServiceModel;
use App\Models\RepairOrderStatusHistory;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use DomainException;
use Illuminate\Support\Facades\DB;

class RepairOrderService
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator,
        protected InventoryService $inventoryService,
        protected InvoiceService $invoiceService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Tạo phiếu tiếp nhận trực tiếp từ quầy (Staff / Admin)
     */
    public function createIntake(array $data, User $creator): RepairOrder
    {
        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        $customerId = $vehicle->customer_id;

        if (empty($data['odometer_in']) && $data['odometer_in'] !== 0 && $data['odometer_in'] !== '0') {
            throw new DomainException('Số ODO khi tiếp nhận là bắt buộc.');
        }

        if (empty($data['fuel_level'])) {
            throw new DomainException('Mức nhiên liệu khi tiếp nhận là bắt buộc.');
        }

        if (empty(trim($data['condition_notes'] ?? ''))) {
            throw new DomainException('Ghi chú tình trạng xe khi tiếp nhận là bắt buộc.');
        }

        if (empty(trim($data['symptom_description'] ?? ''))) {
            throw new DomainException('Mô tả triệu chứng / yêu cầu sửa chữa là bắt buộc.');
        }

        return DB::transaction(function () use ($data, $vehicle, $customerId, $creator) {
            $code = $this->codeGenerator->generateRepairOrderCode();

            $order = RepairOrder::create([
                'code' => $code,
                'vehicle_id' => $vehicle->id,
                'customer_id' => $customerId,
                'technician_id' => ! empty($data['technician_id']) ? (int) $data['technician_id'] : null,
                'delivered_by_name' => $data['delivered_by_name'] ?? null,
                'delivered_by_phone' => $data['delivered_by_phone'] ?? null,
                'odometer_in' => (int) $data['odometer_in'],
                'fuel_level' => $data['fuel_level'],
                'condition_notes' => trim($data['condition_notes']),
                'symptom_description' => trim($data['symptom_description']),
                'diagnosis' => ! empty($data['diagnosis']) ? trim($data['diagnosis']) : null,
                'notes' => ! empty($data['notes']) ? trim($data['notes']) : null,
                'status' => 'received',
                'received_at' => now(),
            ]);

            // Cập nhật ODO cho xe nếu odo tiếp nhận lớn hơn odo hiện tại
            if ((int) $data['odometer_in'] > (int) $vehicle->mileage) {
                $vehicle->update(['mileage' => (int) $data['odometer_in']]);
            }

            // Ghi lịch sử trạng thái ban đầu
            RepairOrderStatusHistory::create([
                'repair_order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'received',
                'changed_by' => $creator->id,
                'note' => 'Tiếp nhận xe tại gara',
                'created_at' => now(),
            ]);

            return $order;
        });
    }

    /**
     * Khách hàng gửi yêu cầu dịch vụ từ website
     */
    public function createCustomerRequest(Customer $customer, array $data): RepairOrder
    {
        $vehicle = Vehicle::where('id', $data['vehicle_id'])
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        if (empty(trim($data['symptom_description'] ?? ''))) {
            throw new DomainException('Vui lòng mô tả triệu chứng hoặc hiện tượng gặp phải.');
        }

        return DB::transaction(function () use ($customer, $vehicle, $data) {
            $code = $this->codeGenerator->generateRepairOrderCode();

            $order = RepairOrder::create([
                'code' => $code,
                'vehicle_id' => $vehicle->id,
                'customer_id' => $customer->id,
                'technician_id' => null,
                'delivered_by_name' => $customer->name,
                'delivered_by_phone' => $customer->phone,
                'odometer_in' => null,
                'fuel_level' => null,
                'condition_notes' => null,
                'symptom_description' => trim($data['symptom_description']),
                'diagnosis' => null,
                'notes' => null,
                'status' => 'received',
                'received_at' => now(),
            ]);

            RepairOrderStatusHistory::create([
                'repair_order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'received',
                'changed_by' => (int) ($customer->user_id ?? $customer->id),
                'note' => 'Khách hàng gửi yêu cầu sửa chữa qua ứng dụng',
                'created_at' => now(),
            ]);

            return $order;
        });
    }

    /**
     * Bổ sung thông tin tiếp nhận (từ hàng chờ tiếp nhận)
     */
    public function updateIntake(RepairOrder $order, array $data, User $user): RepairOrder
    {
        if ($order->isTerminal()) {
            throw new DomainException('Phiếu đã kết thúc, không thể chỉnh sửa.');
        }

        if (empty($data['odometer_in']) && $data['odometer_in'] !== 0 && $data['odometer_in'] !== '0') {
            throw new DomainException('Số ODO khi tiếp nhận là bắt buộc.');
        }

        if (empty($data['fuel_level'])) {
            throw new DomainException('Mức nhiên liệu khi tiếp nhận là bắt buộc.');
        }

        if (empty(trim($data['condition_notes'] ?? ''))) {
            throw new DomainException('Ghi chú tình trạng xe là bắt buộc.');
        }

        return DB::transaction(function () use ($order, $data) {
            $updateData = [
                'odometer_in' => (int) $data['odometer_in'],
                'fuel_level' => $data['fuel_level'],
                'condition_notes' => trim($data['condition_notes']),
            ];

            if (isset($data['technician_id'])) {
                $updateData['technician_id'] = ! empty($data['technician_id']) ? (int) $data['technician_id'] : null;
            }

            if (! empty($data['delivered_by_name'])) {
                $updateData['delivered_by_name'] = trim($data['delivered_by_name']);
            }

            if (! empty($data['delivered_by_phone'])) {
                $updateData['delivered_by_phone'] = trim($data['delivered_by_phone']);
            }

            if (! empty($data['diagnosis'])) {
                $updateData['diagnosis'] = trim($data['diagnosis']);
            }

            if (! empty($data['notes'])) {
                $updateData['notes'] = trim($data['notes']);
            }

            $order->update($updateData);

            if ((int) $data['odometer_in'] > (int) $order->vehicle->mileage) {
                $order->vehicle->update(['mileage' => (int) $data['odometer_in']]);
            }

            return $order->fresh();
        });
    }

    /**
     * Cập nhật thông tin chẩn đoán, ghi chú (hạng mục phát sinh đã thỏa thuận với khách)
     */
    public function updateDetails(RepairOrder $order, array $data, User $user): RepairOrder
    {
        if ($order->isTerminal()) {
            throw new DomainException('Phiếu đã ở trạng thái kết thúc (đã giao xe hoặc đã hủy), không thể sửa.');
        }

        // Kiểm tra quyền: Admin sửa mọi phiếu, Staff chỉ sửa phiếu được gán
        if (! $user->isAdmin() && $order->technician_id !== $user->id) {
            throw new DomainException('Bạn chỉ có quyền cập nhật các phiếu sửa chữa được phân công.');
        }

        $fields = [];
        if (array_key_exists('diagnosis', $data)) {
            $fields['diagnosis'] = $data['diagnosis'];
        }
        if (array_key_exists('notes', $data)) {
            $fields['notes'] = $data['notes'];
        }
        if (array_key_exists('delivered_by_name', $data)) {
            $fields['delivered_by_name'] = $data['delivered_by_name'];
        }
        if (array_key_exists('delivered_by_phone', $data)) {
            $fields['delivered_by_phone'] = $data['delivered_by_phone'];
        }

        $order->update($fields);

        return $order->fresh();
    }

    /**
     * Gán / Chuyển giao kỹ thuật viên
     */
    public function assignTechnician(RepairOrder $order, int $technicianId, User $assigner): RepairOrder
    {
        if ($order->isTerminal()) {
            throw new DomainException('Phiếu đã kết thúc, không thể gán kỹ thuật viên.');
        }

        $technician = User::where('id', $technicianId)
            ->whereIn('role', ['staff', 'admin'])
            ->where('status', 'active')
            ->firstOrFail();

        $order->update(['technician_id' => $technician->id]);

        return $order->fresh();
    }

    /**
     * Chuyển trạng thái phiếu sửa chữa theo luồng quy định
     */
    public function changeStatus(
        RepairOrder $order,
        string $toStatus,
        User $user,
        ?string $note = null,
        ?string $cancelReason = null
    ): RepairOrder {
        if ($order->isTerminal()) {
            throw new DomainException("Phiếu đã ở trạng thái kết thúc ({$order->statusLabel()}), không thể thay đổi trạng thái.");
        }

        $currentStatus = $order->status;
        if ($currentStatus === $toStatus) {
            return $order;
        }

        // Phân quyền theo vai trò
        if (! $user->isAdmin()) {
            // Staff thao tác:
            // 1. Nếu phiếu đã gán kỹ thuật viên khác -> chặn
            if ($order->technician_id && $order->technician_id !== $user->id) {
                throw new DomainException('Bạn không có quyền chuyển trạng thái cho phiếu của kỹ thuật viên khác.');
            }
        }

        $updatePayload = ['status' => $toStatus];
        $now = now();

        switch ($toStatus) {
            case 'in_progress':
                // Chuyển sang in_progress: phải từ received hoặc waiting_parts
                if (! in_array($currentStatus, ['received', 'waiting_parts'], true)) {
                    throw new DomainException("Không thể chuyển từ '{$order->statusLabel()}' sang 'Đang sửa chữa'.");
                }

                // Khi từ received -> in_progress: bắt buộc đủ 3 trường tiếp nhận và đã có technician
                if ($currentStatus === 'received') {
                    if ($order->odometer_in === null) {
                        throw new DomainException('Chưa thể chuyển sang Đang sửa: Thiếu số ODO khi tiếp nhận.');
                    }
                    if (empty($order->fuel_level)) {
                        throw new DomainException('Chưa thể chuyển sang Đang sửa: Thiếu mức nhiên liệu khi tiếp nhận.');
                    }
                    if (empty(trim((string) $order->condition_notes))) {
                        throw new DomainException('Chưa thể chuyển sang Đang sửa: Thiếu ghi chú tình trạng xe.');
                    }
                    if (empty($order->technician_id)) {
                        throw new DomainException('Chưa thể chuyển sang Đang sửa: Chưa gán kỹ thuật viên phụ trách.');
                    }
                    if (! $order->started_at) {
                        $updatePayload['started_at'] = $now;
                    }
                }
                break;

            case 'waiting_parts':
                if ($currentStatus !== 'in_progress') {
                    throw new DomainException("Chỉ có thể chuyển sang 'Chờ phụ tùng' khi phiếu đang ở trạng thái 'Đang sửa chữa'.");
                }
                break;

            case 'completed':
                if ($currentStatus !== 'in_progress') {
                    throw new DomainException("Chỉ có thể hoàn tất khi phiếu đang ở trạng thái 'Đang sửa chữa'.");
                }
                // Chỉ technician được gán hoặc admin mới được hoàn tất
                if (! $user->isAdmin() && $order->technician_id !== $user->id) {
                    throw new DomainException('Chỉ kỹ thuật viên phụ trách hoặc Quản trị viên mới được đánh dấu hoàn tất phiếu.');
                }
                // Chặn chuyển completed nếu phiếu chưa có dịch vụ hoặc phụ tùng
                if ($order->orderServices()->count() === 0 && $order->orderParts()->count() === 0) {
                    throw new DomainException('Không thể hoàn tất: Phiếu phải có ít nhất một dịch vụ hoặc phụ tùng.');
                }
                $updatePayload['completed_at'] = $now;
                break;

            case 'delivered':
                if ($currentStatus !== 'completed') {
                    throw new DomainException("Chỉ có thể bàn giao xe khi phiếu đã ở trạng thái 'Đã sửa xong'.");
                }
                $invoice = $order->invoice()->first();
                if (! $invoice || $invoice->status !== 'paid') {
                    throw new DomainException('Hóa đơn chưa được thanh toán đủ. Không thể bàn giao xe');
                }
                $updatePayload['delivered_at'] = $now;
                break;

            case 'cancelled':
                // Chỉ được hủy khi đang ở received, in_progress, waiting_parts
                if (! in_array($currentStatus, ['received', 'in_progress', 'waiting_parts'], true)) {
                    throw new DomainException("Không thể hủy phiếu khi đang ở trạng thái '{$order->statusLabel()}'.");
                }
                if (empty(trim((string) $cancelReason))) {
                    throw new DomainException('Bắt buộc phải nhập lý do hủy phiếu.');
                }
                $updatePayload['cancel_reason'] = trim($cancelReason);
                $updatePayload['cancelled_at'] = $now;
                break;

            default:
                throw new DomainException("Trạng thái '{$toStatus}' không hợp lệ.");
        }

        $updatedOrder = DB::transaction(function () use ($order, $currentStatus, $toStatus, $updatePayload, $user, $note, $cancelReason, $now) {
            // Khi hủy phiếu: hoàn lại toàn bộ phụ tùng vào kho qua adjustment
            if ($toStatus === 'cancelled') {
                $this->inventoryService->returnAllPartsForCancelledOrder($order, $user->id, (string) $cancelReason);
            }

            $order->update($updatePayload);

            // Khi hoàn tất sửa chữa: tự động tạo hóa đơn trong cùng transaction nếu chưa có
            if ($toStatus === 'completed') {
                $this->invoiceService->createForRepairOrder($order);
            }

            $historyNote = $note;
            if ($toStatus === 'cancelled') {
                $historyNote = 'Hủy phiếu: '.trim((string) $cancelReason);
            } elseif (empty($historyNote)) {
                $fromLabel = RepairOrder::labelForStatus($currentStatus);
                $toLabel = RepairOrder::labelForStatus($toStatus);
                $historyNote = "Chuyển trạng thái từ {$fromLabel} sang {$toLabel}";
            }

            RepairOrderStatusHistory::create([
                'repair_order_id' => $order->id,
                'from_status' => $currentStatus,
                'to_status' => $toStatus,
                'changed_by' => $user->id,
                'note' => $historyNote,
                'created_at' => $now,
            ]);

            return $order->fresh(['statusHistories', 'technician', 'vehicle', 'customer', 'invoice']);
        });

        // Tạo thông báo SAU khi transaction commit; bọc try/catch trong NotificationService để không làm lỗi phiếu
        $this->notificationService->notifyRepairOrderStatusChanged($updatedOrder, $toStatus);

        return $updatedOrder;
    }

    /**
     * Thêm dịch vụ vào phiếu sửa chữa (chỉ khi in_progress và được gán/admin)
     */
    public function addService(RepairOrder $order, int $serviceId, int $quantity, ?string $notes, User $user): OrderServiceModel
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException("Chỉ được phép thêm dịch vụ khi phiếu đang ở trạng thái 'Đang sửa chữa'.");
        }

        if (! $user->isAdmin() && $order->technician_id !== $user->id) {
            throw new DomainException('Bạn không có quyền chỉnh sửa phiếu của kỹ thuật viên khác.');
        }

        if ($quantity <= 0) {
            throw new DomainException('Số lượng dịch vụ phải lớn hơn 0.');
        }

        $service = Service::active()->findOrFail($serviceId);

        return OrderServiceModel::create([
            'repair_order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => $quantity,
            'unit_price' => $service->price,
            'subtotal' => $quantity * $service->price,
            'notes' => ! empty($notes) ? trim($notes) : null,
        ]);
    }

    /**
     * Xóa dịch vụ khỏi phiếu sửa chữa (chỉ khi in_progress và được gán/admin)
     */
    public function removeService(RepairOrder $order, int $orderServiceId, User $user): void
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException("Chỉ được phép xóa dịch vụ khi phiếu đang ở trạng thái 'Đang sửa chữa'.");
        }

        if (! $user->isAdmin() && $order->technician_id !== $user->id) {
            throw new DomainException('Bạn không có quyền chỉnh sửa phiếu của kỹ thuật viên khác.');
        }

        $orderService = OrderServiceModel::where('repair_order_id', $order->id)
            ->where('id', $orderServiceId)
            ->firstOrFail();

        $orderService->delete();
    }

    /**
     * Thêm phụ tùng vào phiếu sửa chữa (chỉ khi in_progress và được gán/admin)
     */
    public function addPart(RepairOrder $order, int $partId, int $quantity, User $user): RepairOrderPart
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException("Chỉ được phép thêm phụ tùng khi phiếu đang ở trạng thái 'Đang sửa chữa'.");
        }

        if (! $user->isAdmin() && $order->technician_id !== $user->id) {
            throw new DomainException('Bạn không có quyền chỉnh sửa phiếu của kỹ thuật viên khác.');
        }

        return $this->inventoryService->exportToRepairOrder($order, $partId, $quantity, $user->id);
    }

    /**
     * Xóa phụ tùng khỏi phiếu sửa chữa (chỉ khi in_progress và được gán/admin)
     */
    public function removePart(RepairOrder $order, int $orderPartId, User $user, ?string $reason = null): void
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException('Chỉ được phép xóa phụ tùng khi phiếu đang ở trạng thái Đang sửa.');
        }

        if (! $user->isAdmin() && $order->technician_id !== $user->id) {
            throw new DomainException('Bạn không có quyền chỉnh sửa phiếu của kỹ thuật viên khác.');
        }

        $this->inventoryService->returnFromRepairOrder($order, $orderPartId, $user->id, $reason);
    }
}
