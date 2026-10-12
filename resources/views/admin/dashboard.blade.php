@extends('layouts.admin')

@section('title', 'Bàn làm việc Quản trị viên - Gara Ô Tô')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-danger mb-2 text-uppercase">Khu vực Quản trị (Admin)</span>
                    <h2 class="fw-bold mb-1">Xin chào, {{ auth()->user()->name }}!</h2>
                    <p class="text-white-50 mb-0">Hệ thống quản trị và phân quyền nhân sự gara ô tô</p>
                </div>
                <div>
                    <a href="{{ route('admin.staffs.index') }}" class="btn btn-warning fw-semibold text-dark">
                        <i class="bi bi-people-fill me-1"></i> Quản lý Nhân viên
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Nhân viên kỹ thuật &amp; tiếp nhận</span>
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-person-badge fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $staffCount }}</h3>
                <p class="text-muted small mb-0">Tài khoản nhân viên đang quản lý</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Khách hàng có tài khoản</span>
                    <div class="bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-person-check fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $customerLinkedCount }}</h3>
                <p class="text-muted small mb-0">Khách hàng đã đăng ký &amp; liên kết hồ sơ</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Khách hàng vãng lai</span>
                    <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                        <i class="bi bi-person-dash fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $customerGuestCount }}</h3>
                <p class="text-muted small mb-0">Hồ sơ khách chưa tạo tài khoản</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-grid-fill text-warning me-2"></i> Chức năng Quản trị hiện tại</h5>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.staffs.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <div>
                            <div class="fw-bold text-dark"><i class="bi bi-people me-2 text-primary"></i> Quản lý tài khoản nhân viên (Staff)</div>
                            <small class="text-muted">Thêm mới nhân viên, chỉnh sửa thông tin, khóa hoặc mở khóa tài khoản.</small>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
