@extends('layouts.customer')

@section('title', 'Trang chủ - Gara Ô Tô Chuyên Nghiệp')

@section('content')
<!-- PHẦN 1: BANNER LỚN -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge px-3 py-2 rounded-pill mb-3 text-uppercase fw-semibold" style="background-color: rgba(249, 115, 22, 0.2); color: var(--accent-color); border: 1px solid rgba(249, 115, 22, 0.4);">
                    <i class="bi bi-stars me-1"></i> Giải Pháp Quản Lý Hiện Đại &bull; AI Chẩn Đoán
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Chăm Sóc &amp; Sửa Chữa Ô Tô Toàn Diện
                </h1>
                <p class="lead text-white-50 mb-4">
                    Hệ thống gara ô tô chuyên nghiệp, minh bạch chi phí, theo dõi tiến độ sửa chữa trực tuyến và ứng dụng trí tuệ nhân tạo tư vấn dịch vụ chuẩn xác theo triệu chứng xe.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-accent btn-lg px-4 shadow-sm">
                            <i class="bi bi-send-check me-2"></i> Gửi Yêu Cầu Sửa Chữa
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-robot me-2 text-warning"></i> Tư Vấn Triệu Chứng Với AI
                        </a>
                    @else
                        <a href="{{ auth()->user()->isCustomer() ? route('customer.dashboard') : '#' }}" class="btn btn-accent btn-lg px-4 shadow-sm">
                            <i class="bi bi-send-check me-2"></i> Gửi Yêu Cầu Sửa Chữa
                        </a>
                        <a href="{{ auth()->user()->isCustomer() ? route('customer.dashboard') : '#' }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-robot me-2 text-warning"></i> Tư Vấn Triệu Chứng Với AI
                        </a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg p-4 bg-white text-dark">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success fs-4"></i>
                        <span>Cam Kết Chất Lượng Dịch Vụ</span>
                    </h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small">
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-primary-subtle text-primary p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-check2"></i>
                            </div>
                            <div>
                                <strong>Báo giá trước khi thực hiện:</strong> Không phát sinh chi phí ngoài dự kiến nếu chưa có sự đồng ý của khách hàng.
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-primary-subtle text-primary p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-check2"></i>
                            </div>
                            <div>
                                <strong>Phụ tùng chính hãng:</strong> Kiểm soát kho nghiêm ngặt, xuất xứ rõ ràng và có bảo hành.
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="bg-primary-subtle text-primary p-2 rounded-circle flex-shrink-0">
                                <i class="bi bi-check2"></i>
                            </div>
                            <div>
                                <strong>Cập nhật trạng thái tức thì:</strong> Khách hàng có thể theo dõi xe đang tiếp nhận, đang sửa hay đã hoàn tất.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 2: DỊCH VỤ NỔI BẬT -->
<section class="py-5" id="dich-vu">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Bảng Giá Minh Bạch</span>
            <h2 class="fw-bold mt-1 text-dark">Dịch Vụ Sửa Chữa &amp; Bảo Dưỡng Nổi Bật</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Cung cấp đầy đủ các hạng mục bảo dưỡng định kỳ, chẩn đoán điện và đại tu phương tiện với bảng giá niêm yết rõ ràng.
            </p>
        </div>

        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-light text-primary border p-2 rounded-3">
                                    <i class="bi bi-wrench-adjustable fs-5"></i>
                                </span>
                                @if($service->estimated_minutes)
                                    <span class="badge bg-secondary-subtle text-secondary small">
                                        <i class="bi bi-clock me-1"></i> {{ $service->estimated_minutes }} phút
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $service->name }}</h5>
                            <p class="text-muted small flex-grow-1 mb-3">
                                {{ $service->description ?? 'Dịch vụ tiêu chuẩn theo quy trình kỹ thuật chuyên sâu tại gara.' }}
                            </p>

                            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Giá dịch vụ từ</small>
                                    <span class="fw-bold fs-5 text-primary">{{ number_format($service->price) }} <small class="fs-6">VNĐ</small></span>
                                </div>
                                <span class="badge bg-success-subtle text-success">Tiêu chuẩn</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">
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
            <span class="text-uppercase fw-bold small" style="color: var(--accent-color);">Uy Tín &amp; Tận Tâm</span>
            <h2 class="fw-bold mt-1 text-dark">Vì Sao Khách Hàng Tin Chọn Gara?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="p-3 text-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-laptop fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Theo Dõi Trực Tuyến</h5>
                    <p class="text-muted small mb-0">
                        Khách hàng dễ dàng tra cứu tiến độ xe từ lúc tiếp nhận, đang xử lý cho tới khi sẵn sàng bàn giao.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 text-center">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-receipt-cutoff fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Báo Giá Minh Bạch</h5>
                    <p class="text-muted small mb-0">
                        Chi phí phụ tùng và công thợ rõ ràng, tạo sự an tâm tuyệt đối không lo tình trạng bị đội giá.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 text-center">
                    <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-person-gear fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">KTV Giàu Kinh Nghiệm</h5>
                    <p class="text-muted small mb-0">
                        Đội ngũ kỹ thuật viên lành nghề, am hiểu sâu sắc về các dòng xe châu Á và châu Âu đời mới.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 text-center">
                    <div class="bg-info-subtle text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-shield-lock fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Phụ Tùng Nguồn Gốc Rõ</h5>
                    <p class="text-muted small mb-0">
                        100% linh kiện phụ tùng có tem mác, chứng từ nhập khẩu và kiểm tra tồn kho chính xác theo mã.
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
                Mọi xe khi vào xưởng đều được vận hành tuần tự theo quy trình khép kín, đảm bảo an toàn tuyệt đối.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center position-relative">
                    <span class="badge bg-primary fs-5 rounded-circle mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">1</span>
                    <h5 class="fw-bold mb-2">Tiếp Nhận Xe</h5>
                    <p class="text-muted small mb-0">
                        Nhân viên kiểm tra sơ bộ, nhận diện biển số xe và ghi nhận mô tả triệu chứng từ chủ xe.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center position-relative">
                    <span class="badge fs-5 rounded-circle mx-auto mb-3 d-inline-flex align-items-center justify-content-center text-white" style="background-color: var(--accent-color); width: 48px; height: 48px;">2</span>
                    <h5 class="fw-bold mb-2">Kiểm Tra &amp; Sửa Chữa</h5>
                    <p class="text-muted small mb-0">
                        Kỹ thuật viên chẩn đoán lỗi chuyên sâu, đề xuất vật tư cần thay thế và bắt tay vào sửa chữa.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center position-relative">
                    <span class="badge bg-info fs-5 rounded-circle mx-auto mb-3 d-inline-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px;">3</span>
                    <h5 class="fw-bold mb-2">Nghiệm Thu &amp; Thanh Toán</h5>
                    <p class="text-muted small mb-0">
                        Chạy thử xe đạt chuẩn, xuất hóa đơn chi tiết minh bạch và thực hiện thanh toán linh hoạt.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center position-relative">
                    <span class="badge bg-success fs-5 rounded-circle mx-auto mb-3 d-inline-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px;">4</span>
                    <h5 class="fw-bold mb-2">Bàn Giao Xe</h5>
                    <p class="text-muted small mb-0">
                        Vệ sinh xe, bàn giao chìa khóa cho khách hàng cùng phiếu cam kết bảo hành dịch vụ.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 5: KHỐI KÊU GỌI (CALL TO ACTION) -->
