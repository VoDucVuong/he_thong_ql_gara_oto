<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RepairOrder;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    /**
     * Tự động tạo hóa đơn khi phiếu sửa chữa chuyển sang completed
     */
    public function createForRepairOrder(RepairOrder $order): Invoice
    {
        // Kiểm tra xem đã có hóa đơn cho phiếu này chưa
        $existing = Invoice::where('repair_order_id', $order->id)->first();
        if ($existing) {
            return $existing;
        }

        // Tính lại subtotal từ DB
        $servicesTotal = (float) $order->orderServices()->sum('subtotal');
        $partsTotal = (float) $order->orderParts()->sum('subtotal');
        $subtotal = $servicesTotal + $partsTotal;

        $discount = 0.0;
        $taxRate = (float) config('garage.default_tax_rate', 10.0);
        $tax = round(($subtotal - $discount) * ($taxRate / 100), 2);
        $total = $subtotal - $discount + $tax;

        $invoiceNumber = $this->codeGenerator->generateInvoiceCode();

        return Invoice::create([
            'repair_order_id' => $order->id,
            'invoice_number'  => $invoiceNumber,
            'subtotal'        => $subtotal,
            'discount'        => $discount,
            'tax_rate'        => $taxRate,
            'tax'             => $tax,
            'total'           => $total,
            'status'          => 'unpaid',
            'issued_at'       => now(),
        ]);
    }

    /**
     * Admin cập nhật chiết khấu và thuế suất khi hóa đơn còn unpaid
     */
    public function updateDiscountAndTax(Invoice $invoice, float $discount, float $taxRate, User $user): Invoice
    {
        if (!$user->isAdmin()) {
            throw new DomainException('Chỉ Quản trị viên mới có quyền điều chỉnh chiết khấu và thuế suất hóa đơn.');
        }

        if ($invoice->status !== 'unpaid') {
            throw new DomainException('Chỉ có thể điều chỉnh hóa đơn khi đang ở trạng thái Chưa thanh toán.');
        }

        if ($discount < 0) {
            throw new DomainException('Chiết khấu giảm giá không được âm.');
        }

        if ($discount > (float) $invoice->subtotal) {
            throw new DomainException('Chiết khấu không được vượt quá tổng tiền dịch vụ và phụ tùng (' . number_format($invoice->subtotal, 0, ',', '.') . ' đ).');
        }

        if ($taxRate < 0 || $taxRate > 100) {
            throw new DomainException('Thuế suất phải từ 0% đến 100%.');
        }

        return DB::transaction(function () use ($invoice, $discount, $taxRate) {
            $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($lockedInvoice->status !== 'unpaid') {
                throw new DomainException('Hóa đơn đã được thanh toán, không thể thay đổi.');
            }

            $subtotal = (float) $lockedInvoice->subtotal;
            $taxable = max(0, $subtotal - $discount);
            $tax = round($taxable * ($taxRate / 100), 2);
            $total = $subtotal - $discount + $tax;

            $lockedInvoice->update([
                'discount' => $discount,
                'tax_rate' => $taxRate,
                'tax'      => $tax,
                'total'    => $total,
            ]);

            return $lockedInvoice->fresh(['repairOrder', 'payments']);
        });
    }

    /**
     * Thanh toán MỘT LẦN, đủ tiền (Staff hoặc Admin)
     */
    public function processPayment(Invoice $invoice, array $data, User $receiver): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $receiver) {
            // Khóa dòng invoice bằng lockForUpdate để chống race condition thanh toán 2 lần
            $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($lockedInvoice->status !== 'unpaid') {
                throw new DomainException('Hóa đơn này đã được thanh toán hoặc không ở trạng thái chờ thanh toán.');
            }

            // Số tiền thanh toán luôn lấy đúng total từ hóa đơn (không nhận từ client)
            $amount = (float) $lockedInvoice->total;

            $payment = Payment::create([
                'invoice_id'       => $lockedInvoice->id,
                'amount'           => $amount,
                'payment_method'   => $data['payment_method'],
                'transaction_code' => !empty($data['transaction_code']) ? trim($data['transaction_code']) : null,
                'payer_name'       => !empty($data['payer_name']) ? trim($data['payer_name']) : null,
                'received_by'      => $receiver->id,
                'paid_at'          => now(),
                'status'           => 'success',
            ]);

            // Cập nhật trạng thái hóa đơn sang paid
            $lockedInvoice->update([
                'status' => 'paid',
            ]);

            return $payment;
        });
    }

    /**
     * Lấy danh sách hóa đơn theo bộ lọc
     */
    public function getInvoices(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Invoice::with([
            'repairOrder.vehicle.customer',
            'repairOrder.customer',
            'payments.receiver',
        ])->latest('id');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('issued_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('issued_at', '<=', $filters['to_date']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('repairOrder', function ($rq) use ($search) {
                        $rq->where('code', 'LIKE', "%{$search}%")
                            ->orWhereHas('vehicle', function ($vq) use ($search) {
                                $vq->where('license_plate', 'LIKE', "%{$search}%");
                            })
                            ->orWhereHas('customer', function ($cq) use ($search) {
                                $cq->where('name', 'LIKE', "%{$search}%")
                                    ->orWhere('phone', 'LIKE', "%{$search}%");
                            });
                    });
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }
}
