<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddOrderPartRequest;
use App\Http\Requests\AddOrderServiceRequest;
use App\Http\Requests\AddSuggestedServicesRequest;
use App\Http\Requests\ChangeRepairOrderStatusRequest;
use App\Http\Requests\Staff\StoreIntakeRequest;
use App\Http\Requests\Staff\UpdateIntakeRequest;
use App\Http\Requests\UpdateRepairOrderDetailsRequest;
use App\Models\AiConsultation;
use App\Models\Part;
use App\Models\RepairOrder;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\RepairOrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RepairOrderController extends Controller
{
    public function __construct(
        protected RepairOrderService $repairOrderService
    ) {}

    /**
     * Hàng chờ tiếp nhận (status = received)
     */
    public function queue(Request $request): View
    {
        $queueOrders = RepairOrder::with(['vehicle.customer', 'customer', 'technician'])
            ->where('status', 'received')
            ->orderBy('received_at', 'asc')
            ->paginate(15);

        return view('staff.repair_orders.queue', compact('queueOrders'));
    }

    /**
     * Phiếu của tôi (phiếu được gán cho nhân viên hiện tại)
     */
    public function myOrders(Request $request): View
    {
        $userId = auth()->id();
        $query = RepairOrder::with(['vehicle.customer', 'customer'])
            ->where('technician_id', $userId)
            ->latest('received_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Mặc định hiển thị các phiếu chưa kết thúc
            $query->whereNotIn('status', ['delivered', 'cancelled']);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('staff.repair_orders.my_orders', compact('orders'));
    }

    /**
     * Danh sách tất cả phiếu (để nhân viên tra cứu)
     */
    public function index(Request $request): View
    {
        $query = RepairOrder::with(['vehicle.customer', 'customer', 'technician'])
            ->latest('received_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $norm = Vehicle::normalizePlate($s);
            $query->where(function ($q) use ($s, $norm) {
                $q->where('code', 'LIKE', "%{$s}%")
                    ->orWhereHas('vehicle', function ($vq) use ($norm, $s) {
                        $vq->where('license_plate', 'LIKE', "%{$norm}%")
                            ->orWhere('brand', 'LIKE', "%{$s}%")
                            ->orWhere('model', 'LIKE', "%{$s}%");
                    })
                    ->orWhereHas('customer', function ($cq) use ($s) {
                        $cq->where('name', 'LIKE', "%{$s}%")
                            ->orWhere('phone', 'LIKE', "%{$s}%");
                    });
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('staff.repair_orders.index', compact('orders'));
    }

    /**
     * Màn hình tiếp nhận xe tại quầy
     */
    public function createIntake(Request $request): View
    {
        $selectedVehicle = null;
        if ($request->filled('plate')) {
            $plate = Vehicle::normalizePlate($request->plate);
            $selectedVehicle = Vehicle::with('customer')->where('license_plate', $plate)->first();
        } elseif ($request->filled('vehicle_id')) {
            $selectedVehicle = Vehicle::with('customer')->find($request->vehicle_id);
        }

        $technicians = User::whereIn('role', ['staff', 'admin'])->where('status', 'active')->get();

        return view('staff.repair_orders.create_intake', compact('selectedVehicle', 'technicians'));
    }

    /**
     * Lưu tiếp nhận xe
     */
    public function storeIntake(StoreIntakeRequest $request): RedirectResponse
    {
        try {
            $order = $this->repairOrderService->createIntake($request->validated(), auth()->user());

            return redirect()->route('staff.repair-orders.show', $order)
                ->with('success', "Tiếp nhận xe thành công! Mã phiếu: {$order->code}.");
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Màn hình bổ sung thông tin tiếp nhận (cho phiếu từ hàng chờ)
     */
    public function editIntake(RepairOrder $repairOrder): View
    {
        $repairOrder->load(['vehicle.customer', 'customer', 'technician']);
        $technicians = User::whereIn('role', ['staff', 'admin'])->where('status', 'active')->get();

        return view('staff.repair_orders.edit_intake', compact('repairOrder', 'technicians'));
    }

    /**
     * Lưu bổ sung thông tin tiếp nhận
     */
    public function updateIntake(UpdateIntakeRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->updateIntake($repairOrder, $request->validated(), auth()->user());

            return redirect()->route('staff.repair-orders.show', $repairOrder)
                ->with('success', 'Đã cập nhật thông tin tiếp nhận và kỹ thuật viên phụ trách.');
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Xem chi tiết phiếu
     */
    public function show(RepairOrder $repairOrder): View
    {
        $repairOrder->load([
            'vehicle.customer',
            'customer',
            'technician',
            'statusHistories.changer',
            'orderServices.service',
            'orderParts.part',
            'invoice.payments',
        ]);

        $technicians = User::whereIn('role', ['staff', 'admin'])->where('status', 'active')->get();
        $availableServices = Service::active()->orderBy('name')->get();
        $availableParts = Part::active()->orderBy('name')->get();

        $recentAiConsultations = AiConsultation::where('customer_id', $repairOrder->customer_id)
            ->when($repairOrder->vehicle_id, function ($q) use ($repairOrder) {
                $q->where(function ($sub) use ($repairOrder) {
                    $sub->where('vehicle_id', $repairOrder->vehicle_id)
                        ->orWhereNull('vehicle_id');
                });
            })
            ->latest('created_at')
            ->take(3)
            ->get();

        return view('staff.repair_orders.show', compact(
            'repairOrder',
            'technicians',
            'availableServices',
            'availableParts',
            'recentAiConsultations'
        ));
    }

    /**
     * Cập nhật chẩn đoán, ghi chú thỏa thuận
     */
    public function update(UpdateRepairOrderDetailsRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->updateDetails($repairOrder, $request->validated(), auth()->user());

            return redirect()->route('staff.repair-orders.show', $repairOrder)
                ->with('success', 'Đã cập nhật chẩn đoán và ghi chú thỏa thuận.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Chuyển trạng thái phiếu
     */
    public function changeStatus(ChangeRepairOrderStatusRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->changeStatus(
                $repairOrder,
                $request->status,
                auth()->user(),
                $request->note,
                $request->cancel_reason
            );

            return redirect()->route('staff.repair-orders.show', $repairOrder)
                ->with('success', "Đã chuyển trạng thái phiếu sang '{$repairOrder->fresh()->statusLabel()}'.");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Hủy phiếu
     */
    public function cancel(Request $request, RepairOrder $repairOrder): RedirectResponse
    {
        $request->validate([
            'cancel_reason' => ['required', 'string', 'max:2000'],
        ], [
            'cancel_reason.required' => 'Bắt buộc phải nhập lý do hủy phiếu.',
        ]);

        try {
            $this->repairOrderService->changeStatus(
                $repairOrder,
                'cancelled',
                auth()->user(),
                null,
                $request->cancel_reason
            );

            return redirect()->route('staff.repair-orders.show', $repairOrder)
                ->with('success', 'Đã hủy phiếu sửa chữa thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Nhận xử lý phiếu (tự nhận)
     */
    public function claim(RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->assignTechnician($repairOrder, auth()->id(), auth()->user());

            return redirect()->route('staff.repair-orders.show', $repairOrder)
                ->with('success', 'Bạn đã nhận phụ trách phiếu sửa chữa này.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Thêm dịch vụ vào phiếu
     */
    public function addService(AddOrderServiceRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->addService(
                $repairOrder,
                (int) $request->service_id,
                (int) $request->quantity,
                $request->notes,
                auth()->user()
            );

            return back()->with('success', 'Đã thêm dịch vụ vào phiếu sửa chữa.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Xác nhận thêm các dịch vụ gợi ý từ Trợ lý AI vào phiếu
     */
    public function addSuggestedServices(AddSuggestedServicesRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $serviceIds = $request->validated('service_ids');
            DB::transaction(function () use ($repairOrder, $serviceIds) {
                foreach ($serviceIds as $serviceId) {
                    $this->repairOrderService->addService(
                        $repairOrder,
                        (int) $serviceId,
                        1,
                        'Thêm từ gợi ý Trợ lý AI',
                        auth()->user()
                    );
                }
            });

            return back()->with('success', 'Đã thêm các dịch vụ gợi ý từ AI vào phiếu sửa chữa.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Xóa dịch vụ khỏi phiếu
     */
    public function removeService(RepairOrder $repairOrder, int $orderServiceId): RedirectResponse
    {
        try {
            $this->repairOrderService->removeService($repairOrder, $orderServiceId, auth()->user());

            return back()->with('success', 'Đã xóa dịch vụ khỏi phiếu sửa chữa.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Thêm phụ tùng vào phiếu (xuất kho)
     */
    public function addPart(AddOrderPartRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->addPart(
                $repairOrder,
                (int) $request->part_id,
                (int) $request->quantity,
                auth()->user()
            );

            return back()->with('success', 'Đã xuất phụ tùng vào phiếu sửa chữa thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Xóa phụ tùng khỏi phiếu (hoàn kho)
     */
    public function removePart(Request $request, RepairOrder $repairOrder, int $orderPartId): RedirectResponse
    {
        try {
            $reason = $request->input('reason', 'Xóa khỏi phiếu sửa chữa');
            $this->repairOrderService->removePart($repairOrder, $orderPartId, auth()->user(), $reason);

            return back()->with('success', 'Đã xóa phụ tùng và hoàn lại tồn kho thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
