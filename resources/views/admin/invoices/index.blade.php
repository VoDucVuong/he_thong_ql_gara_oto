@extends('layouts.admin')
@section('title', 'Quản lý Hóa đơn & Thanh toán')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Hóa đơn</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>Quản lý Hóa đơn & Thanh toán</h4>
</div>

{{-- Thống kê nhanh --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-circle me-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Hóa đơn chưa thanh toán</div>
                    <div class="fs-4 fw-bold text-warning-emphasis">{{ $unpaidCount }} hóa đơn</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-danger-subtle text-danger p-3 rounded-circle me-3">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Tổng tiền chờ thu</div>
                    <div class="fs-4 fw-bold text-danger font-monospace">{{ number_format($totalUnpaid, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success-subtle text-success p-3 rounded-circle me-3">
                    <i class="bi bi-check-circle fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Tổng doanh thu đã thu</div>
                    <div class="fs-4 fw-bold text-success font-monospace">{{ number_format($totalPaid, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bộ lọc & Tìm kiếm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       class="form-control" placeholder="Tìm theo mã HĐ, mã phiếu, tên KH, biển số...">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="unpaid" {{ ($filters['status'] ?? '') === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                    <option value="paid" {{ ($filters['status'] ?? '') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="form-control" title="Từ ngày">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="form-control" title="Đến ngày">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Lọc</button>
                @if(!empty(array_filter($filters)))
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary" title="Đặt lại"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Bảng danh sách hóa đơn --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 140px;">Mã HĐ</th>
                        <th style="width: 130px;">Mã phiếu</th>
                        <th>Khách hàng & Xe</th>
                        <th class="text-end">Tiền gốc</th>
                        <th class="text-end">Giảm giá</th>
                        <th class="text-end">VAT</th>
                        <th class="text-end">Tổng thanh toán</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end pe-3" style="width: 150px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('admin.invoices.show', $inv) }}" class="font-monospace fw-bold text-decoration-none">
                                    {{ $inv->invoice_number }}
                                </a>
                                <div class="text-muted small" style="font-size: 0.75rem;">
                                    {{ $inv->issued_at ? $inv->issued_at->format('d/m/Y H:i') : '' }}
                                </div>
                            </td>
                            <td>
                                @if($inv->repairOrder)
                                    <a href="{{ route('admin.repair-orders.show', $inv->repairOrder) }}" class="font-monospace text-decoration-none">
                                        {{ $inv->repairOrder->code }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $inv->repairOrder?->customer?->name ?? '—' }}</div>
                                <small class="text-muted">
                                    <span class="font-monospace text-primary fw-semibold">{{ $inv->repairOrder?->vehicle?->license_plate }}</span>
                                    • {{ $inv->repairOrder?->customer?->phone }}
                                </small>
                            </td>
                            <td class="text-end font-monospace text-muted">{{ number_format($inv->subtotal, 0, ',', '.') }} đ</td>
                            <td class="text-end font-monospace {{ $inv->discount > 0 ? 'text-danger' : 'text-muted' }}">
                                {{ $inv->discount > 0 ? '-' . number_format($inv->discount, 0, ',', '.') . ' đ' : '0 đ' }}
                            </td>
                            <td class="text-end font-monospace text-muted">{{ number_format($inv->tax, 0, ',', '.') }} đ</td>
                            <td class="text-end font-monospace fw-bold fs-6 text-primary">
                                {{ number_format($inv->total, 0, ',', '.') }} đ
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $inv->statusBadgeClass() }}">
                                    {{ $inv->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.invoices.show', $inv) }}" class="btn btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.invoices.print', $inv) }}" class="btn btn-outline-secondary" title="In hóa đơn" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    @if($inv->isUnpaid())
                                        <button type="button" class="btn btn-success" title="Thu tiền"
                                                data-bs-toggle="modal" data-bs-target="#payModal-{{ $inv->id }}">
                                            <i class="bi bi-cash-coin"></i>
                                        </button>
                                    @endif
                                </div>

                                @if($inv->isUnpaid())
                                    {{-- Modal Thu tiền nhanh --}}
                                    <div class="modal fade" id="payModal-{{ $inv->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog text-start">
                                            <form action="{{ route('admin.invoices.pay', $inv) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h6 class="modal-title fw-bold"><i class="bi bi-cash-coin me-1"></i>Thu tiền hóa đơn {{ $inv->invoice_number }}</h6>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="alert alert-info py-2 mb-3">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span>Số tiền thanh toán:</span>
                                                                <strong class="fs-5 text-primary font-monospace">{{ number_format($inv->total, 0, ',', '.') }} đ</strong>
                                                            </div>
                                                            <div class="small text-muted mt-1">Hệ thống áp dụng cơ chế thanh toán đủ một lần duy nhất.</div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Hình thức thanh toán <span class="text-danger">*</span></label>
                                                            <select name="payment_method" class="form-select" required>
                                                                <option value="cash">Tiền mặt</option>
                                                                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Mã giao dịch / Tham chiếu (nếu chuyển khoản)</label>
                                                            <input type="text" name="transaction_code" class="form-control" placeholder="Mã giao dịch ngân hàng...">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Tên người thanh toán (nếu người trả hộ)</label>
                                                            <input type="text" name="payer_name" class="form-control" placeholder="{{ $inv->repairOrder?->customer?->name ?? 'Tên người trả tiền' }}">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                                        <button type="submit" class="btn btn-success px-4">Xác nhận đã thu đủ tiền</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Không tìm thấy hóa đơn nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
