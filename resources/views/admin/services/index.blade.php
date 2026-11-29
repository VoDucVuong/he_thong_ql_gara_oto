@extends('layouts.admin')
@section('title', 'Quản lý Dịch vụ')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Dịch vụ</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-wrench-adjustable text-primary me-2"></i>Quản lý Dịch vụ</h4>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Thêm dịch vụ
    </a>
</div>

{{-- Tabs --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'active' ? 'active' : '' }}"
           href="{{ route('admin.services.index', array_merge(request()->query(), ['tab' => 'active'])) }}">
            <i class="bi bi-check-circle me-1"></i>Đang dùng
            <span class="badge {{ $tab === 'active' ? 'bg-white text-primary' : 'bg-secondary' }} ms-1">
                {{ $counts['active'] ?? 0 }}
            </span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link {{ $tab === 'trashed' ? 'active bg-danger' : '' }}"
           href="{{ route('admin.services.index', array_merge(request()->query(), ['tab' => 'trashed'])) }}">
            <i class="bi bi-trash me-1"></i>Đã xóa
            <span class="badge {{ $tab === 'trashed' ? 'bg-white text-danger' : 'bg-secondary' }} ms-1">
                {{ $counts['trashed'] ?? 0 }}
            </span>
        </a>
    </li>
</ul>

{{-- Tìm kiếm & Bộ lọc hạng mục --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ $search }}"
                    class="form-control" placeholder="Tìm theo tên dịch vụ, mô tả...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">-- Tất cả nhóm dịch vụ --</option>
                    @php
                        $groupedCategories = collect($categories)->groupBy(function($cat) {
                            return str_contains($cat, '>') ? trim(explode('>', $cat)[0]) : (str_contains($cat, '/') ? trim(explode('/', $cat)[0]) : 'Khác');
                        });
                    @endphp
                    @foreach($groupedCategories as $parentName => $subCats)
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
                @if($search || ($category ?? ''))
                    <a href="{{ route('admin.services.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary" title="Đặt lại">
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
                        <th class="ps-3" style="width: 70px;">ID</th>
                        <th>Hạng mục phân cấp</th>
                        <th>Tên dịch vụ</th>
                        <th>Đơn giá (VNĐ)</th>
                        <th>Thời lượng dự kiến</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3" style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $s)
                        <tr>
                            <td class="ps-3 font-monospace text-muted">#{{ $s->id }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $s->parent_category }}</span>
                                @if($s->sub_category)
                                    <div class="small text-muted mt-1">{{ $s->sub_category }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $s->name }}</div>
                                @if($s->description)
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 320px;">{{ $s->description }}</small>
                                @endif
                            </td>
                            <td class="fw-semibold text-primary">
                                {{ number_format($s->price, 0, ',', '.') }} đ
                            </td>
                            <td>
                                @if($s->estimated_minutes)
                                    <i class="bi bi-clock me-1 text-muted"></i>{{ $s->estimated_minutes }} phút
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($s->trashed())
                                    <span class="badge bg-danger-subtle text-danger border border-danger">Đã xóa</span>
                                @elseif($s->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary">Tạm ngưng</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                @if($s->trashed())
                                    <form action="{{ route('admin.services.restore', $s->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn khôi phục dịch vụ này?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-outline-primary me-1" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $s) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa dịch vụ này? Dữ liệu lịch sử đã lập vẫn được giữ nguyên.');">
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
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Không tìm thấy dịch vụ nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $services->links() }}
        </div>
    @endif
</div>
@endsection
