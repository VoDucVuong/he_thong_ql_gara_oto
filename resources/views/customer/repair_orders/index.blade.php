@extends('layouts.customer')

@section('title', 'Lịch sử Sửa chữa & Bảo dưỡng')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-clipboard2-check text-primary me-2"></i>Phiếu sửa chữa của tôi</h4>
            <p class="text-muted small mb-0">Theo dõi tiến trình bảo dưỡng và lịch sử sửa chữa các xe của bạn tại gara</p>
        </div>
        <div>
            <a href="{{ route('customer.repair-orders.create') }}" class="btn btn-primary px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i>Gửi yêu cầu sửa chữa
            </a>
        </div>
    </div>

    {{-- Bộ lọc theo xe --}}
    @if(isset($vehicles) && $vehicles->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('customer.repair-orders.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <select name="vehicle_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Tất cả xe của tôi --</option>
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                                    {{ $v->license_plate }} ({{ $v->brand }} {{ $v->model }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Đã tiếp nhận</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Đang sửa chữa</option>
                            <option value="waiting_parts" {{ request('status') === 'waiting_parts' ? 'selected' : '' }}>Chờ phụ tùng</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã sửa xong</option>
                            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Đã nhận xe</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('customer.repair-orders.index') }}" class="btn btn-sm btn-outline-secondary">
                            Đặt lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Danh sách phiếu --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            @if($repairOrders->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <h6 class="fw-bold mt-2">Chưa có phiếu sửa chữa nào</h6>
                    <p class="text-muted small mb-3">Bạn chưa có lịch hẹn sửa chữa hoặc bảo dưỡng nào tại gara.</p>
                    <a href="{{ route('customer.repair-orders.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Gửi yêu cầu dịch vụ ngay
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-muted text-uppercase">
                                <th class="ps-3">Mã phiếu</th>
                                <th>Xe bảo dưỡng</th>
                                <th>Nội dung yêu cầu</th>
                                <th>Trạng thái</th>
                                <th>Ngày tiếp nhận</th>
                                <th class="text-end pe-3">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($repairOrders as $order)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('customer.repair-orders.show', $order) }}" class="fw-bold text-decoration-none">
                                            {{ $order->code }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary">{{ $order->vehicle?->license_plate }}</div>
                                        <small class="text-muted">{{ $order->vehicle?->brand }} {{ $order->vehicle?->model }}</small>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 280px;" title="{{ $order->symptom_description }}">
                                            {{ $order->symptom_description }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $order->statusBadgeClass() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $order->received_at ? $order->received_at->format('d/m/Y') : '—' }}
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('customer.repair-orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Xem
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($repairOrders->hasPages())
                    <div class="p-3 border-top d-flex justify-content-end">
                        {{ $repairOrders->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
