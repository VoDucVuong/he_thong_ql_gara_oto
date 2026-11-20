<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\InventoryTransaction;
use App\Models\Part;
use App\Models\RepairOrder;
use App\Models\RepairOrderPart;
use App\Models\RepairOrderService as OrderServiceModel;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\InventoryService;
use App\Services\RepairOrderService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicePartInventoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff1;
    protected User $staff2;
    protected Customer $customer;
    protected Vehicle $vehicle;
    protected RepairOrderService $orderService;
    protected InventoryService $inventoryService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orderService = app(RepairOrderService::class);
        $this->inventoryService = app(InventoryService::class);

        $this->admin = User::factory()->create([
            'role'   => 'admin',
            'status' => 'active',
        ]);

        $this->staff1 = User::factory()->create([
            'name'   => 'KTV Nguyễn Văn A',
            'role'   => 'staff',
            'status' => 'active',
        ]);

        $this->staff2 = User::factory()->create([
            'name'   => 'KTV Trần Văn B',
            'role'   => 'staff',
            'status' => 'active',
        ]);

        $customerUser = User::factory()->create(['role' => 'customer']);
        $this->customer = Customer::factory()->create(['user_id' => $customerUser->id]);
        $this->vehicle = Vehicle::factory()->create(['customer_id' => $this->customer->id]);
    }

    /**
     * Helper tạo phiếu ở trạng thái in_progress với KTV staff1
     */
    protected function createInProgressOrder(): RepairOrder
    {
        $order = $this->orderService->createIntake([
            'vehicle_id'          => $this->vehicle->id,
            'odometer_in'         => 15000,
            'fuel_level'          => '1/2',
            'condition_notes'     => 'Xe nguyên vẹn, không trầy xước',
            'symptom_description'=> 'Bảo dưỡng định kỳ 15.000km',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        return $this->orderService->changeStatus($order, 'in_progress', $this->staff1);
    }

    // =========================================================================
    // 1. ADMIN CRUD DỊCH VỤ (SERVICES)
    // =========================================================================

    public function test_admin_can_crud_and_restore_services(): void
    {
        // 1. Index
        $res = $this->actingAs($this->admin)->get(route('admin.services.index'));
        $res->assertOk();

        // 2. Create / Store
        $storeRes = $this->actingAs($this->admin)->post(route('admin.services.store'), [
            'name'              => 'Cân chỉnh thước lái 3D',
            'description'       => 'Căn chỉnh độ chụm và góc đặt bánh xe',
            'price'             => 350000,
            'estimated_minutes' => 45,
            'status'            => 'active',
        ]);
        $storeRes->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', [
            'name'  => 'Cân chỉnh thước lái 3D',
            'price' => 350000,
        ]);

        $service = Service::where('name', 'Cân chỉnh thước lái 3D')->first();

        // 3. Edit / Update
        $updateRes = $this->actingAs($this->admin)->put(route('admin.services.update', $service), [
            'name'              => 'Cân chỉnh thước lái 3D Hunter',
            'description'       => 'Cập nhật thiết bị mới',
            'price'             => 400000,
            'estimated_minutes' => 50,
            'status'            => 'active',
        ]);
        $updateRes->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', [
            'id'    => $service->id,
            'name'  => 'Cân chỉnh thước lái 3D Hunter',
            'price' => 400000,
        ]);

        // 4. Soft Delete
        $deleteRes = $this->actingAs($this->admin)->delete(route('admin.services.destroy', $service));
        $deleteRes->assertRedirect(route('admin.services.index'));
        $this->assertSoftDeleted('services', ['id' => $service->id]);

        // 5. Restore
        $restoreRes = $this->actingAs($this->admin)->post(route('admin.services.restore', $service->id));
        $restoreRes->assertRedirect();
        $this->assertNotSoftDeleted('services', ['id' => $service->id]);
    }

    public function test_staff_cannot_manage_services(): void
    {
        $res = $this->actingAs($this->staff1)->get(route('admin.services.index'));
        $res->assertForbidden();

        $postRes = $this->actingAs($this->staff1)->post(route('admin.services.store'), [
            'name'   => 'Dịch vụ trái phép',
            'price'  => 100000,
            'status' => 'active',
        ]);
        $postRes->assertForbidden();
    }

    // =========================================================================
    // 2. ADMIN CRUD PHỤ TÙNG (PARTS)
    // =========================================================================

    public function test_admin_can_crud_and_restore_parts(): void
    {
        // 1. Index
        $res = $this->actingAs($this->admin)->get(route('admin.parts.index'));
        $res->assertOk();

        // 2. Store kèm tồn kho ban đầu (initial_stock)
        $storeRes = $this->actingAs($this->admin)->post(route('admin.parts.store'), [
            'code'          => 'OIL-5W30-SYN',
            'name'          => 'Nhớt tổng hợp toàn phần 5W-30',
            'category'      => 'Dầu nhớt',
            'supplier'      => 'Castrol Việt Nam',
            'price'         => 280000,
            'minimum_stock' => 5,
            'unit'          => 'Chai 1L',
            'status'        => 'active',
            'initial_stock' => 20,
        ]);
        $storeRes->assertRedirect(route('admin.parts.index'));

        $part = Part::where('code', 'OIL-5W30-SYN')->first();
        $this->assertNotNull($part);
        $this->assertEquals(20, $part->stock_quantity);

        // Kiểm tra bút toán nhập ban đầu
        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $part->id,
            'type'     => 'import',
            'quantity' => 20,
        ]);

        // 3. Update
        $updateRes = $this->actingAs($this->admin)->put(route('admin.parts.update', $part), [
            'code'          => 'OIL-5W30-SYN',
            'name'          => 'Nhớt tổng hợp Castrol Edge 5W-30',
            'category'      => 'Dầu nhớt cao cấp',
            'supplier'      => 'Castrol Việt Nam',
            'price'         => 310000,
            'minimum_stock' => 8,
            'unit'          => 'Chai 1L',
            'status'        => 'active',
        ]);
        $updateRes->assertRedirect(route('admin.parts.index'));
        $part->refresh();
        $this->assertEquals(310000, (int)$part->price);
        $this->assertEquals(8, $part->minimum_stock);

        // 4. Soft delete
        $delRes = $this->actingAs($this->admin)->delete(route('admin.parts.destroy', $part));
        $delRes->assertRedirect(route('admin.parts.index'));
        $this->assertSoftDeleted('parts', ['id' => $part->id]);

        // 5. Restore
        $restoreRes = $this->actingAs($this->admin)->post(route('admin.parts.restore', $part->id));
        $restoreRes->assertRedirect();
        $this->assertNotSoftDeleted('parts', ['id' => $part->id]);
    }

    // =========================================================================
    // 3. TRA CỨU DANH MỤC DỊCH VỤ & PHỤ TÙNG CỦA STAFF
    // =========================================================================

    public function test_staff_can_view_services_and_parts_catalog(): void
    {
        Service::factory()->create(['name' => 'Vệ sinh họng nạp']);
        Part::factory()->create(['name' => 'Lọc gió động cơ K&N']);

        $res = $this->actingAs($this->staff1)->get(route('staff.services-parts.index'));
        $res->assertOk();
        $res->assertSee('Vệ sinh họng nạp');
        $res->assertSee('Lọc gió động cơ K&N');
    }

    // =========================================================================
    // 4. NHẬP KHO & ĐIỀU CHỈNH KHO (INVENTORY IMPORT & ADJUSTMENT)
    // =========================================================================

    public function test_admin_can_import_stock_and_record_transaction(): void
    {
        $part = Part::factory()->create(['stock_quantity' => 10]);

        $res = $this->actingAs($this->admin)->post(route('admin.inventory.import'), [
            'part_id'  => $part->id,
            'quantity' => 15,
            'note'     => 'Nhập lô hàng tháng 11',
        ]);
        $res->assertRedirect();
        $res->assertSessionHas('success');

        $part->refresh();
        $this->assertEquals(25, $part->stock_quantity);

        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'    => $part->id,
            'type'       => 'import',
            'quantity'   => 15,
            'note'       => 'Nhập lô hàng tháng 11',
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_can_adjust_stock_positive_and_negative(): void
    {
        $part = Part::factory()->create(['stock_quantity' => 20]);

        // 1. Điều chỉnh giảm (-5)
        $resMinus = $this->actingAs($this->admin)->post(route('admin.inventory.adjust'), [
            'part_id'  => $part->id,
            'quantity' => -5,
            'note'     => 'Hao hụt bay hơi / bể vỡ khi vận chuyển',
        ]);
        $resMinus->assertRedirect();
        $part->refresh();
        $this->assertEquals(15, $part->stock_quantity);

        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $part->id,
            'type'     => 'adjustment',
            'quantity' => -5,
        ]);

        // 2. Điều chỉnh tăng (+3)
        $resPlus = $this->actingAs($this->admin)->post(route('admin.inventory.adjust'), [
            'part_id'  => $part->id,
            'quantity' => 3,
            'note'     => 'Kiểm kê thực tế dư 3 lon',
        ]);
        $resPlus->assertRedirect();
        $part->refresh();
        $this->assertEquals(18, $part->stock_quantity);

        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $part->id,
            'type'     => 'adjustment',
            'quantity' => 3,
        ]);
    }

    public function test_adjustment_cannot_result_in_negative_stock(): void
    {
        $part = Part::factory()->create(['stock_quantity' => 5]);

        // Cố tình trừ 10 trong khi chỉ có 5
        $res = $this->actingAs($this->admin)->post(route('admin.inventory.adjust'), [
            'part_id'  => $part->id,
            'quantity' => -10,
            'note'     => 'Thử trừ vượt tồn kho',
        ]);

        $res->assertSessionHas('error');
        $part->refresh();
        $this->assertEquals(5, $part->stock_quantity); // Không thay đổi
    }

    public function test_low_stock_detection_and_scopes(): void
    {
        $partNormal = Part::factory()->create([
            'stock_quantity' => 10,
            'minimum_stock'  => 5,
        ]);
        $partLow = Part::factory()->create([
            'stock_quantity' => 3,
            'minimum_stock'  => 5,
        ]);
        $partOut = Part::factory()->create([
            'stock_quantity' => 0,
            'minimum_stock'  => 2,
        ]);

        $this->assertFalse($partNormal->isLowStock());
        $this->assertTrue($partLow->isLowStock());
        $this->assertTrue($partOut->isLowStock());

        $lowStockIds = Part::lowStock()->pluck('id')->all();
        $this->assertContains($partLow->id, $lowStockIds);
        $this->assertContains($partOut->id, $lowStockIds);
        $this->assertNotContains($partNormal->id, $lowStockIds);
    }

    // =========================================================================
    // 5. THÊM / XÓA DỊCH VỤ TRÊN PHIẾU SỬA CHỮA
    // =========================================================================

    public function test_assigned_staff_and_admin_can_add_and_remove_service_when_in_progress(): void
    {
        $order = $this->createInProgressOrder();
        $service = Service::factory()->create(['price' => 150000]);

        // Staff1 (được gán) thêm dịch vụ
        $addRes = $this->actingAs($this->staff1)->post(
            route('staff.repair-orders.services.add', $order),
            [
                'service_id' => $service->id,
                'quantity'   => 2,
                'notes'      => 'Vệ sinh 2 cụm',
            ]
        );
        $addRes->assertRedirect();

        $this->assertDatabaseHas('repair_order_services', [
            'repair_order_id' => $order->id,
            'service_id'      => $service->id,
            'quantity'        => 2,
            'unit_price'      => 150000,
            'subtotal'        => 300000,
        ]);

        $orderServiceRow = OrderServiceModel::where('repair_order_id', $order->id)->first();

        // Staff1 xóa dịch vụ
        $delRes = $this->actingAs($this->staff1)->delete(
            route('staff.repair-orders.services.remove', [$order, $orderServiceRow->id])
        );
        $delRes->assertRedirect();
        $this->assertDatabaseMissing('repair_order_services', ['id' => $orderServiceRow->id]);
    }

    public function test_other_staff_cannot_add_service_to_order(): void
    {
        $order = $this->createInProgressOrder(); // Gán cho staff1
        $service = Service::factory()->create();

        // Staff2 cố tình thêm dịch vụ vào phiếu của staff1
        $res = $this->actingAs($this->staff2)->post(
            route('staff.repair-orders.services.add', $order),
            [
                'service_id' => $service->id,
                'quantity'   => 1,
            ]
        );
        $res->assertSessionHas('error');
        $this->assertDatabaseMissing('repair_order_services', ['repair_order_id' => $order->id]);
    }

    public function test_cannot_add_service_when_not_in_progress(): void
    {
        // Phiếu ở trạng thái received
        $order = $this->orderService->createIntake([
            'vehicle_id'          => $this->vehicle->id,
            'odometer_in'         => 12000,
            'fuel_level'          => '1/4',
            'condition_notes'     => 'Bình thường',
            'symptom_description'=> 'Kiểm tra',
            'technician_id'       => $this->staff1->id,
        ], $this->staff1);

        $service = Service::factory()->create();

        $this->expectException(DomainException::class);
        $this->orderService->addService($order, $service->id, 1, null, $this->staff1);
    }

    // =========================================================================
    // 6. THÊM / XÓA PHỤ TÙNG TRÊN PHIẾU (XUẤT KHO & HOÀN KHO)
    // =========================================================================

    public function test_add_part_decreases_stock_and_records_export_transaction(): void
    {
        $order = $this->createInProgressOrder();
        $part = Part::factory()->create([
            'stock_quantity' => 10,
            'price'          => 250000,
        ]);

        $res = $this->actingAs($this->staff1)->post(
            route('staff.repair-orders.parts.add', $order),
            [
                'part_id'  => $part->id,
                'quantity' => 3,
            ]
        );
        $res->assertRedirect();

        // Kiểm tra tồn kho giảm còn 7
        $part->refresh();
        $this->assertEquals(7, $part->stock_quantity);

        // Kiểm tra bảng repair_order_parts có snapshot đơn giá và thành tiền
        $this->assertDatabaseHas('repair_order_parts', [
            'repair_order_id' => $order->id,
            'part_id'         => $part->id,
            'quantity'        => 3,
            'unit_price'      => 250000,
            'subtotal'        => 750000,
        ]);

        // Kiểm tra bút toán xuất kho
        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'        => $part->id,
            'type'           => 'export',
            'quantity'       => 3,
            'reference_type' => RepairOrder::class,
            'reference_id'   => $order->id,
            'created_by'     => $this->staff1->id,
        ]);
    }

    public function test_add_part_fails_when_insufficient_stock_and_rolls_back(): void
    {
        $order = $this->createInProgressOrder();
        $part = Part::factory()->create(['stock_quantity' => 2]);

        $res = $this->actingAs($this->staff1)->post(
            route('staff.repair-orders.parts.add', $order),
            [
                'part_id'  => $part->id,
                'quantity' => 5, // Yêu cầu 5 nhưng chỉ có 2
            ]
        );
        $res->assertSessionHas('error');

        // Tồn kho không đổi
        $part->refresh();
        $this->assertEquals(2, $part->stock_quantity);
        $this->assertDatabaseMissing('repair_order_parts', ['repair_order_id' => $order->id]);
        $this->assertDatabaseMissing('inventory_transactions', ['type' => 'export', 'part_id' => $part->id]);
    }

    public function test_remove_part_returns_stock_and_records_adjustment_transaction(): void
    {
        $order = $this->createInProgressOrder();
        $part = Part::factory()->create([
            'stock_quantity' => 10,
            'price'          => 120000,
        ]);

        // Xuất 4 cái
        $this->orderService->addPart($order, $part->id, 4, $this->staff1);
        $part->refresh();
        $this->assertEquals(6, $part->stock_quantity);

        $orderPartRow = RepairOrderPart::where('repair_order_id', $order->id)->first();

        // Xóa phụ tùng khỏi phiếu
        $delRes = $this->actingAs($this->staff1)->delete(
            route('staff.repair-orders.parts.remove', [$order, $orderPartRow->id]),
            ['reason' => 'Khách mang phụ tùng ngoài vào thay']
        );
        $delRes->assertRedirect();

        // Tồn kho được hoàn lại đầy đủ thành 10
        $part->refresh();
        $this->assertEquals(10, $part->stock_quantity);

        // Bản ghi repair_order_parts đã bị xóa
        $this->assertDatabaseMissing('repair_order_parts', ['id' => $orderPartRow->id]);

        // Bút toán hoàn kho dạng adjustment (dương) được lưu lại
        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $part->id,
            'type'     => 'adjustment',
            'quantity' => 4,
        ]);
    }

    public function test_cannot_remove_part_when_order_is_not_in_progress(): void
    {
        $order = $this->createInProgressOrder();
        $part = Part::factory()->create(['stock_quantity' => 5]);
        $this->orderService->addPart($order, $part->id, 2, $this->staff1);

        $orderPartRow = RepairOrderPart::where('repair_order_id', $order->id)->first();

        // Chuyển sang waiting_parts
        $this->orderService->changeStatus($order, 'waiting_parts', $this->staff1);

        // Thử xóa phụ tùng khi đang waiting_parts
        $res = $this->actingAs($this->staff1)->delete(
            route('staff.repair-orders.parts.remove', [$order, $orderPartRow->id])
        );
        $res->assertSessionHas('error');

        // Báo lỗi đúng thông điệp quy định
        $this->assertEquals(
            'Chỉ được phép xóa phụ tùng khi phiếu đang ở trạng thái Đang sửa.',
            session('error')
        );
    }

    // =========================================================================
    // 7. HỦY PHIẾU HOÀN TỒN KHO TOÀN BỘ PHỤ TÙNG
    // =========================================================================

    public function test_cancelling_order_returns_all_parts_to_inventory(): void
    {
        $order = $this->createInProgressOrder();

        $partA = Part::factory()->create(['stock_quantity' => 10]);
        $partB = Part::factory()->create(['stock_quantity' => 8]);

        $this->orderService->addPart($order, $partA->id, 3, $this->staff1);
        $this->orderService->addPart($order, $partB->id, 2, $this->staff1);

        $this->assertEquals(7, $partA->fresh()->stock_quantity);
        $this->assertEquals(6, $partB->fresh()->stock_quantity);

        // Hủy phiếu
        $cancelRes = $this->actingAs($this->staff1)->post(
            route('staff.repair-orders.cancel', $order),
            ['cancel_reason' => 'Khách không đồng ý báo giá chi phí']
        );
        $cancelRes->assertRedirect();

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);

        // Cả 2 phụ tùng đều được hoàn trả về tồn kho ban đầu
        $this->assertEquals(10, $partA->fresh()->stock_quantity);
        $this->assertEquals(8, $partB->fresh()->stock_quantity);

        // Có bút toán hoàn kho dạng adjustment cho mỗi phụ tùng
        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $partA->id,
            'type'     => 'adjustment',
            'quantity' => 3,
        ]);
        $this->assertDatabaseHas('inventory_transactions', [
            'part_id'  => $partB->id,
            'type'     => 'adjustment',
            'quantity' => 2,
        ]);
    }

    // =========================================================================
    // 8. CHẶN HOÀN TẤT KHI CHƯA CÓ DỊCH VỤ HOẶC PHỤ TÙNG
    // =========================================================================

    public function test_cannot_complete_order_without_services_or_parts(): void
    {
        $order = $this->createInProgressOrder();

        // Cố hoàn tất khi phiếu rỗng (0 dịch vụ, 0 phụ tùng)
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Không thể hoàn tất: Phiếu phải có ít nhất một dịch vụ hoặc phụ tùng.');

        $this->orderService->changeStatus($order, 'completed', $this->staff1);
    }

    public function test_can_complete_order_when_having_at_least_one_service_or_part(): void
    {
        $order = $this->createInProgressOrder();
        $service = Service::factory()->create();

        $this->orderService->addService($order, $service->id, 1, null, $this->staff1);

        $completedOrder = $this->orderService->changeStatus($order, 'completed', $this->staff1);
        $this->assertEquals('completed', $completedOrder->status);
        $this->assertNotNull($completedOrder->completed_at);
    }
}
