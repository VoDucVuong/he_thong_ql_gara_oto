@extends('layouts.customer')
@section('title', 'Xe của tôi')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-car-front-fill text-warning me-2"></i>Xe của tôi</h4>
        <a href="{{ route('customer.vehicles.create') }}" class="btn btn-warning text-dark fw-semibold">
            <i class="bi bi-plus-circle me-1"></i>Thêm xe
        </a>
    </div>

    @if($vehicles->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="bi bi-car-front fs-1 text-muted opacity-25 d-block mb-3"></i>
                <h5 class="text-muted">Bạn chưa có xe nào được đăng ký</h5>
                <p class="text-muted small mb-4">Thêm xe để theo dõi lịch sử sửa chữa và nhận thông báo.</p>
                <a href="{{ route('customer.vehicles.create') }}" class="btn btn-warning text-dark">
                    <i class="bi bi-plus-circle me-1"></i>Thêm xe ngay
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($vehicles as $vehicle)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-warning-subtle rounded-3 p-2">
                                    <i class="bi bi-car-front-fill text-warning fs-4"></i>
                                </div>
                                @if(str_starts_with($vehicle->license_plate, 'CHUABIEN'))
                                    <span class="badge bg-warning text-dark">Chưa có biển</span>
                                @else
                                    <span class="badge bg-dark font-monospace">{{ $vehicle->license_plate }}</span>
                                @endif
                            </div>
                            <h6 class="fw-bold mb-1">{{ $vehicle->brand }} {{ $vehicle->model }}</h6>
                            <p class="text-muted small mb-3">{{ $vehicle->year }} · {{ $vehicle->color }} · {{ number_format($vehicle->mileage) }} km</p>
                            <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
