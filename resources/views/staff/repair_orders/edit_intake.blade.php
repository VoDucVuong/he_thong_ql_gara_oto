@extends('layouts.admin')

@section('title', 'Bổ sung tiếp nhận & Gán thợ - ' . $repairOrder->code)

@section('content')
<div class="mb-4">
    <a href="{{ route('staff.queue.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Quay lại hàng chờ tiếp nhận
    </a>
    <h4 class="fw-bold mt-2"><i class="bi bi-clipboard2-check text-primary me-2"></i>Hoàn tất thông tin tiếp nhận xe</h4>
    <p class="text-muted small mb-0">Phiếu: <strong>{{ $repairOrder->code }}</strong> | Xe: <strong>{{ $repairOrder->vehicle?->license_plate }}</strong> ({{ $repairOrder->vehicle?->brand }} {{ $repairOrder->vehicle?->model }})</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-primary me-2"></i>Thông tin xe & khách</h6>
            </div>
            <div class="card-body p-3">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Biển số:</dt>
                    <dd class="col-7 fw-bold fs-6 text-primary">{{ $repairOrder->vehicle?->license_plate }}</dd>

                    <dt class="col-5 text-muted">Hãng / Dòng:</dt>
                    <dd class="col-7">{{ $repairOrder->vehicle?->brand }} {{ $repairOrder->vehicle?->model }} ({{ $repairOrder->vehicle?->year }})</dd>

                    <dt class="col-5 text-muted">Khách hàng:</dt>
                    <dd class="col-7 fw-semibold">{{ $repairOrder->customer?->name }}</dd>

                    <dt class="col-5 text-muted">Số ĐT:</dt>
                    <dd class="col-7">{{ $repairOrder->customer?->phone }}</dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-muted"><i class="bi bi-chat-left-text me-2"></i>Yêu cầu của khách hàng</h6>
            </div>
            <div class="card-body p-3">
                <div class="p-3 bg-light rounded text-dark small">
                    {{ $repairOrder->symptom_description }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary">Bổ sung 3 trường tiếp nhận & Phân công kỹ thuật viên</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('staff.queue.intake.save', $repairOrder) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số ODO khi vào xưởng (km) <span class="text-danger">*</span></label>
                            <input type="number" name="odometer_in" class="form-control @error('odometer_in') is-invalid @enderror" 
                                   value="{{ old('odometer_in', $repairOrder->odometer_in ?? $repairOrder->vehicle?->mileage) }}" min="0" required>
                            @error('odometer_in')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mức nhiên liệu <span class="text-danger">*</span></label>
                            <select name="fuel_level" class="form-select @error('fuel_level') is-invalid @enderror" required>
                                <option value="">-- Chọn mức xăng/dầu --</option>
                                <option value="E" {{ old('fuel_level', $repairOrder->fuel_level) === 'E' ? 'selected' : '' }}>Cạn (E)</option>
                                <option value="1/4" {{ old('fuel_level', $repairOrder->fuel_level) === '1/4' ? 'selected' : '' }}>1/4 bình</option>
                                <option value="1/2" {{ old('fuel_level', $repairOrder->fuel_level) === '1/2' ? 'selected' : '' }}>1/2 bình</option>
                                <option value="3/4" {{ old('fuel_level', $repairOrder->fuel_level) === '3/4' ? 'selected' : '' }}>3/4 bình</option>
                                <option value="F" {{ old('fuel_level', $repairOrder->fuel_level) === 'F' ? 'selected' : '' }}>Đầy bình (F)</option>
                            </select>
                            @error('fuel_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tình trạng xe lúc nhận (ngoại quan, vết trầy, tư trang) <span class="text-danger">*</span></label>
                            <textarea name="condition_notes" rows="2" class="form-control @error('condition_notes') is-invalid @enderror" 
                                      placeholder="Vết xước ngoại vỏ, nứt vỡ đèn, đồ đạc gửi lại..." required>{{ old('condition_notes', $repairOrder->condition_notes) }}</textarea>
                            @error('condition_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Người mang xe đến (nếu giao hộ)</label>
                            <input type="text" name="delivered_by_name" class="form-control" 
                                   value="{{ old('delivered_by_name', $repairOrder->delivered_by_name ?? $repairOrder->customer?->name) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">SĐT người mang xe</label>
                            <input type="text" name="delivered_by_phone" class="form-control" 
                                   value="{{ old('delivered_by_phone', $repairOrder->delivered_by_phone ?? $repairOrder->customer?->phone) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phân công KTV phụ trách</label>
                            <select name="technician_id" class="form-select">
                                <option value="">-- Chưa gán KTV --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('technician_id', $repairOrder->technician_id ?? auth()->id()) == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }} ({{ $tech->role }}) {{ $tech->id == auth()->id() ? '(Tôi nhận)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ghi chú nội bộ</label>
                            <input type="text" name="notes" class="form-control" 
                                   value="{{ old('notes', $repairOrder->notes) }}">
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('staff.queue.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-check-circle me-1"></i>Lưu thông tin tiếp nhận
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
