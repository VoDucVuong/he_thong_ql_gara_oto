@extends('layouts.admin')

@section('title', 'Phiếu sửa chữa của tôi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-clipboard-check text-primary me-2"></i>Phiếu của tôi</h4>
        <p class="text-muted small mb-0">Các phiếu sửa chữa được phân công cho bạn trực tiếp xử lý</p>
    </div>
    <div>
        <a href="{{ route('staff.queue.index') }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-hourglass-split me-1"></i>Xem hàng chờ tiếp nhận
        </a>
    </div>
</div>

{{-- Bộ lọc trạng thái --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('staff.my-orders.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="" {{ request('status') === '' ? 'selected' : '' }}>-- Đang xử lý (Chưa kết thúc) --</option>
                    <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Đã tiếp nhận</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Đang sửa chữa</option>
                    <option value="waiting_parts" {{ request('status') === 'waiting_parts' ? 'selected' : '' }}>Chờ phụ tùng</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã sửa xong</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Đã bàn giao xe</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2">
                <a href="{{ route('staff.my-orders.index') }}" class="btn btn-sm btn-outline-secondary">
                    Tất cả phiếu của tôi
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2 mb-3">Bạn chưa có phiếu sửa chữa nào trong mục này.</p>
                <a href="{{ route('staff.queue.index') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Nhận phiếu từ hàng chờ
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase">
                            <th class="ps-3">Mã phiếu</th>
                            <th>Biển số / Xe</th>
                            <th>Khách hàng</th>
                            <th>Triệu chứng / Yêu cầu</th>
                            <th>Trạng thái</th>
                            <th>Ngày tiếp nhận</th>
                            <th class="text-end pe-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('staff.repair-orders.show', $order) }}" class="fw-bold text-decoration-none">
                                        {{ $order->code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-primary">{{ $order->vehicle?->license_plate }}</div>
                                    <small class="text-muted">{{ $order->vehicle?->brand }} {{ $order->vehicle?->model }}</small>
                                </td>
                                <td>
                                    <div>{{ $order->customer?->name }}</div>
                                    <small class="text-muted">{{ $order->customer?->phone }}</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="{{ $order->symptom_description }}">
                                        {{ $order->symptom_description }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $order->statusBadgeClass() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    {{ $order->received_at ? $order->received_at->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('staff.repair-orders.show', $order) }}" class="btn btn-sm btn-primary" title="Xử lý phiếu">
                                        <i class="bi bi-wrench-adjustable me-1"></i>Xử lý
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
