<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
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
        $vehicles = $this->vehicleService->getActiveList(15, $search);

        return view('staff.vehicles.index', compact('vehicles', 'search'));
    }

    public function show(Vehicle $vehicle): View
    {
        $this->authorize('view', $vehicle);

        $vehicle->load(['customer', 'ownerHistories.oldCustomer', 'ownerHistories.newCustomer', 'ownerHistories.changer']);

        return view('staff.vehicles.show', compact('vehicle'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Vehicle::class);

        $customers    = Customer::orderBy('name')->get(['id', 'name', 'code', 'phone']);
        $preselected  = $request->input('customer_id');

        return view('staff.vehicles.create', compact('customers', 'preselected'));
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $this->authorize('create', Vehicle::class);

        $vehicle = $this->vehicleService->create($request->validated());

        return redirect()->route('staff.vehicles.show', $vehicle)
            ->with('success', "Đã thêm xe biển số {$vehicle->license_plate} thành công!");
    }

    public function transferOwnerForm(Vehicle $vehicle): View
    {
        $this->authorize('transferOwner', $vehicle);

        $customers = Customer::orderBy('name')->get(['id', 'name', 'code', 'phone']);

        return view('staff.vehicles.transfer-owner', compact('vehicle', 'customers'));
    }

    public function transferOwner(TransferVehicleOwnerRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('transferOwner', $vehicle);

        $newCustomer = Customer::findOrFail($request->new_customer_id);

        if ($newCustomer->id === $vehicle->customer_id) {
            return back()->with('error', 'Chủ xe mới phải khác chủ hiện tại.');
        }

        $this->vehicleService->transferOwner($vehicle, $newCustomer, auth()->id());

        return redirect()->route('staff.vehicles.show', $vehicle)
            ->with('success', "Đã chuyển xe sang chủ mới: {$newCustomer->name}!");
    }
}
