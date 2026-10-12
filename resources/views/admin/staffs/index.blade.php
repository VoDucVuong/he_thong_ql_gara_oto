@extends('layouts.admin')

@section('title', 'Quản lý Nhân viên - Gara Ô Tô')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Nhân viên</li>
            </ol>
        </nav>
        <h3 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i> Danh Sách Nhân Viên Staff</h3>
    </div>
    <div>
        <a href="{{ route('admin.staffs.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-person-plus-fill me-1"></i> Thêm Nhân Viên Mới
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="ps-4">ID</th>
                    <th scope="col">Họ và tên</th>
                    <th scope="col">Email</th>
                    <th scope="col">Vai trò</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col">Ngày tạo</th>
                    <th scope="col" class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">#{{ $staff->id }}</td>
                        <td>
                            <div class="fw-bold">{{ $staff->name }}</div>
                        </td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                Tiếp nhận &amp; KTV
                            </span>
                        </td>
                        <td>
                            @if($staff->status === 'active')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Hoạt động
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-lock-fill me-1"></i> Đã khóa
                                </span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $staff->created_at ? $staff->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.staffs.edit', $staff) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil me-1"></i> Sửa
                                </a>

                                <form action="{{ route('admin.staffs.toggle', $staff) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái tài khoản nhân viên này?');">
                                    @csrf
                                    @method('PATCH')
                                    @if($staff->status === 'active')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-lock me-1"></i> Khóa
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-unlock me-1"></i> Mở khóa
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Chưa có tài khoản nhân viên nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($staffs->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $staffs->links() }}
        </div>
    @endif
</div>
@endsection
