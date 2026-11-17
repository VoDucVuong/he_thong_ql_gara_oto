@extends('layouts.admin')

@section('title', 'Chi tiết Phiếu ' . $repairOrder->code)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.repair-orders.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách phiếu
        </a>
        <div class="d-flex align-items-center gap-3 mt-1">
            <h4 class="fw-bold mb-0">Phiếu sửa chữa: <span class="text-primary font-monospace">{{ $repairOrder->code }}</span></h4>
            <span class="badge {{ $repairOrder->statusBadgeClass() }} fs-6">
                {{ $repairOrder->statusLabel() }}
            </span>
            @if($repairOrder->isTerminal())
                <span class="badge bg-dark small"><i class="bi bi-lock-fill me-1"></i>Đã khóa</span>
            @endif
        </div>
    </div>

    {{-- Nhóm nút hành động trạng thái --}}
    <div class="d-flex gap-2">
        @if(!$repairOrder->isTerminal())
            {{-- Chuyển sang in_progress --}}
            @if(in_array($repairOrder->status, ['received', 'waiting_parts']))
                <form method="POST" action="{{ route('admin.repair-orders.status', $repairOrder) }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="status" value="in_progress">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-play-circle me-1"></i>Bắt đầu sửa chữa
                    </button>
                </form>
            @endif

            {{-- Chuyển sang waiting_parts --}}
            @if($repairOrder->status === 'in_progress')
                <form method="POST" action="{{ route('admin.repair-orders.status', $repairOrder) }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="status" value="waiting_parts">
                    <button type="submit" class="btn btn-warning btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-pause-circle me-1"></i>Chờ phụ tùng
                    </button>
                </form>

                {{-- Hoàn tất sửa chữa --}}
                <form method="POST" action="{{ route('admin.repair-orders.status', $repairOrder) }}" class="d-inline"
                      onsubmit="return confirm('Xác nhận đã hoàn tất sửa chữa cho xe này?')">
                    @csrf
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn btn-success btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i>Đã sửa xong
                    </button>
                </form>
            @endif

            {{-- Bàn giao xe --}}
            @if($repairOrder->status === 'completed')
                <form method="POST" action="{{ route('admin.repair-orders.status', $repairOrder) }}" class="d-inline"
                      onsubmit="return confirm('Xác nhận bàn giao xe cho khách hàng?')">
                    @csrf
                    <input type="hidden" name="status" value="delivered">
                    <button type="submit" class="btn btn-dark btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Bàn giao xe
                    </button>
                </form>
            @endif

            {{-- Hủy phiếu (chỉ khi chưa hoàn tất / bàn giao) --}}
            @if(in_array($repairOrder->status, ['received', 'in_progress', 'waiting_parts']))
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="bi bi-x-circle me-1"></i>Hủy phiếu
                </button>
            @endif
        @endif
    </div>
</div>

@if($repairOrder->status === 'cancelled')
    <div class="alert alert-danger shadow-sm border-0 mb-4" role="alert">
        <h6 class="fw-bold mb-1"><i class="bi bi-x-octagon-fill me-2"></i>Phiếu này đã bị hủy vào lúc {{ $repairOrder->cancelled_at?->format('d/m/Y H:i') }}</h6>
        <div><strong>Lý do hủy:</strong> {{ $repairOrder->cancel_reason ?? 'Không ghi rõ lý do' }}</div>
    </div>
@endif

