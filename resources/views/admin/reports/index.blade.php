@extends('layouts.admin')

@section('title', 'Báo cáo Thống kê Quản trị')

@push('styles')
<style>
@media print {
    .admin-sidebar, .admin-topbar, .btn-print, .filter-card, .pagination, .no-print {
        display: none !important;
    }
    .admin-wrapper {
        margin-left: 0 !important;
    }
    body {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
        break-inside: avoid;
    }
}
</style>
@endpush

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-danger mb-2 text-uppercase">Báo cáo Quản trị Doanh nghiệp</span>
                    <h2 class="fw-bold mb-1">Báo cáo Thống kê Doanh thu &amp; Vận hành Gara</h2>
                    <p class="text-white-50 mb-0">Tổng hợp số liệu doanh thu thực thu, cơ cấu dịch vụ/phụ tùng và hiệu suất tiếp nhận xe</p>
                </div>
                <div class="d-flex flex-wrap gap-2 no-print">
                    <button type="button" class="btn btn-light fw-semibold btn-print" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> In báo cáo
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">
                        <i class="bi bi-arrow-left me-1"></i> Về bàn làm việc
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bộ lọc khoảng ngày -->
<div class="row g-3 mb-4 filter-card">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3">
                <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                        <i class="bi bi-funnel-fill text-primary"></i>
                        <span class="fw-bold text-dark small text-uppercase">Bộ lọc báo cáo:</span>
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
                            <i class="bi bi-search me-1"></i> Xem báo cáo
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm" title="Xóa bộ lọc">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- KHỐI CHỈ SỐ TỔNG HỢP -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-top border-4 border-success h-100">
            <span class="text-muted small fw-semibold text-uppercase">Doanh thu trong kỳ</span>
            <h3 class="fw-bold my-1 text-success">{{ number_format($revenueSummary['period'], 0, ',', '.') }} đ</h3>
            <small class="text-muted">{{ $revenueSummary['payments_count'] }} giao dịch thanh toán thành công</small>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-top border-4 border-primary h-100">
            <span class="text-muted small fw-semibold text-uppercase">Tiền công dịch vụ</span>
            <h3 class="fw-bold my-1 text-primary">{{ number_format($revenueStructure['services_revenue'], 0, ',', '.') }} đ</h3>
            <small class="text-muted">Chiếm {{ $revenueStructure['services_percentage'] }}% cơ cấu doanh thu</small>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-top border-4 border-warning h-100">
            <span class="text-muted small fw-semibold text-uppercase">Tiền phụ tùng thay thế</span>
            <h3 class="fw-bold my-1 text-warning-emphasis">{{ number_format($revenueStructure['parts_revenue'], 0, ',', '.') }} đ</h3>
            <small class="text-muted">Chiếm {{ $revenueStructure['parts_percentage'] }}% cơ cấu doanh thu</small>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-top border-4 border-info h-100">
            <span class="text-muted small fw-semibold text-uppercase">Số xe tiếp nhận</span>
            <h3 class="fw-bold my-1 text-info">{{ $intakeStats['vehicles_count'] }} <span class="fs-6 text-muted">xe</span></h3>
            <small class="text-muted">Từ {{ $intakeStats['orders_count'] }} phiếu tiếp nhận sửa chữa</small>
        </div>
    </div>
</div>

