<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Part;
use App\Models\Payment;
use App\Models\RepairOrder;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\InvoiceService;
use App\Services\RepairOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff1;

    protected User $staff2;

    protected User $customerUser1;

    protected User $customerUser2;

    protected Customer $customer1;

    protected Customer $customer2;

    protected Vehicle $vehicle1;

    protected Vehicle $vehicle2;

    protected RepairOrderService $orderService;

    protected InvoiceService $invoiceService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orderService = app(RepairOrderService::class);
        $this->invoiceService = app(InvoiceService::class);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->staff1 = User::factory()->create([
            'name' => 'KTV Nguyễn Văn A',
            'role' => 'staff',
            'status' => 'active',
        ]);

        $this->staff2 = User::factory()->create([
            'name' => 'KTV Trần Văn B',
            'role' => 'staff',
            'status' => 'active',
        ]);

        $this->customerUser1 = User::factory()->create(['role' => 'customer']);
        $this->customer1 = Customer::factory()->create(['user_id' => $this->customerUser1->id]);
        $this->vehicle1 = Vehicle::factory()->create(['customer_id' => $this->customer1->id]);

        $this->customerUser2 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = Customer::factory()->create(['user_id' => $this->customerUser2->id]);
        $this->vehicle2 = Vehicle::factory()->create(['customer_id' => $this->customer2->id]);
    }

    /**
     * Helper tạo phiếu ở trạng thái in_progress có 1 dịch vụ (200k) và 1 phụ tùng (300k x 2 = 600k)
     * Tổng subtotal = 800.000 đ
     */
    protected function createReadyToCompleteOrder(): RepairOrder
    {
        $order = $this->orderService->createIntake([
            'vehicle_id' => $this->vehicle1->id,
            'odometer_in' => 18000,
            'fuel_level' => '1/2',
            'condition_notes' => 'Xe nguyên vẹn',
            'symptom_description' => 'Bảo dưỡng định kỳ',
            'technician_id' => $this->staff1->id,
        ], $this->staff1);

        $this->orderService->changeStatus($order, 'in_progress', $this->staff1);

        $service = Service::factory()->create(['price' => 200000]);
        $this->orderService->addService($order, $service->id, 1, 'Công bảo dưỡng', $this->staff1);

        $part = Part::factory()->create(['stock_quantity' => 10, 'price' => 300000]);
        $this->orderService->addPart($order, $part->id, 2, $this->staff1);

        return $order->fresh();
    }

    // =========================================================================
    // 1. TỰ ĐỘNG TẠO INVOICE KHI PHIẾU CHUYỂN COMPLETED
    // =========================================================================

    public function test_invoice_is_automatically_created_when_order_is_completed(): void
    {
        $order = $this->createReadyToCompleteOrder();

        // Ban đầu chưa có invoice
        $this->assertNull($order->invoice);

        // Chuyển sang completed
        $this->orderService->changeStatus($order, 'completed', $this->staff1);

        $order->refresh();
        $this->assertEquals('completed', $order->status);
        $this->assertNotNull($order->invoice);

        $invoice = $order->invoice;
        $this->assertEquals('unpaid', $invoice->status);
        $this->assertStringStartsWith('INV-', $invoice->invoice_number);

        // Dịch vụ 200k + phụ tùng 600k = 800k
        $this->assertEquals(800000, (int) $invoice->subtotal);
        $this->assertEquals(0, (int) $invoice->discount);
        $this->assertEquals(10, (int) $invoice->tax_rate);

        // Thuế VAT 10% = 80.000 đ
        $this->assertEquals(80000, (int) $invoice->tax);

        // Tổng cộng = 880.000 đ
        $this->assertEquals(880000, (int) $invoice->total);
        $this->assertNotNull($invoice->issued_at);
    }

    // =========================================================================
    // 2. CHỈ ADMIN CHỈNH DISCOUNT VÀ TAX_RATE KHI INVOICE CÒN UNPAID
    // =========================================================================

    public function test_admin_can_update_discount_and_tax_rate_when_unpaid(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Admin giảm giá 100.000 đ và đổi thuế VAT thành 8%
        // Subtotal = 800.000 đ
        // Tiền chịu thuế = 800.000 - 100.000 = 700.000 đ
        // Thuế = 700.000 * 8% = 56.000 đ
        // Total = 700.000 + 56.000 = 756.000 đ
        $response = $this->actingAs($this->admin)->put(route('admin.invoices.update', $invoice), [
            'discount' => 100000,
            'tax_rate' => 8.0,
        ]);

        $response->assertRedirect();
        $invoice->refresh();

        $this->assertEquals(100000, (int) $invoice->discount);
        $this->assertEquals(8.0, (float) $invoice->tax_rate);
        $this->assertEquals(56000, (int) $invoice->tax);
        $this->assertEquals(756000, (int) $invoice->total);
    }

    public function test_admin_can_apply_100_percent_discount(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Giảm giá 100% (discount = subtotal = 800.000 đ)
        $response = $this->actingAs($this->admin)->put(route('admin.invoices.update', $invoice), [
            'discount' => 800000,
            'tax_rate' => 10.0,
        ]);

        $response->assertRedirect();
        $invoice->refresh();

        $this->assertEquals(800000, (int) $invoice->discount);
        $this->assertEquals(0, (int) $invoice->tax);
        $this->assertEquals(0, (int) $invoice->total);
    }

    public function test_staff_and_customer_cannot_update_invoice_discount_or_tax(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Staff không có quyền
        $staffRes = $this->actingAs($this->staff1)->put(route('admin.invoices.update', $invoice), [
            'discount' => 50000,
            'tax_rate' => 10,
        ]);
        $staffRes->assertForbidden();

        // Customer không có quyền
        $custRes = $this->actingAs($this->customerUser1)->put(route('admin.invoices.update', $invoice), [
            'discount' => 50000,
            'tax_rate' => 10,
        ]);
        $custRes->assertForbidden();
    }

    public function test_cannot_update_discount_or_tax_when_invoice_already_paid(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Thanh toán hóa đơn
        $this->invoiceService->processPayment($invoice, ['payment_method' => 'cash'], $this->staff1);
        $invoice->refresh();
        $this->assertTrue($invoice->isPaid());

        // Admin cố tình sửa khi đã paid
        $res = $this->actingAs($this->admin)->put(route('admin.invoices.update', $invoice), [
            'discount' => 50000,
            'tax_rate' => 5,
        ]);
        $res->assertSessionHas('error');
    }

    public function test_discount_cannot_exceed_subtotal(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Subtotal là 800.000 đ, thử discount 900.000 đ
        $res = $this->actingAs($this->admin)->put(route('admin.invoices.update', $invoice), [
            'discount' => 900000,
            'tax_rate' => 10,
        ]);
        $res->assertSessionHas('error');
    }

    // =========================================================================
    // 3. THANH TOÁN MỘT LẦN ĐỦ TIỀN (STAFF & ADMIN)
    // =========================================================================

    public function test_staff_and_admin_can_process_payment_with_server_enforced_total(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Staff thực hiện thu tiền mặt
        // Giả sử client cố tình gửi amount = 1000 (gian lận giá tiền từ trình duyệt)
        $res = $this->actingAs($this->staff1)->post(route('staff.invoices.pay', $invoice), [
            'amount' => 1000,
            'payment_method' => 'cash',
            'transaction_code' => null,
            'payer_name' => 'Anh Tuấn (bạn chủ xe)',
        ]);

        $res->assertRedirect();
        $res->assertSessionHas('success');

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);
        $this->assertCount(1, $invoice->payments);

        $payment = $invoice->payments->first();
        // Server bắt buộc lấy đúng total (880.000 đ), không dùng số 1.000 đ từ client
        $this->assertEquals(880000, (int) $payment->amount);
        $this->assertEquals('cash', $payment->payment_method);
        $this->assertEquals('Anh Tuấn (bạn chủ xe)', $payment->payer_name);
        $this->assertEquals($this->staff1->id, $payment->received_by);
        $this->assertEquals('success', $payment->status);
    }

    public function test_payment_for_100_percent_discount_succeeds_with_zero_amount(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Giảm giá 100%
        $this->invoiceService->updateDiscountAndTax($invoice, 800000, 10, $this->admin);
        $invoice->refresh();
        $this->assertEquals(0, (int) $invoice->total);

        // Thu tiền (0 đ)
        $res = $this->actingAs($this->admin)->post(route('admin.invoices.pay', $invoice), [
            'payment_method' => 'cash',
        ]);
        $res->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);
        $this->assertEquals(0, (int) $invoice->payments->first()->amount);
    }

    public function test_paying_twice_is_rejected_and_records_only_one_payment(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Lần 1: Thành công
        $res1 = $this->actingAs($this->staff1)->post(route('staff.invoices.pay', $invoice), [
            'payment_method' => 'bank_transfer',
            'transaction_code' => 'VCB12345678',
        ]);
        $res1->assertRedirect();
        $invoice->refresh();
        $this->assertTrue($invoice->isPaid());
        $this->assertCount(1, $invoice->payments);

        // Lần 2 (click đúp hoặc gửi lại request): Bị từ chối
        $res2 = $this->actingAs($this->staff1)->post(route('staff.invoices.pay', $invoice), [
            'payment_method' => 'bank_transfer',
            'transaction_code' => 'VCB12345678',
        ]);
        $res2->assertSessionHas('error');

        // Vẫn chỉ có 1 bản ghi payment
        $this->assertCount(1, $invoice->fresh()->payments);
    }

    // =========================================================================
    // 4. BÀN GIAO XE (DELIVERED) CHỈ KHI INVOICE = PAID
    // =========================================================================

    public function test_cannot_deliver_vehicle_if_invoice_is_unpaid(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $order->refresh();

        // Hóa đơn đang unpaid
        $this->assertTrue($order->invoice->isUnpaid());

        // Thử bàn giao xe -> Bị chặn
        $res = $this->actingAs($this->staff1)->post(route('staff.repair-orders.status', $order), [
            'status' => 'delivered',
        ]);
        $res->assertSessionHas('error');
        $this->assertStringContainsString('Hóa đơn chưa được thanh toán đủ. Không thể bàn giao xe', session('error'));

        $order->refresh();
        $this->assertEquals('completed', $order->status);
        $this->assertNull($order->delivered_at);
    }

    public function test_can_deliver_vehicle_after_invoice_is_paid(): void
    {
        $order = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Thanh toán đủ
        $this->invoiceService->processPayment($invoice, ['payment_method' => 'cash'], $this->staff1);
        $this->assertTrue($invoice->fresh()->isPaid());

        // Bàn giao xe
        $res = $this->actingAs($this->staff1)->post(route('staff.repair-orders.status', $order), [
            'status' => 'delivered',
        ]);
        $res->assertRedirect();

        $order->refresh();
        $this->assertEquals('delivered', $order->status);
        $this->assertNotNull($order->delivered_at);
        $this->assertTrue($order->isTerminal());
    }

    // =========================================================================
    // 5. KHÁCH HÀNG XEM VÀ IN HÓA ĐƠN
    // =========================================================================

    public function test_customer_can_view_and_print_their_own_invoice(): void
    {
        $order = $this->createReadyToCompleteOrder(); // Xe của customer 1
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Customer 1 xem chi tiết hóa đơn
        $viewRes = $this->actingAs($this->customerUser1)->get(route('customer.invoices.show', $invoice));
        $viewRes->assertOk();
        $viewRes->assertSee($invoice->invoice_number);

        // Customer 1 in hóa đơn
        $printRes = $this->actingAs($this->customerUser1)->get(route('customer.invoices.print', $invoice));
        $printRes->assertOk();
        $printRes->assertSee('HÓA ĐƠN DỊCH VỤ');
        $printRes->assertSee($invoice->invoice_number);
    }

    public function test_customer_cannot_view_or_print_other_customers_invoice(): void
    {
        $order = $this->createReadyToCompleteOrder(); // Xe của customer 1
        $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $invoice = $order->fresh()->invoice;

        // Customer 2 cố tình xem hóa đơn của customer 1
        $viewRes = $this->actingAs($this->customerUser2)->get(route('customer.invoices.show', $invoice));
        $viewRes->assertForbidden();

        // Customer 2 cố tình in hóa đơn của customer 1
        $printRes = $this->actingAs($this->customerUser2)->get(route('customer.invoices.print', $invoice));
        $printRes->assertForbidden();
    }

    public function test_customer_can_view_invoice_list_and_sees_only_own_invoices(): void
    {
        // Tạo hóa đơn cho customer 1
        $order1 = $this->createReadyToCompleteOrder();
        $this->orderService->changeStatus($order1, 'completed', $this->staff1);
        $invoice1 = $order1->fresh()->invoice;

        // Tạo hóa đơn cho customer 2
        $order2 = RepairOrder::factory()->create([
            'customer_id' => $this->customer2->id,
            'vehicle_id' => $this->vehicle2->id,
            'technician_id' => $this->staff1->id,
            'status' => 'in_progress',
        ]);
        $part = Part::factory()->create(['stock_quantity' => 10, 'price' => 200000]);
        $this->orderService->addPart($order2, $part->id, 1, $this->staff1);
        $this->orderService->changeStatus($order2, 'completed', $this->staff1);
        $invoice2 = $order2->fresh()->invoice;

        // Customer 1 truy cập danh sách hóa đơn
        $res = $this->actingAs($this->customerUser1)->get(route('customer.invoices.index'));
        $res->assertOk();
        $res->assertSee($invoice1->invoice_number);
        $res->assertDontSee($invoice2->invoice_number);

        // Lọc theo status unpaid
        $resFilter = $this->actingAs($this->customerUser1)->get(route('customer.invoices.index', ['status' => 'unpaid']));
        $resFilter->assertOk();
        $resFilter->assertSee($invoice1->invoice_number);

        // Lọc theo status paid
        $resPaid = $this->actingAs($this->customerUser1)->get(route('customer.invoices.index', ['status' => 'paid']));
        $resPaid->assertOk();
        $resPaid->assertDontSee($invoice1->invoice_number);

        // Khách hàng chưa có hồ sơ liên kết
        $unlinkedCustomerUser = User::factory()->create(['role' => 'customer']);
        $resUnlinked = $this->actingAs($unlinkedCustomerUser)->get(route('customer.invoices.index'));
        $resUnlinked->assertOk();
        $resUnlinked->assertSee('Chưa có hóa đơn nào');

        // Staff hoặc Admin truy cập route customer.invoices.index bị 403
        $this->actingAs($this->staff1)->get(route('customer.invoices.index'))->assertForbidden();
    }
}
