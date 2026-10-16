<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVehicleRequest;
use App\Http\Requests\Staff\StoreVehicleRequest;
use App\Http\Requests\Staff\TransferVehicleOwnerRequest;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function __construct(
        protected VehicleService $vehicleService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Vehicle::class);

        $search   = $request->input('search');
        $tab      = $request->input('tab', 'active');
        $vehicles = $this->vehicleService->getList(15, $search, $tab);
        $counts   = $this->vehicleService->getCounts($search);

        return view('admin.vehicles.index', compact('vehicles', 'search', 'tab', 'counts'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Vehicle::class);

        $customers   = Customer::orderBy('name')->get(['id', 'name', 'code', 'phone']);
        $preselected = $request->input('customer_id');

        return view('admin.vehicles.create', compact('customers', 'preselected'));
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $this->authorize('create', Vehicle::class);

        $vehicle = $this->vehicleService->create($request->validated());

        return redirect()->route('admin.vehicles.index')
            ->with('success', "Đã thêm xe biển số {$vehicle->license_plate} thành công!");
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        $this->authorize('view', $vehicle);

        $backCustomerId = $request->input('customer');
        $backCustomer   = $backCustomerId ? Customer::find($backCustomerId) : null;

        $vehicle->load(['customer', 'ownerHistories.oldCustomer', 'ownerHistories.newCustomer', 'ownerHistories.changer']);

        return view('admin.vehicles.show', compact('vehicle', 'backCustomer'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $this->authorize('update', $vehicle);

        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('update', $vehicle);

        $this->vehicleService->update($vehicle, $request->validated());

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Đã cập nhật thông tin xe!');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('delete', $vehicle);

        try {
            $this->vehicleService->hide($vehicle);
            return redirect()->route('admin.vehicles.index')
                ->with('success', "Đã xóa xe biển số {$vehicle->license_plate}!");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $vehicle = Vehicle::withTrashed()->findOrFail($id);
        $this->authorize('delete', $vehicle);

        try {
            $this->vehicleService->restore($vehicle);
            return redirect()->route('admin.vehicles.index', ['tab' => 'trashed'])
                ->with('success', "Đã khôi phục xe biển số {$vehicle->license_plate}!");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function transferOwnerForm(Vehicle $vehicle): View
    {
        $this->authorize('transferOwner', $vehicle);

        $customers = Customer::orderBy('name')->get(['id', 'name', 'code', 'phone']);

        return view('admin.vehicles.transfer-owner', compact('vehicle', 'customers'));
    }

    public function transferOwner(TransferVehicleOwnerRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('transferOwner', $vehicle);

        $newCustomer = Customer::findOrFail($request->new_customer_id);

        if ($newCustomer->id === $vehicle->customer_id) {
            return back()->with('error', 'Chủ xe mới phải khác chủ hiện tại.');
        }

        $this->vehicleService->transferOwner($vehicle, $newCustomer, auth()->id());

        return redirect()->route('admin.vehicles.index')
            ->with('success', "Đã chuyển xe sang chủ mới: {$newCustomer->name}!");
    }
}
