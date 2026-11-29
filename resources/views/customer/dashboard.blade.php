@extends('layouts.customer')

@section('title', 'Khu vực Khách hàng - Gara Ô Tô')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-light text-success mb-2 text-uppercase">Cổng thông tin Khách hàng</span>
                    <h2 class="fw-bold mb-1">Xin chào, {{ $user->name }}!</h2>
                    <p class="text-white-50 mb-0">Theo dõi thông tin phương tiện, lịch sử sửa chữa và tư vấn dịch vụ AI</p>
                </div>
                <div>
                    <span class="badge bg-white text-dark fs-6 px-3 py-2 shadow-sm">
                        <i class="bi bi-person-vcard text-success me-1"></i> Mã KH: {{ $customer ? $customer->code : 'Chưa cấp' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Cột thông tin hồ sơ -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-person-bounding-box text-success me-2"></i> Hồ Sơ Cá Nhân</h5>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Họ và tên:</span>
                        <strong class="text-dark">{{ $user->name }}</strong>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Email:</span>
                        <span class="text-dark">{{ $user->email }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Số điện thoại:</span>
                        <strong class="text-dark">{{ $customer ? $customer->phone : 'Chưa cập nhật' }}</strong>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Địa chỉ:</span>
                        <span class="text-dark text-end">{{ $customer?->address ?? 'Chưa cập nhật' }}</span>
                    </li>
                </ul>
                <div class="mt-3">
                    <a href="{{ route('password.change') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-key me-1"></i> Đổi mật khẩu tài khoản
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Cột phương tiện của khách -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-car-front text-primary me-2"></i> Danh Sách Xe Của Bạn</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('customer.ai.index') }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-robot me-1"></i>Trợ lý AI
                        </a>
                        <a href="{{ route('customer.invoices.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-receipt me-1"></i>Hóa đơn
                        </a>
                        <a href="{{ route('customer.repair-orders.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-clipboard2-check me-1"></i>Phiếu sửa chữa
                        </a>
                        <a href="{{ route('customer.repair-orders.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-calendar-plus me-1"></i>Gửi yêu cầu
                        </a>
                        <a href="{{ route('customer.vehicles.create') }}" class="btn btn-warning text-dark btn-sm fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i>Thêm xe
                        </a>
                    </div>
                </div>

                @if($customer && $customer->vehicles->count() > 0)
                    <div class="row g-3">
                        @foreach($customer->vehicles as $vehicle)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-dark px-2 py-1 fs-6 font-monospace">{{ $vehicle->license_plate }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary">{{ $vehicle->year }}</span>
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $vehicle->brand }} {{ $vehicle->model }}</h6>
                                    <p class="text-muted small mb-0">Màu: {{ $vehicle->color }} &bull; ODO: {{ number_format($vehicle->mileage) }} km</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-car-front fs-1 d-block mb-2 text-secondary"></i>
                        <p class="mb-0">Bạn chưa có phương tiện nào được liên kết trong hệ thống.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
