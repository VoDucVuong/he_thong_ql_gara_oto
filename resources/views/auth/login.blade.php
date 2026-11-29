@extends('layouts.customer')

@section('title', 'Đăng nhập - Gara Ô Tô')

@push('styles')
<style>
    .login-visual-panel {
        background-color: var(--primary-dark);
        background-image: linear-gradient(160deg, rgba(9, 26, 44, 0.88) 0%, rgba(15, 43, 72, 0.72) 55%, rgba(9, 26, 44, 0.92) 100%),
                          url('{{ asset('images/login-garage.jpg') }}');
        background-size: cover;
        background-position: center;
    }

    .login-input-group .input-group-text {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #64748b;
    }

    .login-input-group .form-control {
        border-color: #cbd5e1;
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
    }

    .login-input-group .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: none;
    }

    .demo-account-btn {
        transition: all 0.2s ease;
    }

    .demo-account-btn:hover {
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="row g-0">
                    <!-- Cột trái: Hình ảnh & thông tin thương hiệu -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 text-white login-visual-panel">
                        <div>
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background: rgba(249, 115, 22, 0.22); border: 1px solid rgba(249, 115, 22, 0.45);">
                                <i class="bi bi-wrench-adjustable-circle text-warning"></i>
                                <span class="small fw-semibold text-warning">{{ config('gara.name') }}</span>
                            </div>
                            <h3 class="fw-bold lh-base mb-3">Chào Mừng Trở Lại!</h3>
                            <p class="small text-light opacity-75 mb-0">
                                Đăng nhập để quản lý xe, theo dõi tiến độ sửa chữa tại xưởng và sử dụng trợ lý AI chẩn đoán triệu chứng xe.
                            </p>
                        </div>

                        <div class="d-flex flex-column gap-3 small pt-4 border-top border-light border-opacity-25">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-warning"></i>
                                <span>Theo dõi trạng thái phiếu sửa chữa 24/7</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-warning"></i>
                                <span>Lưu trữ lịch sử bảo dưỡng &amp; hóa đơn</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-warning"></i>
                                <span>Tư vấn lỗi xe bằng AI miễn phí</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải: Form đăng nhập -->
                    <div class="col-lg-7">
                        <div class="p-4 p-sm-5">
                            <div class="mb-4">
                                <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Cổng Thông Tin Gara</span>
                                <h3 class="fw-bold text-dark mt-1 mb-1">Đăng Nhập Hệ Thống</h3>
                                <p class="text-muted small mb-0">Nhập thông tin tài khoản của bạn để tiếp tục</p>
                            </div>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold small text-dark">Địa chỉ Email</label>
                                    <div class="input-group login-input-group">
                                        <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" id="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold small text-dark">Mật khẩu</label>
                                    <div class="input-group login-input-group">
                                        <span class="input-group-text border-end-0"><i class="bi bi-key"></i></span>
                                        <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror" required placeholder="Nhập mật khẩu">
                                        <button type="button" class="input-group-text border-start-0 bg-white" id="togglePasswordBtn" aria-label="Hiện/ẩn mật khẩu">
                                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small text-muted" for="remember">
                                            Ghi nhớ đăng nhập
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-accent w-100 py-2.5 fw-semibold rounded-3 shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Đăng Nhập
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="text-muted small mb-0">
                                    Chưa có tài khoản khách hàng?
                                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: var(--primary-color);">Đăng ký ngay</a>
                                </p>
                            </div>

                            <hr class="my-4">

                            <div>
                                <p class="fw-semibold small mb-2 text-secondary">
                                    <i class="bi bi-lightning-charge text-warning me-1"></i> Đăng nhập nhanh tài khoản mẫu (Mật khẩu: <code>password</code>):
                                </p>
                                <div class="row g-2 small">
                                    <div class="col-sm-4">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100 demo-account-btn" onclick="fillLogin('admin@gara.vn', 'password')">
                                            <i class="bi bi-shield-fill-check me-1"></i> Admin
                                        </button>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 demo-account-btn" onclick="fillLogin('staff1@gara.vn', 'password')">
                                            <i class="bi bi-person-badge me-1"></i> Staff (KTV)
                                        </button>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 demo-account-btn" onclick="fillLogin('customer1@gara.vn', 'password')">
                                            <i class="bi bi-person-fill me-1"></i> Khách hàng
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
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

    document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        if (!input || !icon) {
            return;
        }
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    });
</script>
@endpush
@endsection
