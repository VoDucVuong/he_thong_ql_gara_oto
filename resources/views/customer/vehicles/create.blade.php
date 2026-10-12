@extends('layouts.customer')
@section('title', 'Thêm xe mới')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill text-warning me-2"></i>Thêm xe mới</h4>
        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="alert alert-info border-0 rounded-3 mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        Nếu biển số đã được đăng ký bởi khách hàng khác, vui lòng <strong>liên hệ gara</strong> để được hỗ trợ.
                    </div>

                    <form method="POST" action="{{ route('customer.vehicles.store') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="license_plate" class="form-label fw-semibold">Biển số xe</label>
                                <input type="text" name="license_plate" id="license_plate"
                                    class="form-control @error('license_plate') is-invalid @enderror"
                                    value="{{ old('license_plate') }}" placeholder="59A-123.45">
                                <div class="form-text">Để trống nếu xe chưa có biển.</div>
                                @error('license_plate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="brand" class="form-label fw-semibold">Hãng xe <span class="text-danger">*</span></label>
                                <input type="text" name="brand" id="brand"
                                    class="form-control @error('brand') is-invalid @enderror"
                                    value="{{ old('brand') }}" required placeholder="Toyota, Honda...">
                                @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="model" class="form-label fw-semibold">Dòng xe <span class="text-danger">*</span></label>
                                <input type="text" name="model" id="model"
                                    class="form-control @error('model') is-invalid @enderror"
                                    value="{{ old('model') }}" required placeholder="Vios, City...">
                                @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label for="year" class="form-label fw-semibold">Năm SX <span class="text-danger">*</span></label>
                                <input type="number" name="year" id="year"
                                    class="form-control @error('year') is-invalid @enderror"
                                    value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" required>
                                @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label for="color" class="form-label fw-semibold">Màu sắc <span class="text-danger">*</span></label>
                                <input type="text" name="color" id="color"
                                    class="form-control @error('color') is-invalid @enderror"
                                    value="{{ old('color') }}" required placeholder="Trắng...">
                                @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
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
                                    placeholder="Các đặc điểm nhận dạng xe...">{{ old('notes') }}</textarea>
                                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning text-dark fw-semibold w-100 py-2 mt-4">
                            <i class="bi bi-plus-circle me-1"></i>Thêm xe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
