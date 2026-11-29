<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustInventoryRequest;
use App\Http\Requests\Admin\ImportInventoryRequest;
use App\Models\Part;
use App\Services\InventoryService;
use App\Services\PartService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PartService $partService
    ) {}

    /**
     * Bảng điều khiển kho & Lịch sử giao dịch kho
     */
    public function index(Request $request): View
    {
        $filters = [
            'part_id' => $request->input('part_id'),
            'category' => $request->input('category'),
            'type' => $request->input('type'),
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
            'search' => $request->input('search'),
        ];

        $transactions = $this->inventoryService->getTransactions(15, $filters);
        $parts = Part::orderBy('name')->get();
        $categories = $this->partService->getCategories();
        $lowStockParts = $this->partService->getLowStockParts(10);
        $totalStock = Part::sum('stock_quantity');
        $lowStockCount = Part::lowStock()->count();

        return view('admin.inventory.index', compact(
            'transactions',
            'parts',
            'categories',
            'lowStockParts',
            'totalStock',
            'lowStockCount',
            'filters'
        ));
    }

    /**
     * Nhập kho (Admin)
     */
    public function import(ImportInventoryRequest $request): RedirectResponse
    {
        try {
            $this->inventoryService->importStock(
                (int) $request->part_id,
                (int) $request->quantity,
                $request->note,
                auth()->id()
            );

            return back()->with('success', 'Nhập kho thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Điều chỉnh kho (Admin)
     */
    public function adjust(AdjustInventoryRequest $request): RedirectResponse
    {
        try {
            $this->inventoryService->adjustStock(
                (int) $request->part_id,
                (int) $request->quantity,
                $request->note,
                auth()->id()
            );

            return back()->with('success', 'Điều chỉnh tồn kho thành công.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
