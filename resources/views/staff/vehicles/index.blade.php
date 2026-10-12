@extends('layouts.admin')
@section('title', 'Danh sách Xe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-car-front-fill text-warning me-2"></i>Quản lý Xe</h4>
    <a href="{{ route('staff.vehicles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Thêm xe
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}"
                class="form-control" placeholder="Tìm biển số, hãng, dòng xe...">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
            @if($search)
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
                        <th class="ps-4">Biển số</th>
                        <th>Hãng / Dòng xe</th>
                        <th>Năm / Màu</th>
                        <th>Chủ xe</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td class="ps-4 fw-bold">
                                {{ $vehicle->license_plate }}
                                @if(str_starts_with($vehicle->license_plate, 'CHUABIEN'))
                                    <span class="badge bg-warning text-dark ms-1 small">Tạm</span>
                                @endif
                            </td>
                            <td>{{ $vehicle->brand }} <span class="text-muted">{{ $vehicle->model }}</span></td>
                            <td>{{ $vehicle->year }} · {{ $vehicle->color }}</td>
                            <td>
                                @if($vehicle->customer)
                                    <a href="{{ route('staff.customers.show', $vehicle->customer_id) }}" class="text-decoration-none small">
                                        {{ $vehicle->customer->name }}
                                        <span class="text-muted">{{ $vehicle->customer->phone }}</span>
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('staff.vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Xem
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-car-front fs-1 d-block mb-2 opacity-25"></i>
                                Không tìm thấy xe nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $vehicles->withQueryString()->links() }}</div>
@endsection
