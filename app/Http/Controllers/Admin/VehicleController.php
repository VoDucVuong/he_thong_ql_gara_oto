<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVehicleRequest;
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

        $search    = $request->input('search');
        $vehicles  = $this->vehicleService->getList(15, $search);

        return view('admin.vehicles.index', compact('vehicles', 'search'));
    }

    public function show(Vehicle $vehicle): View
    {
        $this->authorize('view', $vehicle);

        $vehicle->load(['customer', 'ownerHistories.oldCustomer', 'ownerHistories.newCustomer', 'ownerHistories.changer']);

        return view('admin.vehicles.show', compact('vehicle'));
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

        return redirect()->route('admin.vehicles.show', $vehicle)
            ->with('success', 'Đã cập nhật thông tin xe!');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('delete', $vehicle);

        $this->vehicleService->hide($vehicle);

        return redirect()->route('admin.vehicles.index')
            ->with('success', "Đã ẩn xe biển số {$vehicle->license_plate}!");
    }

    public function restore(int $id): RedirectResponse
    {
        $vehicle = Vehicle::withTrashed()->findOrFail($id);
        $this->authorize('delete', $vehicle);

        $this->vehicleService->restore($vehicle);

        return redirect()->route('admin.vehicles.index')
            ->with('success', "Đã khôi phục xe biển số {$vehicle->license_plate}!");
    }
}
