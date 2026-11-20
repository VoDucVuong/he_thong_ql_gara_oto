<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Part;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Nhân viên xem danh mục dịch vụ và phụ tùng
     */
    public function index(Request $request): View
    {
        $activeTab = $request->input('tab', 'services');
        $search = $request->input('search');

        $services = Service::active()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15, ['*'], 'services_page');

        $parts = Part::active()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('code', 'LIKE', "%{$search}%")
                    ->orWhere('category', 'LIKE', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15, ['*'], 'parts_page');

        return view('staff.catalog.index', compact('services', 'parts', 'activeTab', 'search'));
    }
}
