<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreRepairRequest;
use App\Models\RepairOrder;
use App\Services\RepairOrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairOrderController extends Controller
{
    public function __construct(
        protected RepairOrderService $repairOrderService
    ) {}

    /**
     * Danh sách phiếu của khách hàng
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (! $customer) {
            $repairOrders = collect();

            return view('customer.repair_orders.index', compact('repairOrders'));
        }

        $query = RepairOrder::with(['vehicle'])
            ->where('customer_id', $customer->id)
            ->latest('received_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $repairOrders = $query->paginate(10)->withQueryString();
        $vehicles = $customer->vehicles;

        return view('customer.repair_orders.index', compact('repairOrders', 'vehicles'));
    }

    /**
     * Màn hình gửi yêu cầu sửa chữa
     */
    public function create(Request $request): View|RedirectResponse
    {
        $customer = auth()->user()->customer;
        if (! $customer || $customer->vehicles->isEmpty()) {
            return redirect()->route('customer.vehicles.create')
                ->with('error', 'Bạn cần đăng ký thông tin xe trước khi gửi yêu cầu sửa chữa.');
        }

        $vehicles = $customer->vehicles;
        $selectedVehicleId = $request->vehicle_id ?? $vehicles->first()->id;

        return view('customer.repair_orders.create', compact('vehicles', 'selectedVehicleId'));
    }

    /**
     * Lưu yêu cầu sửa chữa từ khách hàng
     */
    public function store(StoreRepairRequest $request): RedirectResponse
    {
        $customer = auth()->user()->customer;
        if (! $customer) {
            return back()->with('error', 'Không tìm thấy hồ sơ khách hàng.');
        }

        try {
            $order = $this->repairOrderService->createCustomerRequest($customer, $request->validated());

            return redirect()->route('customer.repair-orders.show', $order)
                ->with('success', "Gửi yêu cầu thành công! Gara đã tiếp nhận yêu cầu mã {$order->code}.");
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Xem chi tiết phiếu của khách hàng
     */
    public function show(RepairOrder $repairOrder): View|RedirectResponse
    {
        $customer = auth()->user()->customer;
        if (! $customer || $repairOrder->customer_id !== $customer->id) {
            abort(403, 'Bạn không có quyền xem phiếu sửa chữa này.');
        }

        $repairOrder->load([
            'vehicle',
            'statusHistories' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'orderServices.service',
            'orderParts.part',
            'invoice.payments',
        ]);

        return view('customer.repair_orders.show', compact('repairOrder'));
    }
}
