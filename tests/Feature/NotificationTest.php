<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Notification;
use App\Models\RepairOrder;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\NotificationService;
use App\Services\RepairOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;

    protected User $customerUser1;

    protected User $customerUser2;

    protected Customer $customerWithAccount;

    protected Customer $customerWithoutAccount;

    protected Vehicle $vehicle1;

    protected Vehicle $vehicleNoAccount;

    protected Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create(['role' => 'staff', 'status' => 'active']);
        $this->customerUser1 = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $this->customerUser2 = User::factory()->create(['role' => 'customer', 'status' => 'active']);

        $this->customerWithAccount = Customer::factory()->create([
            'user_id' => $this->customerUser1->id,
        ]);
        $this->vehicle1 = Vehicle::factory()->create([
            'customer_id' => $this->customerWithAccount->id,
            'license_plate' => '59A-111.22',
        ]);

        $this->customerWithoutAccount = Customer::factory()->create([
            'user_id' => null,
        ]);
        $this->vehicleNoAccount = Vehicle::factory()->create([
            'customer_id' => $this->customerWithoutAccount->id,
            'license_plate' => '59A-333.44',
        ]);

        $this->service = Service::factory()->create(['status' => 'active', 'price' => 300000]);
    }

    public function test_notifications_are_created_when_repair_order_status_changes(): void
    {
        $repairOrderService = app(RepairOrderService::class);

        $order = RepairOrder::create([
            'code' => 'RO-202611-000001',
            'vehicle_id' => $this->vehicle1->id,
            'customer_id' => $this->customerWithAccount->id,
            'technician_id' => $this->staff->id,
            'odometer_in' => 30000,
            'fuel_level' => '1/2',
            'condition_notes' => 'Bình thường',
            'symptom_description' => 'Kiểm tra định kỳ',
            'status' => 'received',
            'received_at' => now(),
        ]);

        $order = $repairOrderService->changeStatus($order, 'in_progress', $this->staff);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customerUser1->id,
            'type' => 'repair_order_in_progress',
            'title' => 'Xe đang được sửa chữa',
        ]);

        $repairOrderService->addService($order, $this->service->id, 1, null, $this->staff);
        $order = $repairOrderService->changeStatus($order, 'completed', $this->staff);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customerUser1->id,
            'type' => 'repair_order_completed',
            'title' => 'Xe sẵn sàng bàn giao',
        ]);

        // Tạo thêm phiếu khác để test nhánh hủy phiếu
        $orderCancel = RepairOrder::create([
            'code' => 'RO-202611-000002',
            'vehicle_id' => $this->vehicle1->id,
            'customer_id' => $this->customerWithAccount->id,
            'technician_id' => $this->staff->id,
            'odometer_in' => 30100,
            'fuel_level' => '1/2',
            'condition_notes' => 'Bình thường',
            'symptom_description' => 'Sơn cản',
            'status' => 'received',
            'received_at' => now(),
        ]);

        $repairOrderService->changeStatus($orderCancel, 'cancelled', $this->staff, null, 'Khách đổi ý');
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customerUser1->id,
            'type' => 'repair_order_cancelled',
            'title' => 'Phiếu sửa chữa đã hủy',
        ]);
    }

    public function test_no_notification_created_for_customer_without_user_account(): void
    {
        $repairOrderService = app(RepairOrderService::class);

        $order = RepairOrder::create([
            'code' => 'RO-202611-000003',
            'vehicle_id' => $this->vehicleNoAccount->id,
            'customer_id' => $this->customerWithoutAccount->id,
            'technician_id' => $this->staff->id,
            'odometer_in' => 25000,
            'fuel_level' => '3/4',
            'condition_notes' => 'Tốt',
            'symptom_description' => 'Thay nhớt',
            'status' => 'received',
            'received_at' => now(),
        ]);

        $repairOrderService->changeStatus($order, 'in_progress', $this->staff);

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_repair_order_status_still_succeeds_when_notification_fails(): void
    {
        Log::spy();

        $failingNotificationService = new class extends NotificationService
        {
            protected function createNotification(int $userId, string $title, string $message, string $type): Notification
            {
                throw new RuntimeException('Simulated notification failure');
            }
        };

        $this->app->instance(NotificationService::class, $failingNotificationService);
        $repairOrderService = app(RepairOrderService::class);

        $order = RepairOrder::create([
            'code' => 'RO-202611-000004',
            'vehicle_id' => $this->vehicle1->id,
            'customer_id' => $this->customerWithAccount->id,
            'technician_id' => $this->staff->id,
            'odometer_in' => 40000,
            'fuel_level' => 'F',
            'condition_notes' => 'Bình thường',
            'symptom_description' => 'Kiểm tra phanh',
            'status' => 'received',
            'received_at' => now(),
        ]);

        $updated = $repairOrderService->changeStatus($order, 'in_progress', $this->staff);

        $this->assertSame('in_progress', $updated->status);
        $this->assertDatabaseHas('repair_orders', [
            'id' => $order->id,
            'status' => 'in_progress',
        ]);
        $this->assertDatabaseHas('repair_order_status_histories', [
            'repair_order_id' => $order->id,
            'to_status' => 'in_progress',
        ]);
        $this->assertDatabaseCount('notifications', 0);

        Log::shouldHaveReceived('error')->once();
    }

    public function test_customer_can_view_and_mark_notifications_read_and_cannot_access_others(): void
    {
        $n1 = Notification::create([
            'user_id' => $this->customerUser1->id,
            'title' => 'Thông báo 1',
            'message' => 'Nội dung 1',
            'type' => 'repair_order_in_progress',
            'created_at' => now(),
        ]);
        $n2 = Notification::create([
            'user_id' => $this->customerUser1->id,
            'title' => 'Thông báo 2',
            'message' => 'Nội dung 2',
            'type' => 'repair_order_completed',
            'created_at' => now(),
        ]);
        $otherNotif = Notification::create([
            'user_id' => $this->customerUser2->id,
            'title' => 'Thông báo của người khác',
            'message' => 'Không được xem',
            'type' => 'repair_order_completed',
            'created_at' => now(),
        ]);

        $this->actingAs($this->customerUser1)
            ->get(route('customer.notifications.index'))
            ->assertOk()
            ->assertSee('Thông báo 1')
            ->assertSee('Thông báo 2')
            ->assertDontSee('Thông báo của người khác');

        // Không thể đánh dấu đã đọc thông báo của người khác
        $this->actingAs($this->customerUser1)
            ->post(route('customer.notifications.read', $otherNotif))
            ->assertStatus(403);

        // Đánh dấu 1 thông báo đã đọc
        $this->actingAs($this->customerUser1)
            ->post(route('customer.notifications.read', $n1))
            ->assertRedirect();

        $this->assertNotNull($n1->fresh()->read_at);
        $this->assertNull($n2->fresh()->read_at);

        // Đánh dấu tất cả đã đọc
        $this->actingAs($this->customerUser1)
            ->post(route('customer.notifications.read-all'))
            ->assertRedirect();

        $this->assertNotNull($n2->fresh()->read_at);
    }
}
