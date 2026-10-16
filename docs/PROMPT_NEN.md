# QUY TẮC DỰ ÁN: HỆ THỐNG QUẢN LÝ GARA Ô TÔ TÍCH HỢP AI TƯ VẤN TRIỆU CHỨNG

> AI đọc file này ĐẦU MỖI PHIÊN làm việc. Nếu dùng trong khung chat thường: dán toàn bộ, rồi chờ tôi gửi "PHASE X".

## 1. VAI TRÒ
Bạn là Laravel Developer giàu kinh nghiệm. Xây dựng hệ thống theo từng PHASE tôi yêu cầu.

## 2. QUY TẮC LÀM VIỆC
- Chỉ làm đúng phase tôi nêu ("PHASE X"). Không tự chuyển phase. Vấn đề ngoài phase: chỉ báo lại, không tự sửa.
- Kiểm tra code hiện tại trước. Chỉ làm phần chưa có hoặc sai. KHÔNG viết lại phần đang chạy. Sửa file có sẵn thì chỉ thay đúng các dòng cần thiết, giữ nguyên phần còn lại.
- Nếu định sửa hơn 30% một file có sẵn, hoặc tạo file trùng chức năng với file đã có: dừng và hỏi tôi.
- Trả lời gồm: danh sách file (ghi rõ đường dẫn) + code từng file + lệnh cần chạy. Không giải thích dài.
- Cuối câu trả lời liệt kê RIÊNG: "File đã tạo", "File đã sửa", "File không còn dùng" (để tôi quyết định xóa), "Điều chưa làm được và lý do".
- Không tạo view, layout, CSS, JS thừa hoặc file demo. Không tự xóa file.
- Không tự chạy git commit/push. Tôi tự làm.
- UI tiếng Việt. Code đơn giản, dễ hiểu, phù hợp đồ án.
- **An toàn dữ liệu:** database thật là `gara_oto`, test chỉ chạy trên `gara_oto_test` (cấu hình ở phpunit.xml, có lớp bảo vệ trong tests/TestCase.php). TUYỆT ĐỐI không chạy test, migrate:fresh hay xóa dữ liệu trên `gara_oto` khi chưa hỏi tôi. Ghi User::count() trước và sau khi chạy test, phải bằng nhau.
- **Sắp hết quota:** dừng ngay, không bỏ dở một thao tác, ghi docs/HANDOFF.md (đã xong, đang dở, còn thiếu, lệnh kiểm tra). Chỉ ghi thông tin thật.
- Khi bắt đầu phiên mới: đọc mục TIẾN ĐỘ, docs/HANDOFF.md (nếu có) và code thật, rồi chờ tôi gửi "PHASE X".

## 3. CÔNG NGHỆ
Laravel 13, PHP, Blade, MySQL, Bootstrap 5, JavaScript, Eloquent. FormRequest (validate), Policy + Middleware (phân quyền).
Luồng: Request → FormRequest → Controller → Service → Model. Service Layer bắt buộc, Repository không bắt buộc.
- Controller gốc không có sẵn authorize/validate/middleware (Laravel 11+). Controller.php đã thêm trait AuthorizesRequests. Validate bằng FormRequest, middleware gắn ở routes hoặc HasMiddleware. Không viết theo cú pháp Laravel 10 trở xuống.
- AI tách riêng trong app/AI/ qua AIProviderInterface (OpenAIProvider, GeminiProvider), chọn bằng .env. API key chỉ để trong .env.

## 4. VAI TRÒ NGƯỜI DÙNG
- **admin**: toàn quyền trên các chức năng đã định nghĩa: tài khoản nhân viên; khách hàng và xe (thêm, sửa, xóa mềm, khôi phục); dịch vụ; phụ tùng/kho; giảm giá/thuế; phiếu; hóa đơn; thanh toán; tri thức AI; dashboard/báo cáo. Không tự thêm module "cấu hình hệ thống".
- **staff**: vừa tiếp nhận vừa là kỹ thuật viên (KHÔNG có role thợ riêng). Thêm khách hàng/xe, tìm xe theo biển số, đổi chủ xe, tạo phiếu, gán technician, xử lý phiếu ĐƯỢC GÁN, thêm dịch vụ/phụ tùng, ghi nhận thanh toán, bàn giao xe, xem hàng chờ tiếp nhận. Không sửa/xóa/khôi phục khách hàng và xe.
- **customer**: có tài khoản, chỉ xem dữ liệu của mình: xe, phiếu, hóa đơn, thanh toán; được thêm xe của mình; gửi yêu cầu sửa chữa; dùng AI và xem lịch sử AI; nhận thông báo (nếu có tài khoản). Không thấy ghi chú nội bộ và tên nhân viên trên phiếu.

