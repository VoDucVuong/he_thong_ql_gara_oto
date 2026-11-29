{{-- Tư vấn AI gần nhất của khách hàng / xe --}}
@if(isset($recentAiConsultations) && $recentAiConsultations->isNotEmpty())
    <div class="card border-0 shadow-sm rounded-3 mb-4 border-start border-4 border-info">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-info-emphasis">
                <i class="bi bi-robot text-info me-2"></i>Tư vấn AI gần nhất của khách / xe
            </h6>
            <span class="badge bg-info-subtle text-info-emphasis">Tham khảo kỹ thuật</span>
        </div>
        <div class="card-body">
            @foreach($recentAiConsultations as $consult)
                @php
                    $resp = $consult->ai_response ?? [];
                    $suggestedServices = collect($resp['suggested_services'] ?? [])->filter(fn ($s) => is_array($s) && isset($s['id'], $s['name']));
                @endphp
                <div class="@if(!$loop->last) border-bottom pb-3 mb-3 @endif">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong class="text-dark">{{ $consult->question }}</strong>
                        <small class="text-muted ms-2 text-nowrap">{{ $consult->created_at?->format('d/m/Y H:i') }}</small>
                    </div>
                    @if(!empty($resp['summary']))
                        <p class="small text-muted mb-2">{{ $resp['summary'] }}</p>
                    @endif

                    @if($suggestedServices->isNotEmpty())
                        @if($canAddSuggestedServices)
                            <form action="{{ $addSuggestedRoute }}" method="POST" class="mt-2">
                                @csrf
                                <div class="small fw-semibold text-primary mb-2">
                                    Dịch vụ gợi ý từ cơ sở tri thức (tích chọn và xác nhận để thêm vào phiếu):
                                </div>
                                <div class="row g-2 mb-2">
                                    @foreach($suggestedServices as $srv)
                                        <div class="col-md-6">
                                            <div class="form-check border rounded p-2 ps-4 bg-light">
                                                <input class="form-check-input" type="checkbox" name="service_ids[]"
                                                       value="{{ $srv['id'] }}" id="ai_srv_{{ $consult->id }}_{{ $srv['id'] }}">
                                                <label class="form-check-label small" for="ai_srv_{{ $consult->id }}_{{ $srv['id'] }}">
                                                    <span class="fw-semibold">{{ $srv['name'] }}</span>
                                                    @if(isset($srv['price']))
                                                        <span class="text-muted">({{ number_format((float) $srv['price']) }} đ)</span>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-sm btn-info text-white fw-semibold"
                                        onclick="return confirm('Xác nhận thêm các dịch vụ gợi ý đã chọn vào phiếu sửa chữa?');">
                                    <i class="bi bi-check2-square me-1"></i>Xác nhận thêm dịch vụ đã chọn
                                </button>
                            </form>
                        @else
                            <div class="small text-muted">
                                <strong>Dịch vụ gợi ý:</strong>
                                @foreach($suggestedServices as $srv)
                                    <span class="badge bg-light text-dark border me-1">{{ $srv['name'] }}</span>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach
            <div class="small text-muted mt-2">
                <i class="bi bi-info-circle me-1"></i>{{ \App\Services\AiConsultationService::DISCLAIMER }}
            </div>
        </div>
    </div>
@endif
