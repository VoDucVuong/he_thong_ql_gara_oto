@extends('layouts.admin')
@section('title', 'Đổi chủ xe: ' . $vehicle->license_plate)

@section('content')
{{-- Breadcrumb: Xe > Đổi chủ --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.vehicles.index') }}">Xe</a></li>
        <li class="breadcrumb-item active" aria-current="page">Đổi chủ</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-arrow-left-right text-warning me-2"></i>Đổi chủ xe</h4>
    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-4">
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Xe cần đổi chủ</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3">
                        <i class="bi bi-car-front-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5">{{ $vehicle->license_plate }}</div>
                        <div class="text-muted small">{{ $vehicle->brand }} {{ $vehicle->model }} · {{ $vehicle->year }} · {{ $vehicle->color }}</div>
                        <div class="text-muted small">Chủ hiện tại: <strong>{{ $vehicle->customer?->name ?? '—' }}</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-0">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Lưu ý:</strong> Chỉ đổi chủ khi xe thực sự đổi chủ sở hữu. Nếu chỉ có người khác đưa xe hộ, <strong>không đổi chủ xe</strong>.
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.vehicles.transfer-owner', $vehicle) }}"
                    onsubmit="return confirm('Xác nhận đổi chủ xe này?')">
                    @csrf

                    <div class="mb-4">
                        <label for="new_customer_id" class="form-label fw-semibold">Chủ xe mới <span class="text-danger">*</span></label>
                        <select name="new_customer_id" id="new_customer_id"
                            class="form-select @error('new_customer_id') is-invalid @enderror" required>
                            <option value="">— Chọn chủ xe mới —</option>
                            @foreach($customers as $c)
                                @if($c->id !== $vehicle->customer_id)
                                    <option value="{{ $c->id }}" {{ old('new_customer_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} · {{ $c->phone }} ({{ $c->code }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('new_customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-warning text-dark w-100 py-2 fw-semibold">
                        <i class="bi bi-arrow-left-right me-1"></i>Xác nhận đổi chủ xe
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
