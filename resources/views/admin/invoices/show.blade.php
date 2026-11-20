@extends('layouts.admin')
@section('title', 'Chi tiết Hóa đơn ' . $invoice->invoice_number)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.invoices.index') }}">Hóa đơn</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $invoice->invoice_number }}</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="d-flex align-items-center gap-3">
            <h4 class="fw-bold mb-0">Hóa đơn: <span class="text-primary font-monospace">{{ $invoice->invoice_number }}</span></h4>
            <span class="badge {{ $invoice->statusBadgeClass() }} fs-6">
                {{ $invoice->statusLabel() }}
            </span>
        </div>
        <div class="text-muted small mt-1">
            Ngày lập: {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y H:i') : '—' }} 
            @if($invoice->repairOrder)
                | Phiếu sửa chữa: <a href="{{ route('admin.repair-orders.show', $invoice->repairOrder) }}" class="fw-semibold text-decoration-none">{{ $invoice->repairOrder->code }}</a>
            @endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.invoices.print', $invoice) }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-printer me-1"></i>In hóa đơn
        </a>
        @if($invoice->isUnpaid())
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#payModal">
                <i class="bi bi-cash-coin me-1"></i>Thu tiền thanh toán
            </button>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Cột trái: Chi tiết dịch vụ & phụ tùng & Lịch sử thanh toán --}}
    <div class="col-lg-8">
        {{-- Thông tin Khách hàng & Xe --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-person-badge me-2"></i>Thông tin Khách hàng & Xe</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="text-muted">Khách hàng:</div>
                        <strong class="fs-6 text-dark">{{ $invoice->repairOrder?->customer?->name ?? '—' }}</strong>
                        <div class="text-muted mt-1">Số điện thoại: {{ $invoice->repairOrder?->customer?->phone ?? '—' }}</div>
                        <div class="text-muted">Mã khách hàng: {{ $invoice->repairOrder?->customer?->code ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Xe sửa chữa:</div>
                        <strong class="fs-6 text-primary font-monospace">{{ $invoice->repairOrder?->vehicle?->license_plate ?? '—' }}</strong>
                        <div class="text-muted mt-1">Hãng / Xe: {{ $invoice->repairOrder?->vehicle?->brand }} {{ $invoice->repairOrder?->vehicle?->model }}</div>
                        <div class="text-muted">Kỹ thuật viên phụ trách: {{ $invoice->repairOrder?->technician?->name ?? 'Chưa gán' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bảng Dịch vụ --}}
        @if($invoice->repairOrder && $invoice->repairOrder->orderServices->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-wrench-adjustable me-2"></i>Dịch vụ kỹ thuật ({{ $invoice->repairOrder->orderServices->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">#</th>
                                    <th>Tên dịch vụ</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-center" style="width: 80px;">SL</th>
                                    <th class="text-end pe-3" style="width: 140px;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->repairOrder->orderServices as $idx => $os)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $os->service?->name ?? 'Dịch vụ' }}</div>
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

        {{-- Bảng Phụ tùng --}}
        @if($invoice->repairOrder && $invoice->repairOrder->orderParts->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-gear-wide-connected me-2"></i>Phụ tùng thay thế ({{ $invoice->repairOrder->orderParts->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">#</th>
                                    <th style="width: 120px;">Mã PT</th>
                                    <th>Tên phụ tùng</th>
                                    <th>ĐVT</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-center" style="width: 80px;">SL</th>
                                    <th class="text-end pe-3" style="width: 140px;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->repairOrder->orderParts as $idx => $op)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                        <td class="font-monospace fw-semibold">{{ $op->part?->code }}</td>
                                        <td class="fw-semibold text-dark">{{ $op->part?->name ?? 'Phụ tùng' }}</td>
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
                    <h6 class="fw-bold mb-0 text-success"><i class="bi bi-check-circle-fill me-2"></i>Lịch sử giao dịch thanh toán</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Thời gian</th>
                                    <th>Phương thức</th>
                                    <th>Số tiền đã thu</th>
                                    <th>Mã GD</th>
                                    <th>Người trả</th>
                                    <th class="pe-3">Người thu tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->payments as $p)
                                    <tr>
                                        <td class="ps-3 small text-muted font-monospace">{{ $p->paid_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="bi {{ $p->payment_method === 'cash' ? 'bi-cash' : 'bi-credit-card' }} me-1"></i>
                                                {{ $p->paymentMethodLabel() }}
                                            </span>
                                        </td>
                                        <td class="font-monospace fw-bold text-success">{{ number_format($p->amount, 0, ',', '.') }} đ</td>
                                        <td class="font-monospace small">{{ $p->transaction_code ?? '—' }}</td>
                                        <td class="small">{{ $p->payer_name ?? $invoice->repairOrder?->customer?->name }}</td>
                                        <td class="pe-3 small text-muted">{{ $p->receiver?->name ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Cột phải: Bảng kê tài chính & Điều chỉnh chiết khấu --}}
    <div class="col-lg-4">
        {{-- Tóm tắt tài chính --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-calculator me-2"></i>Tổng kết chi phí hóa đơn</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tổng dịch vụ & phụ tùng:</span>
                    <strong class="font-monospace">{{ number_format($invoice->subtotal, 0, ',', '.') }} đ</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Chiết khấu giảm giá:</span>
                    <strong class="font-monospace {{ $invoice->discount > 0 ? 'text-danger' : 'text-muted' }}">
                        {{ $invoice->discount > 0 ? '-' . number_format($invoice->discount, 0, ',', '.') . ' đ' : '0 đ' }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Thuế VAT ({{ $invoice->tax_rate }}%):</span>
                    <strong class="font-monospace text-muted">{{ number_format($invoice->tax, 0, ',', '.') }} đ</strong>
                </div>

                <hr class="my-3">

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">TỔNG CỘNG:</span>
                    <span class="fs-4 fw-bold text-primary font-monospace">{{ number_format($invoice->total, 0, ',', '.') }} đ</span>
                </div>

                @if($invoice->isPaid())
                    <div class="alert alert-success border-0 py-2 mt-3 mb-0 small">
                        <i class="bi bi-check-circle-fill me-1"></i>Hóa đơn đã được thanh toán đầy đủ.
                    </div>
                @else
                    <div class="alert alert-warning border-0 py-2 mt-3 mb-0 small">
                        <i class="bi bi-clock me-1"></i>Hóa đơn chưa thanh toán. Cần thu đủ tiền trước khi bàn giao xe.
                    </div>
                @endif
            </div>
        </div>

        {{-- Form điều chỉnh Chiết khấu & Thuế VAT (Admin only, khi Unpaid) --}}
        @if($invoice->isUnpaid())
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-sliders text-secondary me-2"></i>Điều chỉnh Chiết khấu & Thuế</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="discount" class="form-label fw-semibold">Số tiền chiết khấu (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="discount" id="discount" class="form-control font-monospace @error('discount') is-invalid @enderror"
                                   value="{{ old('discount', (int)$invoice->discount) }}" min="0" max="{{ (int)$invoice->subtotal }}" step="1000" required>
                            <div class="form-text small">Tối đa {{ number_format($invoice->subtotal, 0, ',', '.') }} đ (hỗ trợ giảm giá 100%).</div>
                            @error('discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tax_rate" class="form-label fw-semibold">Thuế suất VAT (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="tax_rate" id="tax_rate" class="form-control font-monospace @error('tax_rate') is-invalid @enderror"
                                       value="{{ old('tax_rate', $invoice->tax_rate) }}" min="0" max="100" step="0.5" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('tax_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="small text-muted mb-3">
                            Hệ thống sẽ tự động tính lại tiền thuế VAT và tổng thanh toán theo công thức: <code>Total = Subtotal - Discount + Tax</code>.
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-repeat me-1"></i>Tính lại hóa đơn
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

@if($invoice->isUnpaid())
    {{-- Modal Thu tiền thanh toán --}}
    <div class="modal fade" id="payModal" tabindex="-1" aria-labelledby="payModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.invoices.pay', $invoice) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h6 class="modal-title fw-bold" id="payModalLabel"><i class="bi bi-cash-coin me-1"></i>Thu tiền thanh toán hóa đơn</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info py-2 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Số tiền thu đủ:</span>
                                <strong class="fs-4 text-primary font-monospace">{{ number_format($invoice->total, 0, ',', '.') }} đ</strong>
                            </div>
                            <div class="small text-muted mt-1">Hệ thống áp dụng cơ chế thanh toán một lần đủ tiền.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hình thức thanh toán <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Tiền mặt</option>
                                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mã giao dịch (nếu chuyển khoản)</label>
                            <input type="text" name="transaction_code" class="form-control" placeholder="Mã tham chiếu ngân hàng...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Người thanh toán (nếu người khác trả hộ)</label>
                            <input type="text" name="payer_name" class="form-control" placeholder="{{ $invoice->repairOrder?->customer?->name ?? 'Tên người trả tiền' }}">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success px-4">Xác nhận thu đủ tiền</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
