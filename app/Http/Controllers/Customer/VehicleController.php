<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreVehicleRequest;
use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function __construct(
        protected VehicleService $vehicleService
    ) {}

    public function index(): View
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(404, 'Không tìm thấy hồ sơ khách hàng.');
        }

        $vehicles = $customer->vehicles()->orderByDesc('id')->get();

        return view('customer.vehicles.index', compact('vehicles', 'customer'));
    }

    public function show(Vehicle $vehicle): View
    {
        $this->authorize('view', $vehicle);

        $vehicle->load(['repairOrders' => fn($q) => $q->orderByDesc('id')->limit(10)]);

        return view('customer.vehicles.show', compact('vehicle'));
    }

    public function create(): View
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(404, 'Không tìm thấy hồ sơ khách hàng.');
        }

        return view('customer.vehicles.create');
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(404, 'Không tìm thấy hồ sơ khách hàng.');
        }

        // Kiểm tra biển số đã tồn tại thuộc người khác
        if ($request->filled('license_plate')) {
            $normalized = Vehicle::normalizePlate($request->license_plate);
            $existing   = Vehicle::findByPlate($normalized);

            if ($existing && $existing->customer_id !== $customer->id) {
                return back()
                    ->withInput()
                    ->with('error', 'Biển số này đã được đăng ký bởi khách hàng khác. Vui lòng liên hệ gara để được hỗ trợ.');
            }
        }

        $data                = $request->validated();
        $data['customer_id'] = $customer->id;

        $vehicle = $this->vehicleService->create($data);

        return redirect()->route('customer.vehicles.show', $vehicle)
            ->with('success', "Đã thêm xe thành công!");
    }
}
