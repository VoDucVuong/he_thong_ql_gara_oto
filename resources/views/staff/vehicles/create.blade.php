@extends('layouts.admin')
@section('title', 'Thêm xe mới')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill text-warning me-2"></i>Thêm xe mới</h4>
    <a href="{{ route('staff.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('staff.vehicles.store') }}">
                    @csrf

                    <div class="row g-3">
                        {{-- Chọn khách hàng --}}
                        <div class="col-12">
                            <label for="customer_id" class="form-label fw-semibold">Chủ xe <span class="text-danger">*</span></label>
                            <select name="customer_id" id="customer_id"
                                class="form-select @error('customer_id') is-invalid @enderror" required>
                                <option value="">— Chọn khách hàng —</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ (old('customer_id', $preselected) == $c->id) ? 'selected' : '' }}>
                                        {{ $c->name }} · {{ $c->phone }} ({{ $c->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Biển số --}}
                        <div class="col-md-6">
                            <label for="license_plate" class="form-label fw-semibold">Biển số xe</label>
                            <input type="text" name="license_plate" id="license_plate"
                                class="form-control @error('license_plate') is-invalid @enderror"
                                value="{{ old('license_plate') }}" placeholder="Ví dụ: 59A-123.45">
                            <div class="form-text">Để trống nếu xe chưa có biển (tự tạo mã tạm).</div>
                            @error('license_plate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- VIN --}}
                        <div class="col-md-6">
                            <label for="vin" class="form-label fw-semibold">Số VIN <span class="text-muted small">(tùy chọn)</span></label>
                            <input type="text" name="vin" id="vin"
                                class="form-control font-monospace @error('vin') is-invalid @enderror"
                                value="{{ old('vin') }}" maxlength="17" placeholder="17 ký tự">
                            @error('vin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="brand" class="form-label fw-semibold">Hãng xe <span class="text-danger">*</span></label>
                            <input type="text" name="brand" id="brand"
                                class="form-control @error('brand') is-invalid @enderror"
                                value="{{ old('brand') }}" required placeholder="Toyota, Honda, Ford...">
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="model" class="form-label fw-semibold">Dòng xe <span class="text-danger">*</span></label>
                            <input type="text" name="model" id="model"
                                class="form-control @error('model') is-invalid @enderror"
                                value="{{ old('model') }}" required placeholder="Vios, City, EcoSport...">
                            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="year" class="form-label fw-semibold">Năm SX <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="year"
                                class="form-control @error('year') is-invalid @enderror"
                                value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" required>
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="color" class="form-label fw-semibold">Màu sắc <span class="text-danger">*</span></label>
                            <input type="text" name="color" id="color"
                                class="form-control @error('color') is-invalid @enderror"
                                value="{{ old('color') }}" required placeholder="Trắng, Đen, Bạc...">
                            @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="mileage" class="form-label fw-semibold">Số km hiện tại</label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="mileage"
                                    class="form-control @error('mileage') is-invalid @enderror"
                                    value="{{ old('mileage', 0) }}" min="0">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold">Ghi chú</label>
                            <textarea name="notes" id="notes" rows="2"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Tình trạng xe, lưu ý đặc biệt...">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-circle me-1"></i>Thêm xe
                        </button>
                        <a href="{{ route('staff.vehicles.index') }}" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