<!-- 1. BẢNG DOANH THU CHI TIẾT THEO MỐC THỜI GIAN -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar3-range text-primary me-2"></i> 1. Bảng Kê Doanh thu Chi tiết theo Thời gian
                    </h5>
                    <small class="text-muted">Chỉ tính trên hóa đơn đã thanh toán (paid), theo ngày thanh toán thực tế của thanh toán (paid_at)</small>
                </div>
                <span class="badge bg-secondary-subtle text-secondary">
                    Chế độ: {{ match($periodType) { 'month' => 'Theo tháng', 'week' => 'Theo tuần', default => 'Theo ngày' } }}
                </span>
            </div>
            <div class="card-body p-4 pt-2">
                @if($revenueTimeline->isEmpty())
                    <div class="text-center py-4 text-muted">
                        Không có số liệu doanh thu trong khoảng thời gian này.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Mốc thời gian</th>
                                    @if($periodType === 'week')
                                        <th>Khoảng ngày</th>
                                    @endif
                                    <th class="text-center">Số lượt thanh toán</th>
                                    <th class="text-end">Doanh thu</th>
                                    <th class="text-end">Tỷ trọng (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalPeriodRevenue = $revenueSummary['period'] > 0 ? $revenueSummary['period'] : 1; @endphp
                                @foreach($revenueTimeline as $idx => $row)
                                    @php
                                        $rowAmount = (float) $row->total_amount;
                                        $sharePct = round(($rowAmount / $totalPeriodRevenue) * 100, 1);
                                    @endphp
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $row->period_label ?? $row->period_key }}</td>
                                        @if($periodType === 'week')
                                            <td class="small text-muted">{{ $row->start_date }} <i class="bi bi-arrow-right mx-1"></i> {{ $row->end_date }}</td>
                                        @endif
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ $row->payment_count }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            {{ number_format($rowAmount, 0, ',', '.') }} đ
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-success-subtle text-success">{{ $sharePct }}%</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="{{ $periodType === 'week' ? 3 : 2 }}">Tổng cộng</td>
                                    <td class="text-center">{{ $revenueSummary['payments_count'] }}</td>
                                    <td class="text-end text-success">{{ number_format($revenueSummary['period'], 0, ',', '.') }} đ</td>
                                    <td class="text-end">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- 2. CƠ CẤU DOANH THU & PHÂN BỐ TRẠNG THÁI PHIẾU -->
