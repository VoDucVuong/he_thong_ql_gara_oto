@extends('layouts.admin')

@section('title', 'Bàn làm việc Quản trị viên')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-danger mb-2 text-uppercase">Khu vực Quản trị (Admin)</span>
                    <h2 class="fw-bold mb-1">Xin chào, {{ auth()->user()->name }}!</h2>
                    <p class="text-white-50 mb-0">Hệ thống báo cáo chỉ số tài chính, kho vận và điều hành gara ô tô</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-light fw-semibold">
                        <i class="bi bi-bar-chart-line me-1"></i> Báo cáo chuyên sâu
                    </a>
                    <a href="{{ route('admin.staffs.index') }}" class="btn btn-warning fw-semibold text-dark">
                        <i class="bi bi-people-fill me-1"></i> Quản lý Nhân sự
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bộ lọc khoảng ngày & chu kỳ thống kê -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                        <i class="bi bi-funnel-fill text-primary"></i>
                        <span class="fw-bold text-dark small text-uppercase">Bộ lọc khoảng ngày:</span>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted">Từ ngày</span>
                            <input type="date" name="from_date" class="form-control" value="{{ $fromDate ?? '' }}">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted">Đến ngày</span>
                            <input type="date" name="to_date" class="form-control" value="{{ $toDate ?? '' }}">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted">Chu kỳ</span>
                            <select name="period_type" class="form-select">
                                <option value="day" {{ ($periodType ?? 'day') === 'day' ? 'selected' : '' }}>Theo ngày</option>
                                <option value="week" {{ ($periodType ?? '') === 'week' ? 'selected' : '' }}>Theo tuần</option>
                                <option value="month" {{ ($periodType ?? '') === 'month' ? 'selected' : '' }}>Theo tháng</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
                            <i class="bi bi-search me-1"></i> Lọc dữ liệu
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm" title="Xóa bộ lọc">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                    <!-- Preset nút chọn nhanh -->
                    <div class="col-12 col-md-auto ms-md-auto d-flex flex-wrap gap-1">
                        @php
                            $todayStr = now()->toDateString();
                            $sevenDaysAgo = now()->subDays(6)->toDateString();
                            $startMonth = now()->startOfMonth()->toDateString();
                        @endphp
                        <a href="{{ route('admin.dashboard', ['from_date' => $todayStr, 'to_date' => $todayStr, 'period_type' => $periodType]) }}"
                           class="btn btn-sm btn-outline-dark {{ $fromDate === $todayStr && $toDate === $todayStr ? 'active' : '' }}">
                            Hôm nay
                        </a>
                        <a href="{{ route('admin.dashboard', ['from_date' => $sevenDaysAgo, 'to_date' => $todayStr, 'period_type' => $periodType]) }}"
                           class="btn btn-sm btn-outline-dark {{ $fromDate === $sevenDaysAgo && $toDate === $todayStr ? 'active' : '' }}">
                            7 ngày qua
                        </a>
                        <a href="{{ route('admin.dashboard', ['from_date' => $startMonth, 'to_date' => $todayStr, 'period_type' => $periodType]) }}"
                           class="btn btn-sm btn-outline-dark {{ $fromDate === $startMonth && $toDate === $todayStr ? 'active' : '' }}">
                            Tháng này
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4 THẺ CHỈ SỐ KPI TỔNG QUAN -->
<div class="row g-3 mb-4">
    <!-- Thẻ 1: Doanh thu thực thu -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-success">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Doanh thu trong kỳ</span>
                    <div class="bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 text-success">{{ number_format($revenueSummary['period'], 0, ',', '.') }} <span class="fs-6 text-muted">đ</span></h3>
                <div class="small text-muted border-top pt-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span>Hôm nay:</span>
                        <span class="fw-semibold text-dark">{{ number_format($revenueSummary['today'], 0, ',', '.') }} đ</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tháng này:</span>
                        <span class="fw-semibold text-dark">{{ number_format($revenueSummary['this_month'], 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ 2: Tiếp nhận xưởng -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-primary">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Tiếp nhận xưởng</span>
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-clipboard2-pulse fs-5"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-primary">{{ $intakeStats['orders_count'] }}</h3>
                    <span class="text-muted small">phiếu tiếp nhận</span>
                </div>
                <div class="small text-muted border-top pt-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span>Số xe tiếp nhận:</span>
                        <span class="fw-semibold text-dark">{{ $intakeStats['vehicles_count'] }} xe</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Khách hàng:</span>
                        <span class="fw-semibold text-dark">{{ $intakeStats['customers_count'] }} người</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ 3: Đang xử lý trong xưởng -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-warning">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Đang xử lý tại xưởng</span>
                    <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                        <i class="bi bi-gear-wide-connected fs-5"></i>
                    </div>
                </div>
                @php
                    $inProgressCount = $statusBreakdown['by_status']['in_progress']['count'] ?? 0;
                    $waitingPartsCount = $statusBreakdown['by_status']['waiting_parts']['count'] ?? 0;
                    $activeRepairCount = $inProgressCount + $waitingPartsCount;
                @endphp
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-warning-emphasis">{{ $activeRepairCount }}</h3>
                    <span class="text-muted small">phiếu đang sửa</span>
                </div>
                <div class="small text-muted border-top pt-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span>Đang sửa chữa:</span>
                        <span class="fw-semibold text-primary">{{ $inProgressCount }} phiếu</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Chờ phụ tùng:</span>
                        <span class="fw-semibold text-warning-emphasis">{{ $waitingPartsCount }} phiếu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ 4: Cảnh báo phụ tùng tồn thấp -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 {{ $lowStockCount > 0 ? 'border-danger' : 'border-secondary' }}">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Cảnh báo tồn kho</span>
                    <div class="{{ $lowStockCount > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }} p-2 rounded-3">
                        <i class="bi bi-exclamation-octagon fs-5"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <h3 class="fw-bold mb-0 {{ $lowStockCount > 0 ? 'text-danger' : 'text-secondary' }}">{{ $lowStockCount }}</h3>
                    <span class="text-muted small">mục cần nhập thêm</span>
                </div>
                <div class="small text-muted border-top pt-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span>Tồn kho an toàn:</span>
                        <span class="badge {{ $lowStockCount > 0 ? 'bg-danger' : 'bg-success' }}">
                            {{ $lowStockCount > 0 ? 'Cần nhập hàng' : 'Bình thường' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <a href="#lowStockSection" class="text-decoration-none small text-primary fw-semibold">
                            Xem danh sách phụ tùng <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BIỂU ĐỒ & CƠ CẤU DOANH THU -->
<div class="row g-4 mb-4">
    <!-- Biểu đồ doanh thu theo chu kỳ -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-graph-up text-primary me-2"></i> Xu hướng Doanh thu (Hóa đơn đã thanh toán)
                    </h5>
                    <small class="text-muted">Căn cứ theo ngày thanh toán thực tế của khách hàng</small>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ match($periodType) { 'month' => 'Theo tháng', 'week' => 'Theo tuần', default => 'Theo ngày' } }}
                </span>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                @if($revenueTimeline->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                        Không có dữ liệu doanh thu trong khoảng thời gian đã chọn.
                    </div>
                @else
                    <div style="height: 280px; position: relative;">
                        <canvas id="revenueTimelineChart"></canvas>
                    </div>

                    <!-- Bảng tóm tắt các mốc gần nhất -->
                    <div class="table-responsive mt-3 border rounded-3">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Mốc thời gian</th>
                                    <th class="text-center">Số lượt thanh toán</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($revenueTimeline->take(5) as $point)
                                    <tr>
                                        <td class="fw-semibold">{{ $point->period_label ?? $point->period_key }}</td>
                                        <td class="text-center">{{ $point->payment_count }}</td>
                                        <td class="text-end fw-bold text-success">{{ number_format($point->total_amount, 0, ',', '.') }} đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cơ cấu doanh thu: Dịch vụ vs Phụ tùng -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-pie-chart text-info me-2"></i> Cơ cấu Doanh thu
                </h5>
                <small class="text-muted">Tiền công dịch vụ vs Tiền phụ tùng</small>
            </div>
            <div class="card-body px-4 pb-4 pt-3 d-flex flex-column justify-content-between">
                @if($revenueStructure['subtotal'] <= 0)
                    <div class="text-center py-5 text-muted my-auto">
                        <i class="bi bi-pie-chart fs-1 d-block mb-2 text-secondary"></i>
                        Chưa có dữ liệu cơ cấu doanh thu.
                    </div>
                @else
                    <div style="height: 200px; position: relative;" class="my-auto">
                        <canvas id="revenueStructureChart"></canvas>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <!-- Tiền công dịch vụ -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block rounded-circle" style="width: 12px; height: 12px; background-color: #0d6efd;"></span>
                                <span class="small fw-semibold">Tiền công dịch vụ:</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-dark small">{{ number_format($revenueStructure['services_revenue'], 0, ',', '.') }} đ</span>
                                <span class="badge bg-primary-subtle text-primary ms-1">{{ $revenueStructure['services_percentage'] }}%</span>
                            </div>
                        </div>
                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $revenueStructure['services_percentage'] }}%"></div>
                        </div>

                        <!-- Tiền phụ tùng -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block rounded-circle" style="width: 12px; height: 12px; background-color: #fd7e14;"></span>
                                <span class="small fw-semibold">Tiền linh kiện &amp; phụ tùng:</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-dark small">{{ number_format($revenueStructure['parts_revenue'], 0, ',', '.') }} đ</span>
                                <span class="badge bg-warning-subtle text-warning-emphasis ms-1">{{ $revenueStructure['parts_percentage'] }}%</span>
                            </div>
                        </div>
                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $revenueStructure['parts_percentage'] }}%"></div>
                        </div>

                        <div class="p-2 rounded-3 bg-light text-muted small d-flex justify-content-between">
                            <span>Tổng tạm tính trước thuế/giảm giá:</span>
                            <span class="fw-bold text-dark">{{ number_format($revenueStructure['subtotal'], 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- TRẠNG THÁI PHIẾU & TOP DỊCH VỤ / PHỤ TÙNG -->
<div class="row g-4 mb-4">
    <!-- Phân bố phiếu theo 6 trạng thái -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-kanban text-secondary me-2"></i> Trạng thái Phiếu Sửa chữa
                </h5>
                <small class="text-muted">Tổng cộng {{ $statusBreakdown['total'] }} phiếu tiếp nhận</small>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                <div class="list-group list-group-flush">
                    @foreach($statusBreakdown['by_status'] as $statusKey => $st)
                        <div class="list-group-item px-0 py-2 border-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge {{ $st['badge'] }} px-2 py-1">{{ $st['label'] }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold text-dark">{{ $st['count'] }}</span>
                                    <span class="text-muted small">({{ $st['percentage'] }}%)</span>
                                </div>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-{{ $st['color'] }}" role="progressbar" style="width: {{ $st['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 dịch vụ sử dụng nhiều -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-wrench-adjustable text-success me-2"></i> Top Dịch vụ Dùng Nhiều
                </h5>
                <small class="text-muted">Xếp theo số lượt &amp; số lượng thực hiện</small>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                @if($topServices->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-tools fs-1 d-block mb-2 text-secondary"></i>
                        Chưa có dịch vụ nào phát sinh trong kỳ.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Dịch vụ</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topServices as $service)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark text-truncate" style="max-width: 140px;" title="{{ $service->name }}">
                                                {{ $service->name }}
                                            </div>
                                            <small class="text-muted">{{ number_format($service->price, 0, ',', '.') }} đ</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary">{{ $service->total_quantity }} lượt</span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            {{ number_format($service->total_revenue, 0, ',', '.') }} đ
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

    <!-- Top 5 phụ tùng sử dụng nhiều -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-gear-fill text-warning me-2"></i> Top Phụ tùng Xuất Kho
                </h5>
                <small class="text-muted">Xếp theo tổng số lượng phụ tùng đã dùng</small>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                @if($topParts->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-box fs-1 d-block mb-2 text-secondary"></i>
                        Chưa có phụ tùng nào được xuất dùng trong kỳ.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Phụ tùng</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topParts as $part)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark text-truncate" style="max-width: 140px;" title="{{ $part->name }}">
                                                {{ $part->name }}
                                            </div>
                                            <small class="text-muted">{{ $part->code }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                {{ $part->total_quantity }} {{ $part->unit }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            {{ number_format($part->total_revenue, 0, ',', '.') }} đ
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

<!-- BẢNG CẢNH BÁO TỒN KHO THẤP -->
<div class="row g-4 mb-4" id="lowStockSection">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 border-start border-4 {{ $lowStockCount > 0 ? 'border-danger' : 'border-success' }}">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Cảnh báo Phụ tùng Tồn kho thấp
                    </h5>
                    <small class="text-muted">Danh sách phụ tùng đang hoạt động có lượng tồn kho đạt hoặc thấp hơn mức an toàn</small>
                </div>
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-in-down me-1"></i> Quản lý nhập kho
                </a>
            </div>
            <div class="card-body p-4 pt-2">
                @if($lowStockParts->isEmpty())
                    <div class="alert alert-success d-flex align-items-center mb-0 rounded-3">
                        <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                        <div>
                            <strong>Kho hoạt động tốt!</strong> Tất cả phụ tùng đang hoạt động đều duy trì mức tồn trên ngưỡng cảnh báo an toàn.
                        </div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã phụ tùng</th>
                                    <th>Tên phụ tùng</th>
                                    <th>Danh mục</th>
                                    <th class="text-center">Đơn vị</th>
                                    <th class="text-center">Tồn hiện tại</th>
                                    <th class="text-center">Tồn tối thiểu</th>
                                    <th class="text-end">Đơn giá bán</th>
                                    <th class="text-center">Tình trạng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockParts as $part)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border font-monospace">{{ $part->code }}</span></td>
                                        <td class="fw-semibold text-dark">{{ $part->name }}</td>
                                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $part->category }}</span></td>
                                        <td class="text-center">{{ $part->unit }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-danger fs-6 px-3">{{ $part->stock_quantity }}</span>
                                        </td>
                                        <td class="text-center text-muted fw-semibold">{{ $part->minimum_stock }}</td>
                                        <td class="text-end fw-semibold">{{ number_format($part->price, 0, ',', '.') }} đ</td>
                                        <td class="text-center">
                                            @if($part->stock_quantity <= 0)
                                                <span class="badge bg-danger text-white">Hết hàng</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($lowStockParts->hasPages())
                        <div class="mt-3 d-flex justify-content-end">
                            {{ $lowStockParts->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<!-- PHIẾU TIẾP NHẬN GẦN ĐÂY -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-primary me-2"></i> Phiếu Sửa chữa Gần đây
                    </h5>
                    <small class="text-muted">Danh sách phiếu tiếp nhận với đầy đủ thông tin xe, khách hàng và hóa đơn</small>
                </div>
                <a href="{{ route('admin.repair-orders.index') }}" class="btn btn-sm btn-outline-secondary">
                    Xem tất cả <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-4 pt-2">
                @if($recentOrders->isEmpty())
                    <div class="text-center py-4 text-muted">
                        Chưa có phiếu sửa chữa nào trong giai đoạn này.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã phiếu</th>
                                    <th>Biển số xe</th>
                                    <th>Khách hàng</th>
                                    <th>Kỹ thuật viên</th>
                                    <th>Ngày tiếp nhận</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-end">Hóa đơn</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.repair-orders.show', $order) }}" class="fw-bold text-decoration-none">
                                                {{ $order->code }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark font-monospace">{{ $order->vehicle->license_plate ?? '—' }}</span>
                                            <div class="small text-muted">{{ $order->vehicle->brand ?? '' }} {{ $order->vehicle->model ?? '' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $order->customer->name ?? '—' }}</div>
                                            <small class="text-muted">{{ $order->customer->phone ?? '' }}</small>
                                        </td>
                                        <td>
                                            {{ $order->technician->name ?? 'Chưa chỉ định' }}
                                        </td>
                                        <td class="small text-muted">
                                            {{ $order->received_at ? $order->received_at->format('d/m/Y H:i') : '—' }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $order->statusBadgeClass() }}">
                                                {{ $order->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if($order->invoice)
                                                <div class="fw-bold text-dark">{{ number_format($order->invoice->total, 0, ',', '.') }} đ</div>
                                                <span class="badge {{ $order->invoice->statusBadgeClass() }} small" style="font-size: 0.7rem;">
                                                    {{ $order->invoice->statusLabel() }}
                                                </span>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.repair-orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($recentOrders->hasPages())
                        <div class="mt-3 d-flex justify-content-end">
                            {{ $recentOrders->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Chart Xu hướng Doanh thu
    const timelineCtx = document.getElementById('revenueTimelineChart');
    if (timelineCtx) {
        @php
            $timelineLabels = $revenueTimeline->map(fn($item) => $item->period_label ?? $item->period_key)->reverse()->values();
            $timelineData = $revenueTimeline->map(fn($item) => (float)$item->total_amount)->reverse()->values();
        @endphp

        new Chart(timelineCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($timelineLabels) !!},
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: {!! json_encode($timelineData) !!},
                    backgroundColor: 'rgba(15, 43, 72, 0.85)',
                    borderColor: '#0f2b48',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Chart Cơ cấu Doanh thu (Dịch vụ vs Phụ tùng)
    const structureCtx = document.getElementById('revenueStructureChart');
    if (structureCtx) {
        const servicesRev = {{ $revenueStructure['services_revenue'] ?? 0 }};
        const partsRev = {{ $revenueStructure['parts_revenue'] ?? 0 }};

        new Chart(structureCtx, {
            type: 'doughnut',
            data: {
                labels: ['Tiền công dịch vụ', 'Tiền phụ tùng'],
                datasets: [{
                    data: [servicesRev, partsRev],
                    backgroundColor: ['#0d6efd', '#fd7e14'],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const val = context.parsed;
                                return ' ' + context.label + ': ' + new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(val);
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
