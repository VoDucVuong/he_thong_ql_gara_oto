@extends('layouts.admin')

@section('title', 'Quản lý Phiếu sửa chữa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Danh sách Phiếu sửa chữa</h4>
        <p class="text-muted small mb-0">Theo dõi toàn bộ quá trình tiếp nhận, sửa chữa và bàn giao xe tại gara</p>
    </div>
    <div>
        <a href="{{ route('admin.repair-orders.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>Tạo phiếu tiếp nhận
        </a>
    </div>
</div>

{{-- Bộ lọc & Tìm kiếm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.repair-orders.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Mã phiếu, biển số, tên, SĐT khách..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Đã tiếp nhận</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Đang sửa chữa</option>
                    <option value="waiting_parts" {{ request('status') === 'waiting_parts' ? 'selected' : '' }}>Chờ phụ tùng</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã sửa xong</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Đã bàn giao xe</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="technician_id" class="form-select form-select-sm">
                    <option value="">-- Tất cả kỹ thuật viên --</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ request('technician_id') == $tech->id ? 'selected' : '' }}>
                            {{ $tech->name }} ({{ $tech->role }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary flex-grow-1">
                    <i class="bi bi-filter me-1"></i>Lọc
                </button>
                @if(request()->hasAny(['search', 'status', 'technician_id']))
                    <a href="{{ route('admin.repair-orders.index') }}" class="btn btn-sm btn-outline-secondary" title="Đặt lại bộ lọc">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Bảng danh sách phiếu --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        @if($repairOrders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2 mb-3">Không tìm thấy phiếu sửa chữa nào phù hợp.</p>
                <a href="{{ route('admin.repair-orders.create') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tạo phiếu tiếp nhận mới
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
                            <th>KTV phụ trách</th>
                            <th>Trạng thái</th>
                            <th>Ngày tiếp nhận</th>
                            <th class="text-end pe-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($repairOrders as $order)
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('admin.repair-orders.show', $order) }}" class="fw-bold text-decoration-none">
                                        {{ $order->code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $order->vehicle?->license_plate }}</div>
                                    <small class="text-muted">{{ $order->vehicle?->brand }} {{ $order->vehicle?->model }}</small>
                                </td>
                                <td>
                                    <div>{{ $order->customer?->name }}</div>
                                    <small class="text-muted">{{ $order->customer?->phone }}</small>
                                </td>
                                <td>
                                    @if($order->technician)
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-person-gear me-1"></i>{{ $order->technician->name }}
                                        </span>
                                    @else
                                        <span class="text-muted fst-italic small">Chưa phân công</span>
                                    @endif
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
                                    <a href="{{ route('admin.repair-orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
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
@endsection
