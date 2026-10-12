@extends('layouts.admin')
@section('title', 'Chi tiết Xe: ' . $vehicle->license_plate)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-car-front-fill text-warning me-2"></i>
        Xe: {{ $vehicle->license_plate }}
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('staff.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
        <a href="{{ route('staff.vehicles.transfer-owner.form', $vehicle) }}" class="btn btn-sm btn-warning text-dark">
            <i class="bi bi-arrow-left-right me-1"></i>Đổi chủ
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Thông tin xe --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Thông tin xe</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Biển số</dt>
                    <dd class="col-7 fw-bold fs-6">
                        {{ $vehicle->license_plate }}
                        @if(str_starts_with($vehicle->license_plate, 'CHUABIEN'))
                            <span class="badge bg-warning text-dark ms-1">Tạm</span>
                        @endif
                    </dd>
                    <dt class="col-5 text-muted">Hãng xe</dt>
                    <dd class="col-7">{{ $vehicle->brand }}</dd>
                    <dt class="col-5 text-muted">Dòng xe</dt>
                    <dd class="col-7">{{ $vehicle->model }}</dd>
                    <dt class="col-5 text-muted">Năm SX</dt>
                    <dd class="col-7">{{ $vehicle->year }}</dd>
                    <dt class="col-5 text-muted">Màu sắc</dt>
                    <dd class="col-7">{{ $vehicle->color }}</dd>
                    <dt class="col-5 text-muted">Số km</dt>
                    <dd class="col-7">{{ number_format($vehicle->mileage) }} km</dd>
                    <dt class="col-5 text-muted">Số VIN</dt>
                    <dd class="col-7 font-monospace small">{{ $vehicle->vin ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Ghi chú</dt>
                    <dd class="col-7">{{ $vehicle->notes ?? '—' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mt-3">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Chủ xe hiện tại</h6>
                @if($vehicle->customer)
                    <div class="fw-bold">{{ $vehicle->customer->name }}</div>
                    <div class="text-muted small">{{ $vehicle->customer->phone }}</div>
                    <div class="text-muted small">{{ $vehicle->customer->code }}</div>
                    <a href="{{ route('staff.customers.show', $vehicle->customer_id) }}" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="bi bi-person me-1"></i>Xem hồ sơ
                    </a>
                @else
                    <p class="text-muted mb-0">Không có chủ xe.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Lịch sử đổi chủ --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Lịch sử đổi chủ</h6>
            </div>
            <div class="card-body p-0">
                @if($vehicle->ownerHistories->isEmpty())
                    <p class="text-center text-muted py-4 mb-0">Chưa có lịch sử đổi chủ.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Thời gian</th>
                                    <th>Chủ cũ → Chủ mới</th>
                                    <th class="pe-3">Thực hiện bởi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicle->ownerHistories->sortByDesc('created_at') as $history)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="text-muted">{{ $history->oldCustomer?->name ?? '—' }}</span>
                                            <i class="bi bi-arrow-right mx-1 text-muted"></i>
                                            <span class="fw-semibold">{{ $history->newCustomer?->name ?? '—' }}</span>
                                        </td>
                                        <td class="pe-3 text-muted">{{ $history->changer?->name ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