<section class="py-5 text-white" id="tu-van-ai" style="background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%);">
    <div class="container py-4 text-center">
        <div class="mx-auto" style="max-width: 720px;">
            <div class="d-inline-flex p-3 rounded-circle mb-3" style="background: rgba(249, 115, 22, 0.2);">
                <i class="bi bi-robot fs-1 text-warning"></i>
            </div>
            <h2 class="fw-bold mb-3">Xe Của Bạn Đang Có Dấu Hiệu Lạ?</h2>
            <p class="lead text-white-50 mb-4">
                Đừng lo lắng! Hãy mô tả tiếng ồn, mùi khét hay hiện tượng rung giật cho Trợ lý Trí Tuệ Nhân Tạo (AI) của chúng tôi để nhận chẩn đoán sơ bộ ngay tức thì.
            </p>
            @guest
                <a href="{{ route('login') }}" class="btn btn-accent btn-lg px-5 py-3 shadow">
                    <i class="bi bi-chat-dots-fill me-2"></i> Hỏi Trợ Lý AI Ngay
                </a>
            @else
                <a href="{{ auth()->user()->isCustomer() ? route('customer.dashboard') : '#' }}" class="btn btn-accent btn-lg px-5 py-3 shadow">
                    <i class="bi bi-chat-dots-fill me-2"></i> Hỏi Trợ Lý AI Ngay
                </a>
            @endguest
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
                    Chúng tôi luôn sẵn sàng hỗ trợ kiểm tra xe và cứu hộ kỹ thuật mọi ngày trong tuần. Hãy ghé xưởng hoặc liên hệ qua đường dây nóng.
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Địa chỉ xưởng dịch vụ:</strong>
                            <span class="text-muted">{{ config('gara.address') }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                            <i class="bi bi-telephone-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Tổng đài hỗ trợ / Hotline:</strong>
                            <span class="text-muted">{{ config('gara.hotline') }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-success-subtle text-success p-2 rounded-3">
                            <i class="bi bi-clock-fill fs-5"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Thời gian mở cửa đón xe:</strong>
                            <span class="text-muted">{{ config('gara.working_hours') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 rounded-4 shadow-sm border bg-light text-center">
                    <i class="bi bi-shield-check text-primary display-4 mb-3 d-block"></i>
                    <h4 class="fw-bold text-dark mb-2">Đặt Lịch Tiếp Nhận Tiện Lợi</h4>
                    <p class="text-muted small mb-4">
                        Khách hàng có tài khoản có thể theo dõi toàn bộ lịch sử chăm sóc xe và bảo dưỡng trực tiếp trên hệ thống mà không cần mang theo sổ tay.
                    </p>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary px-4 fw-semibold me-2">Đăng Ký Tài Khoản</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary px-4">Đăng Nhập</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-person-workspace me-1"></i> Đến Khu Vực Của Tôi
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
