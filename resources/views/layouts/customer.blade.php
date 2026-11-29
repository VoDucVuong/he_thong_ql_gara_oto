<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dịch vụ Sửa chữa &amp; Bảo dưỡng Ô tô Chuyên nghiệp') - {{ config('gara.name') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #0f2b48;
            --primary-dark: #091a2c;
            --primary-light: #183e66;
            --accent-color: #f97316;
            --accent-hover: #ea580c;
            --bg-light: #f8fafc;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-light);
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            min-width: 0;
            overflow-x: hidden;
        }

        @media (max-width: 767.98px) {
            .form-control:not(.form-control-sm),
            .form-select:not(.form-select-sm),
            .btn:not(.btn-sm):not(.btn-close) {
                min-height: 42px;
            }
        }

        /* Navbar Header */
        .customer-navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .customer-navbar .navbar-brand {
            font-weight: 700;
            color: #ffffff;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
        }

        .customer-navbar .navbar-brand i {
            color: var(--accent-color);
        }

        .customer-navbar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 0.6rem 1rem;
            transition: all 0.2s ease;
        }

        .customer-navbar .nav-link:hover,
        .customer-navbar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 0.375rem;
        }

        .btn-accent {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #ffffff;
        }

        .btn-outline-accent {
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        .btn-outline-accent:hover {
            background-color: var(--accent-color);
            color: #ffffff;
        }

        /* Footer */
        .customer-footer {
            background-color: var(--primary-dark);
            color: #94a3b8;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .customer-footer h6 {
            color: #ffffff;
            font-weight: 600;
        }

        .customer-footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .customer-footer a:hover {
            color: var(--accent-color);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar Header -->
    <nav class="navbar navbar-expand-lg customer-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-wrench-adjustable-circle fs-3"></i>
                <span>{{ config('gara.name') }}</span>
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#customerNavbarNav" aria-controls="customerNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="customerNavbarNav">
                <!-- Menu giữa -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active text-warning fw-semibold' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#dich-vu') }}">
                            <i class="bi bi-tools me-1"></i> Dịch vụ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#quy-trinh') }}">
                            <i class="bi bi-diagram-3 me-1"></i> Quy trình
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#tu-van-ai') }}">
                            <i class="bi bi-robot text-warning me-1"></i> Tư vấn AI
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#lien-he') }}">
                            <i class="bi bi-geo-alt me-1"></i> Liên hệ
                        </a>
                    </li>
                </ul>

                <!-- Bên phải: Trạng thái tài khoản -->
                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-accent btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i> Đăng ký
                        </a>
                    @else
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-semibold text-dark">
                                <i class="bi bi-speedometer2 me-1"></i> Bàn làm việc Admin
                            </a>
                        @elseif(auth()->user()->isStaff())
                            <a href="{{ route('staff.dashboard') }}" class="btn btn-primary btn-sm fw-semibold">
                                <i class="bi bi-tools me-1"></i> Bàn làm việc KTV
                            </a>
                        @elseif(auth()->user()->isCustomer())
                            <div class="dropdown">
                                <button class="btn btn-outline-light btn-sm position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo">
                                    <i class="bi bi-bell"></i>
                                    @if(($customerUnreadCount ?? 0) > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $customerUnreadCount > 99 ? '99+' : $customerUnreadCount }}
                                        </span>
                                    @endif
                                </button>
                                <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="width: 320px;">
                                    <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light">
                                        <span class="fw-bold small">Thông báo</span>
                                        @if(($customerUnreadCount ?? 0) > 0)
                                            <form action="{{ route('customer.notifications.read-all') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 0.78rem;">
                                                    Đọc tất cả
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                    @forelse($customerRecentNotifications ?? [] as $notif)
                                        <a href="{{ route('customer.notifications.index') }}" class="dropdown-item py-2 px-3 border-bottom {{ $notif->isRead() ? '' : 'bg-primary-subtle bg-opacity-25' }}" style="white-space: normal;">
                                            <div class="fw-semibold small text-dark">{{ $notif->title }}</div>
                                            <div class="text-muted" style="font-size: 0.76rem;">{{ Str::limit($notif->message, 80) }}</div>
                                        </a>
                                    @empty
                                        <div class="p-3 text-center text-muted small">Chưa có thông báo nào.</div>
                                    @endforelse
                                    <a href="{{ route('customer.notifications.index') }}" class="dropdown-item text-center small fw-semibold text-primary py-2">
                                        Xem tất cả thông báo
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <div class="px-3 py-1">
                                        <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                        <small class="text-muted">{{ auth()->user()->email }}</small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if(auth()->user()->isCustomer())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('customer.dashboard') }}">
                                            <i class="bi bi-person-workspace me-2 text-primary"></i> Khu vực của tôi
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('customer.vehicles.index') }}">
                                            <i class="bi bi-car-front me-2 text-primary"></i> Xe của tôi
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('customer.repair-orders.index') }}">
                                            <i class="bi bi-clipboard2-check me-2 text-primary"></i> Phiếu sửa chữa
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('customer.invoices.*') ? 'active fw-semibold' : '' }}" href="{{ route('customer.invoices.index') }}">
                                            <i class="bi bi-receipt me-2 text-primary"></i> Hóa đơn
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('customer.ai.*') ? 'active fw-semibold' : '' }}" href="{{ route('customer.ai.index') }}">
                                            <i class="bi bi-robot me-2 text-primary"></i> Trợ lý AI
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('customer.notifications.*') ? 'active fw-semibold' : '' }}" href="{{ route('customer.notifications.index') }}">
                                            <i class="bi bi-bell me-2 text-primary"></i> Thông báo
                                            @if(($customerUnreadCount ?? 0) > 0)
                                                <span class="badge bg-danger ms-1">{{ $customerUnreadCount }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('password.change') }}">
                                        <i class="bi bi-key me-2 text-secondary"></i> Đổi mật khẩu
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main>
        <!-- Flash messages -->
        @if(session('success') || session('error') || session('warning') || session('info') || (isset($errors) && $errors->any()))
        <div class="container pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        <span class="fw-bold">Vui lòng kiểm tra lại các lỗi sau:</span>
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="customer-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-wrench-adjustable-circle fs-2 text-warning"></i>
                        <h5 class="text-white mb-0 fw-bold">{{ config('gara.name') }}</h5>
                    </div>
                    <p class="small text-secondary mb-3">
                        {{ config('gara.tagline') }}
                    </p>
                    <p class="small text-secondary mb-0">
                        Hệ thống ứng dụng công nghệ hiện đại, minh bạch hóa từng khâu kiểm tra và ứng dụng trí tuệ nhân tạo (AI) giúp chẩn đoán tình trạng xe chính xác.
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3 text-uppercase fs-6">Liên Kết Nhanh</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ url('/') }}"><i class="bi bi-chevron-right me-1 text-warning"></i> Trang chủ</a></li>
                        <li><a href="{{ url('/#dich-vu') }}"><i class="bi bi-chevron-right me-1 text-warning"></i> Bảng giá dịch vụ</a></li>
                        <li><a href="{{ url('/#quy-trinh') }}"><i class="bi bi-chevron-right me-1 text-warning"></i> Quy trình tiếp nhận</a></li>
                        <li><a href="{{ url('/#tu-van-ai') }}"><i class="bi bi-chevron-right me-1 text-warning"></i> Trợ lý AI chẩn đoán</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6" id="lien-he">
                    <h6 class="mb-3 text-uppercase fs-6">Thông Tin Liên Hệ</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0 text-secondary">
                        <li class="d-flex gap-2">
                            <i class="bi bi-geo-alt-fill text-warning flex-shrink-0"></i>
                            <span>{{ config('gara.address') }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-telephone-fill text-warning flex-shrink-0"></i>
                            <span>Hotline: <strong class="text-white">{{ config('gara.hotline') }}</strong></span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-clock-fill text-warning flex-shrink-0"></i>
                            <span>{{ config('gara.working_hours') }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-envelope-fill text-warning flex-shrink-0"></i>
                            <span>{{ config('gara.email') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary">
                <div>
                    &copy; {{ date('Y') }} <strong>{{ config('gara.name') }}</strong>. Bảo lưu mọi quyền.
                </div>
                <div>
                    Đồ án tốt nghiệp &bull; Quản lý Gara Ô Tô &bull; Phiên bản 1.0
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.alert-success.alert-dismissible').forEach(function (alertEl) {
                setTimeout(function () {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                }, 4000);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
