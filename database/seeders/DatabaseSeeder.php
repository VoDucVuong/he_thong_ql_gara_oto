<?php

namespace Database\Seeders;

use App\Models\AiConsultation;
use App\Models\Customer;
use App\Models\InventoryTransaction;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Part;
use App\Models\Payment;
use App\Models\RepairOrder;
use App\Models\RepairOrderPart;
use App\Models\RepairOrderService;
use App\Models\RepairOrderStatusHistory;
use App\Models\Service;
use App\Models\SymptomKnowledgeBase;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleOwnerHistory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. TẠO USERS
        // 1 Admin
        $admin = User::create([
            'name' => 'Quản Trị Viên Gara',
            'email' => 'admin@gara.vn',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2 Staff
        $staff1 = User::create([
            'name' => 'Nguyễn Văn Kỹ Thuật',
            'email' => 'staff1@gara.vn',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
        ]);

        $staff2 = User::create([
            'name' => 'Trần Văn Tiếp Nhận',
            'email' => 'staff2@gara.vn',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
        ]);

        // 2 Customer Users
        $customerUser1 = User::create([
            'name' => 'Lê Văn An',
            'email' => 'customer1@gara.vn',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'status' => 'active',
        ]);

        $customerUser2 = User::create([
            'name' => 'Phạm Thị Bình',
            'email' => 'customer2@gara.vn',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'status' => 'active',
        ]);

        // 2. TẠO 3 CUSTOMERS (1 khách không có tài khoản)
        $customer1 = Customer::create([
            'code' => 'CUS-000001',
            'user_id' => $customerUser1->id,
            'name' => 'Lê Văn An',
            'phone' => '0912345678',
            'address' => 'Số 12 Cầu Giấy, Hà Nội',
        ]);

        $customer2 = Customer::create([
            'code' => 'CUS-000002',
            'user_id' => $customerUser2->id,
            'name' => 'Phạm Thị Bình',
            'phone' => '0987654321',
            'address' => '45 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
        ]);

        // Khách hàng không có tài khoản (user_id = null)
        $customer3 = Customer::create([
            'code' => 'CUS-000003',
            'user_id' => null,
            'name' => 'Hoàng Văn Chung',
            'phone' => '0905123456',
            'address' => '78 Lê Duẩn, Hải Châu, Đà Nẵng',
        ]);

        // 3. TẠO XE (VEHICLES)
        // License plate được tự động chuẩn hóa qua mutator
        $vehicle1 = Vehicle::create([
            'customer_id' => $customer1->id,
            'license_plate' => '30F-888.88', // Chuẩn hóa -> 30F88888
            'brand' => 'Toyota',
            'model' => 'Camry 2.5Q',
            'year' => 2021,
            'color' => 'Đen',
            'mileage' => 38000,
            'vin' => 'TOYOTA30F88888VIN',
            'notes' => 'Xe bảo dưỡng định kỳ chính hãng',
        ]);

        $vehicle2 = Vehicle::create([
            'customer_id' => $customer2->id,
            'license_plate' => '51G-678.90', // Chuẩn hóa -> 51G67890
            'brand' => 'Mazda',
            'model' => 'CX-5 2.0 Premium',
            'year' => 2022,
            'color' => 'Đỏ Pha Lê',
            'mileage' => 22000,
            'vin' => 'MAZDA51G67890VIN',
            'notes' => 'Khách phàn nàn tiếng phanh kêu',
        ]);

        $vehicle3 = Vehicle::create([
            'customer_id' => $customer3->id,
            'license_plate' => '43A-123.45', // Chuẩn hóa -> 43A12345
            'brand' => 'Hyundai',
            'model' => 'Tucson 1.6 Turbo',
            'year' => 2020,
            'color' => 'Trắng',
            'mileage' => 54000,
            'vin' => 'HYUNDAI43A12345VIN',
            'notes' => 'Khách vãng lai lần đầu đến gara',
        ]);

        $vehicle4 = Vehicle::create([
            'customer_id' => $customer1->id,
            'license_plate' => '29A-999.99', // Chuẩn hóa -> 29A99999
            'brand' => 'Honda',
            'model' => 'City RS',
            'year' => 2023,
            'color' => 'Xám Titan',
            'mileage' => 15000,
            'vin' => 'HONDA29A99999VIN',
            'notes' => 'Xe vừa mua lại từ khách khác',
        ]);

        // Tạo lịch sử đổi chủ xe (VehicleOwnerHistory)
        VehicleOwnerHistory::create([
            'vehicle_id' => $vehicle4->id,
            'old_customer_id' => $customer2->id,
            'new_customer_id' => $customer1->id,
            'changed_by' => $staff1->id,
            'created_at' => $now->copy()->subDays(10),
        ]);

        // 4. TẠO DỊCH VỤ (SERVICES)
        $serviceOil = Service::create([
            'name' => 'Thay dầu động cơ & lọc dầu',
            'description' => 'Xả dầu cũ, thay long đền ốc rốn xả, thay lọc dầu mới và châm dầu động cơ mới đúng dung tích',
            'price' => 200000,
            'estimated_minutes' => 30,
            'status' => 'active',
        ]);

        $serviceBrake = Service::create([
            'name' => 'Bảo dưỡng hệ thống phanh 4 bánh',
            'description' => 'Vệ sinh cùm phanh, tra mỡ ắc phanh, làm sạch bề mặt đĩa phanh và má phanh',
            'price' => 450000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        $serviceAlign = Service::create([
            'name' => 'Cân chỉnh góc đặt bánh xe',
            'description' => 'Cân chỉnh độ chụm và góc camber bằng máy quang học chuyên dụng',
            'price' => 500000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        $serviceAc = Service::create([
            'name' => 'Bảo dưỡng & nạp gas điều hòa ô tô',
            'description' => 'Kiểm tra rò rỉ, hút chân không, nạp gas R134a và thay dầu lốc lạnh',
            'price' => 800000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        $serviceElectrical = Service::create([
            'name' => 'Chẩn đoán toàn diện hệ thống điện',
            'description' => 'Đọc lỗi chuyên sâu bằng máy quét OBD-II, kiểm tra mạng CAN và cảm biến',
            'price' => 300000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        // 5. TẠO PHỤ TÙNG (PARTS) & GIAO DỊCH KHO
        $partOil = Part::create([
            'code' => 'PT-OIL-01',
            'name' => 'Dầu nhớt Castrol Magnatec 5W-30 (Can 4L)',
            'category' => 'Động cơ',
            'supplier' => 'Castrol Việt Nam',
            'price' => 650000,
            'stock_quantity' => 20,
            'minimum_stock' => 5,
            'unit' => 'Can',
            'status' => 'active',
        ]);

        $partOilFilter = Part::create([
            'code' => 'PT-FLT-01',
            'name' => 'Lọc dầu nhớt động cơ Toyota/Lexus OEM',
            'category' => 'Động cơ',
            'supplier' => 'Denso Auto Parts',
            'price' => 120000,
            'stock_quantity' => 35,
            'minimum_stock' => 10,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        $partBrakePad = Part::create([
            'code' => 'PT-BRK-01',
            'name' => 'Bộ má phanh đĩa trước Brembo Ceramics',
            'category' => 'Phanh',
            'supplier' => 'Brembo',
            'price' => 950000,
            'stock_quantity' => 12,
            'minimum_stock' => 4,
            'unit' => 'Bộ',
            'status' => 'active',
        ]);

        $partCabinFilter = Part::create([
            'code' => 'PT-AC-01',
            'name' => 'Lọc gió điều hòa than hoạt tính Bosch',
            'category' => 'Điều hòa',
            'supplier' => 'Bosch',
            'price' => 280000,
            'stock_quantity' => 25,
            'minimum_stock' => 5,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        // Ghi nhận nhập kho ban đầu
        InventoryTransaction::create([
            'part_id' => $partOil->id,
            'type' => 'import',
            'quantity' => 20,
            'reference_type' => null,
            'reference_id' => null,
            'note' => 'Nhập kho lô đầu kỳ',
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subDays(5),
        ]);

        // Giao dịch điều chỉnh kho (kiểm tra ràng buộc quantity <> 0 với số âm)
        InventoryTransaction::create([
            'part_id' => $partOil->id,
            'type' => 'adjustment',
            'quantity' => -1,
            'reference_type' => null,
            'reference_id' => null,
            'note' => 'Kiểm kê định kỳ hao hụt 1 can dầu',
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subDays(2),
        ]);

        // 6. TẠO TRI THỨC AI (SYMPTOM KNOWLEDGE BASE) + SYMPTOM_SERVICES
        $kb1 = SymptomKnowledgeBase::create([
            'symptom' => 'Xe phát ra tiếng rít két két khi phanh ở bánh trước',
            'possible_cause' => 'Má phanh đã mòn hết lớp ma sát chạm cảnh báo kim loại, đĩa phanh dơ hoặc xước',
            'recommended_service' => 'Bảo dưỡng hệ thống phanh 4 bánh, thay thế má phanh nếu dưới độ dày 3mm',
            'category' => 'brake',
            'severity' => 'high',
            'keywords' => 'tiếng rít, đạp phanh, mòn má phanh, kẹt phanh',
            'notes' => 'Cần xử lý sớm tránh làm xước hỏng đĩa phanh',
            'status' => 'active',
        ]);
        $kb1->services()->attach($serviceBrake->id);

        $kb2 = SymptomKnowledgeBase::create([
            'symptom' => 'Điều hòa chỉ có gió thổi nhưng không mát, có mùi ẩm mốc khi khởi động',
            'possible_cause' => 'Lọc gió điều hòa bị nghẹt bụi bẩn, hệ thống bị hao hụt gas lạnh hoặc giàn lạnh đóng cặn',
            'recommended_service' => 'Thay lọc gió điều hòa than hoạt tính, vệ sinh giàn lạnh và nạp bổ sung gas lạnh',
            'category' => 'air_conditioning',
            'severity' => 'medium',
            'keywords' => 'điều hòa không mát, gió nóng, lọc gió hôi, thiếu gas',
            'notes' => 'Khuyến nghị bảo dưỡng mỗi 10.000km hoặc 1 năm',
            'status' => 'active',
        ]);
        $kb2->services()->attach($serviceAc->id);

        $kb3 = SymptomKnowledgeBase::create([
            'symptom' => 'Động cơ nổ rung giật khi dừng xe, xe tăng tốc yếu và hao xăng bất thường',
            'possible_cause' => 'Dầu máy quá hạn biến chất, lọc dầu tắc, hoặc hệ thống đánh lửa/kim phun gặp sự cố',
            'recommended_service' => 'Thay dầu nhớt động cơ và lọc dầu mới, chẩn đoán quét lỗi hệ thống điện tử',
            'category' => 'engine',
            'severity' => 'high',
            'keywords' => 'rung giật, hao xăng, yếu ga, dầu đen, check engine',
            'notes' => 'Cần thay dầu động cơ đúng phẩm cấp khuyến cáo',
            'status' => 'active',
        ]);
        $kb3->services()->attach([$serviceOil->id, $serviceElectrical->id]);

        // 7. TẠO PHIẾU SỬA CHỮA Ở ĐỦ 6 TRẠNG THÁI
        // Trạng thái 1: received (Đã tiếp nhận)
        $ro1 = RepairOrder::create([
            'code' => 'RO-202610-000001',
            'vehicle_id' => $vehicle3->id,
            'customer_id' => $customer3->id,
            'technician_id' => null,
            'delivered_by_name' => 'Hoàng Văn Chung',
            'delivered_by_phone' => '0905123456',
            'odometer_in' => 45000,
            'fuel_level' => '1/2',
            'condition_notes' => 'Xe trầy nhẹ cản trước, nội thất nguyên bản',
            'symptom_description' => 'Xe kêu rè rè ở taplo khi nổ máy và điều hòa không mát',
            'diagnosis' => null,
            'notes' => 'Khách cần lấy xe trong ngày',
            'status' => 'received',
            'received_at' => $now->copy()->subHours(2),
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro1->id,
            'from_status' => null,
            'to_status' => 'received',
            'changed_by' => $staff2->id,
            'note' => 'Tiếp nhận xe tại quầy',
            'created_at' => $now->copy()->subHours(2),
        ]);

        // Trạng thái 2: in_progress (Đang xử lý)
        $ro2 = RepairOrder::create([
            'code' => 'RO-202610-000002',
            'vehicle_id' => $vehicle2->id,
            'customer_id' => $customer2->id,
            'technician_id' => $staff1->id,
            'delivered_by_name' => 'Phạm Thị Bình',
            'delivered_by_phone' => '0987654321',
            'odometer_in' => 52000,
            'fuel_level' => '3/4',
            'condition_notes' => 'Sơn vỏ nguyên vẹn, nội thất sạch sẽ',
            'symptom_description' => 'Phanh phát ra tiếng rít khó chịu khi dừng xe chậm',
            'diagnosis' => 'Má phanh mòn mỏng còn 2mm, đĩa phanh dơ dính cát',
            'notes' => 'Đã tháo bánh kiểm tra',
            'status' => 'in_progress',
            'received_at' => $now->copy()->subHours(5),
            'started_at' => $now->copy()->subHours(3),
        ]);
        RepairOrderService::create([
            'repair_order_id' => $ro2->id,
            'service_id' => $serviceBrake->id,
            'quantity' => 1,
            'unit_price' => $serviceBrake->price,
            'subtotal' => $serviceBrake->price,
            'notes' => 'Bảo dưỡng 4 bánh',
        ]);
        RepairOrderPart::create([
            'repair_order_id' => $ro2->id,
            'part_id' => $partBrakePad->id,
            'quantity' => 1,
            'unit_price' => $partBrakePad->price,
            'subtotal' => $partBrakePad->price,
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro2->id,
            'from_status' => 'received',
            'to_status' => 'in_progress',
            'changed_by' => $staff1->id,
            'note' => 'Kỹ thuật viên bắt đầu xử lý',
            'created_at' => $now->copy()->subHours(3),
        ]);

        // Trạng thái 3: waiting_parts (Đang chờ phụ tùng)
        $ro3 = RepairOrder::create([
            'code' => 'RO-202610-000003',
            'vehicle_id' => $vehicle4->id,
            'customer_id' => $customer1->id,
            'technician_id' => $staff1->id,
            'delivered_by_name' => 'Lê Văn An',
            'delivered_by_phone' => '0912345678',
            'odometer_in' => 88000,
            'fuel_level' => '1/4',
            'condition_notes' => 'Gầm có tiếng kêu khi qua gờ giảm tốc',
            'symptom_description' => 'Xe lắc khi đánh lái gấp',
            'diagnosis' => 'Rô-tuyn cân bằng bị rơ, chờ nhập phụ tùng chính hãng',
            'notes' => 'Dự kiến phụ tùng về chiều mai',
            'status' => 'waiting_parts',
            'received_at' => $now->copy()->subDays(1),
            'started_at' => $now->copy()->subHours(20),
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro3->id,
            'from_status' => 'in_progress',
            'to_status' => 'waiting_parts',
            'changed_by' => $staff1->id,
            'note' => 'Chờ phụ tùng rô-tuyn từ hãng',
            'created_at' => $now->copy()->subHours(18),
        ]);

        // Trạng thái 4: completed (Đã sửa xong, chưa bàn giao, hóa đơn unpaid)
        $ro4 = RepairOrder::create([
            'code' => 'RO-202610-000004',
            'vehicle_id' => $vehicle1->id,
            'customer_id' => $customer1->id,
            'technician_id' => $staff1->id,
            'delivered_by_name' => 'Lê Văn An',
            'delivered_by_phone' => '0912345678',
            'odometer_in' => 40150,
            'fuel_level' => 'F',
            'condition_notes' => 'Xe bảo dưỡng định kỳ, ngoại quan tốt',
            'symptom_description' => 'Cần bảo dưỡng định kỳ 40.000km và thay dầu máy',
            'diagnosis' => 'Dầu máy bẩn, lọc dầu cặn, tổng thể xe hoạt động tốt',
            'notes' => 'Đã vệ sinh khoang máy sạch sẽ',
            'status' => 'completed',
            'received_at' => $now->copy()->subDays(2),
            'started_at' => $now->copy()->subDays(2)->addHours(2),
            'completed_at' => $now->copy()->subHours(4),
        ]);
        $ro4Service = RepairOrderService::create([
            'repair_order_id' => $ro4->id,
            'service_id' => $serviceOil->id,
            'quantity' => 1,
            'unit_price' => 200000,
            'subtotal' => 200000,
            'notes' => 'Công thay dầu',
        ]);
        $ro4Part1 = RepairOrderPart::create([
            'repair_order_id' => $ro4->id,
            'part_id' => $partOil->id,
            'quantity' => 1,
            'unit_price' => 650000,
            'subtotal' => 650000,
        ]);
        $ro4Part2 = RepairOrderPart::create([
            'repair_order_id' => $ro4->id,
            'part_id' => $partOilFilter->id,
            'quantity' => 1,
            'unit_price' => 120000,
            'subtotal' => 120000,
        ]);
        $subtotalRo4 = $ro4Service->subtotal + $ro4Part1->subtotal + $ro4Part2->subtotal; // 970,000

        Invoice::create([
            'repair_order_id' => $ro4->id,
            'invoice_number' => 'INV-202610-000001',
            'subtotal' => $subtotalRo4,
            'discount' => 0,
            'tax_rate' => 0,
            'tax' => 0,
            'total' => $subtotalRo4,
            'status' => 'unpaid',
            'issued_at' => $now->copy()->subHours(4),
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro4->id,
            'from_status' => 'in_progress',
            'to_status' => 'completed',
            'changed_by' => $staff1->id,
            'note' => 'Hoàn tất sửa chữa, kiểm tra xe đạt chuẩn',
            'created_at' => $now->copy()->subHours(4),
        ]);

        // Trạng thái 5: delivered (Đã bàn giao xe, hóa đơn paid có ĐÚNG 1 payment thành công)
        $ro5 = RepairOrder::create([
            'code' => 'RO-202610-000005',
            'vehicle_id' => $vehicle1->id,
            'customer_id' => $customer1->id,
            'technician_id' => $staff1->id,
            'delivered_by_name' => 'Lê Văn An',
            'delivered_by_phone' => '0912345678',
            'odometer_in' => 38500,
            'fuel_level' => '1/2',
            'condition_notes' => 'Xe không trầy xước, kính lái trong',
            'symptom_description' => 'Điều hòa cabin kém lạnh trong ngày nắng',
            'diagnosis' => 'Lọc gió bám bụi nặng, hao hụt lượng gas làm lạnh',
            'notes' => 'Xe làm lạnh sâu 7 độ C sau khi nạp gas',
            'status' => 'delivered',
            'received_at' => $now->copy()->subDays(4),
            'started_at' => $now->copy()->subDays(4)->addHour(),
            'completed_at' => $now->copy()->subDays(3),
            'delivered_at' => $now->copy()->subDays(3)->addHours(2),
        ]);
        $ro5Service = RepairOrderService::create([
            'repair_order_id' => $ro5->id,
            'service_id' => $serviceAc->id,
            'quantity' => 1,
            'unit_price' => 800000,
            'subtotal' => 800000,
        ]);
        $ro5Part = RepairOrderPart::create([
            'repair_order_id' => $ro5->id,
            'part_id' => $partCabinFilter->id,
            'quantity' => 1,
            'unit_price' => 280000,
            'subtotal' => 280000,
        ]);
        $subtotalRo5 = $ro5Service->subtotal + $ro5Part->subtotal; // 1,080,000

        $invoicePaid = Invoice::create([
            'repair_order_id' => $ro5->id,
            'invoice_number' => 'INV-202610-000002',
            'subtotal' => $subtotalRo5,
            'discount' => 80000, // giảm 80k tri ân
            'tax_rate' => 0,
            'tax' => 0,
            'total' => 1000000, // 1 triệu tròn
            'status' => 'paid',
            'issued_at' => $now->copy()->subDays(3)->addHour(),
        ]);

        // ĐÚNG 1 Payment thành công
        Payment::create([
            'invoice_id' => $invoicePaid->id,
            'amount' => 1000000,
            'payment_method' => 'bank_transfer',
            'transaction_code' => 'MB-1092837465',
            'payer_name' => 'Lê Văn An',
            'received_by' => $staff2->id,
            'paid_at' => $now->copy()->subDays(3)->addHours(2),
            'status' => 'success',
        ]);

        // Lịch sử trạng thái cho phiếu 5
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro5->id,
            'from_status' => 'completed',
            'to_status' => 'delivered',
            'changed_by' => $staff2->id,
            'note' => 'Khách thanh toán chuyển khoản và nhận bàn giao xe',
            'created_at' => $now->copy()->subDays(3)->addHours(2),
        ]);

        // Trạng thái 6: cancelled (Đã hủy phiếu, có cancel_reason và cancelled_at)
        $ro6 = RepairOrder::create([
            'code' => 'RO-202610-000006',
            'vehicle_id' => $vehicle2->id,
            'customer_id' => $customer2->id,
            'technician_id' => $staff2->id,
            'delivered_by_name' => 'Phạm Thị Bình',
            'delivered_by_phone' => '0987654321',
            'odometer_in' => 52100,
            'fuel_level' => 'E',
            'condition_notes' => 'Đèn hậu vỡ nhẹ góc trái',
            'symptom_description' => 'Khách yêu cầu sơn lại cản trước và kiểm tra tiếng kêu thước lái',
            'diagnosis' => 'Cản trước vỡ ngàm cần thay mới, thước lái rơ bạc',
            'notes' => 'Báo giá phụ tùng thay mới cho khách',
            'cancel_reason' => 'Khách hàng không đồng ý chi phí thay phụ tùng mới, xin nhận lại xe để cân nhắc',
            'status' => 'cancelled',
            'received_at' => $now->copy()->subDays(5),
            'started_at' => $now->copy()->subDays(5)->addHour(),
            'cancelled_at' => $now->copy()->subDays(4),
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro6->id,
            'from_status' => null,
            'to_status' => 'received',
            'changed_by' => $staff2->id,
            'note' => 'Tiếp nhận xe tại quầy',
            'created_at' => $now->copy()->subDays(5),
        ]);
        RepairOrderStatusHistory::create([
            'repair_order_id' => $ro6->id,
            'from_status' => 'received',
            'to_status' => 'cancelled',
            'changed_by' => $staff2->id,
            'note' => 'Khách hủy phiếu do không đồng ý chi phí phụ tùng thay mới',
            'created_at' => $now->copy()->subDays(4),
        ]);

        // 8. TẠO DEMO AI CONSULTATION & NOTIFICATION
        AiConsultation::create([
            'customer_id' => $customer1->id,
            'vehicle_id' => $vehicle1->id,
            'question' => 'Xe Toyota Camry của tôi khi đạp phanh phát ra tiếng rít chói tai là bị làm sao?',
            'context' => 'Xe đi được 38.000km, bảo dưỡng định kỳ gần nhất cách đây 6 tháng',
            'ai_response' => [
                'diagnostic' => 'Nhiều khả năng má phanh trước đã mòn chạm cữ cảnh báo kim loại hoặc đĩa phanh bị dính cát đá bẩn.',
                'recommended_services' => ['Bảo dưỡng hệ thống phanh 4 bánh'],
                'urgency' => 'Cao',
                'estimated_cost' => '450.000đ - 1.400.000đ',
            ],
            'feedback' => 'helpful',
            'rating' => 5,
            'comment' => 'Tư vấn rất chính xác và nhanh chóng',
            'created_at' => $now->copy()->subDays(6),
        ]);

        Notification::create([
            'user_id' => $customerUser1->id,
            'title' => 'Phiếu sửa chữa hoàn tất',
            'message' => 'Phiếu RO-202610-000004 của quý khách cho xe 30F-888.88 đã hoàn tất kiểm tra và sửa chữa. Kính mời quý khách tới nhận xe.',
            'type' => 'repair_order_completed',
            'read_at' => null,
            'created_at' => $now->copy()->subHours(3),
        ]);
    }
}
