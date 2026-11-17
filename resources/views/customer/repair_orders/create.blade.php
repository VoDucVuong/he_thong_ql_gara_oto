@extends('layouts.customer')

@section('title', 'Gửi yêu cầu sửa chữa xe')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('customer.repair-orders.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách phiếu
        </a>
        <h4 class="fw-bold mt-2"><i class="bi bi-calendar-plus text-primary me-2"></i>Gửi yêu cầu sửa chữa / bảo dưỡng</h4>
        <p class="text-muted small mb-0">Mô tả hiện tượng xe gặp phải để gara chuẩn bị tiếp nhận tốt nhất</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('customer.repair-orders.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Chọn xe cần sửa chữa <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                                @foreach($vehicles as $v)
                                    <option value="{{ $v->id }}" {{ old('vehicle_id', $selectedVehicleId) == $v->id ? 'selected' : '' }}>
                                        {{ $v->license_plate }} — {{ $v->brand }} {{ $v->model }} (Màu {{ $v->color }})
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Nếu chưa có xe, bạn có thể <a href="{{ route('customer.vehicles.create') }}">thêm xe mới tại đây</a>.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Mô tả hiện tượng / Yêu cầu dịch vụ <span class="text-danger">*</span></label>
                            <textarea name="symptom_description" rows="5" class="form-control @error('symptom_description') is-invalid @enderror" 
                                      placeholder="Ví dụ: Xe đạp phanh có tiếng rít lạ, điều hòa không mát, cần bảo dưỡng định kỳ 20.000km..." required>{{ old('symptom_description') }}</textarea>
                            @error('symptom_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Càng mô tả chi tiết, kỹ thuật viên sẽ càng dễ chuẩn đoán và xử lý nhanh chóng.
                            </div>
                        </div>

                        <div class="alert alert-info small d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle-fill fs-5 me-2 text-primary"></i>
                            <div>
                                Khi bạn mang xe tới xưởng, nhân viên gara sẽ kiểm tra tình trạng ngoại quan, mức xăng và số ODO thực tế để hoàn tất phiếu tiếp nhận.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('customer.repair-orders.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                                <i class="bi bi-send me-1"></i>Gửi yêu cầu tới gara
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
