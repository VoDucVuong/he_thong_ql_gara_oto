<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\User;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function __construct(
        protected StaffService $staffService
    ) {}

    public function index(): View
    {
        $staffs = $this->staffService->getStaffList(10);

        return view('admin.staffs.index', compact('staffs'));
    }

    public function create(): View
    {
        return view('admin.staffs.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $this->staffService->createStaff($request->validated());

        return redirect()->route('admin.staffs.index')
            ->with('success', 'Thêm mới tài khoản nhân viên thành công!');
    }

    public function edit(User $staff): View
    {
        if (! $staff->isStaff()) {
            abort(404);
        }

        return view('admin.staffs.edit', compact('staff'));
    }

    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        if (! $staff->isStaff()) {
            abort(404);
        }

        $this->staffService->updateStaff($staff, $request->validated());

        return redirect()->route('admin.staffs.index')
            ->with('success', 'Cập nhật tài khoản nhân viên thành công!');
    }

    public function toggleStatus(User $staff): RedirectResponse
    {
        if (! $staff->isStaff()) {
            abort(404);
        }

        $updated = $this->staffService->toggleStatus($staff);
        $statusText = $updated->status === 'active' ? 'mở khóa' : 'khóa';

        return redirect()->route('admin.staffs.index')
            ->with('success', "Đã {$statusText} tài khoản nhân viên {$updated->name}!");
    }
}
