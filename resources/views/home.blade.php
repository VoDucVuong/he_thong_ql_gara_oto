@extends('layouts.customer')

@section('title', 'Trang chủ - Gara Ô Tô Chuyên Nghiệp')

@push('styles')
<style>
    .hero-banner {
        position: relative;
        background-color: var(--primary-dark);
        background-image: linear-gradient(105deg, rgba(9, 26, 44, 0.93) 0%, rgba(15, 43, 72, 0.80) 55%, rgba(9, 26, 44, 0.45) 100%),
                          url('{{ asset('images/hero-garage.jpg') }}');
        background-size: cover;
        background-position: center right;
        overflow: hidden;
    }

    .hero-badge {
        background: rgba(249, 115, 22, 0.18);
        color: #fdba74;
        border: 1px solid rgba(249, 115, 22, 0.45);
        backdrop-filter: blur(6px);
    }

    .hero-glass-card {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .stats-strip {
        margin-top: -2.25rem;
        position: relative;
        z-index: 10;
    }

    .service-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        border: 1px solid #e2e8f0 !important;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(15, 43, 72, 0.10) !important;
        border-color: rgba(249, 115, 22, 0.5) !important;
    }

    .feature-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid #e2e8f0;
    }

    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 43, 72, 0.08) !important;
    }

    .step-card {
        border: 1px solid #e2e8f0;
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .step-card:hover {
        transform: translateY(-4px);
        border-color: var(--primary-color);
    }

    .step-number-bg {
        font-size: 3.25rem;
        font-weight: 800;
        line-height: 1;
        color: rgba(15, 43, 72, 0.06);
        position: absolute;
        top: 1rem;
        right: 1.25rem;
        user-select: none;
    }

    .ai-cta-section {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 55%, var(--primary-light) 100%);
        position: relative;
        overflow: hidden;
    }

    .ai-symptom-chip {
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #f1f5f9;
        font-size: 0.85rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
</style>
@endpush

@section('content')
<!-- PHẦN 1: HERO BANNER HIỆN ĐẠI -->
<section class="hero-banner text-white py-5">
    <div class="container py-4 py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge hero-badge px-3 py-2 rounded-pill mb-3 text-uppercase fw-semibold">
                    <i class="bi bi-stars me-1 text-warning"></i> Trung Tâm Dịch Vụ Ô Tô 4.0 &bull; AI Chẩn Đoán
                </span>

                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Chăm Sóc &amp; Sửa Chữa Ô Tô
                    <span class="d-block" style="color: var(--accent-color);">Minh Bạch &amp; Chuẩn Xác</span>
                </h1>

                <p class="lead text-light opacity-75 mb-4" style="max-width: 600px;">
                    Giải pháp bảo dưỡng toàn diện với quy trình số hóa hiện đại: báo giá niêm yết trước khi làm, theo dõi tiến độ sửa chữa trực tuyến và trợ lý AI tư vấn triệu chứng tức thì.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-accent btn-lg px-4 py-3 rounded-3 shadow">
                            <i class="bi bi-calendar2-check me-2"></i> Đặt Lịch &amp; Gửi Yêu Cầu
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-3">
                            <i class="bi bi-robot me-2 text-warning"></i> Tư Vấn Triệu Chứng AI
                        </a>
                    @else
                        <a href="{{ auth()->user()->isCustomer() ? route('customer.dashboard') : '#' }}" class="btn btn-accent btn-lg px-4 py-3 rounded-3 shadow">
                            <i class="bi bi-calendar2-check me-2"></i> Đặt Lịch &amp; Gửi Yêu Cầu
                        </a>
                        <a href="{{ auth()->user()->isCustomer() ? route('customer.ai.index') : '#' }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-3">
                            <i class="bi bi-robot me-2 text-warning"></i> Tư Vấn Triệu Chứng AI
                        </a>
                    @endguest
                </div>

                <div class="d-flex flex-wrap gap-4 pt-2 small text-light opacity-75">
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Không phát sinh chi phí ẩn</span>
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Phụ tùng chính hãng</span>
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Cập nhật tiến độ 24/7</span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card hero-glass-card rounded-4 shadow-lg p-4 p-lg-4 text-dark">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-success-subtle text-success p-2 rounded-3">
                                <i class="bi bi-shield-check fs-4"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0">Cam Kết 3 Chuẩn</h5>
                                <small class="text-muted">Tiêu chuẩn phục vụ tại xưởng</small>
                            </div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Uy tín 100%</span>
                    </div>

                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small">
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-primary-subtle text-primary p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div>
                                <strong class="d-block text-dark">Báo giá trước khi thực hiện</strong>
                                <span class="text-muted">Mọi hạng mục vật tư và công thợ đều được thông qua chủ xe trước khi sửa chữa.</span>
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div>
                                <strong class="d-block text-dark">Phụ tùng nguồn gốc rõ ràng</strong>
                                <span class="text-muted">Quản lý kho theo mã linh kiện, tem mác đầy đủ và chính sách bảo hành minh bạch.</span>
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-info-subtle text-info p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div>
                                <strong class="d-block text-dark">Theo dõi tiến độ thời gian thực</strong>
                                <span class="text-muted">Nắm rõ xe đang tiếp nhận, đang xử lý, chờ phụ tùng hay đã sẵn sàng bàn giao.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- THANH CHỈ SỐ TIN CẬY -->
<section class="stats-strip pb-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 text-center bg-white">
                    <div class="fw-bold fs-4 text-primary">{{ $services->count() > 0 ? $services->count() . '+' : '24+' }}</div>
                    <div class="small text-muted fw-medium">Dịch vụ chuyên sâu</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 text-center bg-white">
                    <div class="fw-bold fs-4" style="color: var(--accent-color);">100%</div>
                    <div class="small text-muted fw-medium">Giá niêm yết minh bạch</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 text-center bg-white">
                    <div class="fw-bold fs-4 text-success">AI + OBD-II</div>
                    <div class="small text-muted fw-medium">Chẩn đoán chuẩn xác</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 text-center bg-white">
                    <div class="fw-bold fs-4 text-info">7 Ngày/Tuần</div>
                    <div class="small text-muted fw-medium">Sẵn sàng tiếp nhận xe</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 2: DỊCH VỤ NỔI BẬT -->
<section class="py-5" id="dich-vu">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Bảng Giá Niêm Yết</span>
                <h2 class="fw-bold mt-1 mb-2 text-dark">Dịch Vụ Sửa Chữa &amp; Bảo Dưỡng</h2>
                <p class="text-muted mb-0" style="max-width: 620px;">
                    Đầy đủ các hạng mục bảo dưỡng định kỳ, gầm bệ, phanh, điều hòa, điện tử và chăm sóc làm đẹp xe với chi phí rõ ràng.
                </p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold flex-shrink-0">
                    Đặt lịch dịch vụ <i class="bi bi-arrow-right ms-1"></i>
                </a>
            @else
                <a href="{{ auth()->user()->isCustomer() ? route('customer.dashboard') : '#' }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold flex-shrink-0">
                    Đặt lịch dịch vụ <i class="bi bi-arrow-right ms-1"></i>
                </a>
            @endguest
        </div>

        <div class="row g-4">
            @forelse($services as $service)
                @php
                    $categoryLabel = $service->category ? trim(explode('>', $service->category)[0]) : 'Dịch vụ tiêu chuẩn';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm rounded-4 overflow-hidden service-card bg-white">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-medium">
                                    <i class="bi bi-wrench-adjustable me-1"></i> {{ $categoryLabel }}
                                </span>
                                @if($service->estimated_minutes)
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                                        <i class="bi bi-clock me-1"></i> {{ $service->estimated_minutes }} phút
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $service->name }}</h5>
                            <p class="text-muted small flex-grow-1 mb-4">
                                {{ $service->description ?? 'Dịch vụ tiêu chuẩn theo quy trình kỹ thuật chuyên sâu tại gara.' }}
                            </p>

                            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Chi phí dự kiến</small>
                                    <span class="fw-bold fs-5 text-primary">{{ number_format($service->price) }} <small class="fs-6 fw-semibold">đ</small></span>
                                </div>
                                <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('customer.dashboard') : route('login') }}"
                                   class="btn btn-sm btn-light border text-dark fw-semibold rounded-pill px-3">
                                    Chọn dịch vụ <i class="bi bi-chevron-right small"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-tools fs-1 d-block mb-2 opacity-50"></i>
                    Hiện chưa có dịch vụ nào được kích hoạt.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- PHẦN 3: VÌ SAO CHỌN CHÚNG TÔI -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Giá Trị Cốt Lõi</span>
            <h2 class="fw-bold mt-1 text-dark">Vì Sao Khách Hàng Tin Chọn Gara?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 rounded-4 p-4 text-center feature-card shadow-sm bg-white">
                    <div class="bg-primary-subtle text-primary rounded-4 d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-laptop fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Theo Dõi Trực Tuyến</h5>
                    <p class="text-muted small mb-0">
                        Tra cứu tiến độ xe mọi lúc từ lúc tiếp nhận, đang sửa chữa cho tới khi sẵn sàng bàn giao.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 rounded-4 p-4 text-center feature-card shadow-sm bg-white">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-4 d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-receipt-cutoff fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Báo Giá Minh Bạch</h5>
                    <p class="text-muted small mb-0">
                        Chi phí phụ tùng và công thợ tách bạch, xuất hóa đơn rõ ràng, không lo bị đội giá.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 rounded-4 p-4 text-center feature-card shadow-sm bg-white">
                    <div class="bg-success-subtle text-success rounded-4 d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-person-gear fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">KTV Giàu Kinh Nghiệm</h5>
                    <p class="text-muted small mb-0">
                        Đội ngũ kỹ thuật viên tay nghề cao, am hiểu sâu các dòng xe châu Á và châu Âu đời mới.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 rounded-4 p-4 text-center feature-card shadow-sm bg-white">
                    <div class="bg-info-subtle text-info rounded-4 d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-shield-lock fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Phụ Tùng Chính Hãng</h5>
                    <p class="text-muted small mb-0">
                        100% linh kiện có nguồn gốc xuất xứ rõ ràng, quản lý tồn kho và bảo hành theo mã vật tư.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 4: QUY TRÌNH SỬA CHỮA (4 BƯỚC) -->
