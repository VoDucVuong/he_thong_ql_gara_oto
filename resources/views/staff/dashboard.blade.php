@extends('layouts.admin')

@section('title', 'Bàn làm việc Nhân viên - Gara Ô Tô')

@section('content')
{{-- Header Banner --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-light text-primary mb-2 text-uppercase">Bàn làm việc Tiếp nhận &amp; Kỹ thuật</span>
                    <h2 class="fw-bold mb-1">Xin chào, {{ $user->name }}!</h2>
                    <p class="text-white-50 mb-0">Tài khoản nhân viên vận hành: {{ $user->email }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('staff.intake.create') }}" class="btn btn-light text-primary fw-semibold shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i>Tiếp nhận xe mới
                    </a>
                    <a href="{{ route('staff.queue.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-hourglass-split me-1"></i>Hàng chờ
                    </a>
                    <a href="{{ route('staff.my-orders.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-clipboard-check me-1"></i>Phiếu của tôi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Các chỉ số tác nghiệp nhanh --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Hàng chờ tiếp nhận</span>
                    <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $queueCount }}</h3>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="text-muted small">Xe chờ khám &amp; nhận</span>
                    <a href="{{ route('staff.queue.index') }}" class="small text-decoration-none fw-semibold">
                        Xem hàng chờ <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Phiếu tôi phụ trách</span>
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-tools fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $myActiveOrdersCount }}</h3>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="text-muted small">Đang xử lý / Chờ vật tư</span>
                    <a href="{{ route('staff.my-orders.index') }}" class="small text-decoration-none fw-semibold">
                        Xem phiếu <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Hóa đơn chờ thu tiền</span>
                    <div class="bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ $unpaidInvoicesCount }}</h3>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="text-muted small">Cần thu trước giao xe</span>
                    <a href="{{ route('staff.invoices.index') }}" class="small text-decoration-none fw-semibold">
                        Thu ngân <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Dịch vụ &amp; Phụ tùng</span>
                    <div class="bg-info-subtle text-info p-2 rounded-3">
                        <i class="bi bi-gear-wide-connected fs-4"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1"><i class="bi bi-search fs-4"></i></h3>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="text-muted small">Giá công &amp; Tồn kho</span>
                    <a href="{{ route('staff.services-parts.index') }}" class="small text-decoration-none fw-semibold">
                        Tra cứu <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Các khối thao tác nghiệp vụ đồng bộ theo phiên bản mới nhất --}}
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="text-primary fs-1 mb-3">
                    <i class="bi bi-truck-front"></i>
                </div>
                <h5 class="fw-bold mb-2">Tiếp Nhận &amp; Khám Xe</h5>
                <p class="text-muted small mb-4 flex-grow-1">
                    Ghi nhận ODO, mức xăng, tình trạng xe vào xưởng và tạo phiếu sửa chữa tại quầy.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('staff.intake.create') }}" class="btn btn-primary btn-sm rounded-pill">
                        <i class="bi bi-plus-circle me-1"></i>Tiếp nhận xe mới
                    </a>
                    <a href="{{ route('staff.queue.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-hourglass-split me-1"></i>Hàng chờ tiếp nhận
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="text-warning-emphasis fs-1 mb-3">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <h5 class="fw-bold mb-2">Sửa Chữa &amp; Kỹ Thuật</h5>
                <p class="text-muted small mb-4 flex-grow-1">
                    Nhận phụ trách xe, cập nhật tiến độ, chẩn đoán, xuất kho phụ tùng và thêm dịch vụ.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('staff.my-orders.index') }}" class="btn btn-warning text-dark btn-sm rounded-pill fw-semibold">
                        <i class="bi bi-clipboard-check me-1"></i>Phiếu của tôi
                    </a>
                    <a href="{{ route('staff.repair-orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-search me-1"></i>Tra cứu tất cả phiếu
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="text-success fs-1 mb-3">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <h5 class="fw-bold mb-2">Hóa Đơn &amp; Bàn Giao</h5>
                <p class="text-muted small mb-4 flex-grow-1">
                    Thu tiền hóa đơn (tiền mặt/chuyển khoản), in biên lai và xác nhận bàn giao xe an toàn.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('staff.invoices.index') }}" class="btn btn-success btn-sm rounded-pill">
                        <i class="bi bi-receipt me-1"></i>Hóa đơn &amp; Thanh toán
                    </a>
                    <a href="{{ route('staff.services-parts.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-tools me-1"></i>Tra cứu vật tư &amp; giá
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="text-info fs-1 mb-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5 class="fw-bold mb-2">Khách Hàng &amp; Xe</h5>
                <p class="text-muted small mb-4 flex-grow-1">
                    Quản lý danh sách khách hàng, tạo hồ sơ xe mới và hỗ trợ thủ tục chuyển chủ sở hữu.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('staff.customers.index') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                        <i class="bi bi-people me-1"></i>Khách hàng
                    </a>
                    <a href="{{ route('staff.vehicles.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-car-front me-1"></i>Phương tiện
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Hai bảng tác nghiệp thực tế tại xưởng --}}
<div class="row g-4">
    {{-- Cột trái: Phiếu tôi đang phụ trách --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary">
                    <i class="bi bi-wrench-adjustable me-2"></i>Phiếu tôi đang phụ trách
                </h6>
                <a href="{{ route('staff.my-orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Xem tất cả
                </a>
            </div>
            <div class="card-body p-0">
                @if($myRecentOrders->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-clipboard2-check fs-1 text-secondary d-block mb-2"></i>
                        <p class="mb-2">Bạn chưa có phiếu sửa chữa nào đang phụ trách.</p>
                        <a href="{{ route('staff.queue.index') }}" class="btn btn-sm btn-outline-warning text-dark fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Nhận phiếu từ hàng chờ
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Mã phiếu</th>
                                    <th>Phương tiện</th>
                                    <th>Trạng thái</th>
                                    <th class="text-end pe-3">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myRecentOrders as $order)
                                    <tr>
                                        <td class="ps-3">
                                            <a href="{{ route('staff.repair-orders.show', $order) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                                {{ $order->code }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($order->vehicle)
                                                <span class="badge bg-dark font-monospace">{{ $order->vehicle->license_plate }}</span>
                                                <span class="small text-muted ms-1">{{ $order->vehicle->brand }} {{ $order->vehicle->model }}</span>
                                            @else
                                                <span class="text-muted small">Chưa gán xe</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $order->statusBadgeClass() }}">
                                                {{ $order->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('staff.repair-orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                Chi tiết
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Cột phải: Xe mới trong hàng chờ tiếp nhận --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-warning-emphasis">
                    <i class="bi bi-hourglass-split me-2"></i>Xe trong hàng chờ tiếp nhận
                </h6>
                <a href="{{ route('staff.queue.index') }}" class="btn btn-sm btn-outline-warning text-dark fw-semibold rounded-pill px-3">
                    Xem hàng chờ
                </a>
            </div>
            <div class="card-body p-0">
                @if($queueOrders->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                        <p class="mb-2">Hàng chờ hiện tại đang trống.</p>
                        <a href="{{ route('staff.intake.create') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-plus-circle me-1"></i>Tiếp nhận xe mới vào xưởng
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Mã phiếu</th>
                                    <th>Phương tiện &amp; Khách</th>
                                    <th>Biên bản khám</th>
                                    <th class="text-end pe-3">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($queueOrders as $order)
                                    <tr>
                                        <td class="ps-3">
                                            <a href="{{ route('staff.repair-orders.show', $order) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                                {{ $order->code }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($order->vehicle)
                                                <span class="badge bg-dark font-monospace">{{ $order->vehicle->license_plate }}</span>
                                            @endif
                                            <div class="small text-muted mt-1">
                                                {{ $order->customer?->name ?? 'Khách vãng lai' }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($order->hasCompleteIntake())
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="bi bi-check2 me-1"></i>Đã đủ biên bản
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                    <i class="bi bi-exclamation-triangle me-1"></i>Chưa khám xe
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            @if(!$order->hasCompleteIntake())
                                                <a href="{{ route('staff.queue.intake', $order) }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                                                    Khám xe
                                                </a>
                                            @else
                                                <a href="{{ route('staff.repair-orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                    Chi tiết
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
