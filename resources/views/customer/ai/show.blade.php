@extends('layouts.customer')
@section('title', 'Chi tiết Tư vấn AI #' . $consultation->id)

@section('content')
@php
    $resp = $consultation->ai_response ?? [];
    $isFallback = (bool) ($resp['is_fallback'] ?? false);
    $severity = $resp['severity'] ?? 'medium';
    $severityLabel = match($severity) {
        'high' => 'Cao (Cần kiểm tra sớm)',
        'medium' => 'Trung bình',
        default => 'Thấp',
    };
    $severityBadge = match($severity) {
        'high' => 'bg-danger',
        'medium' => 'bg-warning text-dark',
        default => 'bg-secondary',
    };
    $possibleCauses = $resp['possible_causes'] ?? [];
    if (empty($possibleCauses) && isset($resp['diagnostic'])) {
        $possibleCauses = [$resp['diagnostic']];
    }
    $recommendedChecks = $resp['recommended_checks'] ?? [];
    $suggestedServices = $resp['suggested_services'] ?? [];
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('customer.ai.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Quay lại Trợ lý AI
        </a>
        <span class="text-muted small">{{ $consultation->created_at?->format('d/m/Y H:i') }}</span>
    </div>

    @if($isFallback)
        <div class="alert alert-warning border-warning shadow-sm">
            <i class="bi bi-wifi-off me-2"></i>
            <strong>{{ $resp['fallback_message'] ?? 'Trợ lý AI tạm thời không khả dụng' }}</strong> —
            Hệ thống đang hiển thị thông tin tham khảo từ cơ sở tri thức kỹ thuật của gara.
        </div>
    @endif

    <div class="alert alert-info small">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Lưu ý:</strong> {{ \App\Services\AiConsultationService::DISCLAIMER }}
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold">Triệu chứng đã mô tả</span>
                            <h5 class="fw-bold mt-1 mb-0">{{ $consultation->question }}</h5>
                            @if($consultation->vehicle)
                                <div class="text-muted small mt-1">
                                    <i class="bi bi-car-front me-1"></i>
                                    {{ $consultation->vehicle->brand }} {{ $consultation->vehicle->model }} ({{ $consultation->vehicle->year }})
                                </div>
                            @endif
                        </div>
                        <span class="badge {{ $severityBadge }} px-3 py-2">{{ $severityLabel }}</span>
                    </div>

                    @if(!empty($resp['summary']))
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <div class="fw-semibold text-primary mb-1"><i class="bi bi-clipboard2-pulse me-1"></i>Tóm tắt nhận định</div>
                            <p class="mb-0">{{ $resp['summary'] }}</p>
                        </div>
                    @endif

                    @if(!empty($possibleCauses))
                        <h6 class="fw-bold mt-3"><i class="bi bi-search text-warning me-1"></i>Nguyên nhân có thể</h6>
                        <ul class="mb-3">
                            @foreach($possibleCauses as $cause)
                                <li>{{ $cause }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if(!empty($recommendedChecks))
                        <h6 class="fw-bold mt-3"><i class="bi bi-list-check text-success me-1"></i>Hạng mục nên kiểm tra</h6>
                        <ul class="mb-3">
                            @foreach($recommendedChecks as $check)
                                <li>{{ $check }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if(!empty($resp['warning']))
                        <div class="alert alert-danger small mb-0 mt-3">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i>
                            <strong>Cảnh báo:</strong> {{ $resp['warning'] }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Dịch vụ gợi ý từ cơ sở tri thức thật --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-wrench-adjustable text-primary me-2"></i>Dịch vụ gợi ý tại Gara</h6>
                    <a href="{{ route('customer.repair-orders.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-calendar-plus me-1"></i>Đặt lịch sửa chữa
                    </a>
                </div>
                <div class="card-body">
                    @if(!empty($suggestedServices))
                        <div class="list-group list-group-flush">
                            @foreach($suggestedServices as $srv)
                                @if(is_array($srv))
                                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">{{ $srv['name'] ?? '' }}</span>
                                        @if(isset($srv['price']))
                                            <span class="text-primary fw-bold font-monospace">{{ number_format((float) $srv['price']) }} đ</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="list-group-item px-0">{{ $srv }}</div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">Chưa có dịch vụ gợi ý cụ thể. Vui lòng đặt lịch để kỹ thuật viên kiểm tra trực tiếp.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-star text-warning me-2"></i>Đánh giá tư vấn</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('customer.ai.feedback', $consultation) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kết quả này có hữu ích không?</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="feedback" id="fb_helpful" value="helpful"
                                       {{ old('feedback', $consultation->feedback) === 'helpful' ? 'checked' : '' }} required>
                                <label class="btn btn-outline-success btn-sm flex-fill" for="fb_helpful">
                                    <i class="bi bi-hand-thumbs-up me-1"></i>Hữu ích
                                </label>

                                <input type="radio" class="btn-check" name="feedback" id="fb_not_helpful" value="not_helpful"
                                       {{ old('feedback', $consultation->feedback) === 'not_helpful' ? 'checked' : '' }} required>
                                <label class="btn btn-outline-danger btn-sm flex-fill" for="fb_not_helpful">
                                    <i class="bi bi-hand-thumbs-down me-1"></i>Chưa hữu ích
                                </label>
                            </div>
                            @error('feedback') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nhận xét thêm</label>
                            <textarea name="comment" rows="3" class="form-control @error('comment') is-invalid @enderror"
                                      placeholder="Chia sẻ trải nghiệm của bạn...">{{ old('comment', $consultation->comment) }}</textarea>
                            @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-send me-1"></i>Gửi đánh giá
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