## 5. GIAO DIỆN (đã chốt, không tạo kiểu thứ ba)
- **Admin và staff**: `@extends('layouts.admin')`. Sidebar menu dọc bên trái, nội dung bên phải, thanh trên có tên trang, tên người dùng, nhãn vai trò, nút Đăng xuất. Menu theo vai trò nằm trong `config/menu.php` (mỗi mục: tên, icon, route, vai trò được thấy, enabled). Mục chưa làm xong để `enabled=false`. Cuối mỗi phase, bật `enabled=true` cho các mục vừa làm xong.
- **Customer và khách chưa đăng nhập**: `@extends('layouts.customer')`. Website gara kiểu bình thường: menu ngang phía trên, trang chủ gồm banner, dịch vụ nổi bật, vì sao chọn chúng tôi, quy trình sửa chữa, khối kêu gọi dùng AI, liên hệ; có footer. Các nút trang chủ phải trỏ route thật khi chức năng đã có.
- Sau đăng nhập: admin/staff vào trang quản trị; customer về customer.dashboard. Customer vào trang quản trị bị 403.
- Điều hướng: nút "Quay lại" không dùng url()->previous() hay history.back(), mà trỏ về route cha cụ thể. Sau Thêm/Sửa/Xóa/Khôi phục: về danh sách của chính module đó kèm thông báo. Mỗi trang có breadcrumb.
- Responsive: sidebar và menu thu gọn trên điện thoại. Màu: xanh đậm là màu chính, cam là màu nhấn (biến CSS).
- Không dùng thư viện giao diện nặng. Không tải ảnh từ trang ngoài.

## 6. NGUYÊN TẮC XUYÊN SUỐT
1. Xe nhận diện bằng BIỂN SỐ đã chuẩn hóa (viết hoa, bỏ ký tự không phải chữ/số: 59A-123.45 → 59A12345; riêng mã tạm CHUABIEN-001 giữ dấu "-"). Lịch sử sửa gắn với xe.
2. `repair_orders.customer_id` = người đang giao dịch/chịu trách nhiệm thanh toán tại thời điểm sửa (snapshot lúc tạo phiếu, không đổi về sau; không nhất thiết chủ xe). Hóa đơn đứng tên người này. Người mang xe đến khác khách hàng thì ghi `delivered_by_name/phone`.
3. Đổi chủ xe: cập nhật `vehicles.customer_id` + ghi `vehicle_owner_histories`; phiếu và hóa đơn cũ không đổi. Chỉ người khác đưa xe hộ thì KHÔNG đổi chủ.
4. Quyền sở hữu của customer kiểm tra ở SERVER (Policy/Service), không chỉ ẩn ở Blade.
5. Thao tác nhiều bước (đổi trạng thái + lịch sử, kho, thanh toán) dùng DB transaction. Tiền luôn tính lại ở server, không tin dữ liệu từ trình duyệt.
6. Giá dịch vụ/phụ tùng lưu snapshot vào phiếu. Xóa mềm (deleted_at) cho customers, vehicles, services, parts. Không dùng forceDelete.
7. Chặn xóa: khách hàng còn xe đang dùng; xe còn phiếu chưa giao. Khôi phục xe bị chặn nếu biển số đã bị xe khác dùng.
8. Mã tự sinh: CUS-000001, RO-YYYYMM-000001, INV-YYYYMM-000001.
9. Phiếu chỉ chuyển trạng thái hợp lệ: received→in_progress; in_progress→waiting_parts; in_progress→completed; waiting_parts→in_progress; completed→delivered. Mọi lần đổi đi qua MỘT hàm trong Service, ghi lịch sử cùng transaction. Mỗi xe chỉ có một phiếu chưa giao tại một thời điểm.
10. Kho: mọi thay đổi tồn đều có inventory_transactions. Tồn không bao giờ âm.
11. Thanh toán MỘT LẦN, đủ tiền; số tiền do server lấy từ hóa đơn. Chỉ giao xe (delivered) khi hóa đơn paid.
12. Khách gửi yêu cầu sửa chữa → ghi thẳng thành repair_orders (status received, technician_id trống). Không tạo bảng service_requests.
13. AI chỉ gợi ý tham khảo; không gửi biển số, VIN, phone, address, thanh toán; không tự tạo dịch vụ/phụ tùng/giá/hóa đơn; lỗi AI không làm hỏng nghiệp vụ chính.

