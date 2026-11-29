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
                @if($repairOrder->invoice && $repairOrder->invoice->isPaid())
                    <form method="POST" action="{{ route('admin.repair-orders.status', $repairOrder) }}" class="d-inline"
                          onsubmit="return confirm('Xác nhận bàn giao xe cho khách hàng?')">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" class="btn btn-dark btn-sm fw-semibold shadow-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Bàn giao xe
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm" disabled title="Hóa đơn chưa được thanh toán đủ. Không thể bàn giao xe">
                        <i class="bi bi-lock me-1"></i>Bàn giao xe (Chưa thanh toán)
                    </button>
                @endif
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
                                        {{ $h->from_status ? \App\Models\RepairOrder::labelForStatus($h->from_status) . ' → ' : '' }}{{ \App\Models\RepairOrder::labelForStatus($h->to_status) }}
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
        <div class="card border-0 shadow-sm rounded-3 mb-4">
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

        {{-- Tóm tắt chi phí dự kiến / Hóa đơn --}}
        @if($repairOrder->invoice)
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
                        <a href="{{ route('admin.invoices.show', $repairOrder->invoice) }}" class="font-monospace fw-bold text-decoration-none">
                            {{ $repairOrder->invoice->invoice_number }}
                        </a>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Tiền dịch vụ & phụ tùng:</span>
                        <span class="font-monospace">{{ number_format($repairOrder->invoice->subtotal, 0, ',', '.') }} đ</span>
                    </div>
                    @if($repairOrder->invoice->discount > 0)
                        <div class="d-flex justify-content-between mb-2 small text-danger">
                            <span>Chiết khấu:</span>
                            <span class="font-monospace">-{{ number_format($repairOrder->invoice->discount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Thuế VAT ({{ $repairOrder->invoice->tax_rate }}%):</span>
                        <span class="font-monospace">{{ number_format($repairOrder->invoice->tax, 0, ',', '.') }} đ</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-dark">Tổng thanh toán:</span>
                        <span class="fs-5 fw-bold text-primary font-monospace">{{ number_format($repairOrder->invoice->total, 0, ',', '.') }} đ</span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.invoices.show', $repairOrder->invoice) }}" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="bi bi-eye me-1"></i>Chi tiết HĐ
                        </a>
                        <a href="{{ route('admin.invoices.print', $repairOrder->invoice) }}" class="btn btn-outline-secondary btn-sm" target="_blank" title="In">
                            <i class="bi bi-printer"></i>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-cash-stack text-success me-2"></i>Chi phí tạm tính</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tiền dịch vụ:</span>
                        <strong class="font-monospace">{{ number_format($repairOrder->totalServicesPrice(), 0, ',', '.') }} đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tiền phụ tùng:</span>
                        <strong class="font-monospace">{{ number_format($repairOrder->totalPartsPrice(), 0, ',', '.') }} đ</strong>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Tổng tạm tính:</span>
                        <span class="fs-5 fw-bold text-primary font-monospace">{{ number_format($repairOrder->estimatedTotal(), 0, ',', '.') }} đ</span>
                    </div>
                    <div class="text-muted small mt-2">Hóa đơn chính thức sẽ được tạo tự động khi hoàn tất sửa chữa.</div>
                </div>
            </div>
        @endif
    </div>

    {{-- Hạng mục Dịch vụ & Phụ tùng --}}
    <div class="col-12">
        @include('repair_orders.partials.ai_consultations', [
            'recentAiConsultations' => $recentAiConsultations ?? collect(),
            'canAddSuggestedServices' => $repairOrder->status === 'in_progress',
            'addSuggestedRoute' => route('admin.repair-orders.suggested-services.add', $repairOrder),
        ])

        {{-- Bảng Dịch vụ --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary">
                    <i class="bi bi-wrench-adjustable me-2"></i>Dịch vụ kỹ thuật thực hiện ({{ $repairOrder->orderServices->count() }})
                </h6>
                @if($repairOrder->status === 'in_progress')
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                        <i class="bi bi-plus-circle me-1"></i>Thêm dịch vụ
                    </button>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 50px;">#</th>
                                <th>Tên dịch vụ</th>
                                <th class="text-end">Đơn giá niêm yết</th>
                                <th class="text-center" style="width: 100px;">Số lượng</th>
                                <th class="text-end" style="width: 150px;">Thành tiền</th>
                                <th>Ghi chú</th>
                                <th class="text-end pe-3" style="width: 80px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($repairOrder->orderServices as $idx => $os)
                                <tr>
                                    <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                    <td class="fw-semibold text-dark">{{ $os->service?->name ?? 'Dịch vụ đã xóa' }}</td>
                                    <td class="text-end font-monospace">{{ number_format($os->unit_price, 0, ',', '.') }} đ</td>
                                    <td class="text-center font-monospace">{{ $os->quantity }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($os->subtotal, 0, ',', '.') }} đ</td>
                                    <td class="small text-muted">{{ $os->notes ?? '—' }}</td>
                                    <td class="text-end pe-3">
                                        @if($repairOrder->status === 'in_progress')
                                            <form action="{{ route('admin.repair-orders.services.remove', [$repairOrder, $os->id]) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa dịch vụ này khỏi phiếu?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa dịch vụ">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Chưa có dịch vụ nào trong phiếu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bảng Phụ tùng --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary">
                    <i class="bi bi-gear-wide-connected me-2"></i>Phụ tùng & Vật tư thay thế ({{ $repairOrder->orderParts->count() }})
                </h6>
                @if($repairOrder->status === 'in_progress')
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPartModal">
                        <i class="bi bi-plus-circle me-1"></i>Thêm phụ tùng (Xuất kho)
                    </button>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 50px;">#</th>
                                <th style="width: 130px;">Mã phụ tùng</th>
                                <th>Tên phụ tùng</th>
                                <th>ĐVT</th>
                                <th class="text-end">Đơn giá xuất</th>
                                <th class="text-center" style="width: 100px;">Số lượng</th>
                                <th class="text-end" style="width: 150px;">Thành tiền</th>
                                <th class="text-end pe-3" style="width: 100px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($repairOrder->orderParts as $idx => $op)
                                <tr>
                                    <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                    <td class="font-monospace fw-semibold">{{ $op->part?->code }}</td>
                                    <td class="fw-semibold text-dark">{{ $op->part?->name ?? 'Phụ tùng đã xóa' }}</td>
                                    <td>{{ $op->part?->unit }}</td>
                                    <td class="text-end font-monospace">{{ number_format($op->unit_price, 0, ',', '.') }} đ</td>
                                    <td class="text-center font-monospace">{{ $op->quantity }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($op->subtotal, 0, ',', '.') }} đ</td>
                                    <td class="text-end pe-3">
                                        @if($repairOrder->status === 'in_progress')
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa và hoàn kho"
                                                    data-bs-toggle="modal" data-bs-target="#removePartModal-{{ $op->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                            {{-- Modal Xóa phụ tùng kèm lý do --}}
                                            <div class="modal fade" id="removePartModal-{{ $op->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('admin.repair-orders.parts.remove', [$repairOrder, $op->id]) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <div class="modal-content text-start">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h6 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Xóa phụ tùng & hoàn trả kho</h6>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Bạn sắp xóa phụ tùng <strong>{{ $op->part?->name }}</strong> (SL: {{ $op->quantity }} {{ $op->part?->unit }}). Số lượng này sẽ được hoàn trả lại tồn kho qua bút toán điều chỉnh.</p>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Lý do xóa / hoàn kho</label>
                                                                    <input type="text" name="reason" class="form-control" placeholder="Khách đổi ý, lắp thừa, không vừa..." required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                                                                <button type="submit" class="btn btn-sm btn-danger">Xác nhận xóa & hoàn kho</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">Chưa có phụ tùng nào được xuất cho phiếu này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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

{{-- MODAL THÊM DỊCH VỤ --}}
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.repair-orders.services.add', $repairOrder) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold" id="addServiceModalLabel"><i class="bi bi-wrench-adjustable me-1"></i>Thêm dịch vụ kỹ thuật</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn dịch vụ <span class="text-danger">*</span></label>
                        <select name="service_id" class="form-select" required>
                            <option value="">-- Chọn dịch vụ --</option>
                            @foreach($availableServices->groupBy('parent_category') as $parentCat => $srvList)
                                <optgroup label="📂 {{ $parentCat }}">
                                    @foreach($srvList as $srv)
                                        <option value="{{ $srv->id }}">
                                            {{ $srv->sub_category ? '[' . $srv->sub_category . '] ' : '' }}{{ $srv->name }} ({{ number_format($srv->price, 0, ',', '.') }} đ)
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Số lượng <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ghi chú công việc</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Ví dụ: Thay dầu máy 4L, lọc nhớt mới..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Thêm dịch vụ</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL THÊM PHỤ TÙNG (XUẤT KHO) --}}
<div class="modal fade" id="addPartModal" tabindex="-1" aria-labelledby="addPartModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.repair-orders.parts.add', $repairOrder) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold" id="addPartModalLabel"><i class="bi bi-box-arrow-right me-1"></i>Xuất phụ tùng vào phiếu</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn phụ tùng <span class="text-danger">*</span></label>
                        <select name="part_id" class="form-select" required>
                            <option value="">-- Chọn phụ tùng --</option>
                            @foreach($availableParts->groupBy('parent_category') as $parentCat => $partsList)
                                <optgroup label="📂 {{ $parentCat }}">
                                    @foreach($partsList as $p)
                                        <option value="{{ $p->id }}" {{ $p->stock_quantity <= 0 ? 'disabled' : '' }}>
                                            [{{ $p->code }}] {{ $p->name }} {{ $p->sub_category ? '(' . $p->sub_category . ') ' : '' }}(Tồn: {{ $p->stock_quantity }} {{ $p->unit }}) - {{ number_format($p->price, 0, ',', '.') }} đ
                                            @if($p->stock_quantity <= 0) [HẾT HÀNG] @endif
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Số lượng xuất <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                        <div class="form-text small">Hệ thống sẽ tự động trừ tồn kho và ghi nhận bút toán xuất kho.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Xác nhận xuất phụ tùng</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
