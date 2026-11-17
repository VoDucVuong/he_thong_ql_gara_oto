@extends('layouts.admin')

@section('title', 'Chi tiết Phiếu ' . $repairOrder->code)

@section('content')
@php
    $isMyOrder = $repairOrder->technician_id == auth()->id();
    $canManage = $isMyOrder || (empty($repairOrder->technician_id) && $repairOrder->status === 'received');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ $isMyOrder ? route('staff.my-orders.index') : route('staff.repair-orders.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách phiếu
        </a>
        <div class="d-flex align-items-center gap-3 mt-1">
            <h4 class="fw-bold mb-0">Phiếu: <span class="text-primary font-monospace">{{ $repairOrder->code }}</span></h4>
            <span class="badge {{ $repairOrder->statusBadgeClass() }} fs-6">
                {{ $repairOrder->statusLabel() }}
            </span>
            @if($repairOrder->isTerminal())
                <span class="badge bg-dark small"><i class="bi bi-lock-fill me-1"></i>Đã khóa</span>
            @elseif($isMyOrder)
                <span class="badge bg-primary small"><i class="bi bi-person-check-fill me-1"></i>Phiếu của bạn</span>
            @elseif($repairOrder->technician)
                <span class="badge bg-secondary small">KTV: {{ $repairOrder->technician->name }}</span>
            @else
                <span class="badge bg-warning text-dark small">Chưa có KTV</span>
            @endif
        </div>
    </div>

    {{-- Nhóm nút hành động trạng thái --}}
    <div class="d-flex gap-2">
        @if(!$repairOrder->isTerminal())
            {{-- Trường hợp 1: Phiếu ở hàng chờ chưa có KTV -> cho phép Nhận phiếu hoặc Bổ sung tiếp nhận --}}
            @if(empty($repairOrder->technician_id) && $repairOrder->status === 'received')
                <a href="{{ route('staff.queue.intake', $repairOrder) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>Bổ sung tiếp nhận
                </a>
                <form method="POST" action="{{ route('staff.repair-orders.claim', $repairOrder) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-hand-index-thumb me-1"></i>Nhận xử lý phiếu này
                    </button>
                </form>
            @endif

            {{-- Trường hợp 2: Phiếu thuộc về KTV hiện tại -> thực hiện các bước chuyển trạng thái --}}
            @if($isMyOrder)
                @if(in_array($repairOrder->status, ['received', 'waiting_parts']))
                    <form method="POST" action="{{ route('staff.repair-orders.status', $repairOrder) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                            <i class="bi bi-play-circle me-1"></i>Bắt đầu sửa chữa
                        </button>
                    </form>
                @endif

                @if($repairOrder->status === 'in_progress')
                    <form method="POST" action="{{ route('staff.repair-orders.status', $repairOrder) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="waiting_parts">
                        <button type="submit" class="btn btn-warning btn-sm fw-semibold shadow-sm">
                            <i class="bi bi-pause-circle me-1"></i>Chờ phụ tùng
                        </button>
                    </form>

                    <form method="POST" action="{{ route('staff.repair-orders.status', $repairOrder) }}" class="d-inline"
                          onsubmit="return confirm('Xác nhận đã hoàn thành sửa chữa cho xe này?')">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-success btn-sm fw-semibold shadow-sm">
                            <i class="bi bi-check-circle me-1"></i>Hoàn tất sửa chữa
                        </button>
                    </form>
                @endif

                @if($repairOrder->status === 'completed')
                    <form method="POST" action="{{ route('staff.repair-orders.status', $repairOrder) }}" class="d-inline"
                          onsubmit="return confirm('Xác nhận bàn giao xe cho khách hàng?')">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" class="btn btn-dark btn-sm fw-semibold shadow-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Bàn giao xe
                        </button>
                    </form>
                @endif

                @if(in_array($repairOrder->status, ['received', 'in_progress', 'waiting_parts']))
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="bi bi-x-circle me-1"></i>Hủy phiếu
                    </button>
                @endif
            @endif
        @endif
    </div>
</div>

@if(!$canManage && !$repairOrder->isTerminal())
    <div class="alert alert-secondary small d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-info-circle-fill me-2 fs-5 text-primary"></i>
        <div>
            Phiếu này hiện đang được phân công cho <strong>{{ $repairOrder->technician?->name }}</strong>. 
            Bạn chỉ có quyền xem thông tin, không thể sửa chẩn đoán hoặc chuyển trạng thái phiếu của đồng nghiệp.
        </div>
    </div>
@endif

@if($repairOrder->status === 'cancelled')
    <div class="alert alert-danger shadow-sm border-0 mb-4" role="alert">
        <h6 class="fw-bold mb-1"><i class="bi bi-x-octagon-fill me-2"></i>Phiếu này đã bị hủy vào lúc {{ $repairOrder->cancelled_at?->format('d/m/Y H:i') }}</h6>
        <div><strong>Lý do hủy:</strong> {{ $repairOrder->cancel_reason ?? 'Không có lý do chi tiết' }}</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        {{-- Thông số tiếp nhận xe --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-speedometer2 me-2"></i>Tình trạng xe lúc tiếp nhận</h6>
                @if($canManage && !$repairOrder->isTerminal())
                    <button class="btn btn-outline-primary btn-sm py-0" data-bs-toggle="modal" data-bs-target="#editDetailsModal">
                        <i class="bi bi-pencil me-1"></i>Ghi nhận phát sinh / Chẩn đoán
                    </button>
                @endif
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Số ODO tiếp nhận</small>
                        <strong class="fs-6">{{ $repairOrder->odometer_in ? number_format($repairOrder->odometer_in) . ' km' : 'Chưa ghi' }}</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Mức nhiên liệu</small>
                        <span class="badge bg-light text-dark border">{{ $repairOrder->fuelLevelLabel() }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">KTV phụ trách</small>
                        @if($repairOrder->technician)
                            <strong class="{{ $isMyOrder ? 'text-success' : 'text-primary' }}">
                                {{ $repairOrder->technician->name }} {{ $isMyOrder ? '(Tôi)' : '' }}
                            </strong>
                        @else
                            <span class="text-danger small fst-italic">Chưa có</span>
                        @endif
                    </div>
                </div>

                <hr class="text-muted">

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Tình trạng ngoại quan / Đồ đạc trên xe:</small>
                    <p class="mb-0 text-dark">{{ $repairOrder->condition_notes ?? 'Chưa ghi nhận tình trạng xe' }}</p>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Mô tả triệu chứng / Khách yêu cầu:</small>
                    <div class="p-3 bg-light rounded text-dark">{{ $repairOrder->symptom_description }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Kết quả chẩn đoán kỹ thuật:</small>
                    <p class="mb-0 text-dark">{{ $repairOrder->diagnosis ?? 'Chưa có chẩn đoán' }}</p>
                </div>

                <div>
                    <small class="text-muted d-block fw-semibold">Ghi chú phát sinh (đã được khách đồng ý):</small>
                    <p class="mb-0 text-muted fst-italic">{{ $repairOrder->notes ?? 'Chưa có ghi chú phát sinh' }}</p>
                </div>
            </div>
        </div>

        {{-- Lịch sử thay đổi trạng thái --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Lịch sử trạng thái</h6>
            </div>
            <div class="card-body p-4">
                @if($repairOrder->statusHistories->isEmpty())
                    <p class="text-muted mb-0">Chưa có lịch sử trạng thái.</p>
                @else
                    <div class="timeline position-relative ps-3">
                        @foreach($repairOrder->statusHistories->sortByDesc('created_at') as $h)
                            <div class="position-relative mb-3 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-primary small">
                                        {{ $h->from_status ? $h->from_status . ' → ' : '' }}{{ $h->to_status }}
                                    </strong>
                                    <span class="text-muted small">{{ $h->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="small mt-1">{{ $h->note }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    Thực hiện: {{ $h->changer?->name ?? 'Hệ thống' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Cột phải: Thông tin Xe & Khách hàng --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-primary me-2"></i>Xe & Chủ xe</h6>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0 small">
                    <dt class="col-4 text-muted">Biển số:</dt>
                    <dd class="col-8 fw-bold fs-6 text-primary">{{ $repairOrder->vehicle?->license_plate }}</dd>

                    <dt class="col-4 text-muted">Hãng / Xe:</dt>
                    <dd class="col-8">{{ $repairOrder->vehicle?->brand }} {{ $repairOrder->vehicle?->model }}</dd>

                    <dt class="col-4 text-muted">Màu sơn:</dt>
                    <dd class="col-8">{{ $repairOrder->vehicle?->color }}</dd>

                    <dt class="col-4 text-muted">Chủ xe:</dt>
                    <dd class="col-8 fw-semibold">{{ $repairOrder->customer?->name }}</dd>

                    <dt class="col-4 text-muted">Số điện thoại:</dt>
                    <dd class="col-8">{{ $repairOrder->customer?->phone }}</dd>

                    <dt class="col-4 text-muted">Người giao xe:</dt>
                    <dd class="col-8">{{ $repairOrder->delivered_by_name ?? 'Chủ xe' }} ({{ $repairOrder->delivered_by_phone ?? $repairOrder->customer?->phone }})</dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event text-primary me-2"></i>Tiến trình thời gian</h6>
            </div>
            <div class="card-body p-4">
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted"><i class="bi bi-box-arrow-in-down me-1"></i>Tiếp nhận:</span>
                        <strong>{{ $repairOrder->received_at ? $repairOrder->received_at->format('d/m/Y H:i') : '—' }}</strong>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted"><i class="bi bi-play-circle me-1"></i>Bắt đầu sửa:</span>
                        <strong>{{ $repairOrder->started_at ? $repairOrder->started_at->format('d/m/Y H:i') : '—' }}</strong>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted"><i class="bi bi-check-circle me-1"></i>Đã sửa xong:</span>
                        <strong>{{ $repairOrder->completed_at ? $repairOrder->completed_at->format('d/m/Y H:i') : '—' }}</strong>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted"><i class="bi bi-box-arrow-right me-1"></i>Bàn giao:</span>
                        <strong>{{ $repairOrder->delivered_at ? $repairOrder->delivered_at->format('d/m/Y H:i') : '—' }}</strong>
                    </li>
                    @if($repairOrder->cancelled_at)
                        <li class="d-flex justify-content-between text-danger">
                            <span><i class="bi bi-x-circle me-1"></i>Đã hủy:</span>
                            <strong>{{ $repairOrder->cancelled_at->format('d/m/Y H:i') }}</strong>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

@if($canManage)
    {{-- MODAL HỦY PHIẾU --}}
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('staff.repair-orders.cancel', $repairOrder) }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h6 class="modal-title fw-bold" id="cancelModalLabel"><i class="bi bi-x-octagon me-1"></i>Hủy phiếu sửa chữa</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-exclamation-triangle me-1"></i>Phiếu sau khi hủy sẽ không thể tiếp tục sửa chữa. Bắt buộc phải nhập lý do hủy.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lý do hủy phiếu <span class="text-danger">*</span></label>
                            <textarea name="cancel_reason" rows="3" class="form-control" placeholder="Khách hàng không đồng ý chi phí, xin nhận lại xe..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-sm btn-danger px-3">Xác nhận hủy phiếu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL SỬA CHẨN ĐOÁN & GHI CHÚ PHÁT SINH --}}
    <div class="modal fade" id="editDetailsModal" tabindex="-1" aria-labelledby="editDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('staff.repair-orders.update', $repairOrder) }}">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold" id="editDetailsModalLabel">Cập nhật Chẩn đoán & Ghi chú phát sinh</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kết quả chẩn đoán kỹ thuật</label>
                            <textarea name="diagnosis" rows="3" class="form-control" placeholder="Mô tả nguyên nhân hư hỏng phát hiện được...">{{ $repairOrder->diagnosis }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ghi chú phát sinh (khách hàng đã xác nhận)</label>
                            <textarea name="notes" rows="3" class="form-control" placeholder="Ghi chú các hạng mục phát sinh và việc khách hàng đã đồng ý thực hiện...">{{ $repairOrder->notes }}</textarea>
                            <small class="text-muted">Nhân viên ghi nhận việc khách hàng trên phiếu đã đồng ý hạng mục phát sinh.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-sm btn-primary">Lưu cập nhật</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
