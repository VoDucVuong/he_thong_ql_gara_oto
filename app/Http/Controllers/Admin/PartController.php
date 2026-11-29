<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePartRequest;
use App\Http\Requests\Admin\UpdatePartRequest;
use App\Models\Part;
use App\Services\PartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartController extends Controller
{
    public function __construct(
        protected PartService $partService
    ) {}

    /**
     * Danh sách phụ tùng & bộ lọc
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $tab = $request->input('tab', 'all');
        $category = $request->input('category');

        $parts = $this->partService->getList(15, $search, $tab, $category);
        $counts = $this->partService->getCounts($search, $category);
        $categories = $this->partService->getCategories();

        return view('admin.parts.index', compact('parts', 'counts', 'categories', 'tab', 'search', 'category'));
    }

    /**
     * Màn hình tạo phụ tùng mới
     */
    public function create(): View
    {
        $categories = $this->partService->getCategories();

        return view('admin.parts.create', compact('categories'));
    }

    /**
     * Lưu phụ tùng mới
     */
    public function store(StorePartRequest $request): RedirectResponse
    {
        $part = $this->partService->create($request->validated(), auth()->id());

        return redirect()->route('admin.parts.index')
            ->with('success', "Thêm phụ tùng '{$part->name}' thành công.");
    }

    /**
     * Màn hình chỉnh sửa phụ tùng
     */
    public function edit(Part $part): View
    {
        $categories = $this->partService->getCategories();

        return view('admin.parts.edit', compact('part', 'categories'));
    }

    /**
     * Cập nhật phụ tùng
     */
    public function update(UpdatePartRequest $request, Part $part): RedirectResponse
    {
        $this->partService->update($part, $request->validated());

        return redirect()->route('admin.parts.index')
            ->with('success', "Cập nhật phụ tùng '{$part->name}' thành công.");
    }

    /**
     * Ẩn mềm phụ tùng
     */
    public function destroy(Part $part): RedirectResponse
    {
        $this->partService->hide($part);

        return redirect()->route('admin.parts.index')
            ->with('success', "Đã ẩn phụ tùng '{$part->name}'.");
    }

    /**
     * Khôi phục phụ tùng
     */
    public function restore(int $id): RedirectResponse
    {
        $part = $this->partService->restore($id);

        return redirect()->route('admin.parts.index', ['tab' => 'trashed'])
            ->with('success', "Đã khôi phục phụ tùng '{$part->name}'.");
    }
}
