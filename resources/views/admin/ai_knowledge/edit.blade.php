@extends('layouts.admin')
@section('title', 'Sửa Tri thức AI')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('admin.ai-knowledge.index') }}">Tri thức AI</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa #{{ $aiKnowledge->id }}</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Cập nhật Tri thức Triệu chứng AI</h4>
    <a href="{{ route('admin.ai-knowledge.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.ai-knowledge.update', $aiKnowledge) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nhóm hệ thống <span class="text-danger">*</span></label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $aiKnowledge->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Mức độ nghiêm trọng <span class="text-danger">*</span></label>
                    <select name="severity" class="form-select @error('severity') is-invalid @enderror" required>
                        @foreach($severities as $key => $label)
                            <option value="{{ $key }}" {{ old('severity', $aiKnowledge->severity) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', $aiKnowledge->status) === 'active' ? 'selected' : '' }}>Đang dùng</option>
                        <option value="inactive" {{ old('status', $aiKnowledge->status) === 'inactive' ? 'selected' : '' }}>Ngưng dùng</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Mô tả triệu chứng <span class="text-danger">*</span></label>
                    <textarea name="symptom" rows="2" class="form-control @error('symptom') is-invalid @enderror" required>{{ old('symptom', $aiKnowledge->symptom) }}</textarea>
                    @error('symptom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Nguyên nhân có thể <span class="text-danger">*</span></label>
                    <textarea name="possible_cause" rows="2" class="form-control @error('possible_cause') is-invalid @enderror" required>{{ old('possible_cause', $aiKnowledge->possible_cause) }}</textarea>
                    @error('possible_cause') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Hướng xử lý / Khuyến nghị kiểm tra <span class="text-danger">*</span></label>
                    <textarea name="recommended_service" rows="2" class="form-control @error('recommended_service') is-invalid @enderror" required>{{ old('recommended_service', $aiKnowledge->recommended_service) }}</textarea>
                    @error('recommended_service') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Từ khóa nhận diện (cách nhau bằng dấu phẩy)</label>
                    <input type="text" name="keywords" value="{{ old('keywords', $aiKnowledge->keywords) }}"
                           class="form-control @error('keywords') is-invalid @enderror">
                    @error('keywords') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ghi chú kỹ thuật</label>
                    <input type="text" name="notes" value="{{ old('notes', $aiKnowledge->notes) }}"
                           class="form-control @error('notes') is-invalid @enderror">
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Dịch vụ thật gợi ý kèm theo (symptom_services)</label>
                    <div class="border rounded-3 p-3 bg-light" style="max-height: 240px; overflow-y: auto;">
                        <div class="row g-2">
                            @php
                                $checkedIds = old('service_ids', $selectedServiceIds);
                            @endphp
                            @foreach($services as $service)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="service_ids[]"
                                               value="{{ $service->id }}" id="srv_{{ $service->id }}"
                                               {{ in_array($service->id, $checkedIds) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="srv_{{ $service->id }}">
                                            {{ $service->name }} <span class="text-muted">({{ number_format($service->price) }} đ)</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @error('service_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>Cập nhật
                </button>
                <a href="{{ route('admin.ai-knowledge.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
