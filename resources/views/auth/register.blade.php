@extends('layouts.customer')

@section('title', 'Đăng ký tài khoản khách hàng - Gara Ô Tô')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white text-center py-4">
                <i class="bi bi-person-plus-fill fs-1 text-warning mb-2 d-block"></i>
                <h4 class="fw-bold mb-1">Đăng Ký Tài Khoản Khách Hàng</h4>
                <p class="text-secondary small mb-0">Theo dõi tiến độ sửa chữa, quản lý xe và tư vấn AI</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="alert alert-info py-2 px-3 small mb-4">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    <strong>Lưu ý:</strong> Nếu bạn từng làm dịch vụ tại gara, vui lòng nhập chính xác <strong>số điện thoại</strong> đã đăng ký để hệ thống tự động đồng bộ hồ sơ và lịch sử xe trước đó.
                </div>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Ví dụ: Nguyễn Văn A">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Địa chỉ Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="name@example.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="Ví dụ: 0912345678">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Địa chỉ liên hệ</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành phố">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Tối thiểu 6 ký tự">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Nhập lại mật khẩu">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Hoàn Tất Đăng Ký
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        Đã có tài khoản? 
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Đăng nhập tại đây</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
