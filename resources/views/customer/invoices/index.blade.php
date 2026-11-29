@extends('layouts.customer')

@section('title', 'Hóa đơn dịch vụ của tôi - Gara Ô Tô')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-receipt text-primary me-2"></i>Hóa đơn dịch vụ của tôi</h4>
            <p class="text-muted small mb-0">Tra cứu danh sách hóa đơn, tình trạng thanh toán và tải bản in hóa đơn chi tiết</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('customer.repair-orders.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clipboard2-check me-1"></i>Phiếu sửa chữa của tôi
            </a>
            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-person-workspace me-1"></i>Khu vực của tôi
            </a>
        </div>
    </div>

    {{-- Bộ lọc trạng thái --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="btn-group btn-group-sm" role="group" aria-label="Lọc trạng thái">
                    <a href="{{ route('customer.invoices.index') }}"
                       class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                        Tất cả
                    </a>
                    <a href="{{ route('customer.invoices.index', ['status' => 'unpaid']) }}"
                       class="btn {{ request('status') === 'unpaid' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' }}">
                        <i class="bi bi-hourglass-split me-1"></i>Chưa thanh toán
                    </a>
                    <a href="{{ route('customer.invoices.index', ['status' => 'paid']) }}"
                       class="btn {{ request('status') === 'paid' ? 'btn-success fw-semibold' : 'btn-outline-secondary' }}">
                        <i class="bi bi-check-circle me-1"></i>Đã thanh toán
                    </a>
                </div>

                @if(request('status'))
                    <a href="{{ route('customer.invoices.index') }}" class="text-decoration-none text-muted small">
                        <i class="bi bi-x-circle me-1"></i>Xóa bộ lọc
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Danh sách hóa đơn --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            @if($invoices->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold mt-3 text-secondary">Chưa có hóa đơn nào</h5>
                    <p class="text-muted small mb-3">
                        @if(request('status'))
                            Không có hóa đơn nào phù hợp với bộ lọc hiện tại.
                        @else
                            Hóa đơn sẽ tự động được tạo khi xe của bạn hoàn thành dịch vụ sửa chữa hoặc bảo dưỡng.
                        @endif
                    </p>
                    <a href="{{ route('customer.repair-orders.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-search me-1"></i>Kiểm tra tiến độ phiếu sửa chữa
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 140px;">Mã hóa đơn</th>
                                <th>Phương tiện &amp; Phiếu</th>
                                <th>Ngày lập</th>
                                <th class="text-end">Tạm tính</th>
                                <th class="text-end">Tổng thanh toán</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end pe-3" style="width: 170px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                                @php
                                    $order = $invoice->repairOrder;
                                    $vehicle = $order?->vehicle;
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('customer.invoices.show', $invoice) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($vehicle)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-dark font-monospace">{{ $vehicle->license_plate }}</span>
                                                <span class="small fw-semibold text-dark">{{ $vehicle->brand }} {{ $vehicle->model }}</span>
                                            </div>
                                        @endif
                                        @if($order)
                                            <div class="small text-muted mt-1">
                                                Phiếu: <a href="{{ route('customer.repair-orders.show', $order) }}" class="text-muted text-decoration-underline">{{ $order->order_number }}</a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y H:i') : '—' }}
                                    </td>
                                    <td class="text-end small">
                                        {{ number_format($invoice->subtotal) }} đ
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold text-success fs-6">
                                            {{ number_format($invoice->total) }} đ
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $invoice->statusBadgeClass() }}">
                                            {{ $invoice->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('customer.invoices.show', $invoice) }}" class="btn btn-outline-primary" title="Xem chi tiết">
                                                <i class="bi bi-eye me-1"></i>Chi tiết
                                            </a>
                                            <a href="{{ route('customer.invoices.print', $invoice) }}" class="btn btn-outline-secondary" target="_blank" title="In hóa đơn">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($invoices->hasPages())
                    <div class="p-3 border-top">
                        {{ $invoices->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
