@extends('layouts.customer')

@section('title', 'Đăng nhập - Gara Ô Tô')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white text-center py-4">
                <i class="bi bi-shield-lock-fill fs-1 text-warning mb-2 d-block"></i>
                <h4 class="fw-bold mb-1">Đăng Nhập Hệ Thống</h4>
                <p class="text-secondary small mb-0">Hệ thống quản lý gara ô tô tích hợp AI</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Địa chỉ Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-start-0 @error('password') is-invalid @enderror" required placeholder="Nhập mật khẩu">
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Đăng Nhập
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        Chưa có tài khoản khách hàng? 
                        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Đăng ký ngay</a>
                    </p>
                </div>
            </div>

            <div class="card-footer bg-light p-3 border-top">
                <p class="fw-bold small mb-2 text-secondary"><i class="bi bi-info-circle me-1"></i> Tài khoản mẫu dùng thử (Mật khẩu: <code>password</code>):</p>
                <div class="row g-2 small">
                    <div class="col-12">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100 text-start py-1" onclick="fillLogin('admin@gara.vn', 'password')">
                            <strong>Admin:</strong> admin@gara.vn
                        </button>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-sm btn-outline-primary w-100 text-start py-1" onclick="fillLogin('staff1@gara.vn', 'password')">
                            <strong>Staff (KTV):</strong> staff1@gara.vn
                        </button>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-sm btn-outline-success w-100 text-start py-1" onclick="fillLogin('customer1@gara.vn', 'password')">
                            <strong>Khách hàng:</strong> customer1@gara.vn
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
@endsection
