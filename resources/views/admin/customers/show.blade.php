@extends('layouts.admin')
@section('title', 'Chi tiết Khách hàng: ' . $customer->name)

@section('content')
{{-- Breadcrumb: Khách hàng > Chi tiết --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Khách hàng</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chi tiết</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-person-circle text-primary me-2"></i>
        {{ $customer->name }}
        @if($customer->trashed())
            <span class="badge bg-danger ms-2">Đã xóa</span>
        @endif
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
        @if(!$customer->trashed())
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i>Sửa thông tin
            </a>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Thông tin khách hàng --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Thông tin khách hàng</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Mã KH</dt>
                    <dd class="col-7"><span class="badge bg-primary-subtle text-primary">{{ $customer->code }}</span></dd>
                    <dt class="col-5 text-muted">Họ tên</dt>
                    <dd class="col-7 fw-semibold">{{ $customer->name }}</dd>
                    <dt class="col-5 text-muted">Điện thoại</dt>
                    <dd class="col-7">{{ $customer->phone }}</dd>
                    <dt class="col-5 text-muted">Địa chỉ</dt>
                    <dd class="col-7">{{ $customer->address ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Tài khoản</dt>
                    <dd class="col-7">
                        @if($customer->user)
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Có tài khoản ({{ $customer->user->email }})</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Không có tài khoản (Vãng lai)</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Bảng xe gọn: Biển số, Hãng, Mẫu + nút Xem xe + Thêm xe cho khách này --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-warning me-2"></i>Danh sách Xe</h6>
                @if(!$customer->trashed())
                    <a href="{{ route('admin.vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>Thêm xe cho khách này
                    </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Biển số</th>
                                <th>Hãng xe</th>
                                <th>Dòng xe</th>
                                <th class="text-end pe-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->vehicles as $vehicle)
                                <tr class="{{ $vehicle->trashed() ? 'table-secondary text-muted' : '' }}">
                                    <td class="ps-3 fw-bold">
                                        {{ $vehicle->license_plate }}
                                        @if($vehicle->trashed())
                                            <span class="badge bg-danger ms-1 small">Đã xóa</span>
                                        @endif
                                    </td>
                                    <td>{{ $vehicle->brand }}</td>
                                    <td>{{ $vehicle->model }}</td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.vehicles.show', ['vehicle' => $vehicle->id, 'customer' => $customer->id]) }}"
                                           class="btn btn-sm btn-outline-primary" title="Xem chi tiết xe">
                                            <i class="bi bi-eye me-1"></i>Xem xe
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Khách hàng chưa có xe nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
