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

        // 4. TẠO DỊCH VỤ (SERVICES) - PHÂN CẤP THEO HỆ THỐNG CHA & CON
        // Nhóm 1: Động cơ & Nhiên liệu
        $serviceOil = Service::create([
            'name' => 'Thay dầu động cơ & lọc dầu',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'description' => 'Xả dầu cũ, thay long đền ốc rốn xả, thay lọc dầu mới và châm dầu động cơ mới đúng dung tích',
            'price' => 200000,
            'estimated_minutes' => 30,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Súc rửa cặn buồng dầu động cơ (Engine Flush)',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'description' => 'Tuần hoàn dung dịch tẩy rửa làm sạch cặn bùn vec-ni bám trong vách máy trước khi thay dầu mới',
            'price' => 180000,
            'estimated_minutes' => 25,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Vệ sinh kim phun điện tử & buồng đốt bằng máy siêu âm',
            'category' => 'Động cơ & Nhiên liệu > Vệ sinh & Kim phun',
            'description' => 'Tháo kim phun kiểm tra lưu lượng phun, tẩy cặn carbon trong buồng đốt giúp êm máy và tiết kiệm xăng',
            'price' => 350000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Vệ sinh họng hút, bướm ga & cảm biến gió MAF',
            'category' => 'Động cơ & Nhiên liệu > Vệ sinh & Kim phun',
            'description' => 'Làm sạch muội than bám quanh bướm ga điện tử, reset thông số vị trí bướm ga về tiêu chuẩn xuất xưởng',
            'price' => 150000,
            'estimated_minutes' => 20,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Súc rửa két nước & thay nước làm mát tuần hoàn',
            'category' => 'Động cơ & Nhiên liệu > Làm mát & Dây đai',
            'description' => 'Xả sạch dung dịch làm mát cũ, xúc rửa két nước tản nhiệt và châm nước làm mát hữu cơ tuổi thọ cao',
            'price' => 250000,
            'estimated_minutes' => 40,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Thay thế dây curoa tổng & cụm tăng bi tì tự động',
            'category' => 'Động cơ & Nhiên liệu > Làm mát & Dây đai',
            'description' => 'Kiểm tra độ chùng, nứt vỡ dây curoa phụ kiện, thay mới dây curoa và bi tì định hướng',
            'price' => 300000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        // Nhóm 2: Hệ thống Phanh & An toàn
        $serviceBrake = Service::create([
            'name' => 'Bảo dưỡng hệ thống phanh 4 bánh',
            'category' => 'Hệ thống Phanh & An toàn > Bảo dưỡng & Má phanh',
            'description' => 'Vệ sinh cùm phanh, tra mỡ ắc phanh, làm sạch bề mặt đĩa phanh và má phanh',
            'price' => 450000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Láng đĩa phanh 2 bánh trước bằng máy tự động',
            'category' => 'Hệ thống Phanh & An toàn > Bảo dưỡng & Má phanh',
            'description' => 'Khắc phục tình trạng gợn sóng đĩa phanh gây rung vô lăng khi đạp phanh ở tốc độ cao',
            'price' => 300000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Thay má phanh đĩa & căn chỉnh cùm phanh',
            'category' => 'Hệ thống Phanh & An toàn > Bảo dưỡng & Má phanh',
            'description' => 'Lắp đặt má phanh đĩa mới, xịt dung dịch chống rít ồn và căn chỉnh khe hở má phanh',
            'price' => 200000,
            'estimated_minutes' => 30,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Thay dầu phanh tuần hoàn bằng máy hút chân không',
            'category' => 'Hệ thống Phanh & An toàn > Thủy lực & Dầu phanh',
            'description' => 'Xả bọt khí và thay dầu phanh DOT4 tuần hoàn trên cả 4 đường ống thủy lực phanh',
            'price' => 250000,
            'estimated_minutes' => 35,
            'status' => 'active',
        ]);

        // Nhóm 3: Hệ thống Gầm & Treo
        $serviceAlign = Service::create([
            'name' => 'Cân chỉnh góc đặt bánh xe',
            'category' => 'Hệ thống Gầm & Treo > Góc đặt & Cân lốp',
            'description' => 'Cân chỉnh độ chụm và góc camber bằng máy quang học chuyên dụng',
            'price' => 500000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Cân bằng động 4 bánh & đảo lốp định kỳ',
            'category' => 'Hệ thống Gầm & Treo > Góc đặt & Cân lốp',
            'description' => 'Dán chì cân bằng động từng bánh xe chống rung vô lăng ở dải tốc độ 80-120km/h',
            'price' => 200000,
            'estimated_minutes' => 30,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Ép thay thế cao su càng A & cao su chân máy',
            'category' => 'Hệ thống Gầm & Treo > Khung gầm & Giảm xóc',
            'description' => 'Sử dụng máy ép thủy lực thay ống lót cao su bị lão hóa nứt vỡ, triệt tiêu tiếng lục cục dưới gầm',
            'price' => 400000,
            'estimated_minutes' => 90,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Thay thế cụm giảm xóc phuộc nhún trước/sau',
            'category' => 'Hệ thống Gầm & Treo > Khung gầm & Giảm xóc',
            'description' => 'Tháo dỡ lò xo, thay phuộc nhún mới, bát bèo và đệm cao su tì lò xo',
            'price' => 350000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Bảo dưỡng & phục hồi thước lái điện',
            'category' => 'Hệ thống Gầm & Treo > Khung gầm & Giảm xóc',
            'description' => 'Khử độ rơ bạc thước lái điện, bôi mỡ bảo dưỡng thanh răng và kiểm tra motor trợ lực lái',
            'price' => 800000,
            'estimated_minutes' => 120,
            'status' => 'active',
        ]);

        // Nhóm 4: Điều hòa & Không khí
        $serviceAc = Service::create([
            'name' => 'Bảo dưỡng & nạp gas điều hòa ô tô',
            'category' => 'Điều hòa & Không khí > Gas & Dầu lạnh',
            'description' => 'Kiểm tra rò rỉ, hút chân không, nạp gas R134a và thay dầu lốc lạnh',
            'price' => 800000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Vệ sinh nội soi giàn lạnh bằng bọt sinh học',
            'category' => 'Điều hòa & Không khí > Vệ sinh & Dàn lạnh',
            'description' => 'Nội soi camera luồn vào họng gió, xịt bọt tẩy rửa khử mùi hôi nấm mốc không cần tháo taplo',
            'price' => 450000,
            'estimated_minutes' => 40,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Thay lọc gió điều hòa kháng khuẩn PM2.5',
            'category' => 'Điều hòa & Không khí > Vệ sinh & Dàn lạnh',
            'description' => 'Tháo hộp cốp phụ, vệ sinh hộp quạt gió và thay tấm lọc gió than hoạt tính mới',
            'price' => 50000,
            'estimated_minutes' => 15,
            'status' => 'active',
        ]);

        // Nhóm 5: Hệ thống Điện & Điện tử
        $serviceElectrical = Service::create([
            'name' => 'Chẩn đoán toàn diện hệ thống điện',
            'category' => 'Hệ thống Điện & Điện tử > Chẩn đoán & ECU',
            'description' => 'Đọc lỗi chuyên sâu bằng máy quét OBD-II, kiểm tra mạng CAN và cảm biến',
            'price' => 300000,
            'estimated_minutes' => 45,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Kiểm tra đo nội trở bình & thay thế ắc quy',
            'category' => 'Hệ thống Điện & Điện tử > Ắc quy & Máy phát',
            'description' => 'Kiểm tra dòng khởi động CCA bằng máy test chuyên dụng, thay ắc quy mới và xịt mỡ bảo vệ cực',
            'price' => 100000,
            'estimated_minutes' => 20,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Bảo dưỡng & thay chổi than máy phát / củ đề',
            'category' => 'Hệ thống Điện & Điện tử > Ắc quy & Máy phát',
            'description' => 'Rà cổ góp, thay chổi than và vòng bi máy phát điện đảm bảo dòng sạc ổn định cho bình ắc quy',
            'price' => 350000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        // Nhóm 6: Chăm sóc Xe & Làm đẹp
        Service::create([
            'name' => 'Vệ sinh khoang máy chuyên sâu bằng hơi nước nóng',
            'category' => 'Chăm sóc Xe & Làm đẹp > Vệ sinh & Chi tiết',
            'description' => 'Dùng máy hơi nước nhiệt độ cao làm sạch dầu mỡ an toàn cho các giắc cắm điện tử và dưỡng bóng nhựa',
            'price' => 400000,
            'estimated_minutes' => 60,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Khử mùi & diệt khuẩn ozone nội thất ô tô',
            'category' => 'Chăm sóc Xe & Làm đẹp > Vệ sinh & Chi tiết',
            'description' => 'Chạy máy sục khí ozone khử sạch mùi ẩm mốc, khói thuốc và vi khuẩn bám trong ghế nỉ, da',
            'price' => 200000,
            'estimated_minutes' => 30,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Đánh bóng hiệu chỉnh sơn 3 bước & Phủ Ceramic',
            'category' => 'Chăm sóc Xe & Làm đẹp > Đồng sơn & Phục hồi',
            'description' => 'Xóa xước xoáy mạng nhện, hiệu chỉnh độ bóng sâu và phủ lớp gốm Ceramic 9H bảo vệ bề mặt sơn',
            'price' => 2500000,
            'estimated_minutes' => 240,
            'status' => 'active',
        ]);

        // 5. TẠO PHỤ TÙNG (PARTS) & GIAO DỊCH KHO - PHÂN CẤP THEO HỆ THỐNG CHA & CON
        // Nhóm 1: Động cơ & Nhiên liệu
        $partOil = Part::create([
            'code' => 'PT-OIL-01',
            'name' => 'Dầu nhớt Castrol Magnatec 5W-30 (Can 4L)',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Castrol Việt Nam',
            'price' => 650000,
            'stock_quantity' => 20,
            'minimum_stock' => 5,
            'unit' => 'Can',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-OIL-02',
            'name' => 'Dầu nhớt Mobil 1 Advanced Fuel Economy 0W-20 (Can 4L)',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Mobil 1 Việt Nam',
            'price' => 850000,
            'stock_quantity' => 15,
            'minimum_stock' => 4,
            'unit' => 'Can',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-OIL-03',
            'name' => 'Dầu hộp số tự động Mobil ATF Multi-Vehicle (Chai 1L)',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Mobil 1 Việt Nam',
            'price' => 220000,
            'stock_quantity' => 30,
            'minimum_stock' => 8,
            'unit' => 'Chai',
            'status' => 'active',
        ]);

        $partOilFilter = Part::create([
            'code' => 'PT-FLT-01',
            'name' => 'Lọc dầu nhớt động cơ Toyota/Lexus OEM',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Denso Auto Parts',
            'price' => 120000,
            'stock_quantity' => 35,
            'minimum_stock' => 10,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-FLT-02',
            'name' => 'Lọc gió động cơ Hyundai Tucson / Kia Sportage OEM',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Mobis Hyundai',
            'price' => 180000,
            'stock_quantity' => 18,
            'minimum_stock' => 5,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-FLT-03',
            'name' => 'Lọc nhiên liệu / xăng Denso chính hãng',
            'category' => 'Động cơ & Nhiên liệu > Bôi trơn & Bộ lọc',
            'supplier' => 'Denso Auto Parts',
            'price' => 320000,
            'stock_quantity' => 10,
            'minimum_stock' => 3,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-IGN-01',
            'name' => 'Bugi Iridium Denso TT Power (Hộp 4 cái)',
            'category' => 'Động cơ & Nhiên liệu > Đánh lửa & Khởi động',
            'supplier' => 'Denso Auto Parts',
            'price' => 480000,
            'stock_quantity' => 25,
            'minimum_stock' => 6,
            'unit' => 'Hộp',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-BEL-01',
            'name' => 'Dây curoa tổng 6PK2100 Bando',
            'category' => 'Động cơ & Nhiên liệu > Làm mát & Dây đai',
            'supplier' => 'Bando Chemical',
            'price' => 350000,
            'stock_quantity' => 14,
            'minimum_stock' => 4,
            'unit' => 'Sợi',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-CLT-01',
            'name' => 'Nước làm mát động cơ pha sẵn Prestone LongLife (Can 4L)',
            'category' => 'Động cơ & Nhiên liệu > Làm mát & Dây đai',
            'supplier' => 'Prestone USA',
            'price' => 220000,
            'stock_quantity' => 20,
            'minimum_stock' => 5,
            'unit' => 'Can',
            'status' => 'active',
        ]);

        // Nhóm 2: Hệ thống Phanh & An toàn
        $partBrakePad = Part::create([
            'code' => 'PT-BRK-01',
            'name' => 'Bộ má phanh đĩa trước Brembo Ceramics',
            'category' => 'Hệ thống Phanh & An toàn > Má phanh & Guốc phanh',
            'supplier' => 'Brembo',
            'price' => 950000,
            'stock_quantity' => 12,
            'minimum_stock' => 4,
            'unit' => 'Bộ',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-BRK-02',
            'name' => 'Bộ má phanh đĩa sau Akebono Nhật Bản',
            'category' => 'Hệ thống Phanh & An toàn > Má phanh & Guốc phanh',
            'supplier' => 'Akebono Brake',
            'price' => 750000,
            'stock_quantity' => 10,
            'minimum_stock' => 4,
            'unit' => 'Bộ',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-BRK-03',
            'name' => 'Đĩa phanh trước thông gió Bosch chính hãng',
            'category' => 'Hệ thống Phanh & An toàn > Đĩa phanh & Dầu phanh',
            'supplier' => 'Bosch',
            'price' => 1200000,
            'stock_quantity' => 6,
            'minimum_stock' => 2,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-BRK-04',
            'name' => 'Dầu phanh tổng hợp Castrol Brake Fluid DOT 4 (Chai 1L)',
            'category' => 'Hệ thống Phanh & An toàn > Đĩa phanh & Dầu phanh',
            'supplier' => 'Castrol Việt Nam',
            'price' => 160000,
            'stock_quantity' => 24,
            'minimum_stock' => 6,
            'unit' => 'Chai',
            'status' => 'active',
        ]);

        // Nhóm 3: Hệ thống Gầm & Treo
        Part::create([
            'code' => 'PT-SUS-01',
            'name' => 'Rô-tuyn thanh cân bằng trước CTR Hàn Quốc',
            'category' => 'Hệ thống Gầm & Treo > Rô-tuyn & Thước lái',
            'supplier' => 'CTR Korea',
            'price' => 320000,
            'stock_quantity' => 16,
            'minimum_stock' => 4,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-SUS-02',
            'name' => 'Bộ cao su càng A dưới Toyota Camry/Corolla OEM',
            'category' => 'Hệ thống Gầm & Treo > Giảm xóc & Lò xo',
            'supplier' => 'Denso Auto Parts',
            'price' => 280000,
            'stock_quantity' => 15,
            'minimum_stock' => 5,
            'unit' => 'Bộ',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-SUS-03',
            'name' => 'Rô-tuyn lái trong / lái ngoài 555 Nhật Bản',
            'category' => 'Hệ thống Gầm & Treo > Rô-tuyn & Thước lái',
            'supplier' => 'Three Five 555',
            'price' => 420000,
            'stock_quantity' => 12,
            'minimum_stock' => 4,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-SUS-04',
            'name' => 'Cặp giảm xóc phuộc nhún trước KYB Excel-G',
            'category' => 'Hệ thống Gầm & Treo > Giảm xóc & Lò xo',
            'supplier' => 'KYB Japan',
            'price' => 2800000,
            'stock_quantity' => 4,
            'minimum_stock' => 2,
            'unit' => 'Cặp',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-TYR-01',
            'name' => 'Lốp ô tô Michelin Primacy 4 215/55R17',
            'category' => 'Hệ thống Gầm & Treo > Lốp xe & Cân mâm',
            'supplier' => 'Michelin',
            'price' => 2650000,
            'stock_quantity' => 8,
            'minimum_stock' => 4,
            'unit' => 'Quả',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-TYR-02',
            'name' => 'Van cảm biến áp suất lốp van trong Steelmate',
            'category' => 'Hệ thống Gầm & Treo > Lốp xe & Cân mâm',
            'supplier' => 'Steelmate',
            'price' => 450000,
            'stock_quantity' => 16,
            'minimum_stock' => 4,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        // Nhóm 4: Điều hòa & Không khí
        $partCabinFilter = Part::create([
            'code' => 'PT-AC-01',
            'name' => 'Lọc gió điều hòa than hoạt tính Bosch',
            'category' => 'Điều hòa & Không khí > Lọc gió & Dàn lạnh',
            'supplier' => 'Bosch',
            'price' => 280000,
            'stock_quantity' => 25,
            'minimum_stock' => 5,
            'unit' => 'Cái',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-AC-02',
            'name' => 'Bình gas lạnh R134a Dupont Suva Mỹ (Bình 13.6kg)',
            'category' => 'Điều hòa & Không khí > Gas & Dầu lốc lạnh',
            'supplier' => 'DuPont Chem',
            'price' => 1850000,
            'stock_quantity' => 5,
            'minimum_stock' => 2,
            'unit' => 'Bình',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-AC-03',
            'name' => 'Dầu bôi trơn lốc lạnh điều hòa Denso PAG 46 (Chai 250ml)',
            'category' => 'Điều hòa & Không khí > Gas & Dầu lốc lạnh',
            'supplier' => 'Denso Auto Parts',
            'price' => 220000,
            'stock_quantity' => 12,
            'minimum_stock' => 4,
            'unit' => 'Chai',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-AC-04',
            'name' => 'Chai bọt xịt vệ sinh giàn lạnh Wurth Evaporator 300ml',
            'category' => 'Điều hòa & Không khí > Lọc gió & Dàn lạnh',
            'supplier' => 'Wurth Germany',
            'price' => 280000,
            'stock_quantity' => 18,
            'minimum_stock' => 6,
            'unit' => 'Chai',
            'status' => 'active',
        ]);

        // Nhóm 5: Hệ thống Điện & Điện tử
        Part::create([
            'code' => 'PT-ELE-01',
            'name' => 'Bình ắc quy khô GS MF 12V-60Ah cọc chìm DIN60',
            'category' => 'Hệ thống Điện & Điện tử > Bình Ắc quy & Máy phát',
            'supplier' => 'GS Battery Việt Nam',
            'price' => 1450000,
            'stock_quantity' => 10,
            'minimum_stock' => 3,
            'unit' => 'Bình',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-ELE-02',
            'name' => 'Bình ắc quy Varta EFB 12V-70Ah hỗ trợ i-Stop/Start-Stop',
            'category' => 'Hệ thống Điện & Điện tử > Bình Ắc quy & Máy phát',
            'supplier' => 'Varta Batteries',
            'price' => 2300000,
            'stock_quantity' => 6,
            'minimum_stock' => 2,
            'unit' => 'Bình',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-ELE-03',
            'name' => 'Cặp bóng đèn pha LED Philips Ultinon Essential H7/H11',
            'category' => 'Hệ thống Điện & Điện tử > Đèn & Thiết bị cảm biến',
            'supplier' => 'Philips Auto',
            'price' => 1100000,
            'stock_quantity' => 14,
            'minimum_stock' => 4,
            'unit' => 'Hộp',
            'status' => 'active',
        ]);

        // Nhóm 6: Chăm sóc Xe & Thân vỏ
        Part::create([
            'code' => 'PT-WIP-01',
            'name' => 'Cặp cần gạt mưa silicon mềm Bosch Aerotwin 24/16 inch',
            'category' => 'Chăm sóc Xe & Thân vỏ > Chăm sóc & Vệ sinh',
            'supplier' => 'Bosch',
            'price' => 350000,
            'stock_quantity' => 28,
            'minimum_stock' => 6,
            'unit' => 'Cặp',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-DET-01',
            'name' => 'Dung dịch nước rửa kính đậm đặc Wurth 32ml',
            'category' => 'Chăm sóc Xe & Thân vỏ > Chăm sóc & Vệ sinh',
            'supplier' => 'Wurth Germany',
            'price' => 45000,
            'stock_quantity' => 50,
            'minimum_stock' => 10,
            'unit' => 'Tuýp',
            'status' => 'active',
        ]);

        Part::create([
            'code' => 'PT-DET-02',
            'name' => 'Chai xịt bóng sơn & chống bám nước Sonax Xtreme Ceramic 750ml',
            'category' => 'Chăm sóc Xe & Thân vỏ > Chăm sóc & Vệ sinh',
            'supplier' => 'Sonax Germany',
            'price' => 380000,
            'stock_quantity' => 12,
            'minimum_stock' => 3,
            'unit' => 'Chai',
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
        $this->call(SymptomKnowledgeBaseSeeder::class);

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
                'summary' => 'Tiếng rít chói tai khi đạp phanh thường xuất phát từ má phanh đã mòn tới gờ cảnh báo kim loại hoặc bề mặt đĩa phanh bám bụi cát.',
                'possible_causes' => [
                    'Má phanh trước đã mòn hết lớp ma sát chạm cữ cảnh báo kim loại.',
                    'Đĩa phanh bám bụi bẩn, cát đá hoặc bị xước nhẹ.',
                ],
                'recommended_checks' => [
                    'Kiểm tra độ dày má phanh 4 bánh (nên thay nếu dưới 3mm).',
                    'Vệ sinh cùm phanh, tra mỡ ắc phanh và kiểm tra bề mặt đĩa phanh.',
                ],
                'suggested_services' => [
                    [
                        'id' => $serviceBrake->id,
                        'name' => $serviceBrake->name,
                    ],
                ],
                'severity' => 'high',
                'warning' => 'Cần kiểm tra sớm để tránh làm xước hỏng đĩa phanh và đảm bảo an toàn khi phanh gấp.',
                'is_fallback' => false,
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
