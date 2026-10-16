@extends('layouts.admin')
@section('title', 'Sửa xe: ' . $vehicle->license_plate)

@section('content')
{{-- Breadcrumb: Xe > Sửa --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.vehicles.index') }}">Xe</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sửa</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-warning me-2"></i>Sửa thông tin xe</h4>
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                @if(app(\App\Services\VehicleService::class)->hasRepairOrders($vehicle))
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Xe này đã có phiếu sửa chữa. <strong>Không thể thay đổi biển số.</strong>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="license_plate" class="form-label fw-semibold">Biển số xe</label>
                            <input type="text" name="license_plate" id="license_plate"
                                class="form-control @error('license_plate') is-invalid @enderror"
                                value="{{ old('license_plate', $vehicle->license_plate) }}"
                                {{ app(\App\Services\VehicleService::class)->hasRepairOrders($vehicle) ? 'readonly' : '' }}
                                placeholder="Để trống nếu xe chưa có biển">
                            <div class="form-text">Nhập tự nhiên: 59A-123.45 hay 59A12345 đều được.</div>
                            @error('license_plate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="vin" class="form-label fw-semibold">Số VIN</label>
                            <input type="text" name="vin" id="vin"
                                class="form-control font-monospace @error('vin') is-invalid @enderror"
                                value="{{ old('vin', $vehicle->vin) }}" maxlength="17">
                            @error('vin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="brand" class="form-label fw-semibold">Hãng xe <span class="text-danger">*</span></label>
                            <input type="text" name="brand" id="brand"
                                class="form-control @error('brand') is-invalid @enderror"
                                value="{{ old('brand', $vehicle->brand) }}" required>
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="model" class="form-label fw-semibold">Dòng xe <span class="text-danger">*</span></label>
                            <input type="text" name="model" id="model"
                                class="form-control @error('model') is-invalid @enderror"
                                value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="year" class="form-label fw-semibold">Năm SX <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="year"
                                class="form-control @error('year') is-invalid @enderror"
                                value="{{ old('year', $vehicle->year) }}" min="1900" max="{{ date('Y') + 1 }}" required>
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="color" class="form-label fw-semibold">Màu sắc <span class="text-danger">*</span></label>
                            <input type="text" name="color" id="color"
                                class="form-control @error('color') is-invalid @enderror"
                                value="{{ old('color', $vehicle->color) }}" required>
                            @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="mileage" class="form-label fw-semibold">Số km</label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="mileage"
                                    class="form-control @error('mileage') is-invalid @enderror"
                                    value="{{ old('mileage', $vehicle->mileage) }}" min="0">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold">Ghi chú</label>
                            <textarea name="notes" id="notes" rows="2"
                                class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $vehicle->notes) }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Lưu thay đổi
                        </button>
                        <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
