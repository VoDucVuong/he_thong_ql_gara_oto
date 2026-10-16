@extends('layouts.admin')
@section('title', 'Danh sách Khách hàng')

@section('content')
{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Khách hàng</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Quản lý Khách hàng</h4>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Thêm khách hàng
    </a>
</div>

{{-- Tabs Đang dùng / Đã xóa --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'active' ? 'active' : '' }}"
           href="{{ route('admin.customers.index', array_merge(request()->query(), ['tab' => 'active'])) }}">
            <i class="bi bi-person-check me-1"></i>Đang dùng
            <span class="badge {{ $tab === 'active' ? 'bg-white text-primary' : 'bg-secondary' }} ms-1">
                {{ $counts['active'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'trashed' ? 'active bg-danger' : '' }}"
           href="{{ route('admin.customers.index', array_merge(request()->query(), ['tab' => 'trashed'])) }}">
            <i class="bi bi-trash me-1"></i>Đã xóa
            <span class="badge {{ $tab === 'trashed' ? 'bg-white text-danger' : 'bg-secondary' }} ms-1">
                {{ $counts['trashed'] ?? 0 }}
            </span>
        </a>
    </li>
</ul>

{{-- Tìm kiếm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ $search }}"
                class="form-control" placeholder="Tìm theo tên, SĐT, mã KH...">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-search"></i>
            </button>
            @if($search)
                <a href="{{ route('admin.customers.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
            @endif
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Mã KH</th>
                        <th>Tên khách hàng</th>
                        <th>Điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Tài khoản</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-primary-subtle text-primary fw-semibold">{{ $customer->code }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td>{{ $customer->phone }}</td>
                            <td class="text-muted small">{{ $customer->address ?? '—' }}</td>
                            <td>
                                @if($customer->user_id)
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Có tài khoản</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Vãng lai</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i> Xem
                                    </a>

                                    @if(!$customer->trashed())
                                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-secondary" title="Sửa">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>

                                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="d-inline"
                                            onsubmit="return confirm('Xóa {{ $customer->name }}? Dữ liệu được giữ lại và có thể khôi phục.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Xóa">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.customers.restore', $customer->id) }}" class="d-inline"
                                            onsubmit="return confirm('Khôi phục khách hàng {{ $customer->name }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success" title="Khôi phục">
                                                <i class="bi bi-arrow-counterclockwise"></i> Khôi phục
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Không tìm thấy khách hàng nào{{ $tab === 'trashed' ? ' trong thùng rác' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-3 border-top">
                {{ $customers->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
