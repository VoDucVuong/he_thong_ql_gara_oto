<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInvoiceRequest;
use App\Http\Requests\ProcessPaymentRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService
    ) {}

    /**
     * Danh sách hóa đơn
     */
    public function index(Request $request): View
    {
        $filters = [
            'status'    => $request->input('status'),
            'search'    => $request->input('search'),
            'from_date' => $request->input('from_date'),
            'to_date'   => $request->input('to_date'),
        ];

        $invoices = $this->invoiceService->getInvoices(15, $filters);
        $totalPaid = Invoice::where('status', 'paid')->sum('total');
        $totalUnpaid = Invoice::where('status', 'unpaid')->sum('total');
        $unpaidCount = Invoice::where('status', 'unpaid')->count();

        return view('admin.invoices.index', compact('invoices', 'filters', 'totalPaid', 'totalUnpaid', 'unpaidCount'));
    }

    /**
     * Chi tiết hóa đơn
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load([
            'repairOrder.vehicle.customer',
            'repairOrder.customer',
            'repairOrder.technician',
            'repairOrder.orderServices.service',
            'repairOrder.orderParts.part',
            'payments.receiver',
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Admin cập nhật chiết khấu & thuế suất (chỉ khi chưa thanh toán)
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        try {
            $this->invoiceService->updateDiscountAndTax(
                $invoice,
                (float) $request->discount,
                (float) $request->tax_rate,
                auth()->user()
            );

            return back()->with('success', 'Đã cập nhật chiết khấu và thuế suất hóa đơn thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Thu tiền / Thanh toán một lần đủ tiền
     */
    public function pay(ProcessPaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        try {
            $payment = $this->invoiceService->processPayment($invoice, $request->validated(), auth()->user());

            return back()->with('success', "Thanh toán thành công số tiền " . number_format($payment->amount, 0, ',', '.') . " đ.");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Màn hình xem và in hóa đơn
     */
    public function print(Invoice $invoice): View
    {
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
