@extends('layouts.admin')

@section('title', 'Hàng chờ tiếp nhận xe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-hourglass-split text-warning me-2"></i>Hàng chờ tiếp nhận</h4>
        <p class="text-muted small mb-0">Các xe đã vào gara hoặc khách gửi yêu cầu từ web, đang chờ hoàn tất tiếp nhận và phân công KTV</p>
    </div>
    <div>
        <a href="{{ route('staff.intake.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>Tiếp nhận xe tại quầy
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        @if($queueOrders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                <h6 class="fw-bold mt-2">Hàng chờ trống</h6>
                <p class="text-muted small mb-3">Hiện không có xe nào đang chờ tiếp nhận.</p>
                <a href="{{ route('staff.intake.create') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tiếp nhận xe mới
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
                            <th>Tình trạng tiếp nhận</th>
                            <th>Thời gian gửi</th>
                            <th class="text-end pe-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queueOrders as $order)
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
                                    @if(!$order->hasCompleteIntake())
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-exclamation-circle me-1"></i>Thiếu thông tin nhận xe
                                        </span>
                                    @elseif(!$order->technician_id)
                                        <span class="badge bg-info text-dark">
                                            <i class="bi bi-person-exclamation me-1"></i>Chưa gán KTV
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-all me-1"></i>Sẵn sàng sửa
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $order->received_at ? $order->received_at->diffForHumans() : '—' }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('staff.queue.intake', $order) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-clipboard2-check me-1"></i>Tiếp nhận & Gán thợ
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($queueOrders->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $queueOrders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
