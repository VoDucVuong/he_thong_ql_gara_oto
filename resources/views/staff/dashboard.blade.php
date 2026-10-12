@extends('layouts.admin')

@section('title', 'Bàn làm việc Nhân viên - Gara Ô Tô')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-light text-primary mb-2 text-uppercase">Bàn làm việc Tiếp nhận &amp; Kỹ thuật</span>
                    <h2 class="fw-bold mb-1">Xin chào, {{ $user->name }}!</h2>
                    <p class="text-white-50 mb-0">Tài khoản nhân viên vận hành gara: {{ $user->email }}</p>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-success-subtle text-success fs-6 px-3 py-2 border border-success-subtle">
                        <i class="bi bi-circle-fill fs-6 me-1"></i> Trạng thái hoạt động
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="text-primary fs-1 mb-3">
                    <i class="bi bi-truck-front"></i>
                </div>
                <h5 class="fw-bold">Tiếp Nhận &amp; Tra Cứu Xe</h5>
                <p class="text-muted small">
                    Tiếp nhận xe mới vào xưởng, tra cứu theo biển số xe hoặc thêm khách hàng mới.
                </p>
                <button class="btn btn-outline-primary btn-sm rounded-pill px-3" disabled>
                    <i class="bi bi-hourglass-split me-1"></i> Phase 5 &amp; 6
                </button>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="text-warning-emphasis fs-1 mb-3">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <h5 class="fw-bold">Phiếu Sửa Chữa Phân Công</h5>
                <p class="text-muted small">
                    Xem danh sách các xe được gán, cập nhật trạng thái sửa chữa, thêm vật tư dịch vụ.
                </p>
                <button class="btn btn-outline-warning btn-sm rounded-pill px-3 text-dark" disabled>
                    <i class="bi bi-hourglass-split me-1"></i> Phase 6 &amp; 7
                </button>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="text-success fs-1 mb-3">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <h5 class="fw-bold">Thanh Toán &amp; Bàn Giao</h5>
                <p class="text-muted small">
                    Thu tiền hóa đơn từ khách hàng và xác nhận bàn giao phương tiện an toàn.
                </p>
                <button class="btn btn-outline-success btn-sm rounded-pill px-3" disabled>
                    <i class="bi bi-hourglass-split me-1"></i> Phase 8
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
