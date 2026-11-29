@extends('layouts.customer')
@section('title', 'Chatbot Trợ lý AI Tư vấn Sửa chữa')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        {{-- Cột trái: Nút Tạo cuộc hỏi đáp mới + Lịch sử tư vấn --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Lịch sử tư vấn</h6>
                    <a href="{{ route('customer.ai.index', ['new' => 1]) }}" class="btn btn-primary btn-sm fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i>Cuộc hỏi đáp mới
                    </a>
                </div>
                <div class="card-body p-0" style="max-height: 580px; overflow-y: auto;">
                    @if($consultations instanceof \Illuminate\Pagination\AbstractPaginator && $consultations->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($consultations as $item)
                                @php
                                    $isActive = $activeConsultation && $activeConsultation->id === $item->id;
                                    $resp = $item->ai_response ?? [];
                                    $sev = $resp['severity'] ?? 'medium';
                                    $sevBadge = match($sev) {
                                        'high' => 'bg-danger',
                                        'medium' => 'bg-warning text-dark',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <a href="{{ route('customer.ai.index', ['consultation_id' => $item->id]) }}"
                                   class="list-group-item list-group-item-action p-3 {{ $isActive ? 'active' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <span class="fw-semibold small">{{ Str::limit($item->question, 65) }}</span>
                                        <span class="badge {{ $isActive ? 'bg-white text-primary' : $sevBadge }}" style="font-size: 0.68rem;">
                                            {{ strtoupper($sev) }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                                        <span class="{{ $isActive ? 'text-white-50' : 'text-muted' }}">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $item->created_at?->format('d/m/Y H:i') }}
                                        </span>
                                        @if($item->vehicle)
                                            <span class="{{ $isActive ? 'text-white-50' : 'text-muted' }}">
                                                {{ $item->vehicle->brand }} {{ $item->vehicle->model }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        @if($consultations->hasPages())
                            <div class="p-3 border-top">
                                {{ $consultations->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5 px-3 text-muted">
                            <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                            <p class="small mb-0">Chưa có lịch sử tư vấn nào. Hãy bắt đầu cuộc hỏi đáp mới ở khung bên phải.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cột phải: Khung Chatbot --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                {{-- Header Chatbot --}}
                <div class="card-header bg-primary text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-robot fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Trợ lý AI Gara Ô Tô</h5>
                            <small class="text-white-50">
                                @if($activeConsultation)
                                    Đang xem lại tư vấn #{{ $activeConsultation->id }} ({{ $activeConsultation->created_at?->format('d/m/Y H:i') }})
                                @else
                                    Cuộc hỏi đáp mới &bull; Hỏi đáp không giới hạn
                                @endif
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($activeConsultation)
                            <a href="{{ route('customer.ai.index', ['new' => 1]) }}" class="btn btn-light btn-sm fw-semibold text-primary">
                                <i class="bi bi-plus-circle me-1"></i>Hỏi câu mới
                            </a>
                        @else
                            <span class="badge bg-light text-primary px-3 py-2">
                                <i class="bi bi-infinity me-1"></i>Không giới hạn
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Khung hội thoại Chatbot --}}
                <div id="ai-chat-messages" class="card-body p-4" style="height: 460px; overflow-y: auto; background-color: #f8fafc;">
                    {{-- Lời chào mặc định từ Bot --}}
                    <div class="d-flex align-items-start gap-2 mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                            <i class="bi bi-robot"></i>
                        </div>
                        <div class="bg-white border shadow-sm rounded-4 p-3" style="max-width: 85%;">
                            <div class="fw-semibold text-primary mb-1">Trợ lý AI</div>
                            <p class="mb-1 small">
                                Xin chào! Hãy chọn xe (nếu có) và mô tả dấu hiệu bất thường của xe ở ô bên dưới.
                                Tôi sẽ phân tích nguyên nhân có thể và gợi ý các giải pháp kiểm tra, sửa chữa phù hợp tại gara.
                            </p>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-shield-check me-1"></i>Thông tin cá nhân (biển số, VIN, SĐT, địa chỉ) luôn được bảo mật và không gửi ra ngoài.
                            </div>
                        </div>
                    </div>

                    @if($activeConsultation)
                        @php
                            $resp = $activeConsultation->ai_response ?? [];
                            $isFallback = (bool) ($resp['is_fallback'] ?? false);
                            $sev = $resp['severity'] ?? 'medium';
                            $sevLabel = match($sev) {
                                'high' => 'Mức độ: Cao',
                                'medium' => 'Mức độ: Trung bình',
                                default => 'Mức độ: Thấp',
                            };
                            $sevBadge = match($sev) {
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

                        {{-- Tin nhắn của Khách hàng (Bên phải) --}}
                        <div class="d-flex justify-content-end mb-3">
                            <div class="bg-primary text-white rounded-4 p-3 shadow-sm" style="max-width: 80%;">
                                @if($activeConsultation->vehicle)
                                    <div class="mb-1">
                                        <span class="badge bg-white text-primary small">
                                            <i class="bi bi-car-front me-1"></i>{{ $activeConsultation->vehicle->brand }} {{ $activeConsultation->vehicle->model }} ({{ $activeConsultation->vehicle->year }})
                                        </span>
                                    </div>
                                @endif
                                <div class="mb-1">{{ $activeConsultation->question }}</div>
                                <div class="text-white-50 text-end" style="font-size: 0.75rem;">
                                    {{ $activeConsultation->created_at?->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>

                        {{-- Phản hồi của Bot AI (Bên trái) --}}
                        <div class="d-flex align-items-start gap-2 mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                                <i class="bi bi-robot"></i>
                            </div>
                            <div class="bg-white border shadow-sm rounded-4 p-3" style="max-width: 88%;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <span class="fw-bold text-primary">Trợ lý AI</span>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($isFallback)
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                <i class="bi bi-wifi-off me-1"></i>{{ $resp['fallback_message'] ?? 'Trợ lý AI tạm thời không khả dụng' }}
                                            </span>
                                        @endif
                                        <span class="badge {{ $sevBadge }}">{{ $sevLabel }}</span>
                                    </div>
                                </div>

                                @if(!empty($resp['summary']))
                                    <p class="mb-2">{{ $resp['summary'] }}</p>
                                @endif

                                @if(!empty($possibleCauses))
                                    <div class="mb-2">
                                        <div class="fw-semibold small text-dark mb-1">
                                            <i class="bi bi-search text-warning me-1"></i>Nguyên nhân có thể:
                                        </div>
                                        <ul class="small mb-0 ps-3">
                                            @foreach($possibleCauses as $cause)
                                                <li>{{ $cause }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if(!empty($recommendedChecks))
                                    <div class="mb-2">
                                        <div class="fw-semibold small text-dark mb-1">
                                            <i class="bi bi-tools text-success me-1"></i>Giải pháp &amp; hướng kiểm tra đề xuất:
                                        </div>
                                        <ul class="small mb-0 ps-3">
                                            @foreach($recommendedChecks as $check)
                                                <li>{{ $check }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if(!empty($suggestedServices))
                                    <div class="bg-light rounded-3 p-2 mb-2 border">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold small text-primary">
                                                <i class="bi bi-wrench-adjustable me-1"></i>Dịch vụ gợi ý tại Gara:
                                            </span>
                                            <a href="{{ route('customer.repair-orders.create') }}" class="btn btn-sm btn-primary py-0 px-2" style="font-size: 0.78rem;">
                                                <i class="bi bi-calendar-plus me-1"></i>Đặt lịch sửa chữa
                                            </a>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($suggestedServices as $srv)
                                                @if(is_array($srv))
                                                    <span class="badge bg-white text-dark border py-1 px-2">
                                                        {{ $srv['name'] ?? '' }}
                                                        @if(isset($srv['price']))
                                                            <span class="text-primary ms-1">({{ number_format((float) $srv['price']) }} đ)</span>
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="badge bg-white text-dark border py-1 px-2">{{ $srv }}</span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($resp['warning']))
                                    <div class="alert alert-danger py-1 px-2 small mb-2">
                                        <i class="bi bi-exclamation-octagon-fill me-1"></i>{{ $resp['warning'] }}
                                    </div>
                                @endif

                                <div class="border-top pt-2 mt-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <small class="text-muted" style="font-size: 0.76rem;">
                                        <i class="bi bi-info-circle me-1"></i>{{ \App\Services\AiConsultationService::DISCLAIMER }}
                                    </small>
                                    <div class="d-flex align-items-center gap-1">
                                        <form action="{{ route('customer.ai.feedback', $activeConsultation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="feedback" value="helpful">
                                            <button type="submit" class="btn btn-sm {{ $activeConsultation->feedback === 'helpful' ? 'btn-success' : 'btn-outline-success' }} py-0 px-2" style="font-size: 0.75rem;">
                                                <i class="bi bi-hand-thumbs-up"></i> Hữu ích
                                            </button>
                                        </form>
                                        <form action="{{ route('customer.ai.feedback', $activeConsultation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="feedback" value="not_helpful">
                                            <button type="submit" class="btn btn-sm {{ $activeConsultation->feedback === 'not_helpful' ? 'btn-danger' : 'btn-outline-danger' }} py-0 px-2" style="font-size: 0.75rem;">
                                                <i class="bi bi-hand-thumbs-down"></i> Chưa hữu ích
                                            </button>
                                        </form>
                                        <a href="{{ route('customer.ai.show', $activeConsultation) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;">
                                            Chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Thanh nhập câu hỏi Chatbot --}}
                <div class="card-footer bg-white p-3 border-top">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="small text-muted align-self-center">Gợi ý nhanh:</span>
                        @foreach([
                            'Khi đạp phanh phát ra tiếng rít chói tai',
                            'Điều hòa xe thổi gió yếu và không mát',
                            'Động cơ bị rung giật khi chạy chậm hoặc dừng đèn đỏ',
                            'Xe khó đề nổ vào buổi sáng, đèn pha yếu',
                        ] as $quickPrompt)
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill quick-prompt-btn"
                                    data-prompt="{{ $quickPrompt }}" style="font-size: 0.76rem;">
                                {{ $quickPrompt }}
                            </button>
                        @endforeach
                    </div>

                    <form id="ai-chat-form" action="{{ route('customer.ai.consult') }}" method="POST">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Xe cần tư vấn (tùy chọn)</label>
                                <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                                    <option value="">-- Không chọn xe --</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted mb-1">Nhập triệu chứng xe của bạn</label>
                                <textarea name="question" id="ai-question-input" rows="2"
                                          class="form-control @error('question') is-invalid @enderror"
                                          placeholder="Mô tả triệu chứng (Enter để gửi, Shift+Enter xuống dòng)..."
                                          required>{{ old('question') }}</textarea>
                                @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-2">
                                <button type="submit" id="ai-submit-btn" class="btn btn-primary w-100 py-2 fw-semibold">
                                    <i class="bi bi-send-fill me-1"></i>Gửi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('ai-chat-messages');
    const input = document.getElementById('ai-question-input');
    const form = document.getElementById('ai-chat-form');
    const submitBtn = document.getElementById('ai-submit-btn');

    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    document.querySelectorAll('.quick-prompt-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (input) {
                input.value = this.dataset.prompt || '';
                input.focus();
            }
        });
    });

    if (input && form) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (input.value.trim().length > 0) {
                    form.requestSubmit();
                }
            }
        });
    }

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang phân tích...';
        });
    }
});
</script>
@endpush
@endsection
