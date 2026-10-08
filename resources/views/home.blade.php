@extends('layouts.app')

@section('title', 'Trang chủ - Hệ thống Quản lý Gara Ô tô')

@section('content')
<div class="row align-items-center g-4 py-4">
    <div class="col-lg-7">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-stars me-1"></i> Tích hợp AI Chẩn Đoán &amp; Tư Vấn
        </span>
        <h1 class="display-5 fw-bold text-dark lh-sm mb-3">
            Hệ Thống Quản Lý Gara Ô Tô Chuyên Nghiệp
        </h1>
        <p class="lead text-muted mb-4">
            Giải pháp số hóa toàn diện quy trình tiếp nhận xe, theo dõi phiếu sửa chữa, quản lý kho phụ tùng và tư vấn dịch vụ thông minh dựa trên triệu chứng khách hàng.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="#" class="btn btn-warning btn-lg px-4 fw-semibold text-dark">
                <i class="bi bi-robot me-1"></i> Tư Vấn AI Ngay
            </a>
            <a href="#" class="btn btn-outline-secondary btn-lg px-4">
                <i class="bi bi-search me-1"></i> Tra Cứu Tiến Độ Sửa Chữa
            </a>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold text-dark mb-3">
                    <i class="bi bi-speedometer2 text-primary me-2"></i> Trạng Thái Hệ Thống
                </h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="bi bi-check2-circle text-success me-2"></i>Kết nối máy chủ</span>
                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="bi bi-clock-history text-primary me-2"></i>Múi giờ</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ config('app.timezone') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="bi bi-translate text-info me-2"></i>Ngôn ngữ mặc định</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ config('app.locale') }} (Tiếng Việt)</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span><i class="bi bi-cpu text-warning me-2"></i>AI Provider</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis text-uppercase">{{ env('AI_PROVIDER', 'gemini') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-primary fs-1 mb-3">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
                <h5 class="fw-bold">Tiếp Nhận &amp; Phiếu Sửa Chữa</h5>
                <p class="text-muted small">
                    Đăng ký thông tin xe, nhận diện theo biển số chuẩn hóa, ghi nhận triệu chứng và phân công kỹ thuật viên xử lý.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-warning-emphasis fs-1 mb-3">
                    <i class="bi bi-robot"></i>
                </div>
                <h5 class="fw-bold">Trợ Lý AI Tư Vấn Triệu Chứng</h5>
                <p class="text-muted small">
                    Hỗ trợ khách hàng và nhân viên chẩn đoán nguyên nhân hư hỏng, gợi ý các dịch vụ và phụ tùng thay thế phù hợp.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-success fs-1 mb-3">
                    <i class="bi bi-receipt"></i>
                </div>
                <h5 class="fw-bold">Kho &amp; Hóa Đơn Thanh Toán</h5>
                <p class="text-muted small">
                    Kiểm soát tồn kho tự động, khấu trừ phụ tùng khi sửa chữa, xuất hóa đơn minh bạch và thanh toán tiện lợi.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
