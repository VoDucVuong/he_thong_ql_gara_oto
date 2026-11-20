<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Xem hóa đơn của khách hàng
     */
    public function show(Invoice $invoice): View
    {
        $customer = auth()->user()->customer;
        if (!$customer || $invoice->repairOrder?->customer_id !== $customer->id) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }

        $invoice->load([
            'repairOrder.vehicle.customer',
            'repairOrder.customer',
            'repairOrder.technician',
            'repairOrder.orderServices.service',
            'repairOrder.orderParts.part',
            'payments.receiver',
        ]);

        return view('customer.invoices.show', compact('invoice'));
    }

    /**
     * In hóa đơn của khách hàng
     */
    public function print(Invoice $invoice): View
    {
        $customer = auth()->user()->customer;
        if (!$customer || $invoice->repairOrder?->customer_id !== $customer->id) {
            abort(403, 'Bạn không có quyền xem hoặc in hóa đơn này.');
        }

        $invoice->load([
            'repairOrder.vehicle.customer',
            'repairOrder.customer',
            'repairOrder.technician',
            'repairOrder.orderServices.service',
            'repairOrder.orderParts.part',
            'payments.receiver',
        ]);

        return view('invoices.print', compact('invoice'));
    }
}
