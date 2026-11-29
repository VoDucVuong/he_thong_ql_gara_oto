@extends('layouts.admin')
@section('title', 'Quản lý Kho & Lịch sử Giao dịch')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.parts.index') }}">Phụ tùng</a></li>
        <li class="breadcrumb-item active" aria-current="page">Kho & Lịch sử giao dịch</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Quản lý Kho & Lịch sử Giao dịch</h4>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-box-arrow-in-down me-1"></i>Nhập kho
        </button>
        <button type="button" class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#adjustModal">
            <i class="bi bi-sliders me-1"></i>Điều chỉnh kho
        </button>
    </div>
</div>

{{-- Thống kê nhanh --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary-subtle text-primary p-3 rounded-circle me-3">
                    <i class="bi bi-boxes fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Tổng số lượng phụ tùng tồn kho</div>
                    <div class="fs-4 fw-bold">{{ number_format($totalStock) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body d-flex align-items-center">
                <div class="{{ $lowStockCount > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} p-3 rounded-circle me-3">
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Phụ tùng chạm định mức cảnh báo</div>
                    <div class="fs-4 fw-bold {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $lowStockCount }} mặt hàng
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($lowStockParts->isNotEmpty())
    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
        <div class="d-flex align-items-center mb-2">
            <i class="bi bi-exclamation-octagon-fill fs-5 text-warning me-2"></i>
            <strong class="text-dark">Cảnh báo: Có {{ $lowStockCount }} phụ tùng tồn kho đang ở mức thấp hoặc hết hàng!</strong>
        </div>
        <div class="d-flex flex-wrap gap-2 pt-1">
            @foreach($lowStockParts as $lsp)
                <span class="badge bg-white text-danger border border-danger-subtle px-3 py-2">
                    <strong>{{ $lsp->name }}</strong> (Mã: {{ $lsp->code }}): 
                    Tồn {{ $lsp->stock_quantity }} {{ $lsp->unit }} / Tối thiểu {{ $lsp->minimum_stock }}
                </span>
            @endforeach
        </div>
    </div>
@endif

{{-- Bộ lọc lịch sử & tìm kiếm theo nhóm --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">-- Tất cả nhóm phụ tùng --</option>
                    @php
                        $groupedInventoryCats = collect($categories ?? [])->groupBy(function($cat) {
                            return str_contains($cat, '>') ? trim(explode('>', $cat)[0]) : (str_contains($cat, '/') ? trim(explode('/', $cat)[0]) : 'Khác');
                        });
                    @endphp
                    @foreach($groupedInventoryCats as $parentName => $subCats)
                        <optgroup label="📂 {{ $parentName }}">
                            <option value="{{ $parentName }}" {{ ($filters['category'] ?? '') === $parentName ? 'selected' : '' }}>
                                Tất cả thuộc {{ $parentName }}
                            </option>
                            @foreach($subCats as $c)
                                @if($c !== $parentName)
                                    <option value="{{ $c }}" {{ ($filters['category'] ?? '') === $c ? 'selected' : '' }}>
                                        {{ str_contains($c, '>') ? trim(explode('>', $c)[1]) : (str_contains($c, '/') ? trim(explode('/', $c)[1]) : $c) }}
                                    </option>
                                @endif
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="part_id" class="form-select">
                    <option value="">-- Chọn phụ tùng cụ thể --</option>
                    @foreach($parts->groupBy('parent_category') as $parentCat => $partsList)
                        <optgroup label="📂 {{ $parentCat }}">
                            @foreach($partsList as $p)
                                <option value="{{ $p->id }}" {{ (string)($filters['part_id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                    [{{ $p->code }}] {{ $p->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">-- Tất cả loại GD --</option>
                    <option value="import" {{ ($filters['type'] ?? '') === 'import' ? 'selected' : '' }}>Nhập kho</option>
                    <option value="export" {{ ($filters['type'] ?? '') === 'export' ? 'selected' : '' }}>Xuất kho sửa chữa</option>
                    <option value="adjustment" {{ ($filters['type'] ?? '') === 'adjustment' ? 'selected' : '' }}>Điều chỉnh kho</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Tìm theo ghi chú...">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Lọc
                </button>
                @if(!empty(array_filter($filters)))
                    <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary" title="Đặt lại">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted">Từ ngày</span>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="form-control">
                </div>
            </div>
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted">Đến ngày</span>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="form-control">
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Bảng lịch sử biến động kho --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 border-0">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-secondary"></i>Lịch sử giao dịch kho</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 140px;">Thời gian</th>
                        <th>Phụ tùng</th>
                        <th>Loại GD</th>
                        <th class="text-center">Số lượng</th>
                        <th>Tham chiếu</th>
                        <th>Ghi chú</th>
                        <th class="pe-3">Người thực hiện</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td class="ps-3 text-muted small">
                                <div>{{ $t->created_at->format('d/m/Y') }}</div>
                                <div class="font-monospace text-secondary">{{ $t->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $t->part?->name ?? '—' }}</div>
                                <small class="text-muted font-monospace">{{ $t->part?->code }}</small>
                            </td>
                            <td>
                                @if($t->type === 'import')
                                    <span class="badge bg-success-subtle text-success border border-success">
                                        <i class="bi bi-arrow-down-left me-1"></i>Nhập kho
                                    </span>
                                @elseif($t->type === 'export')
                                    <span class="badge bg-danger-subtle text-danger border border-danger">
                                        <i class="bi bi-arrow-up-right me-1"></i>Xuất sửa chữa
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning">
                                        <i class="bi bi-sliders me-1"></i>Điều chỉnh
                                    </span>
                                @endif
                            </td>
                            <td class="text-center font-monospace fw-bold {{ $t->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $t->quantity > 0 ? '+' : '' }}{{ $t->quantity }} {{ $t->part?->unit }}
                            </td>
                            <td class="small">
                                @if($t->reference_type && $t->reference_id)
                                    <span class="badge bg-light text-dark border">
                                        {{ class_basename($t->reference_type) }} #{{ $t->reference_id }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small text-muted" style="max-width: 250px;">
                                {{ $t->note ?? '—' }}
                            </td>
                            <td class="pe-3 small">
                                {{ $t->creator?->name ?? 'Hệ thống' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Chưa có giao dịch kho nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $transactions->links() }}
        </div>
    @endif
</div>

{{-- Modal Nhập kho --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.inventory.import') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="importModalLabel"><i class="bi bi-box-arrow-in-down me-2"></i>Nhập kho phụ tùng</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="import_part_id" class="form-label fw-semibold">Phụ tùng <span class="text-danger">*</span></label>
                        <select name="part_id" id="import_part_id" class="form-select" required>
                            <option value="">-- Chọn phụ tùng cần nhập --</option>
                            @foreach($parts->groupBy('parent_category') as $parentCat => $partsList)
                                <optgroup label="📂 {{ $parentCat }}">
                                    @foreach($partsList as $p)
                                        <option value="{{ $p->id }}" {{ (string)($filters['part_id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                            [{{ $p->code }}] {{ $p->name }} {{ $p->sub_category ? '(' . $p->sub_category . ') ' : '' }}(Hiện có: {{ $p->stock_quantity }} {{ $p->unit }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="import_quantity" class="form-label fw-semibold">Số lượng nhập <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="import_quantity" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="import_note" class="form-label fw-semibold">Ghi chú nhập kho</label>
                        <textarea name="note" id="import_note" rows="2" class="form-control" placeholder="Số hóa đơn nhập, tên nhà cung cấp, đợt hàng..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-success px-4">Xác nhận nhập kho</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Điều chỉnh kho --}}
<div class="modal fade" id="adjustModal" tabindex="-1" aria-labelledby="adjustModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.inventory.adjust') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="adjustModalLabel"><i class="bi bi-sliders me-2"></i>Điều chỉnh tồn kho</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>Nhập số dương để <strong>tăng tồn kho</strong> (VD: 5 kiểm kê thừa), số âm để <strong>giảm tồn kho</strong> (VD: -2 hỏng/hao hụt). Tồn kho sau điều chỉnh không được nhỏ hơn 0.
                    </div>

                    <div class="mb-3">
                        <label for="adjust_part_id" class="form-label fw-semibold">Phụ tùng <span class="text-danger">*</span></label>
                        <select name="part_id" id="adjust_part_id" class="form-select" required>
                            <option value="">-- Chọn phụ tùng cần điều chỉnh --</option>
                            @foreach($parts->groupBy('parent_category') as $parentCat => $partsList)
                                <optgroup label="📂 {{ $parentCat }}">
                                    @foreach($partsList as $p)
                                        <option value="{{ $p->id }}" {{ (string)($filters['part_id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                            [{{ $p->code }}] {{ $p->name }} {{ $p->sub_category ? '(' . $p->sub_category . ') ' : '' }}(Hiện có: {{ $p->stock_quantity }} {{ $p->unit }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="adjust_quantity" class="form-label fw-semibold">Số lượng thay đổi (dương hoặc âm) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="adjust_quantity" class="form-control" step="1" placeholder="VD: 5 hoặc -2" required>
                    </div>

                    <div class="mb-3">
                        <label for="adjust_note" class="form-label fw-semibold">Lý do điều chỉnh <span class="text-danger">*</span></label>
                        <textarea name="note" id="adjust_note" rows="2" class="form-control" placeholder="Bắt buộc: lý do kiểm kê, hư hỏng, thất thoát..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-warning text-dark px-4">Xác nhận điều chỉnh</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
