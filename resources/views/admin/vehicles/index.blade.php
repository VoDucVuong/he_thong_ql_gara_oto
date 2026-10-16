@extends('layouts.admin')
@section('title', 'Danh sách Xe')

@section('content')
{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Xe</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-car-front-fill text-warning me-2"></i>Quản lý Xe</h4>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-warning text-dark fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Thêm xe
    </a>
</div>

{{-- Tabs Đang dùng / Đã xóa --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'active' ? 'active bg-warning text-dark fw-semibold' : '' }}"
           href="{{ route('admin.vehicles.index', array_merge(request()->query(), ['tab' => 'active'])) }}">
            <i class="bi bi-car-front me-1"></i>Đang dùng
            <span class="badge {{ $tab === 'active' ? 'bg-dark text-white' : 'bg-secondary' }} ms-1">
                {{ $counts['active'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'trashed' ? 'active bg-danger text-white' : '' }}"
           href="{{ route('admin.vehicles.index', array_merge(request()->query(), ['tab' => 'trashed'])) }}">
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
                class="form-control" placeholder="Tìm biển số, hãng xe, dòng xe, số VIN...">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
            @if($search)
                <a href="{{ route('admin.vehicles.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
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
                                    <a href="{{ route('admin.customers.show', $vehicle->customer_id) }}" class="text-decoration-none small fw-semibold">
                                        {{ $vehicle->customer->name }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i> Xem
                                    </a>

                                    @if(!$vehicle->trashed())
                                        <a href="{{ route('admin.vehicles.transfer-owner.form', $vehicle) }}" class="btn btn-outline-warning text-dark" title="Đổi chủ">
                                            <i class="bi bi-arrow-left-right"></i> Đổi chủ
                                        </a>

                                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-outline-secondary" title="Sửa">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>

                                        <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="d-inline"
                                            onsubmit="return confirm('Xóa {{ $vehicle->license_plate }}? Dữ liệu được giữ lại và có thể khôi phục.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Xóa">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.vehicles.restore', $vehicle->id) }}" class="d-inline"
                                            onsubmit="return confirm('Khôi phục xe {{ $vehicle->license_plate }}?')">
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
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Không tìm thấy xe nào{{ $tab === 'trashed' ? ' trong thùng rác' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vehicles->hasPages())
            <div class="p-3 border-top">
                {{ $vehicles->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
