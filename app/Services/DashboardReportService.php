<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Part;
use App\Models\Payment;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardReportService
{
    /**
     * Lấy tóm tắt doanh thu theo hôm nay, tuần này, tháng này và theo khoảng thời gian lọc.
     * Chỉ tính các hóa đơn có status = 'paid' và payment có status = 'success', căn cứ theo payments.paid_at.
     *
     * @return array{today: float, this_week: float, this_month: float, period: float, payments_count: int}
     */
    public function getRevenueSummary(?string $fromDate = null, ?string $toDate = null): array
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $baseQuery = fn () => Payment::query()
            ->where('payments.status', 'success')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.status', 'paid');

        $todayRevenue = (float) $baseQuery()
            ->whereDate('payments.paid_at', $today)
            ->sum('payments.amount');

        $thisWeekRevenue = (float) $baseQuery()
            ->whereBetween('payments.paid_at', [$startOfWeek, $endOfWeek])
            ->sum('payments.amount');

        $thisMonthRevenue = (float) $baseQuery()
            ->whereBetween('payments.paid_at', [$startOfMonth, $endOfMonth])
            ->sum('payments.amount');

        $periodQuery = $baseQuery();
        if ($fromDate) {
            $periodQuery->whereDate('payments.paid_at', '>=', $fromDate);
        }
        if ($toDate) {
            $periodQuery->whereDate('payments.paid_at', '<=', $toDate);
        }

        $periodRevenue = (float) $periodQuery->sum('payments.amount');
        $periodPaymentsCount = (int) $periodQuery->count('payments.id');

        return [
            'today' => $todayRevenue,
            'this_week' => $thisWeekRevenue,
            'this_month' => $thisMonthRevenue,
            'period' => $periodRevenue,
            'payments_count' => $periodPaymentsCount,
        ];
    }

    /**
     * Doanh thu theo chu kỳ thời gian (theo ngày, theo tuần, hoặc theo tháng).
     */
    public function getRevenueTimeline(string $periodType = 'day', ?string $fromDate = null, ?string $toDate = null): Collection
    {
        $query = Payment::query()
            ->where('payments.status', 'success')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.status', 'paid');

        if ($fromDate) {
            $query->whereDate('payments.paid_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('payments.paid_at', '<=', $toDate);
        }

        return match ($periodType) {
            'month' => $query
                ->selectRaw("DATE_FORMAT(payments.paid_at, '%Y-%m') as period_key, DATE_FORMAT(payments.paid_at, '%m/%Y') as period_label, SUM(payments.amount) as total_amount, COUNT(payments.id) as payment_count")
                ->groupByRaw("DATE_FORMAT(payments.paid_at, '%Y-%m'), DATE_FORMAT(payments.paid_at, '%m/%Y')")
                ->orderByDesc('period_key')
                ->get(),

            'week' => $query
                ->selectRaw("CONCAT(YEAR(payments.paid_at), '-W', LPAD(WEEK(payments.paid_at, 1), 2, '0')) as period_key, CONCAT('Tuần ', WEEK(payments.paid_at, 1), ' (', YEAR(payments.paid_at), ')') as period_label, MIN(DATE(payments.paid_at)) as start_date, MAX(DATE(payments.paid_at)) as end_date, SUM(payments.amount) as total_amount, COUNT(payments.id) as payment_count")
                ->groupByRaw("CONCAT(YEAR(payments.paid_at), '-W', LPAD(WEEK(payments.paid_at, 1), 2, '0')), CONCAT('Tuần ', WEEK(payments.paid_at, 1), ' (', YEAR(payments.paid_at), ')')")
                ->orderByDesc('period_key')
                ->get(),

            default => $query
                ->selectRaw("DATE(payments.paid_at) as period_key, DATE_FORMAT(payments.paid_at, '%d/%m/%Y') as period_label, SUM(payments.amount) as total_amount, COUNT(payments.id) as payment_count")
                ->groupByRaw("DATE(payments.paid_at), DATE_FORMAT(payments.paid_at, '%d/%m/%Y')")
                ->orderByDesc('period_key')
                ->get(),
        };
    }

    /**
     * Cơ cấu doanh thu: Tiền công dịch vụ vs Tiền phụ tùng (trên các hóa đơn đã thanh toán).
     *
     * @return array{services_revenue: float, parts_revenue: float, subtotal: float, services_percentage: float, parts_percentage: float}
     */
    public function getRevenueStructure(?string $fromDate = null, ?string $toDate = null): array
    {
        $paidInvoiceIds = Payment::query()
            ->where('payments.status', 'success')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.status', 'paid')
            ->when($fromDate, fn ($q) => $q->whereDate('payments.paid_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('payments.paid_at', '<=', $toDate))
            ->pluck('invoices.id')
            ->all();

        if (empty($paidInvoiceIds)) {
            return [
                'services_revenue' => 0.0,
                'parts_revenue' => 0.0,
                'subtotal' => 0.0,
                'services_percentage' => 0.0,
                'parts_percentage' => 0.0,
            ];
        }

        $servicesRevenue = (float) DB::table('repair_order_services')
            ->join('invoices', 'invoices.repair_order_id', '=', 'repair_order_services.repair_order_id')
            ->whereIn('invoices.id', $paidInvoiceIds)
            ->sum('repair_order_services.subtotal');

        $partsRevenue = (float) DB::table('repair_order_parts')
            ->join('invoices', 'invoices.repair_order_id', '=', 'repair_order_parts.repair_order_id')
            ->whereIn('invoices.id', $paidInvoiceIds)
            ->sum('repair_order_parts.subtotal');

        $subtotal = $servicesRevenue + $partsRevenue;
        $servicesPercentage = $subtotal > 0 ? round(($servicesRevenue / $subtotal) * 100, 1) : 0.0;
        $partsPercentage = $subtotal > 0 ? round(($partsRevenue / $subtotal) * 100, 1) : 0.0;

        return [
            'services_revenue' => $servicesRevenue,
            'parts_revenue' => $partsRevenue,
            'subtotal' => $subtotal,
            'services_percentage' => $servicesPercentage,
            'parts_percentage' => $partsPercentage,
        ];
    }

    /**
     * Thống kê số lượng tiếp nhận: Số xe, số phiếu, số khách hàng.
     *
     * @return array{orders_count: int, vehicles_count: int, customers_count: int}
     */
    public function getIntakeStats(?string $fromDate = null, ?string $toDate = null): array
    {
        $query = RepairOrder::query();
        if ($fromDate) {
            $query->whereDate('received_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('received_at', '<=', $toDate);
        }

        $totalOrders = (clone $query)->count();
        $totalVehicles = (clone $query)->distinct('vehicle_id')->count('vehicle_id');
        $totalCustomers = (clone $query)->distinct('customer_id')->count('customer_id');

        return [
            'orders_count' => $totalOrders,
            'vehicles_count' => $totalVehicles,
            'customers_count' => $totalCustomers,
        ];
    }

    /**
     * Thống kê số lượng phiếu theo trạng thái (bao gồm cả cancelled).
     *
     * @return array{total: int, by_status: array<string, array{label: string, color: string, badge: string, count: int, percentage: float}>}
     */
    public function getOrdersByStatus(?string $fromDate = null, ?string $toDate = null): array
    {
        $statuses = [
            'received' => ['label' => 'Đã tiếp nhận', 'color' => 'info', 'badge' => 'bg-info text-dark'],
            'in_progress' => ['label' => 'Đang sửa chữa', 'color' => 'primary', 'badge' => 'bg-primary text-white'],
            'waiting_parts' => ['label' => 'Chờ phụ tùng', 'color' => 'warning', 'badge' => 'bg-warning text-dark'],
            'completed' => ['label' => 'Đã sửa xong', 'color' => 'success', 'badge' => 'bg-success text-white'],
            'delivered' => ['label' => 'Đã bàn giao xe', 'color' => 'secondary', 'badge' => 'bg-secondary text-white'],
            'cancelled' => ['label' => 'Đã hủy', 'color' => 'danger', 'badge' => 'bg-danger text-white'],
        ];

        $counts = RepairOrder::query()
            ->when($fromDate, fn ($q) => $q->whereDate('received_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('received_at', '<=', $toDate))
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($counts);
        $result = [];

        foreach ($statuses as $key => $meta) {
            $c = (int) ($counts[$key] ?? 0);
            $pct = $total > 0 ? round(($c / $total) * 100, 1) : 0.0;
            $result[$key] = array_merge($meta, [
                'count' => $c,
                'percentage' => $pct,
            ]);
        }

        return [
            'total' => $total,
            'by_status' => $result,
        ];
    }

    /**
     * Top dịch vụ sử dụng nhiều nhất (theo tổng số lượng dùng trong các phiếu tiếp nhận).
     */
    public function getTopServices(int $limit = 5, ?string $fromDate = null, ?string $toDate = null): Collection
    {
        return DB::table('repair_order_services')
            ->join('services', 'services.id', '=', 'repair_order_services.service_id')
            ->join('repair_orders', 'repair_orders.id', '=', 'repair_order_services.repair_order_id')
            ->when($fromDate, fn ($q) => $q->whereDate('repair_orders.received_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('repair_orders.received_at', '<=', $toDate))
            ->selectRaw('
                services.id,
                services.name,
                services.price,
                COUNT(repair_order_services.id) as orders_count,
                SUM(repair_order_services.quantity) as total_quantity,
                SUM(repair_order_services.subtotal) as total_revenue
            ')
            ->groupBy('services.id', 'services.name', 'services.price')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }

    /**
     * Top phụ tùng sử dụng nhiều nhất (theo tổng số lượng dùng trong các phiếu tiếp nhận).
     */
    public function getTopParts(int $limit = 5, ?string $fromDate = null, ?string $toDate = null): Collection
    {
        return DB::table('repair_order_parts')
            ->join('parts', 'parts.id', '=', 'repair_order_parts.part_id')
            ->join('repair_orders', 'repair_orders.id', '=', 'repair_order_parts.repair_order_id')
            ->when($fromDate, fn ($q) => $q->whereDate('repair_orders.received_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('repair_orders.received_at', '<=', $toDate))
            ->selectRaw('
                parts.id,
                parts.code,
                parts.name,
                parts.unit,
                parts.price,
                COUNT(repair_order_parts.id) as orders_count,
                SUM(repair_order_parts.quantity) as total_quantity,
                SUM(repair_order_parts.subtotal) as total_revenue
            ')
            ->groupBy('parts.id', 'parts.code', 'parts.name', 'parts.unit', 'parts.price')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }

    /**
     * Lấy danh sách phụ tùng có tồn kho dưới hoặc bằng ngưỡng tối thiểu (stock_quantity <= minimum_stock).
     */
    public function getLowStockParts(int $perPage = 10): LengthAwarePaginator
    {
        return Part::query()
            ->where('status', 'active')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orderBy('stock_quantity', 'asc')
            ->paginate($perPage, ['*'], 'low_stock_page')
            ->withQueryString();
    }

    /**
     * Số lượng phụ tùng cảnh báo tồn kho thấp.
     */
    public function getLowStockCount(): int
    {
        return Part::query()
            ->where('status', 'active')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->count();
    }

    /**
     * Lấy danh sách phiếu tiếp nhận gần đây với with/withCount tránh N+1.
     */
    public function getRecentOrders(int $perPage = 10, ?string $fromDate = null, ?string $toDate = null): LengthAwarePaginator
    {
        return RepairOrder::query()
            ->with(['vehicle.customer', 'customer', 'technician', 'invoice'])
            ->withCount(['orderServices', 'orderParts'])
            ->when($fromDate, fn ($q) => $q->whereDate('received_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('received_at', '<=', $toDate))
            ->latest('received_at')
            ->paginate($perPage, ['*'], 'orders_page')
            ->withQueryString();
    }

    /**
     * Lấy số liệu đếm tổng thể hệ thống (nhân sự, khách hàng, xe).
     *
     * @return array{staff_count: int, customer_count: int, customer_linked_count: int, customer_guest_count: int, vehicle_count: int}
     */
    public function getSystemCounts(): array
    {
        return [
            'staff_count' => User::where('role', 'staff')->count(),
            'customer_count' => Customer::count(),
            'customer_linked_count' => Customer::whereNotNull('user_id')->count(),
            'customer_guest_count' => Customer::whereNull('user_id')->count(),
            'vehicle_count' => Vehicle::count(),
        ];
    }
}
