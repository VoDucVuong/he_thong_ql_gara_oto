<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Part;
use App\Models\Payment;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DashboardReportService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardAndReportsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected User $customerUser;

    protected DashboardReportService $reportService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->reportService = app(DashboardReportService::class);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->staff = User::factory()->create([
            'role' => 'staff',
            'status' => 'active',
        ]);

        $this->customerUser = User::factory()->create([
            'role' => 'customer',
            'status' => 'active',
        ]);
    }

    /**
     * Kiểm tra phân quyền truy cập: Chỉ admin được vào dashboard và reports.
     */
    public function test_only_admin_can_access_dashboard_and_reports(): void
    {
        // 1. Khách chưa đăng nhập -> redirect về login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.index'))->assertRedirect(route('login'));

        // 2. Staff đăng nhập -> bị chặn 403
        $this->actingAs($this->staff)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->staff)->get(route('admin.reports.index'))->assertStatus(403);

        // 3. Customer đăng nhập -> bị chặn 403
        $this->actingAs($this->customerUser)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->customerUser)->get(route('admin.reports.index'))->assertStatus(403);

        // 4. Admin đăng nhập -> truy cập thành công 200
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.reports.index'))->assertStatus(200);
    }

    /**
     * Kiểm tra số liệu khớp chính xác với dữ liệu Seeder chuẩn.
     */
    public function test_dashboard_and_reports_data_matches_seed_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->first();

        // 1. Kiểm tra màn hình Dashboard
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Kiểm tra số liệu trong view
        $response->assertViewHas('revenueSummary', function ($summary) {
            // Theo seeder, có 1 hóa đơn paid giá trị 1.000.000đ được thanh toán 3 ngày trước
            return $summary['period'] == 1000000 && $summary['payments_count'] == 1;
        });

        $response->assertViewHas('intakeStats', function ($stats) {
            // Theo seeder, có 6 phiếu tiếp nhận và 4 xe khác nhau
            return $stats['orders_count'] == 6 && $stats['vehicles_count'] == 4;
        });

        $response->assertViewHas('statusBreakdown', function ($breakdown) {
            // Seeder tạo đủ 6 trạng thái, mỗi trạng thái có đúng 1 phiếu
            $statuses = ['received', 'in_progress', 'waiting_parts', 'completed', 'delivered', 'cancelled'];
            foreach ($statuses as $st) {
                if (($breakdown['by_status'][$st]['count'] ?? 0) !== 1) {
                    return false;
                }
            }

            return $breakdown['total'] === 6;
        });

        $response->assertViewHas('revenueStructure', function ($structure) {
            // Phiếu ro5 có serviceAc (800.000đ) và partCabinFilter (280.000đ)
            return $structure['services_revenue'] == 800000
                && $structure['parts_revenue'] == 280000
                && $structure['subtotal'] == 1080000
                && $structure['services_percentage'] == 74.1
                && $structure['parts_percentage'] == 25.9;
        });

        // 2. Kiểm tra màn hình Báo cáo chuyên sâu
        $reportResponse = $this->actingAs($admin)->get(route('admin.reports.index'));
        $reportResponse->assertStatus(200);
        $reportResponse->assertViewHas('revenueSummary');
        $reportResponse->assertViewHas('revenueTimeline');
        $reportResponse->assertViewHas('revenueStructure');
    }

    /**
     * Kiểm tra lọc theo khoảng thời gian (from_date và to_date).
     */
    public function test_revenue_and_order_filters_by_date_range(): void
    {
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create(['customer_id' => $customer->id]);

        // Tạo 1 phiếu và hóa đơn đã trả tiền 10 ngày trước
        $orderOld = RepairOrder::factory()->create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'status' => 'delivered',
            'received_at' => Carbon::now()->subDays(10),
        ]);

        $invoiceOld = Invoice::create([
            'repair_order_id' => $orderOld->id,
            'invoice_number' => 'INV-OLD-001',
            'subtotal' => 500000,
            'discount' => 0,
            'tax_rate' => 0,
            'tax' => 0,
            'total' => 500000,
            'status' => 'paid',
            'issued_at' => Carbon::now()->subDays(10),
        ]);

        Payment::create([
            'invoice_id' => $invoiceOld->id,
            'amount' => 500000,
            'payment_method' => 'cash',
            'received_by' => $this->staff->id,
            'paid_at' => Carbon::now()->subDays(10),
            'status' => 'success',
        ]);

        // Tạo 1 phiếu và hóa đơn đã trả tiền hôm nay
        $orderToday = RepairOrder::factory()->create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'status' => 'delivered',
            'received_at' => Carbon::today(),
        ]);

        $invoiceToday = Invoice::create([
            'repair_order_id' => $orderToday->id,
            'invoice_number' => 'INV-NEW-002',
            'subtotal' => 700000,
            'discount' => 0,
            'tax_rate' => 0,
            'tax' => 0,
            'total' => 700000,
            'status' => 'paid',
            'issued_at' => Carbon::today(),
        ]);

        Payment::create([
            'invoice_id' => $invoiceToday->id,
            'amount' => 700000,
            'payment_method' => 'bank_transfer',
            'received_by' => $this->staff->id,
            'paid_at' => Carbon::today(),
            'status' => 'success',
        ]);

        // 1. Lọc chỉ lấy hôm nay -> Chỉ có 700.000đ
        $todayStr = Carbon::today()->toDateString();
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard', [
            'from_date' => $todayStr,
            'to_date' => $todayStr,
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('revenueSummary', fn ($s) => $s['period'] == 700000 && $s['payments_count'] == 1);
        $response->assertViewHas('intakeStats', fn ($s) => $s['orders_count'] == 1);

        // 2. Lọc khoảng ngày trong quá khứ chỉ chứa ngày cũ -> Chỉ có 500.000đ
        $oldDateStr = Carbon::now()->subDays(10)->toDateString();
        $oldEndStr = Carbon::now()->subDays(5)->toDateString();
        $responseOld = $this->actingAs($this->admin)->get(route('admin.dashboard', [
            'from_date' => $oldDateStr,
            'to_date' => $oldEndStr,
        ]));

        $responseOld->assertStatus(200);
        $responseOld->assertViewHas('revenueSummary', fn ($s) => $s['period'] == 500000 && $s['payments_count'] == 1);
        $responseOld->assertViewHas('intakeStats', fn ($s) => $s['orders_count'] == 1);
    }

    /**
     * Kiểm tra phát hiện phụ tùng tồn kho thấp (stock_quantity <= minimum_stock).
     */
    public function test_low_stock_parts_detection(): void
    {
        // Tạo phụ tùng tồn bình thường (20 > 5)
        Part::factory()->create([
            'name' => 'Lốp xe Goodyear',
            'stock_quantity' => 20,
            'minimum_stock' => 5,
            'status' => 'active',
        ]);

        // Tạo phụ tùng tồn bằng ngưỡng tối thiểu (5 <= 5) -> Phải cảnh báo
        $lowPart1 = Part::factory()->create([
            'name' => 'Bugi Denso Iridium',
            'stock_quantity' => 5,
            'minimum_stock' => 5,
            'status' => 'active',
        ]);

        // Tạo phụ tùng tồn dưới ngưỡng tối thiểu (1 < 10) -> Phải cảnh báo
        $lowPart2 = Part::factory()->create([
            'name' => 'Curoa tổng Gates',
            'stock_quantity' => 1,
            'minimum_stock' => 10,
            'status' => 'active',
        ]);

        // Tạo phụ tùng đã inactive (dù tồn 0 vẫn không cảnh báo vì ngừng kinh doanh)
        Part::factory()->create([
            'name' => 'Phụ tùng cũ ngừng bán',
            'stock_quantity' => 0,
            'minimum_stock' => 5,
            'status' => 'inactive',
        ]);

        $lowStockCount = $this->reportService->getLowStockCount();
        $this->assertEquals(2, $lowStockCount);

        $lowStockList = $this->reportService->getLowStockParts(10);
        $this->assertEquals(2, $lowStockList->total());
        $this->assertTrue($lowStockList->contains($lowPart1));
        $this->assertTrue($lowStockList->contains($lowPart2));
    }

    /**
     * Kiểm tra các chu kỳ thống kê: theo ngày, theo tuần, theo tháng không bị lỗi cú pháp SQL.
     */
    public function test_revenue_timeline_grouped_by_day_week_month(): void
    {
        $timelineDay = $this->reportService->getRevenueTimeline('day');
        $this->assertNotNull($timelineDay);

        $timelineWeek = $this->reportService->getRevenueTimeline('week');
        $this->assertNotNull($timelineWeek);

        $timelineMonth = $this->reportService->getRevenueTimeline('month');
        $this->assertNotNull($timelineMonth);

        // Thử truy cập qua controller với các query period_type
        $this->actingAs($this->admin)->get(route('admin.dashboard', ['period_type' => 'week']))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.dashboard', ['period_type' => 'month']))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.reports.index', ['period_type' => 'week']))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.reports.index', ['period_type' => 'month']))->assertStatus(200);
    }
}
