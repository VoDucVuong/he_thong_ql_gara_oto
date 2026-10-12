@extends('layouts.admin')
@section('title', 'Chi tiết Xe: ' . $vehicle->license_plate)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-car-front-fill text-warning me-2"></i>
        Xe biển số: {{ $vehicle->license_plate }}
        @if($vehicle->trashed())<span class="badge bg-danger ms-2">Đã ẩn</span>@endif
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
        @if(!$vehicle->trashed())
            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i>Sửa xe
            </a>
        @endif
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
                    <dd class="col-7 fw-bold fs-6">{{ $vehicle->license_plate }}</dd>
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

        {{-- Chủ xe hiện tại --}}
        <div class="card border-0 shadow-sm rounded-3 mt-3">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Chủ xe hiện tại</h6>
                @if($vehicle->customer)
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $vehicle->customer->name }}</div>
                            <div class="text-muted small">{{ $vehicle->customer->phone }} · {{ $vehicle->customer->code }}</div>
                        </div>
                        <a href="{{ route('admin.customers.show', $vehicle->customer_id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-person"></i>
                        </a>
                    </div>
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
                                    <th>Chủ cũ</th>
                                    <th>Chủ mới</th>
                                    <th class="pe-3">Thực hiện</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicle->ownerHistories->sortByDesc('created_at') as $history)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $history->oldCustomer?->name ?? '—' }}</td>
                                        <td class="fw-semibold">{{ $history->newCustomer?->name ?? '—' }}</td>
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
