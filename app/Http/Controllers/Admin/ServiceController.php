<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\GarageServiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        protected GarageServiceService $serviceService
    ) {}

    /**
     * Danh sách dịch vụ
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $tab = $request->input('tab', 'all');
        $category = $request->input('category');

        $services = $this->serviceService->getList(15, $search, $tab, $category);
        $counts = $this->serviceService->getCounts($search, $category);
        $categories = $this->serviceService->getCategories();

        return view('admin.services.index', compact('services', 'counts', 'categories', 'tab', 'search', 'category'));
    }

    /**
     * Màn hình tạo mới dịch vụ
     */
    public function create(): View
    {
        $categories = $this->serviceService->getCategories();

        return view('admin.services.create', compact('categories'));
    }

    /**
     * Lưu dịch vụ mới
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $service = $this->serviceService->create($request->validated());

        return redirect()->route('admin.services.index')
            ->with('success', "Thêm dịch vụ '{$service->name}' thành công.");
    }

    /**
     * Màn hình chỉnh sửa dịch vụ
     */
    public function edit(Service $service): View
    {
        $categories = $this->serviceService->getCategories();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Cập nhật dịch vụ
     */
    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->serviceService->update($service, $request->validated());

        return redirect()->route('admin.services.index')
            ->with('success', "Cập nhật dịch vụ '{$service->name}' thành công.");
    }

    /**
     * Ẩn mềm dịch vụ
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->serviceService->hide($service);

        return redirect()->route('admin.services.index')
            ->with('success', "Đã ẩn dịch vụ '{$service->name}'.");
    }

    /**
     * Khôi phục dịch vụ đã ẩn
     */
    public function restore(int $id): RedirectResponse
    {
        $service = $this->serviceService->restore($id);

        return redirect()->route('admin.services.index', ['tab' => 'trashed'])
            ->with('success', "Đã khôi phục dịch vụ '{$service->name}'.");
    }
}
