@extends('layouts.customer')
@section('title', 'Thông báo của tôi')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-bell text-primary me-2"></i>Thông báo của bạn</h3>
            <p class="text-muted small mb-0">
                Cập nhật tự động tiến độ sửa chữa, hoàn tất và bàn giao xe.
                @if($unreadCount > 0)
                    <span class="badge bg-danger ms-1">{{ $unreadCount }} chưa đọc</span>
                @endif
            </p>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('customer.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="bi bi-check2-all me-1"></i>Đánh dấu tất cả đã đọc
                </button>
            </form>
        @endif
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @forelse($notifications as $notification)
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-start gap-3 {{ $notification->isRead() ? 'bg-white' : 'bg-primary-subtle bg-opacity-25' }}">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            @if(! $notification->isRead())
                                <span class="badge bg-primary">Mới</span>
                            @endif
                            <h6 class="fw-bold mb-0 text-dark">{{ $notification->title }}</h6>
                        </div>
                        <p class="mb-1 text-secondary small">{{ $notification->message }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $notification->created_at?->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    @if(! $notification->isRead())
                        <form action="{{ route('customer.notifications.read', $notification) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check2 me-1"></i>Đã đọc
                            </button>
                        </form>
                    @else
                        <span class="text-muted small"><i class="bi bi-check2-all me-1"></i>Đã đọc</span>
                    @endif
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                    <p class="mb-0">Bạn chưa có thông báo nào.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
