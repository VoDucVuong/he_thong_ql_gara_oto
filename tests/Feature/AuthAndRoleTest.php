<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_can_login_and_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@gara.vn',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_staff_can_login_and_redirects_to_staff_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'staff1@gara.vn',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_customer_can_login_and_redirects_to_customer_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'customer1@gara.vn',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_locked_user_cannot_login(): void
    {
        $staff = User::where('email', 'staff1@gara.vn')->first();
        $staff->update(['status' => 'locked']);

        $response = $this->post('/login', [
            'email' => 'staff1@gara.vn',
            'password' => 'password',
        ]);

        $response->assertSessionHas('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
        $this->assertGuest();
    }

    public function test_role_authorization_blocks_unauthorized_access_with_403(): void
    {
        $customerUser = User::where('email', 'customer1@gara.vn')->first();
        $staffUser = User::where('email', 'staff1@gara.vn')->first();
        $adminUser = User::where('email', 'admin@gara.vn')->first();

        // Customer truy cập admin -> 403
        $this->actingAs($customerUser)->get('/admin/dashboard')->assertStatus(403);

        // Customer truy cập staff -> 403
        $this->actingAs($customerUser)->get('/staff/dashboard')->assertStatus(403);

        // Staff truy cập admin -> 403
        $this->actingAs($staffUser)->get('/admin/dashboard')->assertStatus(403);

        // Staff truy cập customer -> 403
        $this->actingAs($staffUser)->get('/customer/dashboard')->assertStatus(403);

        // Đúng quyền -> 200
        $this->actingAs($adminUser)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($staffUser)->get('/staff/dashboard')->assertStatus(200);
        $this->actingAs($customerUser)->get('/customer/dashboard')->assertStatus(200);
    }

    public function test_customer_register_links_existing_unlinked_customer_profile(): void
    {
        // Customer 3 từ Seeder có phone 0905123456 và user_id = null
        $guestCustomer = Customer::where('phone', '0905123456')->first();
        $this->assertNotNull($guestCustomer);
        $this->assertNull($guestCustomer->user_id);

        $response = $this->post('/register', [
            'name' => 'Hoàng Văn Chung Mới',
            'email' => 'chung.new@example.com',
            'phone' => '0905123456',
            'address' => 'Đà Nẵng Cập Nhật',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();

        $newUser = User::where('email', 'chung.new@example.com')->first();
        $this->assertNotNull($newUser);
        $this->assertEquals('customer', $newUser->role);

        // Kiểm tra hồ sơ cũ đã được nối vào user mới
        $guestCustomer->refresh();
        $this->assertEquals($newUser->id, $guestCustomer->user_id);
        $this->assertEquals('Đà Nẵng Cập Nhật', $guestCustomer->address);
    }

    public function test_customer_register_creates_new_customer_when_phone_not_found(): void
    {
        $response = $this->post('/register', [
            'name' => 'Khách Hàng Mới Tinh',
            'email' => 'newcustomer@example.com',
            'phone' => '0933999888',
            'address' => 'Hải Phòng',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));

        $newUser = User::where('email', 'newcustomer@example.com')->first();
        $this->assertNotNull($newUser);

        $customer = Customer::where('user_id', $newUser->id)->first();
        $this->assertNotNull($customer);
        $this->assertStringStartsWith('CUS-', $customer->code);
    }

    public function test_admin_can_manage_staff(): void
    {
        $admin = User::where('email', 'admin@gara.vn')->first();

        // 1. Thêm nhân viên
        $response = $this->actingAs($admin)->post('/admin/staffs', [
            'name' => 'Kỹ Thuật Viên Mới',
            'email' => 'newstaff@gara.vn',
            'password' => 'newpassword123',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.staffs.index'));

        $newStaff = User::where('email', 'newstaff@gara.vn')->first();
        $this->assertNotNull($newStaff);
        $this->assertEquals('staff', $newStaff->role);
        $this->assertEquals('active', $newStaff->status);

        // 2. Sửa nhân viên
        $this->actingAs($admin)->put("/admin/staffs/{$newStaff->id}", [
            'name' => 'Kỹ Thuật Viên Đã Sửa',
            'email' => 'newstaff@gara.vn',
            'status' => 'active',
        ])->assertRedirect(route('admin.staffs.index'));

        $newStaff->refresh();
        $this->assertEquals('Kỹ Thuật Viên Đã Sửa', $newStaff->name);

        // 3. Khóa tài khoản nhân viên
        $this->actingAs($admin)->patch("/admin/staffs/{$newStaff->id}/toggle-status")
            ->assertRedirect(route('admin.staffs.index'));

        $newStaff->refresh();
        $this->assertEquals('locked', $newStaff->status);

        // 4. Mở khóa lại
        $this->actingAs($admin)->patch("/admin/staffs/{$newStaff->id}/toggle-status")
            ->assertRedirect(route('admin.staffs.index'));

        $newStaff->refresh();
        $this->assertEquals('active', $newStaff->status);
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = User::where('email', 'customer1@gara.vn')->first();

        $response = $this->actingAs($user)->post('/change-password', [
            'current_password' => 'password',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHas('success');

        // Logout và login lại bằng pass mới
        $this->post('/logout');

        $loginResponse = $this->post('/login', [
            'email' => 'customer1@gara.vn',
            'password' => 'newpassword456',
        ]);

        $loginResponse->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_staff_dashboard_displays_updated_operational_workspace(): void
    {
        $staff = User::where('email', 'staff1@gara.vn')->first();

        $response = $this->actingAs($staff)->get(route('staff.dashboard'));
        $response->assertOk();
        $response->assertSee('Bàn làm việc Tiếp nhận &amp; Kỹ thuật', false);
        $response->assertSee('Hàng chờ tiếp nhận');
        $response->assertSee('Phiếu tôi phụ trách');
        $response->assertSee('Hóa đơn chờ thu tiền');
        $response->assertSee(route('staff.intake.create'));
        $response->assertSee(route('staff.queue.index'));
        $response->assertSee(route('staff.my-orders.index'));
        $response->assertSee(route('staff.invoices.index'));
        $response->assertDontSee('Phase 5 &amp; 6', false);
        $response->assertDontSee('Phase 8');
    }

    public function test_sidebar_displays_grouped_menu_for_admin_and_staff(): void
    {
        $admin = User::where('email', 'admin@gara.vn')->first();
        $adminRes = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminRes->assertOk();
        $adminRes->assertSee('Tổng quan');
        $adminRes->assertSee('Nghiệp vụ hằng ngày');
        $adminRes->assertSee('Dịch vụ &amp; Kho', false);
        $adminRes->assertSee('Quản lý &amp; Cài đặt', false);
        $adminRes->assertSee(route('admin.repair-orders.index'));
        $adminRes->assertSee(route('admin.invoices.index'));

        $staff = User::where('email', 'staff1@gara.vn')->first();
        $staffRes = $this->actingAs($staff)->get(route('staff.dashboard'));
        $staffRes->assertOk();
        $staffRes->assertSee('Tổng quan');
        $staffRes->assertSee('Nghiệp vụ hằng ngày');
        $staffRes->assertSee('Khách hàng &amp; Phương tiện', false);
        $staffRes->assertSee('Tra cứu danh mục');
        $staffRes->assertSee(route('staff.queue.index'));
        $staffRes->assertSee(route('staff.intake.create'));
        $staffRes->assertSee(route('staff.invoices.index'));
    }

    public function test_customer_layout_contains_functional_invoice_link(): void
    {
        $customer = User::where('email', 'customer1@gara.vn')->first();
        $response = $this->actingAs($customer)->get(route('customer.dashboard'));
        $response->assertOk();
        $response->assertSee(route('customer.invoices.index'));
    }
}
