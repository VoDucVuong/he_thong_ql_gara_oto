@extends('layouts.admin')
@section('title', 'Chi tiết Khách hàng: ' . $customer->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-person-circle text-primary me-2"></i>
        {{ $customer->name }}
        @if($customer->trashed())
            <span class="badge bg-danger ms-2">Đã ẩn</span>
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
    {{-- Thông tin cơ bản --}}
    <div class="col-md-4">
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
                            <span class="badge bg-success-subtle text-success">{{ $customer->user->email }}</span>
                        @else
                            <span class="text-muted">Vãng lai</span>
                        @endif
                    </dd>
                    <dt class="col-5 text-muted">Ngày tạo</dt>
                    <dd class="col-7">{{ $customer->created_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Danh sách xe --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-warning me-2"></i>Xe của khách hàng</h6>
                <a href="{{ route('staff.vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-warning text-dark">
                    <i class="bi bi-plus-circle me-1"></i>Thêm xe
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Biển số</th>
                                <th>Hãng / Dòng xe</th>
                                <th>Năm / Màu</th>
                                <th>Trạng thái</th>
                                <th class="pe-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->vehicles as $vehicle)
                                <tr class="{{ $vehicle->trashed() ? 'table-secondary' : '' }}">
                                    <td class="ps-3 fw-semibold">{{ $vehicle->license_plate }}</td>
                                    <td>{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                                    <td>{{ $vehicle->year }} · {{ $vehicle->color }}</td>
                                    <td>
                                        @if($vehicle->trashed())
                                            <span class="badge bg-danger">Ẩn</span>
                                        @else
                                            <span class="badge bg-success">Hoạt động</span>
                                        @endif
                                    </td>
                                    <td class="pe-3">
                                        <a href="{{ route('admin.vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có xe nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
