@extends('layouts.customer')
@section('title', 'Chi tiết xe: ' . $vehicle->license_plate)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-car-front-fill text-warning me-2"></i>
            {{ $vehicle->brand }} {{ $vehicle->model }}
        </h4>
        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Xe của tôi
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-warning-subtle rounded-3 p-3">
                            <i class="bi bi-car-front-fill text-warning fs-2"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">
                                @if(str_starts_with($vehicle->license_plate, 'CHUABIEN'))
                                    <span class="badge bg-warning text-dark">Chưa có biển số</span>
                                @else
                                    {{ $vehicle->license_plate }}
                                @endif
                            </div>
                            <div class="text-muted small">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                        </div>
                    </div>

                    <dl class="row mb-0 small">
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
                        <dt class="col-5 text-muted">Ghi chú</dt>
                        <dd class="col-7">{{ $vehicle->notes ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clipboard-check text-primary me-2"></i>Lịch sử sửa chữa gần đây</h6>
                </div>
                <div class="card-body p-0">
                    @if($vehicle->repairOrders->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">Chưa có lịch sử sửa chữa.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($vehicle->repairOrders as $ro)
                                <div class="list-group-item py-3 px-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold small">{{ $ro->code }}</div>
                                            <div class="text-muted" style="font-size:0.8rem;">{{ $ro->created_at->format('d/m/Y') }}</div>
                                        </div>
                                        <span class="badge
                                            @if($ro->status === 'completed') bg-success
                                            @elseif($ro->status === 'in_progress') bg-primary
                                            @elseif($ro->status === 'pending') bg-warning text-dark
                                            @else bg-secondary @endif">
                                            {{ match($ro->status) {
                                                'pending' => 'Chờ xử lý',
                                                'in_progress' => 'Đang sửa',
                                                'completed' => 'Hoàn thành',
                                                'cancelled' => 'Đã huỷ',
                                                default => $ro->status
                                            } }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
