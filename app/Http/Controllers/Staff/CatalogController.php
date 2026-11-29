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
        $serviceCategory = $request->input('service_category');
        $partCategory = $request->input('part_category');

        $services = Service::active()
            ->when($serviceCategory, function ($q) use ($serviceCategory) {
                $q->where(function ($sq) use ($serviceCategory) {
                    $sq->where('category', $serviceCategory)
                        ->orWhere('category', 'LIKE', "{$serviceCategory} >%")
                        ->orWhere('category', 'LIKE', "{$serviceCategory} /%");
                });
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%")
                        ->orWhere('category', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15, ['*'], 'services_page')
            ->withQueryString();

        $parts = Part::active()
            ->when($partCategory, function ($q) use ($partCategory) {
                $q->where(function ($pq) use ($partCategory) {
                    $pq->where('category', $partCategory)
                        ->orWhere('category', 'LIKE', "{$partCategory} >%")
                        ->orWhere('category', 'LIKE', "{$partCategory} /%");
                });
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($pq) use ($search) {
                    $pq->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('code', 'LIKE', "%{$search}%")
                        ->orWhere('category', 'LIKE', "%{$search}%")
                        ->orWhere('supplier', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15, ['*'], 'parts_page')
            ->withQueryString();

        $serviceCategories = Service::distinct()->pluck('category')->filter()->values()->toArray();
        $partCategories = Part::distinct()->pluck('category')->filter()->values()->toArray();

        return view('staff.catalog.index', compact(
            'services',
            'parts',
            'activeTab',
            'search',
            'serviceCategory',
            'partCategory',
            'serviceCategories',
            'partCategories'
        ));
    }
}
