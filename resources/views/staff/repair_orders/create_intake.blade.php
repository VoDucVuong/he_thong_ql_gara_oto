@extends('layouts.admin')

@section('title', 'Tiếp nhận xe tại quầy')

@section('content')
<div class="mb-4">
    <a href="{{ route('staff.queue.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Quay lại hàng chờ tiếp nhận
    </a>
    <h4 class="fw-bold mt-2"><i class="bi bi-plus-circle text-primary me-2"></i>Tiếp nhận xe vào xưởng</h4>
</div>

{{-- Tra cứu xe theo biển số nếu chưa chọn xe --}}
@if(!$selectedVehicle)
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-search me-2 text-primary"></i>Bước 1: Tra cứu biển số xe vào xưởng</h6>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('staff.intake.create') }}" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Biển số xe <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="plate" class="form-control" placeholder="Ví dụ: 30F-888.88 hoặc 59A12345" 
                               value="{{ request('plate') }}" required autofocus>
                        <button class="btn btn-primary px-4" type="submit">
                            <i class="bi bi-search me-1"></i>Tìm xe
                        </button>
                    </div>
                    <small class="text-muted">Biển số sẽ được tự động chuẩn hóa.</small>
                </div>
            </form>

            @if(request()->filled('plate'))
                <div class="alert alert-warning d-flex align-items-center justify-content-between mt-3 mb-0" role="alert">
                    <div>
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        Không tìm thấy xe với biển số <strong>{{ request('plate') }}</strong> trong gara.
                    </div>
                    <div>
                        <a href="{{ route('staff.vehicles.create') }}?license_plate={{ request('plate') }}" class="btn btn-warning btn-sm fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Đăng ký khách hàng & xe mới
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif

{{-- Điền form tiếp nhận khi đã chọn được xe --}}
@if($selectedVehicle)
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-car-front-fill me-2"></i>Xe đang tiếp nhận</h6>
                    <a href="{{ route('staff.intake.create') }}" class="btn btn-light btn-sm py-0 px-2 small text-dark">
                        Đổi xe
                    </a>
                </div>
                <div class="card-body p-3">
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Biển số:</dt>
                        <dd class="col-7 fw-bold fs-6 text-primary">{{ $selectedVehicle->license_plate }}</dd>

                        <dt class="col-5 text-muted">Hãng / Mẫu:</dt>
                        <dd class="col-7 fw-semibold">{{ $selectedVehicle->brand }} {{ $selectedVehicle->model }} ({{ $selectedVehicle->year }})</dd>

                        <dt class="col-5 text-muted">Màu sơn:</dt>
                        <dd class="col-7">{{ $selectedVehicle->color }}</dd>

                        <dt class="col-5 text-muted">ODO hiện tại:</dt>
                        <dd class="col-7">{{ number_format($selectedVehicle->mileage) }} km</dd>

                        <dt class="col-5 text-muted">Số VIN:</dt>
                        <dd class="col-7 font-monospace">{{ $selectedVehicle->vin ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-fill me-2 text-secondary"></i>Chủ xe hiện tại</h6>
                </div>
                <div class="card-body p-3">
                    @if($selectedVehicle->customer)
                        <div class="fw-bold">{{ $selectedVehicle->customer->name }}</div>
                        <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $selectedVehicle->customer->phone }}</div>
                        <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $selectedVehicle->customer->address ?? 'Chưa có địa chỉ' }}</div>
                        <div class="text-muted small mt-1">Mã KH: <span class="badge bg-light text-dark border">{{ $selectedVehicle->customer->code }}</span></div>
                    @else
                        <div class="text-danger small">Xe chưa liên kết với khách hàng nào.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-clipboard2-check me-2"></i>Thông tin phiếu tiếp nhận</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('staff.intake.store') }}">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $selectedVehicle->id }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Số ODO khi vào xưởng (km) <span class="text-danger">*</span></label>
                                <input type="number" name="odometer_in" class="form-control @error('odometer_in') is-invalid @enderror" 
                                       value="{{ old('odometer_in', $selectedVehicle->mileage) }}" min="0" required>
                                @error('odometer_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mức nhiên liệu <span class="text-danger">*</span></label>
                                <select name="fuel_level" class="form-select @error('fuel_level') is-invalid @enderror" required>
                                    <option value="">-- Chọn mức xăng/dầu --</option>
                                    <option value="E" {{ old('fuel_level') === 'E' ? 'selected' : '' }}>Cạn (E)</option>
                                    <option value="1/4" {{ old('fuel_level') === '1/4' ? 'selected' : '' }}>1/4 bình</option>
                                    <option value="1/2" {{ old('fuel_level', '1/2') === '1/2' ? 'selected' : '' }}>1/2 bình</option>
                                    <option value="3/4" {{ old('fuel_level') === '3/4' ? 'selected' : '' }}>3/4 bình</option>
                                    <option value="F" {{ old('fuel_level') === 'F' ? 'selected' : '' }}>Đầy bình (F)</option>
                                </select>
                                @error('fuel_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Tình trạng xe lúc nhận (ngoại quan, đồ đạc) <span class="text-danger">*</span></label>
                                <textarea name="condition_notes" rows="2" class="form-control @error('condition_notes') is-invalid @enderror" 
                                          placeholder="Vết trầy xước, nứt vỡ kính/đèn, tư trang gửi lại trên xe..." required>{{ old('condition_notes') }}</textarea>
                                @error('condition_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Mô tả triệu chứng / Yêu cầu sửa chữa <span class="text-danger">*</span></label>
                                <textarea name="symptom_description" rows="3" class="form-control @error('symptom_description') is-invalid @enderror" 
                                          placeholder="Tiếng kêu lạ, xe rung giật, hao dầu, điều hòa không mát..." required>{{ old('symptom_description') }}</textarea>
                                @error('symptom_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Người mang xe đến (nếu giao hộ)</label>
                                <input type="text" name="delivered_by_name" class="form-control" 
                                       value="{{ old('delivered_by_name', $selectedVehicle->customer?->name) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SĐT người giao xe</label>
                                <input type="text" name="delivered_by_phone" class="form-control" 
                                       value="{{ old('delivered_by_phone', $selectedVehicle->customer?->phone) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Gán KTV phụ trách</label>
                                <select name="technician_id" class="form-select">
                                    <option value="">-- Chưa gán (đưa vào hàng chờ) --</option>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}" {{ old('technician_id', auth()->id()) == $tech->id ? 'selected' : '' }}>
                                            {{ $tech->name }} ({{ $tech->role }}) {{ $tech->id == auth()->id() ? '(Tôi)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Ghi chú nội bộ</label>
                                <input type="text" name="notes" class="form-control" 
                                       placeholder="Ghi chú thêm của tiếp nhận" value="{{ old('notes') }}">
                            </div>

                            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                <a href="{{ route('staff.queue.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                    <i class="bi bi-check-circle me-1"></i>Hoàn tất tiếp nhận
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