<div class="row g-4">
    {{-- Cột trái: Thông tin xe, khách hàng, thông tin tiếp nhận --}}
    <div class="col-lg-7">
        {{-- Thông số tiếp nhận --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-speedometer2 me-2"></i>Thông tin tiếp nhận xe</h6>
                @if(!$repairOrder->isTerminal())
                    <button class="btn btn-outline-primary btn-sm py-0" data-bs-toggle="modal" data-bs-target="#editDetailsModal">
                        <i class="bi bi-pencil me-1"></i>Sửa chẩn đoán / ghi chú
                    </button>
                @endif
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Số ODO lúc nhận</small>
                        <strong class="fs-6">{{ $repairOrder->odometer_in ? number_format($repairOrder->odometer_in) . ' km' : '—' }}</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Mức nhiên liệu</small>
                        <span class="badge bg-light text-dark border">{{ $repairOrder->fuelLevelLabel() }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">KTV phụ trách</small>
                        @if($repairOrder->technician)
                            <strong class="text-primary">{{ $repairOrder->technician->name }}</strong>
                        @else
                            <span class="text-danger small fst-italic">Chưa gán</span>
                        @endif
                        @if(!$repairOrder->isTerminal())
                            <a href="#" class="small text-decoration-none ms-1" data-bs-toggle="modal" data-bs-target="#assignTechModal">
                                (Đổi)
                            </a>
                        @endif
                    </div>
                </div>

                <hr class="text-muted">

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Tình trạng xe lúc nhận:</small>
                    <p class="mb-0 text-dark">{{ $repairOrder->condition_notes ?? 'Chưa ghi nhận tình trạng xe' }}</p>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Yêu cầu sửa chữa / Triệu chứng:</small>
                    <div class="p-3 bg-light rounded text-dark">{{ $repairOrder->symptom_description }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Kết quả chẩn đoán kỹ thuật:</small>
                    <p class="mb-0 text-dark">{{ $repairOrder->diagnosis ?? 'Chưa có chẩn đoán chi tiết' }}</p>
                </div>

                <div>
                    <small class="text-muted d-block fw-semibold">Ghi chú phát sinh / Thỏa thuận với khách:</small>
                    <p class="mb-0 text-muted fst-italic">{{ $repairOrder->notes ?? 'Không có ghi chú' }}</p>
                </div>
            </div>
        </div>

        {{-- Lịch sử thay đổi trạng thái (Timeline) --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Lịch sử trạng thái phiếu</h6>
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
                                    Bởi: {{ $h->changer?->name ?? 'Hệ thống' }} ({{ $h->changer?->role ?? 'system' }})
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Cột phải: Thông tin Xe, Khách hàng & Mốc thời gian --}}
    <div class="col-lg-5">
        {{-- Xe & Khách hàng --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-primary me-2"></i>Thông tin Xe & Khách</h6>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0 small">
                    <dt class="col-4 text-muted">Biển số:</dt>
                    <dd class="col-8 fw-bold fs-6 text-primary">{{ $repairOrder->vehicle?->license_plate }}</dd>

                    <dt class="col-4 text-muted">Hãng / Dòng:</dt>
                    <dd class="col-8">{{ $repairOrder->vehicle?->brand }} {{ $repairOrder->vehicle?->model }} ({{ $repairOrder->vehicle?->year }})</dd>

                    <dt class="col-4 text-muted">Màu xe:</dt>
                    <dd class="col-8">{{ $repairOrder->vehicle?->color }}</dd>

                    <dt class="col-4 text-muted">Khách hàng:</dt>
                    <dd class="col-8 fw-semibold">{{ $repairOrder->customer?->name }} (Mã: {{ $repairOrder->customer?->code }})</dd>

                    <dt class="col-4 text-muted">Số ĐT:</dt>
                    <dd class="col-8">{{ $repairOrder->customer?->phone }}</dd>

                    <dt class="col-4 text-muted">Người giao xe:</dt>
                    <dd class="col-8">{{ $repairOrder->delivered_by_name ?? '—' }} ({{ $repairOrder->delivered_by_phone ?? '—' }})</dd>
                </dl>
            </div>
        </div>

        {{-- Các mốc thời gian --}}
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

{{-- MODAL HỦY PHIẾU --}}
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.repair-orders.cancel', $repairOrder) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold" id="cancelModalLabel"><i class="bi bi-x-octagon me-1"></i>Xác nhận hủy phiếu sửa chữa</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning small mb-3">
                        <i class="bi bi-exclamation-triangle me-1"></i>Phiếu sau khi hủy sẽ bị khóa hoàn toàn. Bắt buộc phải cung cấp lý do hủy.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lý do hủy phiếu <span class="text-danger">*</span></label>
                        <textarea name="cancel_reason" rows="3" class="form-control" placeholder="Ví dụ: Khách hàng không đồng ý chi phí phụ tùng..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-sm btn-danger px-3">Xác nhận hủy</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL GÁN KỸ THUẬT VIÊN --}}
<div class="modal fade" id="assignTechModal" tabindex="-1" aria-labelledby="assignTechModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.repair-orders.assign', $repairOrder) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="assignTechModalLabel">Phân công kỹ thuật viên</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn kỹ thuật viên</label>
                        <select name="technician_id" class="form-select" required>
                            <option value="">-- Chọn kỹ thuật viên --</option>
                            @foreach($technicians as $t)
                                <option value="{{ $t->id }}" {{ $repairOrder->technician_id == $t->id ? 'selected' : '' }}>
                                    {{ $t->name }} ({{ $t->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary">Lưu phân công</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL SỬA CHẨN ĐOÁN & GHI CHÚ --}}
<div class="modal fade" id="editDetailsModal" tabindex="-1" aria-labelledby="editDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.repair-orders.update', $repairOrder) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="editDetailsModalLabel">Cập nhật Chẩn đoán & Ghi chú</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kết quả chẩn đoán kỹ thuật</label>
                        <textarea name="diagnosis" rows="3" class="form-control">{{ $repairOrder->diagnosis }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ghi chú phát sinh / Thỏa thuận khách</label>
                        <textarea name="notes" rows="3" class="form-control">{{ $repairOrder->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary">Lưu thay đổi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
