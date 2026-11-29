<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Part;
use App\Models\RepairOrder;
use App\Models\RepairOrderPart;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Nhập kho (Admin): tăng stock + ghi nhận giao dịch import
     */
    public function importStock(int $partId, int $quantity, ?string $note, int $userId): InventoryTransaction
    {
        if ($quantity <= 0) {
            throw new DomainException('Số lượng nhập kho phải lớn hơn 0.');
        }

        return DB::transaction(function () use ($partId, $quantity, $note, $userId) {
            $part = Part::where('id', $partId)->lockForUpdate()->firstOrFail();

            $part->stock_quantity += $quantity;
            $part->save();

            return InventoryTransaction::create([
                'part_id' => $part->id,
                'type' => 'import',
                'quantity' => $quantity,
                'reference_type' => null,
                'reference_id' => null,
                'note' => ! empty($note) ? trim($note) : 'Nhập kho bổ sung',
                'created_by' => $userId,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Điều chỉnh kho (Admin): bắt buộc có ghi chú, số lượng có dấu (+ tăng, - giảm)
     */
    public function adjustStock(int $partId, int $quantity, string $note, int $userId): InventoryTransaction
    {
        if ($quantity === 0) {
            throw new DomainException('Số lượng điều chỉnh kho phải khác 0.');
        }

        if (empty(trim($note))) {
            throw new DomainException('Bắt buộc phải nhập lý do điều chỉnh kho.');
        }

        return DB::transaction(function () use ($partId, $quantity, $note, $userId) {
            $part = Part::where('id', $partId)->lockForUpdate()->firstOrFail();

            if ($part->stock_quantity + $quantity < 0) {
                throw new DomainException("Số lượng tồn kho không thể âm. Tồn hiện tại: {$part->stock_quantity}, số lượng điều chỉnh: {$quantity}.");
            }

            $part->stock_quantity += $quantity;
            $part->save();

            return InventoryTransaction::create([
                'part_id' => $part->id,
                'type' => 'adjustment',
                'quantity' => $quantity,
                'reference_type' => null,
                'reference_id' => null,
                'note' => trim($note),
                'created_by' => $userId,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Xuất phụ tùng vào phiếu sửa chữa (chỉ khi phiếu in_progress)
     */
    public function exportToRepairOrder(RepairOrder $order, int $partId, int $quantity, int $userId): RepairOrderPart
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException('Chỉ được phép xuất phụ tùng khi phiếu đang ở trạng thái Đang sửa.');
        }

        if ($quantity <= 0) {
            throw new DomainException('Số lượng phụ tùng phải lớn hơn 0.');
        }

        return DB::transaction(function () use ($order, $partId, $quantity, $userId) {
            $part = Part::where('id', $partId)->lockForUpdate()->firstOrFail();

            if ($part->stock_quantity < $quantity) {
                throw new DomainException("Không đủ tồn kho. Phụ tùng '{$part->name}' hiện chỉ còn {$part->stock_quantity} {$part->unit}.");
            }

            // Trừ tồn kho
            $part->stock_quantity -= $quantity;
            $part->save();

            // Ghi log giao dịch xuất kho (import/export luôn dương)
            InventoryTransaction::create([
                'part_id' => $part->id,
                'type' => 'export',
                'quantity' => $quantity,
                'reference_type' => RepairOrder::class,
                'reference_id' => $order->id,
                'note' => "Xuất phụ tùng cho phiếu {$order->code}",
                'created_by' => $userId,
                'created_at' => now(),
            ]);

            // Thêm hoặc cộng dồn phụ tùng vào phiếu với giá snapshot hiện tại
            $existingOrderPart = RepairOrderPart::where('repair_order_id', $order->id)
                ->where('part_id', $part->id)
                ->first();

            if ($existingOrderPart) {
                $newQty = $existingOrderPart->quantity + $quantity;
                $existingOrderPart->update([
                    'quantity' => $newQty,
                    'subtotal' => $newQty * $existingOrderPart->unit_price,
                ]);

                return $existingOrderPart->fresh();
            }

            return RepairOrderPart::create([
                'repair_order_id' => $order->id,
                'part_id' => $part->id,
                'quantity' => $quantity,
                'unit_price' => $part->price,
                'subtotal' => $quantity * $part->price,
            ]);
        });
    }

    /**
     * Xóa phụ tùng khỏi phiếu sửa chữa (chỉ khi in_progress) -> hoàn lại kho qua adjustment
     */
    public function returnFromRepairOrder(RepairOrder $order, int $orderPartId, int $userId, ?string $reason = null): void
    {
        if ($order->status !== 'in_progress') {
            throw new DomainException('Chỉ được phép xóa phụ tùng khi phiếu đang ở trạng thái Đang sửa.');
        }

        DB::transaction(function () use ($order, $orderPartId, $userId, $reason) {
            $orderPart = RepairOrderPart::where('repair_order_id', $order->id)
                ->where('id', $orderPartId)
                ->firstOrFail();

            $part = Part::where('id', $orderPart->part_id)->lockForUpdate()->firstOrFail();

            // Cộng lại tồn kho
            $part->stock_quantity += $orderPart->quantity;
            $part->save();

            // Ghi log điều chỉnh hoàn kho (adjustment dương, giữ nguyên log export cũ)
            $logNote = "Hoàn kho do xóa phụ tùng khỏi phiếu {$order->code}";
            if (! empty($reason)) {
                $logNote .= " ({$reason})";
            }

            InventoryTransaction::create([
                'part_id' => $part->id,
                'type' => 'adjustment',
                'quantity' => $orderPart->quantity,
                'reference_type' => RepairOrder::class,
                'reference_id' => $order->id,
                'note' => $logNote,
                'created_by' => $userId,
                'created_at' => now(),
            ]);

            $orderPart->delete();
        });
    }

    /**
     * Hoàn toàn bộ phụ tùng vào kho khi hủy phiếu
     */
    public function returnAllPartsForCancelledOrder(RepairOrder $order, int $userId, string $cancelReason): void
    {
        DB::transaction(function () use ($order, $userId, $cancelReason) {
            $orderParts = RepairOrderPart::where('repair_order_id', $order->id)->get();

            foreach ($orderParts as $orderPart) {
                $part = Part::where('id', $orderPart->part_id)->lockForUpdate()->firstOrFail();

                // Cộng lại tồn kho
                $part->stock_quantity += $orderPart->quantity;
                $part->save();

                // Ghi nhận giao dịch hoàn kho
                InventoryTransaction::create([
                    'part_id' => $part->id,
                    'type' => 'adjustment',
                    'quantity' => $orderPart->quantity,
                    'reference_type' => RepairOrder::class,
                    'reference_id' => $order->id,
                    'note' => "Hoàn kho do hủy phiếu {$order->code}: {$cancelReason}",
                    'created_by' => $userId,
                    'created_at' => now(),
                ]);
            }
        });
    }

    /**
     * Lấy danh sách lịch sử giao dịch kho kèm bộ lọc
     */
    public function getTransactions(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = InventoryTransaction::with(['part', 'creator'])
            ->latest('id');

        if (! empty($filters['part_id'])) {
            $query->where('part_id', $filters['part_id']);
        }

        if (! empty($filters['category'])) {
            $cat = trim($filters['category']);
            $query->whereHas('part', function ($pq) use ($cat) {
                $pq->where('category', $cat)
                    ->orWhere('category', 'LIKE', "{$cat} >%");
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        if (! empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('note', 'LIKE', "%{$s}%")
                    ->orWhereHas('part', function ($pq) use ($s) {
                        $pq->where('code', 'LIKE', "%{$s}%")
                            ->orWhere('name', 'LIKE', "%{$s}%");
                    });
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }
}
