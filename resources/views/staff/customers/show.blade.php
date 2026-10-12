@extends('layouts.admin')
@section('title', 'Khách hàng: ' . $customer->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-person-circle text-primary me-2"></i>{{ $customer->name }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('staff.customers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
        <a href="{{ route('staff.vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-warning text-dark">
            <i class="bi bi-plus-circle me-1"></i>Thêm xe
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Thông tin</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Mã KH</dt>
                    <dd class="col-7"><span class="badge bg-primary-subtle text-primary">{{ $customer->code }}</span></dd>
                    <dt class="col-5 text-muted">Họ tên</dt>
                    <dd class="col-7 fw-semibold">{{ $customer->name }}</dd>
                    <dt class="col-5 text-muted">Điện thoại</dt>
                    <dd class="col-7"><a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a></dd>
                    <dt class="col-5 text-muted">Địa chỉ</dt>
                    <dd class="col-7">{{ $customer->address ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Tài khoản</dt>
                    <dd class="col-7">
                        @if($customer->user)
                            <span class="badge bg-success-subtle text-success">Đã có</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Vãng lai</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-car-front text-warning me-2"></i>Xe của khách hàng</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Biển số</th>
                                <th>Hãng / Dòng</th>
                                <th>Năm / Màu</th>
                                <th class="pe-3 text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->vehicles as $vehicle)
                                <tr>
                                    <td class="ps-3 fw-bold">{{ $vehicle->license_plate }}</td>
                                    <td>{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                                    <td>{{ $vehicle->year }} · {{ $vehicle->color }}</td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('staff.vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Chưa có xe nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
