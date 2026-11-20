@extends('layouts.admin')
@section('title', 'Danh mục Dịch vụ & Phụ tùng')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item active" aria-current="page">Dịch vụ & Phụ tùng</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-tools text-primary me-2"></i>Tra cứu Dịch vụ & Phụ tùng</h4>
</div>

{{-- Thanh tìm kiếm dùng chung --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="tab" value="{{ $activeTab }}">
            <input type="text" name="search" value="{{ $search }}"
                   class="form-control" placeholder="Tìm theo tên dịch vụ, mã hoặc tên phụ tùng...">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search me-1"></i>Tìm kiếm</button>
            @if($search)
                <a href="{{ route('staff.services-parts.index', ['tab' => $activeTab]) }}" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
            @endif
        </form>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="catalogTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab !== 'parts' ? 'active' : '' }} fw-semibold" id="services-tab" data-bs-toggle="tab" data-bs-target="#services" type="button" role="tab">
            <i class="bi bi-wrench-adjustable me-1"></i>Dịch vụ kỹ thuật ({{ $services->total() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'parts' ? 'active' : '' }} fw-semibold" id="parts-tab" data-bs-toggle="tab" data-bs-target="#parts" type="button" role="tab">
            <i class="bi bi-gear-wide-connected me-1"></i>Phụ tùng & Vật tư ({{ $parts->total() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="catalogTabContent">
    {{-- Tab Dịch vụ --}}
    <div class="tab-pane fade {{ $activeTab !== 'parts' ? 'show active' : '' }}" id="services" role="tabpanel">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 80px;">ID</th>
                                <th>Tên dịch vụ</th>
                                <th>Mô tả</th>
                                <th class="text-center">Thời lượng ước tính</th>
                                <th class="text-end pe-3">Đơn giá niêm yết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $s)
                                <tr>
                                    <td class="ps-3 text-muted font-monospace">#{{ $s->id }}</td>
                                    <td class="fw-bold text-dark">{{ $s->name }}</td>
                                    <td class="text-muted small" style="max-width: 400px;">{{ $s->description ?? '—' }}</td>
                                    <td class="text-center text-secondary small">
                                        @if($s->estimated_minutes)
                                            <i class="bi bi-clock me-1"></i>{{ $s->estimated_minutes }} phút
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-primary">
                                        {{ number_format($s->price, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Không tìm thấy dịch vụ nào.</td>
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
    </div>

    {{-- Tab Phụ tùng --}}
    <div class="tab-pane fade {{ $activeTab === 'parts' ? 'show active' : '' }}" id="parts" role="tabpanel">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 140px;">Mã phụ tùng</th>
                                <th>Tên phụ tùng</th>
                                <th>Nhóm</th>
                                <th class="text-center">Tồn kho khả dụng</th>
                                <th>ĐVT</th>
                                <th class="text-end pe-3">Đơn giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parts as $p)
                                <tr>
                                    <td class="ps-3 font-monospace fw-bold text-dark">{{ $p->code }}</td>
                                    <td class="fw-bold">{{ $p->name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $p->category }}</span></td>
                                    <td class="text-center">
                                        @if($p->stock_quantity <= 0)
                                            <span class="badge bg-danger">Hết hàng (0)</span>
                                        @elseif($p->isLowStock())
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Sắp hết ({{ $p->stock_quantity }})
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success">
                                                Còn {{ $p->stock_quantity }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $p->unit }}</td>
                                    <td class="text-end pe-3 fw-bold text-primary">
                                        {{ number_format($p->price, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Không tìm thấy phụ tùng nào.</td>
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
    </div>
</div>
@endsection