<section class="py-5" id="quy-trinh">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Chuyên Nghiệp &bull; Nhanh Chóng</span>
            <h2 class="fw-bold mt-1 text-dark">Quy Trình 4 Bước Chuẩn Hóa</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Mọi xe khi vào xưởng đều được vận hành tuần tự theo quy trình khép kín, đảm bảo an toàn và đúng tiến độ.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm rounded-4 p-4 position-relative step-card bg-white">
                    <span class="step-number-bg">01</span>
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-clipboard2-check fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Tiếp Nhận Xe</h5>
                    <p class="text-muted small mb-0">
                        Kiểm tra tổng quan ngoại thất, số ODO, mức nhiên liệu và ghi nhận mô tả triệu chứng từ chủ xe.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm rounded-4 p-4 position-relative step-card bg-white">
                    <span class="step-number-bg">02</span>
                    <div class="text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="background-color: var(--accent-color); width: 48px; height: 48px;">
                        <i class="bi bi-tools fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Kiểm Tra &amp; Sửa Chữa</h5>
                    <p class="text-muted small mb-0">
                        Kỹ thuật viên chẩn đoán lỗi chuyên sâu bằng máy quét, đề xuất vật tư và tiến hành sửa chữa.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm rounded-4 p-4 position-relative step-card bg-white">
                    <span class="step-number-bg">03</span>
                    <div class="bg-info text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-file-earmark-check fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Nghiệm Thu &amp; Hóa Đơn</h5>
                    <p class="text-muted small mb-0">
                        Kiểm tra vận hành đạt chuẩn, xuất hóa đơn chi tiết minh bạch và hỗ trợ thanh toán linh hoạt.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm rounded-4 p-4 position-relative step-card bg-white">
                    <span class="step-number-bg">04</span>
                    <div class="bg-success text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-key fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Bàn Giao Xe</h5>
                    <p class="text-muted small mb-0">
                        Hoàn tất vệ sinh cơ bản, bàn giao chìa khóa cùng lịch sử bảo dưỡng được lưu trữ tự động.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 5: TRỢ LÝ AI CHẨN ĐOÁN -->
