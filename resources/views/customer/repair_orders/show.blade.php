@extends('layouts.customer')

@section('title', 'Phiếu sửa chữa ' . $repairOrder->code)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('customer.repair-orders.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách phiếu
            </a>
            <div class="d-flex align-items-center gap-3 mt-1">
                <h4 class="fw-bold mb-0">Phiếu: <span class="text-primary font-monospace">{{ $repairOrder->code }}</span></h4>
                <span class="badge {{ $repairOrder->statusBadgeClass() }} fs-6">
                    {{ $repairOrder->statusLabel() }}
                </span>
            </div>
        </div>
    </div>

    @if($repairOrder->status === 'cancelled')
        <div class="alert alert-danger shadow-sm border-0 mb-4" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-2"></i>Phiếu dịch vụ đã được hủy</h6>
            <div class="small">Lý do: {{ $repairOrder->cancel_reason ?? 'Theo thỏa thuận tại gara' }}</div>
        </div>
    @elseif($repairOrder->status === 'completed')
        <div class="alert alert-success shadow-sm border-0 mb-4" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Xe đã sẵn sàng bàn giao!</h6>
            <div class="small">Xe của bạn đã hoàn tất kiểm tra và sửa chữa. Kính mời quý khách tới gara để nhận xe.</div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            {{-- Thông tin dịch vụ & chẩn đoán --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-wrench-adjustable me-2"></i>Chi tiết yêu cầu dịch vụ</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Nội dung bạn yêu cầu / Triệu chứng:</small>
                        <div class="p-3 bg-light rounded text-dark mt-1">{{ $repairOrder->symptom_description }}</div>
                    </div>

                    @if($repairOrder->diagnosis)
                        <div class="mb-3">
                            <small class="text-muted d-block fw-semibold">Kết quả chẩn đoán của gara:</small>
                            <div class="p-3 bg-light rounded text-dark mt-1">{{ $repairOrder->diagnosis }}</div>
                        </div>
                    @endif

                    @if($repairOrder->odometer_in)
                        <div class="row g-2 mt-2 pt-2 border-top small text-muted">
                            <div class="col-6">
                                Số ODO khi vào gara: <strong class="text-dark">{{ number_format($repairOrder->odometer_in) }} km</strong>
                            </div>
                            <div class="col-6">
                                Mức nhiên liệu: <strong class="text-dark">{{ $repairOrder->fuelLevelLabel() }}</strong>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tiến trình xử lý (Timeline) --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Tiến trình xử lý</h6>
                </div>
                <div class="card-body p-4">
                    @if($repairOrder->statusHistories->isEmpty())
                        <p class="text-muted mb-0">Chưa có tiến trình.</p>
                    @else
                        <div class="timeline position-relative ps-3">
                            @foreach($repairOrder->statusHistories as $h)
                                <div class="position-relative mb-3 pb-2 border-bottom">
                                    <div class="d-flex justify-content-between">
                                        <strong class="text-primary small">
                                            @php
                                                $statusName = match($h->to_status) {
                                                    'received' => 'Gara tiếp nhận xe',
                                                    'in_progress' => 'Đang tiến hành sửa chữa',
                                                    'waiting_parts' => 'Chờ phụ tùng chính hãng',
                                                    'completed' => 'Đã sửa xong, kiểm tra hoàn tất',
                                                    'delivered' => 'Đã bàn giao xe cho khách',
                                                    'cancelled' => 'Đã hủy phiếu',
                                                    default => $h->to_status,
                                                };
                                            @endphp
                                            {{ $statusName }}
                                        </strong>
                                        <span class="text-muted small">{{ $h->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if($h->to_status === 'cancelled' && $repairOrder->cancel_reason)
                                        <div class="text-danger small mt-1">Lý do: {{ $repairOrder->cancel_reason }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            {{-- Thông tin xe --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-primary me-2"></i>Thông tin xe của bạn</h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Biển số:</dt>
                        <dd class="col-7 fw-bold fs-6 text-primary">{{ $repairOrder->vehicle?->license_plate }}</dd>

                        <dt class="col-5 text-muted">Hãng / Dòng:</dt>
                        <dd class="col-7">{{ $repairOrder->vehicle?->brand }} {{ $repairOrder->vehicle?->model }}</dd>

                        <dt class="col-5 text-muted">Năm sản xuất:</dt>
                        <dd class="col-7">{{ $repairOrder->vehicle?->year }}</dd>

                        <dt class="col-5 text-muted">Màu sơn:</dt>
                        <dd class="col-7">{{ $repairOrder->vehicle?->color }}</dd>
                    </dl>
                </div>
            </div>

            @if($repairOrder->invoice)
                {{-- Hóa đơn thanh toán --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-receipt me-2"></i>Hóa đơn thanh toán</h6>
                        <span class="badge {{ $repairOrder->invoice->statusBadgeClass() }}">
                            {{ $repairOrder->invoice->statusLabel() }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Mã hóa đơn:</span>
                            <span class="font-monospace fw-bold">{{ $repairOrder->invoice->invoice_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Tổng chi phí:</span>
                            <span class="font-monospace fw-bold fs-6 text-primary">{{ number_format($repairOrder->invoice->total, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('customer.invoices.show', $repairOrder->invoice) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết hóa đơn
                            </a>
                            <a href="{{ route('customer.invoices.print', $repairOrder->invoice) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                                <i class="bi bi-printer me-1"></i>In hóa đơn
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Thông tin mốc thời gian --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar-check text-primary me-2"></i>Thời gian</h6>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2 d-flex justify-content-between">
                            <span class="text-muted">Tiếp nhận yêu cầu:</span>
                            <strong>{{ $repairOrder->received_at ? $repairOrder->received_at->format('d/m/Y H:i') : '—' }}</strong>
                        </li>
                        @if($repairOrder->started_at)
                            <li class="mb-2 d-flex justify-content-between">
                                <span class="text-muted">Bắt đầu sửa:</span>
                                <strong>{{ $repairOrder->started_at->format('d/m/Y H:i') }}</strong>
                            </li>
                        @endif
                        @if($repairOrder->completed_at)
                            <li class="mb-2 d-flex justify-content-between">
                                <span class="text-muted">Hoàn thành sửa:</span>
                                <strong class="text-success">{{ $repairOrder->completed_at->format('d/m/Y H:i') }}</strong>
                            </li>
                        @endif
                        @if($repairOrder->delivered_at)
                            <li class="mb-2 d-flex justify-content-between">
                                <span class="text-muted">Nhận bàn giao xe:</span>
                                <strong>{{ $repairOrder->delivered_at->format('d/m/Y H:i') }}</strong>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
