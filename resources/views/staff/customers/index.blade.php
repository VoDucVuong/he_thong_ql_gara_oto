@extends('layouts.admin')
@section('title', 'Danh sách Khách hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Khách hàng</h4>
    <a href="{{ route('staff.customers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Thêm khách hàng
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                class="form-control" placeholder="Tìm theo tên, SĐT, mã KH...">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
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
                        <th>Số xe</th>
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
                                <div class="fw-semibold">{{ $customer->name }}</div>
                                @if($customer->user_id)
                                    <small class="text-success"><i class="bi bi-person-check me-1"></i>Có tài khoản</small>
                                @endif
                            </td>
                            <td>{{ $customer->phone }}</td>
                            <td class="text-muted small">{{ $customer->address ?? '—' }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $customer->vehicles_count ?? $customer->vehicles->count() }} xe</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('staff.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Xem
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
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
<div class="mt-3">{{ $customers->withQueryString()->links() }}</div>
@endsection
