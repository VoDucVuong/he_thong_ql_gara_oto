<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\RepairOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // 1. Số xe trong hàng chờ tiếp nhận
        $queueCount = RepairOrder::where('status', 'received')->count();

        // 2. Số phiếu KTV hiện tại đang phụ trách xử lý
        $myActiveOrdersCount = RepairOrder::where('technician_id', $user->id)
            ->whereIn('status', ['received', 'in_progress', 'waiting_parts'])
            ->count();

        // 3. Số hóa đơn chưa thanh toán trong xưởng
        $unpaidInvoicesCount = Invoice::where('status', 'unpaid')->count();

        // 4. Danh sách các phiếu của KTV đang phụ trách (tối đa 5 phiếu gần nhất)
        $myRecentOrders = RepairOrder::with(['vehicle', 'customer'])
            ->where('technician_id', $user->id)
            ->latest('received_at')
            ->take(5)
            ->get();

        // 5. Danh sách xe trong hàng chờ tiếp nhận (tối đa 5 xe gần nhất)
        $queueOrders = RepairOrder::with(['vehicle', 'customer'])
            ->where('status', 'received')
            ->latest('received_at')
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'user',
            'queueCount',
            'myActiveOrdersCount',
            'unpaidInvoicesCount',
            'myRecentOrders',
            'queueOrders'
        ));
    }
}
