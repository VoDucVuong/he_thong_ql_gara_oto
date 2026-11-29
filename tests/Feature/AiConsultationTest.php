<?php

namespace Tests\Feature;

use App\Models\AiConsultation;
use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\Service;
use App\Models\SymptomKnowledgeBase;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AiConsultationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected User $customerUser1;

    protected User $customerUser2;

    protected Customer $customer1;

    protected Customer $customer2;

    protected Vehicle $vehicle1;

    protected Vehicle $vehicle2;

    protected Service $brakeService;

    protected SymptomKnowledgeBase $brakeKb;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->staff = User::factory()->create(['role' => 'staff', 'status' => 'active']);

        $this->customerUser1 = User::factory()->create([
            'name' => 'Nguyễn Văn Khách',
            'role' => 'customer',
            'status' => 'active',
        ]);
        $this->customer1 = Customer::factory()->create([
            'user_id' => $this->customerUser1->id,
            'name' => 'Nguyễn Văn Khách',
            'phone' => '0909123456',
            'address' => '123 Đường Lê Lợi, Quận 1',
        ]);
        $this->vehicle1 = Vehicle::factory()->create([
            'customer_id' => $this->customer1->id,
            'license_plate' => '59A-123.45',
            'brand' => 'Toyota',
            'model' => 'Camry',
            'year' => 2021,
            'vin' => 'JTDKBRFU9J3000001',
        ]);

        $this->customerUser2 = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $this->customer2 = Customer::factory()->create([
            'user_id' => $this->customerUser2->id,
            'name' => 'Trần Thị B',
            'phone' => '0911222333',
        ]);
        $this->vehicle2 = Vehicle::factory()->create([
            'customer_id' => $this->customer2->id,
            'license_plate' => '30F-999.99',
        ]);

        $this->brakeService = Service::factory()->create([
            'name' => 'Bảo dưỡng hệ thống phanh 4 bánh',
            'price' => 450000,
            'status' => 'active',
        ]);

        $this->brakeKb = SymptomKnowledgeBase::create([
            'symptom' => 'Đạp phanh phát ra tiếng rít chói tai',
            'possible_cause' => 'Má phanh mòn chạm cữ cảnh báo hoặc đĩa phanh bám bụi cát.',
            'recommended_service' => 'Kiểm tra độ dày má phanh và vệ sinh cụm phanh.',
            'category' => 'brake',
            'severity' => 'high',
            'keywords' => 'tiếng rít, đạp phanh, kêu két két',
            'status' => 'active',
        ]);
        $this->brakeKb->services()->sync([$this->brakeService->id]);

        RateLimiter::clear("ai-consult:{$this->customerUser1->id}");
        RateLimiter::clear("ai-consult:{$this->customerUser2->id}");
    }

    public function test_admin_can_crud_symptom_knowledge_base_and_non_admin_is_blocked(): void
    {
        $this->actingAs($this->staff)
            ->get(route('admin.ai-knowledge.index'))
            ->assertStatus(403);

        $this->actingAs($this->customerUser1)
            ->get(route('admin.ai-knowledge.index'))
            ->assertStatus(403);

        $this->actingAs($this->admin)
            ->post(route('admin.ai-knowledge.store'), [
                'symptom' => 'Điều hòa không mát',
                'possible_cause' => 'Thiếu gas lạnh hoặc lọc gió bẩn',
                'recommended_service' => 'Kiểm tra áp suất gas và vệ sinh lọc gió',
                'category' => 'air_conditioning',
                'severity' => 'medium',
                'keywords' => 'điều hòa, không mát, nóng',
                'status' => 'active',
                'service_ids' => [$this->brakeService->id],
            ])
            ->assertRedirect(route('admin.ai-knowledge.index'));

        $created = SymptomKnowledgeBase::where('symptom', 'Điều hòa không mát')->first();
        $this->assertNotNull($created);
        $this->assertDatabaseHas('symptom_services', [
            'symptom_knowledge_base_id' => $created->id,
            'service_id' => $this->brakeService->id,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.ai-knowledge.update', $created), [
                'symptom' => 'Điều hòa yếu lạnh',
                'possible_cause' => 'Hao hụt gas R134a',
                'recommended_service' => 'Nạp gas điều hòa',
                'category' => 'air_conditioning',
                'severity' => 'low',
                'keywords' => 'điều hòa, yếu lạnh',
                'status' => 'active',
                'service_ids' => [],
            ])
            ->assertRedirect(route('admin.ai-knowledge.index'));

        $this->assertDatabaseHas('symptom_knowledge_base', [
            'id' => $created->id,
            'symptom' => 'Điều hòa yếu lạnh',
        ]);
        $this->assertDatabaseMissing('symptom_services', [
            'symptom_knowledge_base_id' => $created->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.ai-knowledge.destroy', $created))
            ->assertRedirect(route('admin.ai-knowledge.index'));

        $this->assertDatabaseMissing('symptom_knowledge_base', ['id' => $created->id]);
    }

    public function test_customer_ai_consultation_excludes_sensitive_pii_and_uses_real_services(): void
    {
        config([
            'services.ai.provider' => 'gemini',
            'services.gemini.key' => 'test-gemini-key',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'summary' => 'Xe có dấu hiệu mòn má phanh trước.',
                                        'possible_causes' => ['Má phanh mòn chạm cữ báo mòn'],
                                        'recommended_checks' => ['Kiểm tra má phanh và đĩa phanh'],
                                        'suggested_services' => [$this->brakeService->id, 999999],
                                        'severity' => 'high',
                                        'warning' => 'Cần kiểm tra phanh sớm để đảm bảo an toàn.',
                                    ], JSON_UNESCAPED_UNICODE),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->customerUser1)
            ->post(route('customer.ai.consult'), [
                'vehicle_id' => $this->vehicle1->id,
                'question' => 'Xe tôi khi đạp phanh phát ra tiếng rít rất lớn',
            ]);

        $consultation = AiConsultation::latest('id')->first();
        $this->assertNotNull($consultation);
        $response->assertRedirect(route('customer.ai.index', ['consultation_id' => $consultation->id]));

        // Kiểm tra payload gửi ra ngoài KHÔNG chứa thông tin nhạy cảm
        Http::assertSent(function (HttpRequest $request) {
            $body = $request->body();

            return str_contains($body, 'Toyota')
                && str_contains($body, 'Camry')
                && str_contains($body, '2021')
                && ! str_contains($body, '59A12345')
                && ! str_contains($body, '59A-123.45')
                && ! str_contains($body, 'JTDKBRFU9J3000001')
                && ! str_contains($body, '0909123456')
                && ! str_contains($body, '123 Đường Lê Lợi')
                && ! str_contains($body, 'Nguyễn Văn Khách');
        });

        // Dịch vụ gợi ý chỉ lấy dịch vụ thật từ symptom_services (loại bỏ ID 999999)
        $suggested = $consultation->ai_response['suggested_services'];
        $this->assertCount(1, $suggested);
        $this->assertSame($this->brakeService->id, $suggested[0]['id']);
        $this->assertSame($this->brakeService->name, $suggested[0]['name']);

        $this->actingAs($this->customerUser1)
            ->get(route('customer.ai.show', $consultation))
            ->assertOk()
            ->assertSee('Kết quả AI chỉ mang tính tham khảo, cần kiểm tra thực tế tại gara.');
    }

    public function test_ai_error_or_invalid_key_triggers_knowledge_base_fallback(): void
    {
        config([
            'services.ai.provider' => 'gemini',
            'services.gemini.key' => 'invalid-key',
        ]);

        Http::fake([
            '*' => Http::response(['error' => 'Unauthorized'], 401),
        ]);

        $response = $this->actingAs($this->customerUser1)
            ->post(route('customer.ai.consult'), [
                'vehicle_id' => $this->vehicle1->id,
                'question' => 'Xe đạp phanh có tiếng rít',
            ]);

        $consultation = AiConsultation::latest('id')->first();
        $this->assertNotNull($consultation);
        $this->assertTrue($consultation->ai_response['is_fallback'] ?? false);
        $this->assertSame('Trợ lý AI tạm thời không khả dụng', $consultation->ai_response['fallback_message']);

        $response->assertRedirect(route('customer.ai.index', ['consultation_id' => $consultation->id]));

        $this->actingAs($this->customerUser1)
            ->get(route('customer.ai.show', $consultation))
            ->assertOk()
            ->assertSee('Trợ lý AI tạm thời không khả dụng')
            ->assertSee($this->brakeService->name);
    }

    public function test_customer_can_consult_more_than_five_times_without_rate_limit(): void
    {
        config([
            'services.ai.provider' => 'openai',
            'services.openai.key' => 'test-openai-key',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'summary' => 'Tóm tắt kiểm tra',
                                'possible_causes' => ['Mòn má phanh'],
                                'recommended_checks' => ['Kiểm tra phanh', 'Vệ sinh đĩa phanh'],
                                'suggested_services' => [$this->brakeService->id],
                                'severity' => 'medium',
                                'warning' => 'Kiểm tra sớm.',
                            ], JSON_UNESCAPED_UNICODE),
                        ],
                    ],
                ],
            ], 200),
        ]);

        for ($i = 1; $i <= 6; $i++) {
            $this->actingAs($this->customerUser1)
                ->post(route('customer.ai.consult'), [
                    'question' => "Lượt hỏi thứ {$i}: xe đạp phanh có tiếng rít",
                ])
                ->assertRedirect();
        }

        Http::assertSentCount(6);
    }

    public function test_customer_can_start_new_chat_and_view_only_own_history(): void
    {
        $own = AiConsultation::create([
            'customer_id' => $this->customer1->id,
            'vehicle_id' => $this->vehicle1->id,
            'question' => 'Câu hỏi lịch sử của tôi',
            'ai_response' => [
                'summary' => 'Tóm tắt của tôi',
                'possible_causes' => ['Nguyên nhân 1'],
                'recommended_checks' => ['Kiểm tra 1'],
                'suggested_services' => [],
                'severity' => 'low',
                'warning' => '',
            ],
            'created_at' => now(),
        ]);

        $other = AiConsultation::create([
            'customer_id' => $this->customer2->id,
            'vehicle_id' => $this->vehicle2->id,
            'question' => 'Câu hỏi bí mật của khách khác',
            'ai_response' => [
                'summary' => 'Tóm tắt khách khác',
                'possible_causes' => [],
                'recommended_checks' => [],
                'suggested_services' => [],
                'severity' => 'low',
                'warning' => '',
            ],
            'created_at' => now(),
        ]);

        $this->actingAs($this->customerUser1)
            ->get(route('customer.ai.index', ['new' => 1]))
            ->assertOk()
            ->assertSee('Cuộc hỏi đáp mới')
            ->assertSee('Câu hỏi lịch sử của tôi')
            ->assertDontSee('Tóm tắt của tôi');

        $this->actingAs($this->customerUser1)
            ->get(route('customer.ai.index', ['consultation_id' => $own->id]))
            ->assertOk()
            ->assertSee('Tóm tắt của tôi');

        $this->actingAs($this->customerUser1)
            ->get(route('customer.ai.index', ['consultation_id' => $other->id]))
            ->assertOk()
            ->assertDontSee('Câu hỏi bí mật của khách khác')
            ->assertDontSee('Tóm tắt khách khác');
    }

    public function test_customer_cannot_access_other_customers_consultation_or_vehicle_and_can_submit_feedback(): void
    {
        $this->actingAs($this->customerUser1)
            ->post(route('customer.ai.consult'), [
                'vehicle_id' => $this->vehicle2->id,
                'question' => 'Xe đạp phanh bị kêu',
            ])
            ->assertSessionHas('error');

        $consultation = AiConsultation::create([
            'customer_id' => $this->customer1->id,
            'vehicle_id' => $this->vehicle1->id,
            'question' => 'Đạp phanh kêu rít',
            'ai_response' => [
                'summary' => 'Mòn má phanh',
                'possible_causes' => ['Má phanh mòn'],
                'recommended_checks' => ['Kiểm tra phanh'],
                'suggested_services' => [['id' => $this->brakeService->id, 'name' => $this->brakeService->name, 'price' => 450000]],
                'severity' => 'high',
                'warning' => 'Kiểm tra ngay',
            ],
            'created_at' => now(),
        ]);

        // Khách hàng 2 không xem và không đánh giá được tư vấn của khách hàng 1
        $this->actingAs($this->customerUser2)
            ->get(route('customer.ai.show', $consultation))
            ->assertStatus(403);

        $this->actingAs($this->customerUser2)
            ->post(route('customer.ai.feedback', $consultation), [
                'feedback' => 'not_helpful',
            ])
            ->assertStatus(403);

        // Khách hàng 1 đánh giá thành công
        $this->actingAs($this->customerUser1)
            ->post(route('customer.ai.feedback', $consultation), [
                'feedback' => 'helpful',
                'comment' => 'Rất hữu ích cho tôi',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ai_consultations', [
            'id' => $consultation->id,
            'feedback' => 'helpful',
            'comment' => 'Rất hữu ích cho tôi',
        ]);
    }

    public function test_staff_can_view_recent_ai_consultation_and_confirm_adding_suggested_services(): void
    {
        AiConsultation::create([
            'customer_id' => $this->customer1->id,
            'vehicle_id' => $this->vehicle1->id,
            'question' => 'Đạp phanh có tiếng rít',
            'ai_response' => [
                'summary' => 'Nghi ngờ mòn má phanh',
                'possible_causes' => ['Má phanh mòn'],
                'recommended_checks' => ['Kiểm tra má phanh'],
                'suggested_services' => [
                    ['id' => $this->brakeService->id, 'name' => $this->brakeService->name, 'price' => 450000],
                ],
                'severity' => 'high',
                'warning' => 'Kiểm tra sớm',
            ],
            'created_at' => now(),
        ]);

        $order = RepairOrder::create([
            'code' => 'RO-202611-000099',
            'vehicle_id' => $this->vehicle1->id,
            'customer_id' => $this->customer1->id,
            'technician_id' => $this->staff->id,
            'odometer_in' => 45000,
            'fuel_level' => '1/2',
            'condition_notes' => 'Bình thường',
            'symptom_description' => 'Đạp phanh kêu',
            'status' => 'in_progress',
            'received_at' => now(),
            'started_at' => now(),
        ]);

        $this->actingAs($this->staff)
            ->get(route('staff.repair-orders.show', $order))
            ->assertOk()
            ->assertSee('Tư vấn AI gần nhất của khách / xe')
            ->assertSee($this->brakeService->name);

        $this->actingAs($this->staff)
            ->post(route('staff.repair-orders.suggested-services.add', $order), [
                'service_ids' => [$this->brakeService->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('repair_order_services', [
            'repair_order_id' => $order->id,
            'service_id' => $this->brakeService->id,
            'quantity' => 1,
            'notes' => 'Thêm từ gợi ý Trợ lý AI',
        ]);
    }
}
