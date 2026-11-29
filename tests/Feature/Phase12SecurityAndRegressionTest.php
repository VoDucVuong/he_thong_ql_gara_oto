<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase12SecurityAndRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_hashes_password_with_bcrypt_and_prevents_role_mass_assignment(): void
    {
        $response = $this->post('/register', [
            'name' => 'Khách Đăng Ký',
            'email' => 'newcustomer@example.com',
            'phone' => '0901234567',
            'address' => 'TP HCM',
            'password' => 'Secret@12345',
            'password_confirmation' => 'Secret@12345',
            'role' => 'admin',
            'status' => 'locked',
        ]);

        $response->assertRedirect();

        $user = User::where('email', 'newcustomer@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertSame('active', $user->status);
        $this->assertNotSame('Secret@12345', $user->password);
        $this->assertSame('bcrypt', Hash::info($user->password)['algoName']);
        $this->assertTrue(Hash::check('Secret@12345', $user->password));
    }

    public function test_xss_payload_is_escaped_in_blade_views(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $customer = Customer::factory()->create(['user_id' => $user->id]);
        $vehicle = Vehicle::factory()->create(['customer_id' => $customer->id]);

        $xss = '<script>alert("xss-test")</script>';
        $order = RepairOrder::create([
            'code' => 'RO-202611-000777',
            'vehicle_id' => $vehicle->id,
            'customer_id' => $customer->id,
            'symptom_description' => $xss,
            'status' => 'received',
            'received_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('customer.repair-orders.show', $order))
            ->assertOk()
            ->assertDontSee($xss, false)
            ->assertSee('&lt;script&gt;alert(&quot;xss-test&quot;)&lt;/script&gt;', false);
    }

    public function test_api_keys_are_never_exposed_in_ai_responses_or_views(): void
    {
        $secretKey = 'AIzaSySecretTestKeyDoNotLeak12345';
        config([
            'services.ai.provider' => 'gemini',
            'services.gemini.key' => $secretKey,
        ]);

        Http::fake([
            '*' => Http::response(['error' => 'Simulated error'], 500),
        ]);

        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        Customer::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('customer.ai.consult'), [
                'question' => 'Xe đạp phanh có tiếng kêu lạ',
            ])
            ->assertRedirect();

        $html = $this->actingAs($user)
            ->get(route('customer.ai.index'))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString($secretKey, (string) $html);
    }

    public function test_required_database_indexes_exist(): void
    {
        $this->assertTrue(Schema::hasIndex('vehicles', ['license_plate']));
        $this->assertTrue(Schema::hasIndex('repair_orders', ['status']));
        $this->assertTrue(Schema::hasIndex('repair_orders', ['created_at']));
        $this->assertTrue(Schema::hasIndex('invoices', ['status']));
        $this->assertTrue(Schema::hasIndex('invoices', ['created_at']));
        $this->assertTrue(Schema::hasIndex('payments', ['status']));
        $this->assertTrue(Schema::hasIndex('notifications', ['created_at']));
    }
}
