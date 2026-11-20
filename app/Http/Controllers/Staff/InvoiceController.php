<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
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
     * Danh sách hóa đơn (Staff)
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
        $unpaidCount = Invoice::where('status', 'unpaid')->count();

        return view('staff.invoices.index', compact('invoices', 'filters', 'unpaidCount'));
    }

    /**
     * Chi tiết hóa đơn (Staff)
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

        return view('staff.invoices.show', compact('invoice'));
    }

    /**
     * Staff thu tiền / ghi nhận thanh toán một lần đủ tiền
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
