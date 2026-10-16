<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleOwnerHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAndVehicleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected User $customerUser1;
    protected User $customerUser2;
    protected Customer $customer1;
    protected Customer $customer2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role'   => 'admin',
            'status' => 'active',
        ]);

        $this->staff = User::factory()->create([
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
            'phone'   => '0901111222',
        ]);

        $this->customerUser2 = User::factory()->create([
            'role'   => 'customer',
            'status' => 'active',
        ]);
        $this->customer2 = Customer::factory()->create([
            'user_id' => $this->customerUser2->id,
            'name'    => 'Khách Hàng Hai',
            'phone'   => '0903333444',
        ]);
    }

    /**
     * Staff có thể xem danh sách và tạo khách hàng mới không cần tài khoản
     */
    public function test_staff_can_create_customer_without_user_account(): void
    {
        $response = $this->actingAs($this->staff)->post(route('staff.customers.store'), [
            'name'    => 'Nguyễn Văn Vãng Lai',
            'phone'   => '0988776655',
            'address' => '123 Lê Lợi, Q1',
        ]);

        $this->assertDatabaseHas('customers', [
            'name'    => 'Nguyễn Văn Vãng Lai',
            'phone'   => '0988776655',
            'user_id' => null,
        ]);

        $customer = Customer::where('phone', '0988776655')->first();
        $this->assertNotNull($customer);
        $this->assertStringStartsWith('CUS-', $customer->code);
        $response->assertRedirect(route('staff.customers.index'));
    }

    /**
     * Chuẩn hóa biển số: 59a 123 45, 59A-123.45, 59A12345 đều ra cùng 1 xe
     */
    public function test_license_plate_normalization_and_search(): void
    {
        $vehicle = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59A-123.45',
            'brand'         => 'Toyota',
            'model'         => 'Vios',
        ]);

        // Kiểm tra lưu trong DB đã được chuẩn hóa bỏ ký tự đặc biệt
        $this->assertEquals('59A12345', $vehicle->fresh()->license_plate);

        // Tìm bằng các định dạng khác nhau qua Model::findByPlate
        $this->assertNotNull(Vehicle::findByPlate('59a 123 45'));
        $this->assertEquals($vehicle->id, Vehicle::findByPlate('59a 123 45')->id);

        $this->assertNotNull(Vehicle::findByPlate('59A-123.45'));
        $this->assertEquals($vehicle->id, Vehicle::findByPlate('59A-123.45')->id);

        $this->assertNotNull(Vehicle::findByPlate('59A12345'));
        $this->assertEquals($vehicle->id, Vehicle::findByPlate('59A12345')->id);

        // Tìm kiếm qua giao diện staff
        $response = $this->actingAs($this->staff)->get(route('staff.vehicles.index', ['search' => '59a 123 45']));
        $response->assertOk();
        $response->assertSee('59A12345');
        $response->assertSee('Khách Hàng Một');
    }

    /**
     * Xe chưa có biển tự sinh mã CHUABIEN-001, CHUABIEN-002
     */
    public function test_temp_plate_generation_for_vehicles_without_plate(): void
    {
        $v1 = $this->actingAs($this->staff)->post(route('staff.vehicles.store'), [
            'customer_id'   => $this->customer1->id,
            'license_plate' => '',
            'brand'         => 'VinFast',
            'model'         => 'VF8',
            'year'          => 2024,
            'color'         => 'Trắng',
        ]);
        $v1->assertSessionHasNoErrors();

        $v2 = $this->actingAs($this->staff)->post(route('staff.vehicles.store'), [
            'customer_id'   => $this->customer2->id,
            'license_plate' => '',
            'brand'         => 'Hyundai',
            'model'         => 'Accent',
            'year'          => 2023,
            'color'         => 'Đen',
        ]);
        $v2->assertSessionHasNoErrors();

        $this->assertDatabaseHas('vehicles', ['license_plate' => 'CHUABIEN-001']);
        $this->assertDatabaseHas('vehicles', ['license_plate' => 'CHUABIEN-002']);
    }

    /**
     * Không tạo được biển trùng khi staff thêm xe
     */
    public function test_cannot_create_duplicate_license_plate(): void
    {
        Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '51H-999.99',
        ]);

        $response = $this->actingAs($this->staff)->post(route('staff.vehicles.store'), [
            'customer_id'   => $this->customer2->id,
            'license_plate' => '51h 999 99', // Cùng biển số dưới dạng gõ khác
            'brand'         => 'Mazda',
            'model'         => 'CX-5',
            'year'          => 2022,
            'color'         => 'Đỏ',
        ]);

        $response->assertSessionHasErrors(['license_plate']);
    }

    /**
     * Đổi chủ xe: cập nhật vehicles.customer_id + ghi vehicle_owner_histories
     */
    public function test_transfer_vehicle_owner_records_history(): void
    {
        $vehicle = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59B1-8888',
        ]);

        $response = $this->actingAs($this->staff)->post(route('staff.vehicles.transfer-owner', $vehicle), [
            'new_customer_id' => $this->customer2->id,
        ]);

        $response->assertRedirect(route('staff.vehicles.index'));
        $this->assertEquals($this->customer2->id, $vehicle->fresh()->customer_id);

        $this->assertDatabaseHas('vehicle_owner_histories', [
            'vehicle_id'      => $vehicle->id,
            'old_customer_id' => $this->customer1->id,
            'new_customer_id' => $this->customer2->id,
            'changed_by'      => $this->staff->id,
        ]);
    }

    /**
     * Admin có thể thêm, sửa, ẩn (soft delete) và khôi phục khách hàng & xe
     */
    public function test_admin_can_create_update_soft_delete_and_restore(): void
    {
        // 1. Admin thêm khách hàng mới
        $custRes = $this->actingAs($this->admin)->post(route('admin.customers.store'), [
            'name'    => 'Trần Admin Khách',
            'phone'   => '0912345678',
            'address' => 'Hà Nội',
        ]);
        $custRes->assertRedirect(route('admin.customers.index'));
        $newCust = Customer::where('phone', '0912345678')->first();
        $this->assertNotNull($newCust);

        // 2. Admin thêm xe mới
        $vehRes = $this->actingAs($this->admin)->post(route('admin.vehicles.store'), [
            'customer_id'   => $newCust->id,
            'license_plate' => '30F-12345',
            'brand'         => 'Ford',
            'model'         => 'Ranger',
            'year'          => 2020,
            'color'         => 'Bạc',
        ]);
        $vehRes->assertRedirect(route('admin.vehicles.index'));
        $vehicle = Vehicle::where('license_plate', '30F12345')->first();
        $this->assertNotNull($vehicle);

        // 3. Admin sửa xe (ví dụ đổi biển số xe cũ đã thanh lý để nhả biển)
        $this->actingAs($this->admin)->put(route('admin.vehicles.update', $vehicle), [
            'license_plate' => '30F-99999',
            'brand'         => 'Ford',
            'model'         => 'Ranger Wildtrak',
            'year'          => 2020,
            'color'         => 'Cam',
        ]);
        $this->assertEquals('30F99999', $vehicle->fresh()->license_plate);

        // 4. Admin ẩn xe
        $this->actingAs($this->admin)->delete(route('admin.vehicles.destroy', $vehicle));
        $this->assertSoftDeleted('vehicles', ['id' => $vehicle->id]);

        // 5. Admin khôi phục xe
        $this->actingAs($this->admin)->post(route('admin.vehicles.restore', $vehicle->id));
        $this->assertNotSoftDeleted('vehicles', ['id' => $vehicle->id]);

        // 6. Xóa xe trước để khách không còn xe, sau đó ẩn và khôi phục khách hàng
        $this->actingAs($this->admin)->delete(route('admin.vehicles.destroy', $vehicle));
        $this->actingAs($this->admin)->delete(route('admin.customers.destroy', $newCust));
        $this->assertSoftDeleted('customers', ['id' => $newCust->id]);

        $this->actingAs($this->admin)->post(route('admin.customers.restore', $newCust->id));
        $this->assertNotSoftDeleted('customers', ['id' => $newCust->id]);
    }

    /**
     * Chặn xóa khách hàng khi còn xe đang dùng
     */
    public function test_cannot_delete_customer_with_active_vehicles(): void
    {
        Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59X-11111',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.customers.destroy', $this->customer1));
        $response->assertSessionHas('error', 'Khách hàng còn xe. Hãy chuyển xe sang khách hàng khác trước.');
        $this->assertNotSoftDeleted('customers', ['id' => $this->customer1->id]);
    }

    /**
     * Chặn xóa xe khi còn phiếu sửa chữa chưa giao (chưa hoàn tất)
     */
    public function test_cannot_delete_vehicle_with_incomplete_repair_order(): void
    {
        $vehicle = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59X-22222',
        ]);

        RepairOrder::create([
            'code'                => 'RO-202610-000001',
            'vehicle_id'          => $vehicle->id,
            'customer_id'         => $this->customer1->id,
            'symptom_description' => 'Xe kêu to ở động cơ',
            'status'              => 'in_progress', // Chưa giao
            'received_at'         => now(),
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.vehicles.destroy', $vehicle));
        $response->assertSessionHas('error', 'Xe còn phiếu sửa chữa chưa hoàn tất.');
        $this->assertNotSoftDeleted('vehicles', ['id' => $vehicle->id]);
    }

    /**
     * Chặn khôi phục xe nếu biển số đã bị xe khác dùng
     */
    public function test_cannot_restore_vehicle_if_plate_is_in_use(): void
    {
        $active = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59T-88888',
        ]);

        $trashed = Vehicle::factory()->create([
            'customer_id'   => $this->customer2->id,
            'license_plate' => '59T-99999',
        ]);
        $trashed->delete();

        // Giả lập xe đã ẩn có biển trùng với xe đang hoạt động
        $trashed->license_plate = $active->license_plate;

        $service = app(\App\Services\VehicleService::class);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage("Biển số {$active->license_plate} đã được sử dụng bởi xe khác. Vui lòng đổi biển số trước khi khôi phục.");

        $service->restore($trashed);
    }

    /**
     * Staff không có quyền sửa hoặc xóa khách hàng và xe (403 Forbidden)
     */
    public function test_staff_cannot_edit_or_delete_customers_or_vehicles(): void
    {
        $vehicle = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59Z-99999',
        ]);

        // Staff truy cập sửa khách hàng -> 403
        $this->actingAs($this->staff)->get(route('admin.customers.edit', $this->customer1))->assertForbidden();

        // Staff gọi xóa khách hàng -> 403
        $this->actingAs($this->staff)->delete(route('admin.customers.destroy', $this->customer1))->assertForbidden();

        // Staff truy cập sửa xe -> 403
        $this->actingAs($this->staff)->get(route('admin.vehicles.edit', $vehicle))->assertForbidden();

        // Staff gọi xóa xe -> 403
        $this->actingAs($this->staff)->delete(route('admin.vehicles.destroy', $vehicle))->assertForbidden();
    }

    /**
     * Customer xem xe của mình; không xem được xe của người khác (403)
     */
    public function test_customer_cannot_view_other_customers_vehicle(): void
    {
        $vehicle1 = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59C-11111',
        ]);

        $vehicle2 = Vehicle::factory()->create([
            'customer_id'   => $this->customer2->id,
            'license_plate' => '59C-22222',
        ]);

        // Customer 1 xem xe của mình -> 200 OK
        $responseOk = $this->actingAs($this->customerUser1)->get(route('customer.vehicles.show', $vehicle1));
        $responseOk->assertOk();
        $responseOk->assertSee('59C11111');

        // Customer 1 xem xe của Customer 2 -> 403 Forbidden
        $responseForbidden = $this->actingAs($this->customerUser1)->get(route('customer.vehicles.show', $vehicle2));
        $responseForbidden->assertForbidden();
    }

    /**
     * Customer thêm xe: nếu biển số thuộc người khác thì từ chối và báo liên hệ gara
     */
    public function test_customer_adding_vehicle_with_duplicate_plate_from_other_owner_is_rejected(): void
    {
        // Xe thuộc Customer 2
        Vehicle::factory()->create([
            'customer_id'   => $this->customer2->id,
            'license_plate' => '51K-888.88',
        ]);

        // Customer 1 cố gắng thêm xe có biển số đó
        $response = $this->actingAs($this->customerUser1)->post(route('customer.vehicles.store'), [
            'license_plate' => '51k 888 88',
            'brand'         => 'Honda',
            'model'         => 'CR-V',
            'year'          => 2021,
            'color'         => 'Trắng',
        ]);

        $response->assertSessionHas('error', 'Biển số này đã được đăng ký bởi khách hàng khác. Vui lòng liên hệ gara để được hỗ trợ.');
    }

    /**
     * Kiểm tra nút Quay lại trên chi tiết xe
     */
    public function test_vehicle_show_back_button_routes(): void
    {
        $vehicle = Vehicle::factory()->create([
            'customer_id'   => $this->customer1->id,
            'license_plate' => '59Q-77777',
        ]);

        // Đi trực tiếp -> nút quay lại trỏ admin.vehicles.index
        $resDefault = $this->actingAs($this->admin)->get(route('admin.vehicles.show', $vehicle));
        $resDefault->assertOk();
        $resDefault->assertSee(route('admin.vehicles.index'));

        // Đi từ chi tiết khách hàng có ?customer=ID -> nút quay lại trỏ admin.customers.show
        $resFromCust = $this->actingAs($this->admin)->get(route('admin.vehicles.show', ['vehicle' => $vehicle, 'customer' => $this->customer1->id]));
        $resFromCust->assertOk();
        $resFromCust->assertSee(route('admin.customers.show', $this->customer1));
    }
}
