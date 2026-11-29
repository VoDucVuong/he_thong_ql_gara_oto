<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bàn làm việc Quản trị') - {{ config('gara.name') }}</title>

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
            --sidebar-width: 260px;
            --bg-light: #f4f6f9;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-light);
            color: #333333;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
        }

        .sidebar-brand i {
            color: var(--accent-color);
            font-size: 1.6rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
            border-left-color: rgba(249, 115, 22, 0.5);
        }

        .sidebar-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
            border-left-color: var(--accent-color);
            font-weight: 600;
        }

        .sidebar-link i {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .sidebar-link.active i {
            color: var(--accent-color);
        }

        .sidebar-heading {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.45);
            padding: 1rem 1.5rem 0.25rem 1.5rem;
        }

        /* Main Content Wrapper */
        .admin-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            min-width: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* Topbar Header */
        .admin-topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .btn-accent {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: #ffffff;
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #ffffff;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-wrapper {
                margin-left: 0;
            }
        }

        @media (max-width: 767.98px) {
            .admin-topbar {
                padding: 0 0.85rem;
            }
            .form-control:not(.form-control-sm),
            .form-select:not(.form-select-sm),
            .btn:not(.btn-sm):not(.btn-close) {
                min-height: 42px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $userRole = $user ? $user->role : 'guest';
        $menuItems = config('menu.items', []);
        $visibleItems = array_filter($menuItems, function ($item) use ($userRole) {
            return ($item['enabled'] ?? false) && in_array($userRole, $item['roles'] ?? []);
        });
    @endphp

    <!-- Desktop Sidebar (bên trái, cố định khi cuộn) -->
    <aside class="admin-sidebar d-none d-lg-block">
        <a href="{{ url('/') }}" class="sidebar-brand">
            <i class="bi bi-wrench-adjustable-circle"></i>
            <span>{{ config('gara.name') }}</span>
        </a>

        <nav class="sidebar-nav">
            @php $lastSection = null; @endphp
            @foreach($visibleItems as $item)
                @php
                    $section = $item['section'] ?? null;
                    $isActive = false;
                    if (isset($item['route']) && Route::has($item['route'])) {
                        $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
                    }
                @endphp
                @if($section && $section !== $lastSection)
                    @php $lastSection = $section; @endphp
                    <div class="sidebar-heading">{{ $section }}</div>
                @endif
                <a href="{{ isset($item['route']) && Route::has($item['route']) ? route($item['route']) : '#' }}"
                   class="sidebar-link {{ $isActive ? 'active' : '' }}">
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['name'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: var(--sidebar-width); background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;">
        <div class="offcanvas-header border-bottom border-secondary">
            <a href="{{ url('/') }}" class="sidebar-brand p-0">
                <i class="bi bi-wrench-adjustable-circle text-warning fs-3 me-2"></i>
                <span class="text-white">{{ config('gara.name') }}</span>
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="sidebar-nav">
                @php $lastSectionMobile = null; @endphp
                @foreach($visibleItems as $item)
                    @php
                        $section = $item['section'] ?? null;
                        $isActive = false;
                        if (isset($item['route']) && Route::has($item['route'])) {
                            $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
                        }
                    @endphp
                    @if($section && $section !== $lastSectionMobile)
                        @php $lastSectionMobile = $section; @endphp
                        <div class="sidebar-heading">{{ $section }}</div>
                    @endif
                    <a href="{{ isset($item['route']) && Route::has($item['route']) ? route($item['route']) : '#' }}"
                       class="sidebar-link {{ $isActive ? 'active' : '' }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['name'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <!-- Main Content Wrapper (bên phải) -->
    <div class="admin-wrapper">
        <!-- Topbar Header -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">
                    @yield('title', 'Quản trị hệ thống')
                </h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Xem website khách</span>
                </a>

                <div class="d-flex align-items-center gap-2">
                    <div class="text-end d-none d-md-block lh-1">
                        <div class="fw-bold text-dark small">{{ $user?->name }}</div>
                        <small class="text-muted" style="font-size: 0.75rem;">{{ $user?->email }}</small>
                    </div>

                    @if($user?->isAdmin())
                        <span class="badge bg-danger text-uppercase px-2 py-1">Admin</span>
                    @elseif($user?->isStaff())
                        <span class="badge text-white text-uppercase px-2 py-1" style="background-color: var(--accent-color);">Nhân viên</span>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-1">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Đăng xuất khỏi hệ thống">
                            <i class="bi bi-box-arrow-right me-1"></i> <span class="d-none d-sm-inline">Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-3 p-md-4 flex-grow-1">
            <div class="container-fluid px-0">
                <!-- Vùng hiển thị thông báo flash & lỗi -->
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

                @yield('content')
            </div>
        </main>
    </div>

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
