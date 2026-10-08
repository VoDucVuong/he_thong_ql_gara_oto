<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\RepairOrder;
use Carbon\Carbon;

class CodeGeneratorService
{
    /**
     * Sinh mã khách hàng: CUS-000001
     */
    public function generateCustomerCode(): string
    {
        $lastCustomer = Customer::withTrashed()
            ->where('code', 'LIKE', 'CUS-%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastCustomer && preg_match('/^CUS-(\d+)$/', $lastCustomer->code, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return sprintf('CUS-%06d', $nextNumber);
    }

    /**
     * Sinh mã phiếu sửa chữa: RO-YYYYMM-000001
     */
    public function generateRepairOrderCode(): string
    {
        $prefix = 'RO-' . Carbon::now()->format('Ym') . '-';
        $lastOrder = RepairOrder::where('code', 'LIKE', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastOrder && preg_match('/^RO-\d{6}-(\d+)$/', $lastOrder->code, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return sprintf('%s%06d', $prefix, $nextNumber);
    }

    /**
     * Sinh mã hóa đơn: INV-YYYYMM-000001
     */
    public function generateInvoiceCode(): string
    {
        $prefix = 'INV-' . Carbon::now()->format('Ym') . '-';
        $lastInvoice = Invoice::where('invoice_number', 'LIKE', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastInvoice && preg_match('/^INV-\d{6}-(\d+)$/', $lastInvoice->invoice_number, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return sprintf('%s%06d', $prefix, $nextNumber);
    }
}
