<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn {{ $invoice->invoice_number }} - Gara Ô tô</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #212529;
        }
        .invoice-box {
            max-width: 850px;
            margin: 20px auto;
            padding: 30px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .table-items th {
            background-color: #f1f3f5 !important;
        }
        @media (max-width: 575.98px) {
            .invoice-box {
                margin: 10px;
                padding: 16px;
            }
        }
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }
            body {
                background: #fff;
                padding: 0;
                font-size: 13px;
            }
            .invoice-box {
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
                border-radius: 0;
            }
            .table-responsive {
                overflow: visible !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container my-3 no-print">
        <div class="d-flex justify-content-between align-items-center">
            <button onclick="window.history.back()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </button>
            <button onclick="window.print()" class="btn btn-primary btn-sm px-4">
                <i class="bi bi-printer me-1"></i>In hóa đơn
            </button>
        </div>
    </div>

    <div class="invoice-box">
        {{-- Header Gara & Hóa đơn --}}
        <div class="row g-3 pb-3 mb-3 border-bottom align-items-center">
            <div class="col-12 col-sm-7">
                <h3 class="fw-bold text-primary mb-1 fs-4"><i class="bi bi-wrench-adjustable-circle me-2"></i>{{ config('gara.name') }}</h3>
                <div class="small text-muted">{{ config('gara.tagline') }}</div>
                <div class="small text-muted">Địa chỉ: {{ config('gara.address') }}</div>
                <div class="small text-muted">Hotline: {{ config('gara.hotline') }} | Email: {{ config('gara.email') }}</div>
            </div>
            <div class="col-12 col-sm-5 text-sm-end">
                <h4 class="fw-bold mb-1 text-dark fs-5">HÓA ĐƠN DỊCH VỤ</h4>
                <div class="font-monospace fw-bold fs-6 text-primary">{{ $invoice->invoice_number }}</div>
                <div class="small text-muted">Ngày lập: {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y H:i') : now()->format('d/m/Y') }}</div>
                <div class="mt-2">
                    <span class="badge {{ $invoice->statusBadgeClass() }} px-3 py-2 fs-6">
                        {{ $invoice->statusLabel() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Thông tin Khách hàng & Xe --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6">
                <h6 class="fw-bold text-secondary text-uppercase small mb-2">Khách hàng</h6>
                <div class="fw-bold">{{ $invoice->repairOrder?->customer?->name }}</div>
                <div class="small text-muted">Mã khách hàng: {{ $invoice->repairOrder?->customer?->code }}</div>
                <div class="small text-muted">Số điện thoại: {{ $invoice->repairOrder?->customer?->phone }}</div>
                @if($invoice->repairOrder?->customer?->address)
                    <div class="small text-muted">Địa chỉ: {{ $invoice->repairOrder->customer->address }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-6">
                <h6 class="fw-bold text-secondary text-uppercase small mb-2">Thông tin xe & Phiếu sửa chữa</h6>
                <div>Biển số: <strong class="text-primary font-monospace fs-6">{{ $invoice->repairOrder?->vehicle?->license_plate }}</strong></div>
                <div class="small text-muted">Hiệu xe: {{ $invoice->repairOrder?->vehicle?->brand }} {{ $invoice->repairOrder?->vehicle?->model }} ({{ $invoice->repairOrder?->vehicle?->year }})</div>
                <div class="small text-muted">Số ODO tiếp nhận: {{ $invoice->repairOrder?->odometer_in ? number_format($invoice->repairOrder->odometer_in) . ' km' : '—' }}</div>
                <div class="small text-muted">Mã phiếu sửa chữa: <span class="font-monospace fw-semibold">{{ $invoice->repairOrder?->code }}</span></div>
            </div>
        </div>

        {{-- Bảng Dịch vụ --}}
        @if($invoice->repairOrder && $invoice->repairOrder->orderServices->isNotEmpty())
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-wrench me-1 text-primary"></i>1. Dịch vụ kỹ thuật thực hiện</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle table-items mb-3">
                    <thead>
                        <tr class="small text-secondary">
                            <th class="text-center" style="width: 40px;">STT</th>
                            <th>Tên dịch vụ</th>
                            <th class="text-center" style="width: 70px;">SL</th>
                            <th class="text-end" style="width: 140px;">Đơn giá (đ)</th>
                            <th class="text-end" style="width: 150px;">Thành tiền (đ)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->repairOrder->orderServices as $idx => $os)
                            <tr>
                                <td class="text-center small">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $os->service?->name ?? 'Dịch vụ' }}</div>
                                    @if($os->notes)
                                        <small class="text-muted d-block">{{ $os->notes }}</small>
                                    @endif
                                </td>
                                <td class="text-center font-monospace">{{ $os->quantity }}</td>
                                <td class="text-end font-monospace">{{ number_format($os->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end font-monospace fw-semibold">{{ number_format($os->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Bảng Phụ tùng --}}
        @if($invoice->repairOrder && $invoice->repairOrder->orderParts->isNotEmpty())
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-gear me-1 text-primary"></i>2. Phụ tùng & Vật tư thay thế</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle table-items mb-3">
                    <thead>
                        <tr class="small text-secondary">
                            <th class="text-center" style="width: 40px;">STT</th>
                            <th style="width: 110px;">Mã PT</th>
                            <th>Tên phụ tùng</th>
                            <th class="text-center" style="width: 60px;">ĐVT</th>
                            <th class="text-center" style="width: 60px;">SL</th>
                            <th class="text-end" style="width: 130px;">Đơn giá (đ)</th>
                            <th class="text-end" style="width: 140px;">Thành tiền (đ)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->repairOrder->orderParts as $idx => $op)
                            <tr>
                                <td class="text-center small">{{ $idx + 1 }}</td>
                                <td class="font-monospace small">{{ $op->part?->code }}</td>
                                <td class="fw-semibold">{{ $op->part?->name ?? 'Phụ tùng' }}</td>
                                <td class="text-center small">{{ $op->part?->unit }}</td>
                                <td class="text-center font-monospace">{{ $op->quantity }}</td>
                                <td class="text-end font-monospace">{{ number_format($op->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end font-monospace fw-semibold">{{ number_format($op->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Tổng cộng & Chiết khấu & Thuế --}}
        <div class="row justify-content-end mb-4">
            <div class="col-12 col-sm-7 col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Tổng tiền dịch vụ & phụ tùng:</td>
                        <td class="text-end font-monospace fw-semibold">{{ number_format($invoice->subtotal, 0, ',', '.') }} đ</td>
                    </tr>
                    @if($invoice->discount > 0)
                        <tr>
                            <td class="text-danger">Chiết khấu giảm giá:</td>
                            <td class="text-end font-monospace text-danger fw-semibold">-{{ number_format($invoice->discount, 0, ',', '.') }} đ</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="text-muted">Thuế VAT ({{ $invoice->tax_rate }}%):</td>
                        <td class="text-end font-monospace fw-semibold">{{ number_format($invoice->tax, 0, ',', '.') }} đ</td>
                    </tr>
                    <tr class="border-top border-dark">
                        <td class="fw-bold fs-6 text-dark pt-2">TỔNG CỘNG THANH TOÁN:</td>
                        <td class="text-end font-monospace fw-bold fs-5 text-primary pt-2">{{ number_format($invoice->total, 0, ',', '.') }} đ</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Thông tin thanh toán (nếu đã thanh toán) --}}
        @if($invoice->payments->isNotEmpty())
            <div class="border rounded p-3 mb-4 bg-light">
                <h6 class="fw-bold text-success mb-2"><i class="bi bi-check-circle-fill me-1"></i>Lịch sử thanh toán</h6>
                @foreach($invoice->payments as $p)
                    <div class="d-flex justify-content-between small text-dark mb-1">
                        <div>
                            <span>Thời gian: <strong>{{ $p->paid_at->format('d/m/Y H:i') }}</strong></span>
                            <span class="ms-3">Hình thức: <strong>{{ $p->paymentMethodLabel() }}</strong></span>
                            @if($p->transaction_code)
                                <span class="ms-3">Mã GD: <strong class="font-monospace">{{ $p->transaction_code }}</strong></span>
                            @endif
                            @if($p->payer_name)
                                <span class="ms-3">Người thanh toán: <strong>{{ $p->payer_name }}</strong></span>
                            @endif
                        </div>
                        <div class="fw-bold font-monospace text-success">
                            {{ number_format($p->amount, 0, ',', '.') }} đ
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Chữ ký --}}
        <div class="row text-center mt-5 pt-3">
            <div class="col-6">
                <div class="fw-bold text-dark">KHÁCH HÀNG</div>
                <div class="small text-muted fst-italic">(Ký và ghi rõ họ tên)</div>
                <div style="height: 70px;"></div>
                <div class="fw-semibold">{{ $invoice->repairOrder?->customer?->name }}</div>
            </div>
            <div class="col-6">
                <div class="fw-bold text-dark">ĐẠI DIỆN GARA Ô TÔ</div>
                <div class="small text-muted fst-italic">(Ký, đóng dấu và ghi rõ họ tên)</div>
                <div style="height: 70px;"></div>
                <div class="fw-semibold">{{ $invoice->payments->first()?->receiver?->name ?? 'Quản lý Gara' }}</div>
            </div>
        </div>

        <div class="text-center text-muted small mt-4 pt-3 border-top">
            Cảm ơn Quý khách đã sử dụng dịch vụ của Gara! Chúc Quý khách vạn dặm bình an!
        </div>
    </div>
</body>
</html>
