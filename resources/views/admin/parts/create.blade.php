@extends('layouts.admin')
@section('title', 'Thêm Phụ tùng Mới')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.parts.index') }}">Phụ tùng</a></li>
        <li class="breadcrumb-item active" aria-current="page">Thêm mới</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle text-primary me-2"></i>Thêm phụ tùng mới</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.parts.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="code" class="form-label fw-semibold">Mã phụ tùng <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" class="form-control font-monospace @error('code') is-invalid @enderror"
                                   value="{{ old('code') }}" placeholder="VD: OIL-5W30" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="name" class="form-label fw-semibold">Tên phụ tùng <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="VD: Dầu nhớt Castrol Magnatec 5W-30" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Nhóm phụ tùng <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="category" list="categoryList" class="form-control @error('category') is-invalid @enderror"
                                   value="{{ old('category') }}" placeholder="Nhập hoặc chọn nhóm..." required>
                            <datalist id="categoryList">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}"></option>
                                @endforeach
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="supplier" class="form-label fw-semibold">Nhà cung cấp</label>
                            <input type="text" name="supplier" id="supplier" class="form-control @error('supplier') is-invalid @enderror"
                                   value="{{ old('supplier') }}" placeholder="VD: Castrol VN, Bosch, Denso...">
                            @error('supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="price" class="form-label fw-semibold">Đơn giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', 0) }}" min="0" step="1000" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="unit" class="form-label fw-semibold">Đơn vị tính <span class="text-danger">*</span></label>
                            <input type="text" name="unit" id="unit" class="form-control @error('unit') is-invalid @enderror"
                                   value="{{ old('unit', 'Cái') }}" placeholder="Cái, Chai, Lít, Bộ..." required>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="minimum_stock" class="form-label fw-semibold">Tồn kho tối thiểu <span class="text-danger">*</span></label>
                            <input type="number" name="minimum_stock" id="minimum_stock" class="form-control @error('minimum_stock') is-invalid @enderror"
                                   value="{{ old('minimum_stock', 5) }}" min="0" required>
                            <div class="form-text small">Cảnh báo khi tồn kho ≤ mức này.</div>
                            @error('minimum_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="initial_stock" class="form-label fw-semibold">Tồn kho ban đầu</label>
                            <input type="number" name="initial_stock" id="initial_stock" class="form-control @error('initial_stock') is-invalid @enderror"
                                   value="{{ old('initial_stock', 0) }}" min="0">
                            <div class="form-text small">Tạo bút toán nhập kho ban đầu tự động nếu > 0.</div>
                            @error('initial_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tạm ngưng</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.parts.index') }}" class="btn btn-outline-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i>Lưu phụ tùng
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
