<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Danh sách hóa đơn của khách hàng
     */
    public function index(Request $request): View
    {
        $customer = auth()->user()->customer;

        if (! $customer) {
            $invoices = Invoice::whereRaw('1 = 0')->paginate(10);

            return view('customer.invoices.index', compact('invoices'));
        }

        $query = Invoice::whereHas('repairOrder', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->with([
            'repairOrder.vehicle',
            'payments',
        ])->latest('issued_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->paginate(10)->withQueryString();

        return view('customer.invoices.index', compact('invoices'));
    }

    /**
     * Xem hóa đơn của khách hàng
     */
    public function show(Invoice $invoice): View
    {
        $customer = auth()->user()->customer;
        if (! $customer || $invoice->repairOrder?->customer_id !== $customer->id) {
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
        if (! $customer || $invoice->repairOrder?->customer_id !== $customer->id) {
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