<div class="row g-4 mb-4">
    <!-- Cơ cấu doanh thu -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-pie-chart text-info me-2"></i> 2. Cơ cấu Doanh thu (Tiền công vs Phụ tùng)
                </h5>
                <small class="text-muted">Phân bổ nguồn thu giữa dịch vụ kỹ thuật và phụ tùng thay thế</small>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Khoản mục</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-end">Tỷ trọng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="d-inline-block rounded-circle bg-primary me-2" style="width: 10px; height: 10px;"></span>
                                    <span class="fw-semibold">Tiền công dịch vụ sửa chữa</span>
                                </td>
                                <td class="text-end fw-bold text-primary">{{ number_format($revenueStructure['services_revenue'], 0, ',', '.') }} đ</td>
                                <td class="text-end fw-semibold">{{ $revenueStructure['services_percentage'] }}%</td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="d-inline-block rounded-circle bg-warning me-2" style="width: 10px; height: 10px;"></span>
                                    <span class="fw-semibold">Tiền linh kiện, phụ tùng</span>
                                </td>
                                <td class="text-end fw-bold text-warning-emphasis">{{ number_format($revenueStructure['parts_revenue'], 0, ',', '.') }} đ</td>
                                <td class="text-end fw-semibold">{{ $revenueStructure['parts_percentage'] }}%</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>Tổng tạm tính trước thuế &amp; giảm giá</td>
                                <td class="text-end">{{ number_format($revenueStructure['subtotal'], 0, ',', '.') }} đ</td>
                                <td class="text-end">100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-3">
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $revenueStructure['services_percentage'] }}%" title="Dịch vụ {{ $revenueStructure['services_percentage'] }}%"></div>
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $revenueStructure['parts_percentage'] }}%" title="Phụ tùng {{ $revenueStructure['parts_percentage'] }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>Dịch vụ: {{ $revenueStructure['services_percentage'] }}%</span>
                        <span>Phụ tùng: {{ $revenueStructure['parts_percentage'] }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Phân bố trạng thái phiếu -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-kanban text-secondary me-2"></i> 3. Thống kê Phiếu theo Trạng thái (Kể cả đã hủy)
                </h5>
                <small class="text-muted">Tổng số phiếu tiếp nhận trong kỳ: {{ $statusBreakdown['total'] }}</small>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Trạng thái phiếu</th>
                                <th class="text-center">Số lượng phiếu</th>
                                <th class="text-end">Tỷ trọng (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statusBreakdown['by_status'] as $st)
                                <tr>
                                    <td>
                                        <span class="badge {{ $st['badge'] }} px-2 py-1">{{ $st['label'] }}</span>
                                    </td>
                                    <td class="text-center fw-bold">{{ $st['count'] }}</td>
                                    <td class="text-end text-muted">{{ $st['percentage'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>Tổng cộng</td>
                                <td class="text-center">{{ $statusBreakdown['total'] }}</td>
                                <td class="text-end">100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. TOP DỊCH VỤ VÀ PHỤ TÙNG SỬ DỤNG NHIỀU NHẤT -->
<div class="row g-4 mb-4">
    <!-- Top 10 Dịch vụ -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-wrench text-success me-2"></i> 4. Top Dịch vụ Sử dụng Nhiều nhất
                </h5>
                <small class="text-muted">Thống kê theo tổng số lượng dịch vụ thực hiện trong các phiếu tiếp nhận</small>
            </div>
            <div class="card-body p-4 pt-2">
                @if($topServices->isEmpty())
                    <div class="text-center py-4 text-muted">
                        Chưa có dịch vụ nào trong kỳ.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tên dịch vụ</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá niêm yết</th>
                                    <th class="text-end">Doanh thu tạm tính</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topServices as $idx => $s)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $s->name }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary">{{ $s->total_quantity }}</span>
                                        </td>
                                        <td class="text-end">{{ number_format($s->price, 0, ',', '.') }} đ</td>
                                        <td class="text-end fw-bold text-dark">{{ number_format($s->total_revenue, 0, ',', '.') }} đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Top 10 Phụ tùng -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-gear-fill text-warning me-2"></i> 5. Top Phụ tùng Xuất Dùng Nhiều nhất
                </h5>
                <small class="text-muted">Thống kê theo tổng số lượng phụ tùng thực tế xuất vào phiếu sửa chữa</small>
            </div>
            <div class="card-body p-4 pt-2">
                @if($topParts->isEmpty())
                    <div class="text-center py-4 text-muted">
                        Chưa có phụ tùng nào được xuất dùng trong kỳ.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Mã &amp; Tên phụ tùng</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Doanh thu tạm tính</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topParts as $idx => $p)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $p->name }}</div>
                                            <small class="text-muted font-monospace">{{ $p->code }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning-subtle text-warning-emphasis">{{ $p->total_quantity }} {{ $p->unit }}</span>
                                        </td>
                                        <td class="text-end">{{ number_format($p->price, 0, ',', '.') }} đ</td>
                                        <td class="text-end fw-bold text-dark">{{ number_format($p->total_revenue, 0, ',', '.') }} đ</td>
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

<!-- 5. PHỤ TÙNG CẢNH BÁO TỒN KHO THẤP -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> 6. Báo cáo Phụ tùng Tồn kho Thấp cần Bổ sung
                </h5>
                <small class="text-muted">Các mặt hàng có số lượng tồn kho hiện tại &le; mức tồn kho tối thiểu</small>
            </div>
            <div class="card-body p-4 pt-2">
                @if($lowStockParts->isEmpty())
                    <div class="alert alert-success mb-0 rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Hiện tại kho hoạt động an toàn, không có phụ tùng nào dưới ngưỡng tồn tối thiểu.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã phụ tùng</th>
                                    <th>Tên phụ tùng</th>
                                    <th>Danh mục</th>
                                    <th class="text-center">Đơn vị tính</th>
                                    <th class="text-center">Lượng tồn thực tế</th>
                                    <th class="text-center">Ngưỡng tối thiểu</th>
                                    <th class="text-end">Đơn giá bán</th>
                                    <th class="text-center">Mức độ cảnh báo</th>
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
                                                <span class="badge bg-danger">Hết hàng</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Cần nhập thêm</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($lowStockParts->hasPages())
                        <div class="mt-3 d-flex justify-content-end no-print">
                            {{ $lowStockParts->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