<section class="py-5 text-white ai-cta-section" id="tu-van-ai">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge hero-badge px-3 py-2 rounded-pill mb-3 text-uppercase fw-semibold">
                    <i class="bi bi-robot me-1 text-warning"></i> Trợ Lý Trí Tuệ Nhân Tạo
                </span>
                <h2 class="fw-bold display-6 mb-3">Xe Của Bạn Đang Có Dấu Hiệu Lạ?</h2>
                <p class="lead text-light opacity-75 mb-4">
                    Hãy mô tả tiếng ồn, mùi khét, đèn báo lỗi hay hiện tượng rung giật cho Trợ lý AI của gara để nhận phân tích nguyên nhân sơ bộ và gợi ý dịch vụ phù hợp ngay lập tức.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="ai-symptom-chip"><i class="bi bi-soundwave text-warning"></i> Phanh kêu rít két két</span>
                    <span class="ai-symptom-chip"><i class="bi bi-thermometer-sun text-warning"></i> Điều hòa không mát</span>
                    <span class="ai-symptom-chip"><i class="bi bi-exclamation-diamond text-warning"></i> Sáng đèn Check Engine</span>
                    <span class="ai-symptom-chip"><i class="bi bi-speedometer2 text-warning"></i> Xe rung khi tăng tốc</span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-accent btn-lg px-5 py-3 rounded-3 shadow-lg">
                        <i class="bi bi-chat-dots-fill me-2"></i> Hỏi Trợ Lý AI Ngay
                    </a>
                @else
                    <a href="{{ auth()->user()->isCustomer() ? route('customer.ai.index') : '#' }}" class="btn btn-accent btn-lg px-5 py-3 rounded-3 shadow-lg">
                        <i class="bi bi-chat-dots-fill me-2"></i> Hỏi Trợ Lý AI Ngay
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 6: LIÊN HỆ -->
<section class="py-5 bg-white" id="lien-he-chi-tiet">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Kết Nối Ngay</span>
                <h2 class="fw-bold text-dark mt-1 mb-3">Trụ Sở &amp; Thông Tin Gara</h2>
                <p class="text-muted mb-4">
                    Chúng tôi luôn sẵn sàng hỗ trợ kiểm tra xe và tư vấn kỹ thuật mọi ngày trong tuần. Hãy ghé xưởng hoặc liên hệ qua đường dây nóng.
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3 p-3 rounded-4 border bg-light">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3 flex-shrink-0">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Địa chỉ xưởng dịch vụ</strong>
                            <span class="text-muted small">{{ config('gara.address') }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-4 border bg-light">
                        <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3 flex-shrink-0">
                            <i class="bi bi-telephone-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Tổng đài hỗ trợ / Hotline</strong>
                            <span class="text-muted small">{{ config('gara.hotline') }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-4 border bg-light">
                        <div class="bg-success-subtle text-success p-2 rounded-3 flex-shrink-0">
                            <i class="bi bi-clock-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Thời gian mở cửa đón xe</strong>
                            <span class="text-muted small">{{ config('gara.working_hours') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 p-lg-5 rounded-4 shadow-sm border bg-light text-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                        <i class="bi bi-shield-check fs-1"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Quản Lý Lịch Sử Chăm Sóc Xe</h4>
                    <p class="text-muted small mb-4 mx-auto" style="max-width: 440px;">
                        Khách hàng có tài khoản có thể theo dõi toàn bộ lịch sử bảo dưỡng, hóa đơn điện tử và trạng thái sửa chữa trực tiếp trên hệ thống.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                                <i class="bi bi-person-plus me-1"></i> Đăng Ký Tài Khoản
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Đăng Nhập
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                                <i class="bi bi-person-workspace me-1"></i> Đến Khu Vực Của Tôi
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
