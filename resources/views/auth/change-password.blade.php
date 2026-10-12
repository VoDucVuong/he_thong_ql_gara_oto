@extends(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()) ? 'layouts.admin' : 'layouts.customer')

@section('title', 'Đổi mật khẩu - Gara Ô Tô')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-key me-2 text-warning"></i> Đổi Mật Khẩu</h5>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required placeholder="Nhập mật khẩu đang dùng">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mật khẩu mới</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Tối thiểu 6 ký tự">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Nhập lại mật khẩu mới">
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Cập Nhật Mật Khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