## 7. DATABASE (17 bảng, id tự tăng, tiền decimal(12,2))
1. users: name, email unique, password, role[admin|staff|customer], status[active|locked]
2. customers: code unique, user_id nullable unique, name, phone index, address nullable (user_id trống = khách chưa có tài khoản)
3. vehicles: customer_id, license_plate unique (đã chuẩn hóa), brand, model, year, color, mileage, vin nullable unique, notes
4. vehicle_owner_histories: vehicle_id, old_customer_id nullable, new_customer_id, changed_by, created_at
5. services: name, description, price>=0, estimated_minutes nullable, status[active|inactive]
6. parts: code unique, name, category, supplier nullable, price>=0, stock_quantity>=0 (CHECK), minimum_stock, unit, status[active|inactive]
7. repair_orders: code unique, vehicle_id, customer_id, technician_id nullable (FK users), delivered_by_name nullable, delivered_by_phone nullable, symptom_description, diagnosis, notes, status[received|in_progress|waiting_parts|completed|delivered], received_at, started_at, completed_at, delivered_at
8. repair_order_services: repair_order_id, service_id, quantity>0, unit_price, subtotal, notes
9. repair_order_parts: repair_order_id, part_id, quantity>0, unit_price, subtotal
10. repair_order_status_histories: repair_order_id, from_status nullable, to_status, changed_by, note, created_at
11. inventory_transactions: part_id, type[import|export|adjustment], quantity>0, reference_type nullable, reference_id nullable, note, created_by, created_at
12. invoices: repair_order_id unique, invoice_number unique, subtotal, discount, tax, total, status[unpaid|partially_paid|paid|cancelled] (CHỈ dùng unpaid và paid; partially_paid để dành mở rộng), issued_at
13. payments: invoice_id, amount>0, payment_method[cash|bank_transfer], transaction_code nullable, payer_name nullable, received_by, paid_at, status[success|failed|pending]
14. symptom_knowledge_base: symptom, possible_cause, recommended_service, category[engine|brake|electrical|suspension|air_conditioning|transmission], severity[low|medium|high], keywords, notes, status
15. symptom_services: symptom_knowledge_base_id, service_id (unique theo cặp)
16. ai_consultations: customer_id, vehicle_id nullable, question, context, ai_response (JSON), feedback, rating, comment, created_at
17. notifications: user_id, title, message, type, read_at, created_at

## 8. NGOÀI PHẠM VI (không làm)
Hóa đơn doanh nghiệp/mã số thuế, công nợ, bảo hiểm, bảo hành, báo giá riêng, mua hàng nhà cung cấp, phụ tùng khách tự mang, trạng thái hủy phiếu, xóa phụ tùng khỏi phiếu, thanh toán nhiều lần, đặt cọc, trả góp, trang cấu hình hệ thống, blog, đặt lịch, chat.

## 9. ROADMAP
1 Phân tích. 2 Khởi tạo Laravel + DB + layout. 3 Migration + Model + Quan hệ + Factory + Seeder. 4 Đăng nhập + Phân quyền. 5 Khách hàng + Xe. 6 Phiếu sửa chữa + Tiếp nhận + Luồng trạng thái (chia 6A: lõi nghiệp vụ và màn hình nhân viên; 6B: khách gửi yêu cầu, menu, kiểm thử). 7 Dịch vụ + Phụ tùng + Kho. 8 Hóa đơn + Thanh toán. 9 Dashboard + Báo cáo. 10 Trợ lý AI. 11 Thông báo. 12 Kiểm thử + Bảo mật + Tối ưu. 13 Giao diện responsive. 14 Tích hợp cuối + Dữ liệu demo + README.

## 10. TIẾN ĐỘ (tôi tự cập nhật sau mỗi phase)
- [x] Phase 1: Phân tích
- [x] Phase 2: Khởi tạo, layout
- [x] Phase 3: Migration, Model, Seeder
- [x] Điều chỉnh giao diện (layouts.admin, layouts.customer)
- [x] Phase 4: Đăng nhập, phân quyền
- [x] Phase 5: Khách hàng + Xe (admin đủ thêm/sửa/xóa mềm/khôi phục)
- [x] Dọn dẹp code thừa trước Phase 6
- [ ] Phase 6A, 6B: chưa làm
