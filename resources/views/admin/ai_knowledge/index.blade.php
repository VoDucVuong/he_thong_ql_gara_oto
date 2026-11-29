@extends('layouts.admin')
@section('title', 'Quản lý Tri thức AI')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Tri thức AI</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-robot text-primary me-2"></i>Cơ sở Tri thức Triệu chứng AI</h4>
        <p class="text-muted small mb-0">Quản lý triệu chứng, từ khóa và liên kết dịch vụ thật dùng cho Trợ lý AI.</p>
    </div>
    <a href="{{ route('admin.ai-knowledge.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Thêm tri thức mới
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Tìm triệu chứng, từ khóa, nguyên nhân...">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">-- Tất cả nhóm hệ thống --</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang dùng</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Ngưng dùng</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Lọc
                </button>
                @if(request()->hasAny(['search', 'category', 'status']) && (request('search') || request('category') || request('status')))
                    <a href="{{ route('admin.ai-knowledge.index') }}" class="btn btn-outline-secondary" title="Đặt lại">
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
                        <th class="ps-3">#</th>
                        <th>Triệu chứng &amp; Từ khóa</th>
                        <th>Nhóm / Mức độ</th>
                        <th>Dịch vụ liên kết</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="ps-3 text-muted small">{{ $item->id }}</td>
                            <td style="max-width: 340px;">
                                <div class="fw-semibold text-dark">{{ $item->symptom }}</div>
                                <div class="small text-muted mt-1">
                                    <strong>Nguyên nhân:</strong> {{ Str::limit($item->possible_cause, 90) }}
                                </div>
                                @if($item->keywords)
                                    <div class="small text-primary mt-1">
                                        <i class="bi bi-tags me-1"></i>{{ $item->keywords }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis mb-1">
                                    {{ $categories[$item->category] ?? $item->category }}
                                </span>
                                <br>
                                @php
                                    $sevClass = match($item->severity) {
                                        'high' => 'bg-danger',
                                        'medium' => 'bg-warning text-dark',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $sevClass }}">
                                    Mức độ: {{ $severities[$item->severity] ?? $item->severity }}
                                </span>
                            </td>
                            <td>
                                @forelse($item->services as $srv)
                                    <span class="badge bg-light text-dark border me-1 mb-1">{{ $srv->name }}</span>
                                @empty
                                    <span class="text-muted small">Chưa gắn dịch vụ</span>
                                @endforelse
                            </td>
                            <td>
                                @if($item->status === 'active')
                                    <span class="badge bg-success-subtle text-success">Đang dùng</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Ngưng dùng</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.ai-knowledge.edit', $item) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <form action="{{ route('admin.ai-knowledge.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Xóa bản ghi tri thức này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Chưa có dữ liệu tri thức AI.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($items->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
