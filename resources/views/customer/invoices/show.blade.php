@extends('layouts.customer')
@section('title', 'Hóa đơn ' . $invoice->invoice_number)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            @if($invoice->repairOrder)
                <a href="{{ route('customer.repair-orders.show', $invoice->repairOrder) }}" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại phiếu sửa chữa
                </a>
            @endif
            <div class="d-flex align-items-center gap-3 mt-1">
                <h4 class="fw-bold mb-0">Hóa đơn: <span class="text-primary font-monospace">{{ $invoice->invoice_number }}</span></h4>
                <span class="badge {{ $invoice->statusBadgeClass() }} fs-6">
                    {{ $invoice->statusLabel() }}
                </span>
            </div>
            <div class="small text-muted mt-1">
                Ngày lập: {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y H:i') : '—' }}
            </div>
        </div>
        <div>
            <a href="{{ route('customer.invoices.print', $invoice) }}" class="btn btn-outline-primary" target="_blank">
                <i class="bi bi-printer me-1"></i>Xem & In hóa đơn
            </a>
        </div>
    </div>

    @if($invoice->isPaid())
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <h6 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Hóa đơn đã được thanh toán đầy đủ!</h6>
            <div class="small">Cảm ơn Quý khách đã hoàn tất thanh toán dịch vụ tại Gara.</div>
        </div>
    @else
        <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
            <h6 class="fw-bold mb-1"><i class="bi bi-hourglass-split me-2"></i>Hóa đơn đang chờ thanh toán</h6>
            <div class="small">Quý khách vui lòng thanh toán trực tiếp tại quầy thu ngân của Gara (tiền mặt hoặc chuyển khoản) trước khi nhận bàn giao xe.</div>
        </div>
    @endif

    <div class="row g-4">
        {{-- Bảng chi tiết dịch vụ & phụ tùng --}}
        <div class="col-lg-8">
            {{-- Dịch vụ --}}
            @if($invoice->repairOrder && $invoice->repairOrder->orderServices->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="bi bi-wrench-adjustable me-2"></i>Dịch vụ kỹ thuật
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 50px;">#</th>
                                        <th>Hạng mục dịch vụ</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th class="text-center" style="width: 80px;">SL</th>
                                        <th class="text-end pe-3" style="width: 150px;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->repairOrder->orderServices as $idx => $os)
                                        <tr>
                                            <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $os->service?->name ?? 'Dịch vụ' }}</div>
                                                @if($os->notes)
                                                    <small class="text-muted">{{ $os->notes }}</small>
                                                @endif
                                            </td>
                                            <td class="text-end font-monospace">{{ number_format($os->unit_price, 0, ',', '.') }} đ</td>
                                            <td class="text-center font-monospace">{{ $os->quantity }}</td>
                                            <td class="text-end pe-3 font-monospace fw-semibold">{{ number_format($os->subtotal, 0, ',', '.') }} đ</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Phụ tùng --}}
            @if($invoice->repairOrder && $invoice->repairOrder->orderParts->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="bi bi-gear-wide-connected me-2"></i>Phụ tùng & Vật tư thay thế
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 50px;">#</th>
                                        <th>Tên phụ tùng</th>
                                        <th>ĐVT</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th class="text-center" style="width: 80px;">SL</th>
                                        <th class="text-end pe-3" style="width: 150px;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->repairOrder->orderParts as $idx => $op)
                                        <tr>
                                            <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                            <td class="fw-semibold">{{ $op->part?->name ?? 'Phụ tùng' }}</td>
                                            <td>{{ $op->part?->unit }}</td>
                                            <td class="text-end font-monospace">{{ number_format($op->unit_price, 0, ',', '.') }} đ</td>
                                            <td class="text-center font-monospace">{{ $op->quantity }}</td>
                                            <td class="text-end pe-3 font-monospace fw-semibold">{{ number_format($op->subtotal, 0, ',', '.') }} đ</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Lịch sử thanh toán --}}
            @if($invoice->payments->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-success"><i class="bi bi-check-circle-fill me-2"></i>Giao dịch thanh toán đã ghi nhận</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Thời gian</th>
                                        <th>Phương thức</th>
                                        <th>Số tiền</th>
                                        <th>Mã GD</th>
                                        <th class="pe-3">Người thanh toán</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->payments as $p)
                                        <tr>
                                            <td class="ps-3 small font-monospace">{{ $p->paid_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ $p->paymentMethodLabel() }}
                                                </span>
                                            </td>
                                            <td class="font-monospace fw-bold text-success">{{ number_format($p->amount, 0, ',', '.') }} đ</td>
                                            <td class="font-monospace small">{{ $p->transaction_code ?? '—' }}</td>
                                            <td class="pe-3 small">{{ $p->payer_name ?? $invoice->repairOrder?->customer?->name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Cột phải: Bảng kê chi phí tổng --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt me-2"></i>Tổng kết hóa đơn</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Tiền dịch vụ & phụ tùng:</span>
                        <strong class="font-monospace">{{ number_format($invoice->subtotal, 0, ',', '.') }} đ</strong>
                    </div>

                    @if($invoice->discount > 0)
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-danger">Chiết khấu giảm giá:</span>
                            <strong class="font-monospace text-danger">-{{ number_format($invoice->discount, 0, ',', '.') }} đ</strong>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Thuế VAT ({{ $invoice->tax_rate }}%):</span>
                        <strong class="font-monospace">{{ number_format($invoice->tax, 0, ',', '.') }} đ</strong>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-6">TỔNG THANH TOÁN:</span>
                        <span class="fs-4 fw-bold text-primary font-monospace">{{ number_format($invoice->total, 0, ',', '.') }} đ</span>
                    </div>

                    <div class="mt-4 pt-2 border-top">
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Xe:</dt>
                            <dd class="col-7 font-monospace fw-bold text-primary">{{ $invoice->repairOrder?->vehicle?->license_plate }}</dd>
                            <dt class="col-5 text-muted">Phiếu:</dt>
                            <dd class="col-7 font-monospace">{{ $invoice->repairOrder?->code }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
