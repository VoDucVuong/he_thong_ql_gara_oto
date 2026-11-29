@extends('layouts.admin')
@section('title', 'Quản lý Phụ tùng')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Phụ tùng</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Quản lý Phụ tùng</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-box-seam me-1"></i>Xem lịch sử kho
        </a>
        <a href="{{ route('admin.parts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Thêm phụ tùng
        </a>
    </div>
</div>

{{-- Tabs --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'all' ? 'active' : '' }}"
           href="{{ route('admin.parts.index', array_merge(request()->query(), ['tab' => 'all'])) }}">
            <i class="bi bi-collection me-1"></i>Tất cả
            <span class="badge {{ $tab === 'all' ? 'bg-white text-primary' : 'bg-secondary' }} ms-1">
                {{ $counts['all'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'active' ? 'active' : '' }}"
           href="{{ route('admin.parts.index', array_merge(request()->query(), ['tab' => 'active'])) }}">
            <i class="bi bi-check-circle me-1"></i>Đang dùng
            <span class="badge {{ $tab === 'active' ? 'bg-white text-primary' : 'bg-secondary' }} ms-1">
                {{ $counts['active'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'low_stock' ? 'active bg-warning text-dark' : 'text-danger' }}"
           href="{{ route('admin.parts.index', array_merge(request()->query(), ['tab' => 'low_stock'])) }}">
            <i class="bi bi-exclamation-triangle me-1"></i>Sắp hết hàng
            <span class="badge {{ $tab === 'low_stock' ? 'bg-dark text-white' : 'bg-danger' }} ms-1">
                {{ $counts['low_stock'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'trashed' ? 'active bg-danger' : '' }}"
           href="{{ route('admin.parts.index', array_merge(request()->query(), ['tab' => 'trashed'])) }}">
            <i class="bi bi-trash me-1"></i>Đã xóa
            <span class="badge {{ $tab === 'trashed' ? 'bg-white text-danger' : 'bg-secondary' }} ms-1">
                {{ $counts['trashed'] ?? 0 }}
            </span>
        </a>
    </li>
</ul>

{{-- Bộ lọc & Tìm kiếm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="col-md-6">
                <input type="text" name="search" value="{{ $search }}"
                    class="form-control" placeholder="Tìm theo mã, tên phụ tùng, NCC...">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">-- Tất cả nhóm phụ tùng --</option>
                    @php
                        $groupedPartCategories = collect($categories)->groupBy(function($cat) {
                            return str_contains($cat, '>') ? trim(explode('>', $cat)[0]) : (str_contains($cat, '/') ? trim(explode('/', $cat)[0]) : 'Khác');
                        });
                    @endphp
                    @foreach($groupedPartCategories as $parentName => $subCats)
                        <optgroup label="📂 {{ $parentName }}">
                            <option value="{{ $parentName }}" {{ ($category ?? '') === $parentName ? 'selected' : '' }}>
                                -- Tất cả thuộc {{ $parentName }} --
                            </option>
                            @foreach($subCats as $c)
                                @if($c !== $parentName)
                                    <option value="{{ $c }}" {{ ($category ?? '') === $c ? 'selected' : '' }}>
                                        {{ str_contains($c, '>') ? trim(explode('>', $c)[1]) : (str_contains($c, '/') ? trim(explode('/', $c)[1]) : $c) }}
                                    </option>
                                @endif
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Lọc
                </button>
                @if($search || $category)
                    <a href="{{ route('admin.parts.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary" title="Đặt lại">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 130px;">Mã phụ tùng</th>
                        <th>Tên phụ tùng</th>
                        <th>Nhóm</th>
                        <th>Đơn giá</th>
                        <th class="text-center">Tồn kho</th>
                        <th class="text-center">Định mức</th>
                        <th>ĐVT</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3" style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parts as $p)
                        <tr>
                            <td class="ps-3 font-monospace fw-bold text-dark">{{ $p->code }}</td>
                            <td>
                                <div class="fw-bold">{{ $p->name }}</div>
                                @if($p->supplier)
                                    <small class="text-muted"><i class="bi bi-truck me-1"></i>NCC: {{ $p->supplier }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $p->parent_category }}</span>
                                @if($p->sub_category)
                                    <div class="small text-muted mt-1">{{ $p->sub_category }}</div>
                                @endif
                            </td>
                            <td class="fw-semibold text-primary">
                                {{ number_format($p->price, 0, ',', '.') }} đ
                            </td>
                            <td class="text-center">
                                @if($p->isLowStock())
                                    <span class="badge bg-danger px-2 py-1" title="Tồn kho dưới hoặc bằng định mức!">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $p->stock_quantity }}
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success px-2 py-1">
                                        {{ $p->stock_quantity }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-muted small">{{ $p->minimum_stock }}</td>
                            <td>{{ $p->unit }}</td>
                            <td>
                                @if($p->trashed())
                                    <span class="badge bg-danger-subtle text-danger border border-danger">Đã xóa</span>
                                @elseif($p->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary">Tạm ngưng</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                @if($p->trashed())
                                    <form action="{{ route('admin.parts.restore', $p->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn khôi phục phụ tùng này?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.parts.edit', $p) }}" class="btn btn-sm btn-outline-primary me-1" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.parts.destroy', $p) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa phụ tùng này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Không tìm thấy phụ tùng nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($parts->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $parts->links() }}
        </div>
    @endif
</div>
@endsection
