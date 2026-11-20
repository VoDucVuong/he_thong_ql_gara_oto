<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\RepairOrderService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepairOrderTest extends TestCase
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
    protected RepairOrderService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(RepairOrderService::class);

        $this->admin = User::factory()->create([
            'role'   => 'admin',
            'status' => 'active',
        ]);

        $this->staff1 = User::factory()->create([
            'name'   => 'Kỹ Thuật Viên 1',
            'role'   => 'staff',
            'status' => 'active',
        ]);

        $this->staff2 = User::factory()->create([
            'name'   => 'Kỹ Thuật Viên 2',
            'role'   => 'staff',
            'status' => 'active',
        ]);

        $this->customerUser1 = User::factory()->create([
            'role'   => 'customer',
            'status' => 'active',
        ]);

        $this->customer1 = Customer::factory()->create([
            'user_id' => $this->customerUser1->id,
            'name'    => 'Khách Hàng Một',
            'phone'   => '0911222333',
        ]);

        $this->vehicle1 = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '30F-111.11',
            'mileage'       => 20000,
        ]);

        $this->customerUser2 = User::factory()->create([
            'role'   => 'customer',
            'status' => 'active',
        ]);

        $this->customer2 = Customer::factory()->create([
            'user_id' => $this->customerUser2->id,
            'name'    => 'Khách Hàng Hai',
            'phone'   => '0988777666',
        ]);

        $this->vehicle2 = Vehicle::factory()->create([
            'customer_id'   => $this->customer2->id,
            'license_plate' => '51K-222.22',
            'mileage'       => 35000,
        ]);
    }

    /**
     * Staff tiếp nhận xe với đầy đủ 3 trường bắt buộc: odometer_in, fuel_level, condition_notes
     */
    public function test_staff_can_create_intake_with_required_fields(): void
    {
        $response = $this->actingAs($this->staff1)->post(route('staff.intake.store'), [
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 21500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Xe trầy nhẹ cản sau bên lái, không có tư trang',
            'symptom_description'=> 'Bảo dưỡng 20.000km và thay dầu máy',
            'technician_id'       => $this->staff1->id,
            'delivered_by_name'   => 'Nguyễn Văn Giao Hộ',
            'delivered_by_phone'  => '0909999888',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('repair_orders', [
            'vehicle_id'        => $this->vehicle1->id,
            'customer_id'       => $this->customer1->id,
            'odometer_in'       => 21500,
            'fuel_level'        => '1/2',
            'delivered_by_name' => 'Nguyễn Văn Giao Hộ',
            'status'            => 'received',
            'technician_id'     => $this->staff1->id,
        ]);

        // Kiểm tra history đầu tiên được tạo
        $order = RepairOrder::where('vehicle_id', $this->vehicle1->id)->first();
        $this->assertCount(1, $order->statusHistories);
        $this->assertNull($order->statusHistories->first()->from_status);
        $this->assertEquals('received', $order->statusHistories->first()->to_status);
    }

    /**
     * Tiếp nhận thất bại nếu thiếu các trường bắt buộc
     */
    public function test_staff_create_intake_fails_if_missing_required_fields(): void
    {
        $response = $this->actingAs($this->staff1)->post(route('staff.intake.store'), [
            'vehicle_id'          => $this->vehicle1->id,
            // Thiếu odometer_in
            // Thiếu fuel_level
            // Thiếu condition_notes
            'symptom_description'=> 'Tiếng kêu lạ',
        ]);

        $response->assertSessionHasErrors(['odometer_in', 'fuel_level', 'condition_notes']);
    }

    /**
     * Customer gửi yêu cầu sửa chữa: tạo trực tiếp repair_orders với status received, 3 trường tiếp nhận trống, technician trống
     */
    public function test_customer_can_create_repair_request(): void
    {
        $response = $this->actingAs($this->customerUser1)->post(route('customer.repair-orders.store'), [
            'vehicle_id'          => $this->vehicle1->id,
            'symptom_description'=> 'Điều hòa không mát, có mùi ẩm mốc khi khởi động',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('repair_orders', [
            'vehicle_id'          => $this->vehicle1->id,
            'customer_id'         => $this->customer1->id,
            'technician_id'       => null,
            'odometer_in'         => null,
            'fuel_level'          => null,
            'condition_notes'     => null,
            'status'              => 'received',
            'symptom_description'=> 'Điều hòa không mát, có mùi ẩm mốc khi khởi động',
        ]);
    }

    /**
     * Customer không thể gửi yêu cầu cho xe của khách hàng khác
     */
    public function test_customer_cannot_request_for_other_persons_vehicle(): void
    {
        // Xe 2 thuộc về Customer 2
        $response = $this->actingAs($this->customerUser1)->post(route('customer.repair-orders.store'), [
            'vehicle_id'          => $this->vehicle2->id,
            'symptom_description'=> 'Xe kêu ở động cơ',
        ]);

        // Bị từ chối do không tìm thấy xe thuộc customer 1
        $this->assertDatabaseMissing('repair_orders', [
            'vehicle_id' => $this->vehicle2->id,
            'customer_id'=> $this->customer1->id,
        ]);
    }

    /**
     * Staff xem hàng chờ tiếp nhận và bổ sung 3 trường tiếp nhận + gán KTV
     */
    public function test_staff_can_view_queue_and_supplement_intake_fields(): void
    {
        // Tạo phiếu từ yêu cầu của khách (thiếu odo, fuel, condition)
        $order = $this->service->createCustomerRequest($this->customer1, [
            'vehicle_id'          => $this->vehicle1->id,
            'symptom_description'=> 'Kiểm tra thắng phanh',
        ]);

        $this->assertFalse($order->hasCompleteIntake());

        // Staff truy cập hàng chờ
        $queueRes = $this->actingAs($this->staff1)->get(route('staff.queue.index'));
        $queueRes->assertOk();
        $queueRes->assertSee($order->code);

        // Staff bổ sung thông tin
        $supplementRes = $this->actingAs($this->staff1)->put(route('staff.queue.intake.save', $order), [
            'odometer_in'     => 21000,
            'fuel_level'      => '3/4',
            'condition_notes' => 'Không trầy xước',
            'technician_id'   => $this->staff1->id,
        ]);

        $supplementRes->assertRedirect();
        $order->refresh();
        $this->assertTrue($order->hasCompleteIntake());
        $this->assertEquals($this->staff1->id, $order->technician_id);
    }

    /**
     * Chuyển received -> in_progress bị từ chối nếu thiếu 1 trong 3 trường tiếp nhận hoặc thiếu technician
     */
    public function test_transition_received_to_in_progress_fails_without_complete_intake_or_technician(): void
    {
        // Phiếu chưa có odometer_in, fuel_level, condition_notes, technician_id
        $order = $this->service->createCustomerRequest($this->customer1, [
            'vehicle_id'          => $this->vehicle1->id,
            'symptom_description'=> 'Rung lắc khi chạy nhanh',
        ]);

        // Thử chuyển in_progress trực tiếp bằng Service -> ném DomainException
        $this->expectException(DomainException::class);
        $this->service->changeStatus($order, 'in_progress', $this->staff1);
    }

    /**
     * Chuyển received -> in_progress thành công khi đầy đủ điều kiện
     */
    public function test_transition_received_to_in_progress_succeeds_when_conditions_met(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt định kỳ',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $this->actingAs($this->staff1)->post(route('staff.repair-orders.status', $order), [
            'status' => 'in_progress',
        ]);

        $order->refresh();
        $this->assertEquals('in_progress', $order->status);
        $this->assertNotNull($order->started_at);
        $this->assertCount(2, $order->statusHistories);
    }

    /**
     * Luồng chuyển trạng thái hợp lệ: in_progress -> waiting_parts -> in_progress -> completed -> delivered
     */
    public function test_valid_status_flow_and_timestamps(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        // 1. received -> in_progress
        $this->service->changeStatus($order, 'in_progress', $this->staff1);
        $this->assertEquals('in_progress', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->started_at);

        // 2. in_progress -> waiting_parts
        $this->service->changeStatus($order, 'waiting_parts', $this->staff1, 'Chờ lọc dầu chính hãng');
        $this->assertEquals('waiting_parts', $order->fresh()->status);

        // 3. waiting_parts -> in_progress
        $this->service->changeStatus($order, 'in_progress', $this->staff1, 'Phụ tùng đã về');
        $this->assertEquals('in_progress', $order->fresh()->status);

        // Thêm dịch vụ vào phiếu trước khi hoàn tất (Phase 7 rule)
        $serviceItem = \App\Models\Service::factory()->create(['price' => 200000]);
        $this->service->addService($order, $serviceItem->id, 1, 'Thay nhớt định kỳ', $this->staff1);

        // 4. in_progress -> completed
        $this->service->changeStatus($order, 'completed', $this->staff1);
        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->completed_at);

        // Thanh toán hóa đơn trước khi bàn giao xe (Phase 8 rule)
        $invoice = $order->fresh()->invoice;
        $this->assertNotNull($invoice);
        app(\App\Services\InvoiceService::class)->processPayment($invoice, ['payment_method' => 'cash'], $this->staff1);

        // 5. completed -> delivered
        $this->service->changeStatus($order, 'delivered', $this->staff1);
        $this->assertEquals('delivered', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->delivered_at);

        // Tổng cộng: 1 khởi tạo + 5 lần chuyển = 6 dòng history
        $this->assertCount(6, $order->fresh()->statusHistories);
    }

    /**
     * Nhảy sai bước (VD: received -> completed) bị từ chối
     */
    public function test_invalid_status_transition_is_rejected(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $this->expectException(DomainException::class);
        $this->service->changeStatus($order, 'completed', $this->staff1);
    }

    /**
     * Hủy không có lý do bị từ chối
     */
    public function test_cancel_without_reason_is_rejected(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $this->expectException(DomainException::class);
        $this->service->changeStatus($order, 'cancelled', $this->staff1, null, '');
    }

    /**
     * Hủy có lý do: cập nhật cancel_reason, cancelled_at và status cancelled
     */
    public function test_cancel_with_reason_succeeds(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $reason = 'Khách bận việc đột xuất xin hoãn sửa chữa';
        $this->service->changeStatus($order, 'cancelled', $this->staff1, null, $reason);

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals($reason, $order->cancel_reason);
        $this->assertNotNull($order->cancelled_at);
        $this->assertTrue($order->isTerminal());
    }

    /**
     * delivered và cancelled là trạng thái cuối: khóa phiếu hoàn toàn, không thể đổi trạng thái hay sửa
     */
    public function test_terminal_statuses_are_completely_locked(): void
    {
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $this->service->changeStatus($order, 'cancelled', $this->staff1, null, 'Hủy phiếu');

        // Cố đổi sang in_progress
        $this->expectException(DomainException::class);
        $this->service->changeStatus($order, 'in_progress', $this->admin);
    }

    /**
     * Staff không sửa hoặc đổi trạng thái phiếu của người khác
     */
    public function test_staff_cannot_change_status_or_edit_another_staff_order(): void
    {
        // Gán cho staff 1
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        // Staff 2 cố chuyển trạng thái -> bị từ chối
        $this->expectException(DomainException::class);
        $this->service->changeStatus($order, 'in_progress', $this->staff2);
    }

    /**
     * Admin có quyền can thiệp vào mọi phiếu
     */
    public function test_admin_can_manage_any_order(): void
    {
        // Gán cho staff 1
        $order = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle1->id,
            'odometer_in'         => 20500,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Thay nhớt',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        // Admin chuyển trạng thái -> thành công
        $this->service->changeStatus($order, 'in_progress', $this->admin);
        $this->assertEquals('in_progress', $order->fresh()->status);
    }

    /**
     * Customer không xem được phiếu của khách hàng khác
     */
    public function test_customer_cannot_view_another_customer_order(): void
    {
        $orderCustomer2 = $this->service->createIntake([
            'vehicle_id'          => $this->vehicle2->id,
            'odometer_in'         => 35000,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Tốt',
            'symptom_description'=> 'Kiểm tra máy',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        // Customer 1 truy cập xem phiếu của Customer 2 -> 403 Forbidden
        $response = $this->actingAs($this->customerUser1)->get(route('customer.repair-orders.show', $orderCustomer2));
        $response->assertForbidden();
    }
}
