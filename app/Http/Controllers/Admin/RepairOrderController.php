<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddOrderPartRequest;
use App\Http\Requests\AddOrderServiceRequest;
use App\Http\Requests\AddSuggestedServicesRequest;
use App\Http\Requests\ChangeRepairOrderStatusRequest;
use App\Http\Requests\Staff\StoreIntakeRequest;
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
     * Danh sách toàn bộ phiếu sửa chữa (Quản trị viên)
     */
    public function index(Request $request): View
    {
        $query = RepairOrder::with(['vehicle.customer', 'customer', 'technician'])
            ->latest('received_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('technician_id')) {
            $query->where('technician_id', $request->technician_id);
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

        $repairOrders = $query->paginate(15)->withQueryString();
        $technicians = User::whereIn('role', ['staff', 'admin'])->where('status', 'active')->get();

        return view('admin.repair_orders.index', compact('repairOrders', 'technicians'));
    }

    /**
     * Màn hình tạo phiếu tiếp nhận mới (Quản trị viên)
     */
    public function create(Request $request): View
    {
        $selectedVehicle = null;
        if ($request->filled('plate')) {
            $plate = Vehicle::normalizePlate($request->plate);
            $selectedVehicle = Vehicle::with('customer')->where('license_plate', $plate)->first();
        } elseif ($request->filled('vehicle_id')) {
            $selectedVehicle = Vehicle::with('customer')->find($request->vehicle_id);
        }

        $technicians = User::whereIn('role', ['staff', 'admin'])->where('status', 'active')->get();

        return view('admin.repair_orders.create', compact('selectedVehicle', 'technicians'));
    }

    /**
     * Lưu tiếp nhận xe
     */
    public function store(StoreIntakeRequest $request): RedirectResponse
    {
        try {
            $order = $this->repairOrderService->createIntake($request->validated(), auth()->user());

            return redirect()->route('admin.repair-orders.show', $order)
                ->with('success', "Đã tạo phiếu tiếp nhận thành công (Mã: {$order->code}).");
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Chi tiết phiếu sửa chữa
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

        return view('admin.repair_orders.show', compact(
            'repairOrder',
            'technicians',
            'availableServices',
            'availableParts',
            'recentAiConsultations'
        ));
    }

    /**
     * Cập nhật chẩn đoán và ghi chú
     */
    public function update(UpdateRepairOrderDetailsRequest $request, RepairOrder $repairOrder): RedirectResponse
    {
        try {
            $this->repairOrderService->updateDetails($repairOrder, $request->validated(), auth()->user());

            return redirect()->route('admin.repair-orders.show', $repairOrder)
                ->with('success', 'Đã cập nhật thông tin phiếu sửa chữa thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Chuyển trạng thái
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

            return redirect()->route('admin.repair-orders.show', $repairOrder)
                ->with('success', "Đã chuyển trạng thái phiếu sang '{$repairOrder->fresh()->statusLabel()}' thành công.");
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

            return redirect()->route('admin.repair-orders.show', $repairOrder)
                ->with('success', 'Đã hủy phiếu sửa chữa thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Gán kỹ thuật viên
     */
    public function assign(Request $request, RepairOrder $repairOrder): RedirectResponse
    {
        $request->validate([
            'technician_id' => ['required', 'exists:users,id'],
        ]);

        try {
            $this->repairOrderService->assignTechnician($repairOrder, (int) $request->technician_id, auth()->user());

            return redirect()->route('admin.repair-orders.show', $repairOrder)
                ->with('success', 'Đã phân công kỹ thuật viên phụ trách thành công.');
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
