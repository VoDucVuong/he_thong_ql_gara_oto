@extends('layouts.admin')
@section('title', 'Danh sách Khách hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Khách hàng</h4>
</div>

{{-- Tìm kiếm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                class="form-control" placeholder="Tìm theo tên, SĐT, mã KH...">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ request()->url() }}" class="btn btn-outline-secondary">Xóa</a>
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
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="{{ $customer->trashed() ? 'table-secondary text-muted' : '' }}">
                            <td class="ps-4">
                                <span class="badge bg-primary-subtle text-primary fw-semibold">{{ $customer->code }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $customer->name }}</div>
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
                            <td>
                                @if($customer->trashed())
                                    <span class="badge bg-danger">Đã ẩn</span>
                                @else
                                    <span class="badge bg-success">Hoạt động</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(!$customer->trashed())
                                        <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-outline-secondary" title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.customers.destroy', $customer->id) }}"
                                            onsubmit="return confirm('Ẩn khách hàng {{ $customer->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Ẩn">
                                                <i class="bi bi-eye-slash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.customers.restore', $customer->id) }}"
                                            onsubmit="return confirm('Khôi phục khách hàng này?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-success" title="Khôi phục">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                                Không tìm thấy khách hàng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $customers->withQueryString()->links() }}
</div>
@endsection
