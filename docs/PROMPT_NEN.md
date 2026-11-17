# VAI TRÒ
Bạn là Laravel Developer giàu kinh nghiệm. Xây dựng "Hệ thống quản lý gara ô tô tích hợp AI tư vấn triệu chứng" theo từng PHASE tôi yêu cầu.

# QUY TẮC LÀM VIỆC
- Chỉ làm đúng phase tôi nêu ("PHASE X"). Không tự chuyển phase. Vấn đề ngoài phase: chỉ báo lại, không tự sửa.
- Kiểm tra code hiện tại trước. Ưu tiên sửa, không viết lại phần đang chạy.
- Trả lời: danh sách file mới/sửa (ghi rõ đường dẫn) + code từng file + lệnh cần chạy. Không giải thích dài.
- UI tiếng Việt. Code đơn giản, dễ hiểu, phù hợp đồ án.

# CÔNG NGHỆ
Laravel, PHP, Blade, MySQL, Bootstrap, JavaScript, Eloquent. FormRequest (validate), Policy + Middleware (phân quyền).
Luồng: Request → FormRequest → Controller → Service → Model. Service Layer bắt buộc, Repository không bắt buộc.
AI tách riêng trong app/AI/ qua AIProviderInterface (OpenAIProvider, GeminiProvider), chọn bằng .env. API key chỉ để trong .env.
Bảo mật: mật khẩu Bcrypt (cost 12), CSRF, chống XSS (Blade escape {{ }}), chống SQL Injection (Eloquent/binding).

# VAI TRÒ NGƯỜI DÙNG
- admin: toàn quyền trên các chức năng đã định nghĩa: tài khoản nhân viên, khách hàng/xe, dịch vụ, phụ tùng/kho (nhập kho, điều chỉnh, xem lịch sử kho), giảm giá/thuế trên hóa đơn, phiếu, hóa đơn, thanh toán, tri thức AI, dashboard/báo cáo. Admin cũng thao tác được mọi việc của staff trên phiếu/hóa đơn/thanh toán. Không tự thêm module "cấu hình hệ thống" (thuế mặc định để trong config/garage.php, không có trang cấu hình).
- staff: vừa tiếp nhận vừa là kỹ thuật viên (KHÔNG có role thợ riêng). Thêm khách hàng/xe, tìm xe theo biển số, đổi chủ xe, tạo phiếu, gán technician, xử lý phiếu ĐƯỢC GÁN, thêm/xóa dịch vụ và phụ tùng trong phiếu, hủy phiếu, ghi nhận thanh toán, bàn giao xe, xem hàng chờ tiếp nhận, xem tư vấn AI của khách/xe.
- customer: có tài khoản, chỉ xem dữ liệu của mình: xe, phiếu, hóa đơn (xem/in), thanh toán; được thêm xe của mình; sửa thông tin liên hệ; gửi yêu cầu sửa chữa; dùng AI và xem lịch sử AI; nhận thông báo.

# NGUYÊN TẮC XUYÊN SUỐT
1. Xe nhận diện bằng biển số đã chuẩn hóa. Lịch sử sửa gắn với xe.
2. repair_orders.customer_id = người đang giao dịch/chịu trách nhiệm thanh toán tại thời điểm sửa (không nhất thiết chủ xe). Hóa đơn đứng tên người này. Người giao xe hộ chỉ ghi delivered_by_name/phone.
3. Quyền sở hữu của customer kiểm tra ở SERVER (Policy/Service), không chỉ ẩn ở Blade.
4. Thao tác nhiều bước (đổi trạng thái + lịch sử, kho, hủy phiếu, thanh toán) dùng DB transaction + lockForUpdate khi đụng tồn kho/hóa đơn. Tiền luôn tính lại ở server.
5. Giá dịch vụ/phụ tùng lưu snapshot vào phiếu. Xóa mềm (deleted_at) cho customers, vehicles, services, parts.
6. Mã tự sinh: CUS-000001, RO-YYYYMM-000001, INV-YYYYMM-000001.
7. Trạng thái cuối delivered và cancelled: khóa phiếu, không sửa/thêm/xóa gì nữa.

# DATABASE (17 bảng, id tự tăng, tiền decimal(12,2))
1 users: name, email unique, password, role[admin|staff|customer], status[active|locked]
2 customers: code unique, user_id nullable unique, name, phone index, address nullable (user_id trống = khách chưa có tài khoản)
3 vehicles: customer_id, license_plate unique (đã chuẩn hóa), brand, model, year, color, mileage, vin nullable unique, notes
4 vehicle_owner_histories: vehicle_id, old_customer_id nullable, new_customer_id, changed_by, created_at
5 services: name, description, price>=0, estimated_minutes nullable, status[active|inactive]
6 parts: code unique, name, category, supplier nullable, price>=0, stock_quantity>=0 (CHECK), minimum_stock, unit, status[active|inactive]
7 repair_orders: code unique, vehicle_id, customer_id, technician_id nullable (FK users), delivered_by_name nullable, delivered_by_phone nullable, odometer_in unsigned int nullable, fuel_level enum[E|1/4|1/2|3/4|F] nullable, condition_notes nullable, symptom_description, diagnosis, notes, cancel_reason nullable, status[received|in_progress|waiting_parts|completed|delivered|cancelled], received_at, started_at, completed_at, delivered_at, cancelled_at
   (odometer_in/fuel_level/condition_notes nullable ở DB vì phiếu khách gửi từ web chưa có; bắt buộc kiểm tra ở Service khi chuyển received→in_progress)
8 repair_order_services: repair_order_id, service_id, quantity>0, unit_price, subtotal, notes
9 repair_order_parts: repair_order_id, part_id, quantity>0, unit_price, subtotal
10 repair_order_status_histories: repair_order_id, from_status nullable, to_status, changed_by, note, created_at
11 inventory_transactions: part_id, type[import|export|adjustment], quantity (CHECK quantity<>0; import/export luôn dương, adjustment có dấu: + tăng, − giảm), reference_type nullable, reference_id nullable, note, created_by, created_at
12 invoices: repair_order_id unique, invoice_number unique, subtotal, discount, tax_rate decimal(5,2) default 0, tax (số tiền), total, status[unpaid|partially_paid|paid|cancelled] (CHỈ dùng unpaid và paid; partially_paid/cancelled để dành mở rộng), issued_at
   Công thức: tax = (subtotal − discount) × tax_rate / 100; total = subtotal − discount + tax
13 payments: invoice_id, amount>0, payment_method[cash|bank_transfer], transaction_code nullable, payer_name nullable, received_by, paid_at, status[success|failed|pending]
14 symptom_knowledge_base: symptom, possible_cause, recommended_service, category[engine|brake|electrical|suspension|air_conditioning|transmission], severity[low|medium|high], keywords, notes, status
15 symptom_services: symptom_knowledge_base_id, service_id (unique theo cặp)
16 ai_consultations: customer_id, vehicle_id nullable, question, context, ai_response (JSON), feedback[helpful|not_helpful] nullable, comment nullable, created_at
17 notifications: user_id, title, message, type, read_at, created_at

# NGOÀI PHẠM VI
Hóa đơn doanh nghiệp/mã số thuế, công nợ, bảo hiểm, bảo hành, báo giá riêng, mua hàng nhà cung cấp, phụ tùng khách tự mang, thanh toán nhiều lần, đặt cọc, trả góp, trang cấu hình hệ thống.

# ROADMAP
1 Phân tích (xong). 2 Khởi tạo Laravel + DB + layout. 3 Migration + Model + Quan hệ + Factory + Seeder. 4 Đăng nhập + Phân quyền. 5 Khách hàng + Xe. 6 Phiếu sửa chữa + Tiếp nhận + Luồng trạng thái (gồm hủy phiếu). 7 Dịch vụ + Phụ tùng + Kho. 8 Hóa đơn + Thanh toán. 9 Dashboard + Báo cáo. 10 Trợ lý AI. 11 Thông báo. 12 Kiểm thử + Bảo mật + Tối ưu. 13 Giao diện responsive. 14 Tích hợp cuối + Dữ liệu demo + README.

Hãy trả lời "OK" rồi chờ tôi gửi "PHASE X".
PHASE 2: Khởi tạo Laravel + DB + layout.
Làm: tạo dự án Laravel, cấu hình .env.example (MySQL, timezone Asia/Ho_Chi_Minh, locale vi, BCRYPT_ROUNDS=12), tạo thư mục app/Services, app/AI, app/Policies, config/garage.php (default_tax_rate), layout Blade (Bootstrap) có navbar và vùng hiển thị thông báo lỗi/thành công, trang chủ tạm.
Không làm: migration, đăng nhập.
Xong khi: php artisan serve chạy, mở được trang chủ tiếng Việt.
Commit: chore: init laravel project and base layout
PHASE 3: Migration + Model + Quan hệ + Factory + Seeder.
Làm:
- Migration đủ 17 bảng đúng cột/kiểu/ràng buộc ở mục DATABASE (khóa ngoại, index trên license_plate/status/created_at/phone, unique, CHECK stock>=0, CHECK inventory quantity<>0, softDeletes cho 4 bảng).
- Model + quan hệ Eloquent + fillable + cast (JSON, ngày).
- vehicles.license_plate: tạo mutator chuẩn hóa (viết hoa, bỏ ký tự không phải chữ/số: 59A-123.45 → 59A12345) và hàm Vehicle::findByPlate().
- Service sinh mã CUS/RO/INV.
- Factory + Seeder demo: 1 admin, 2 staff, 3 customer (1 khách không có tài khoản), xe, dịch vụ, phụ tùng, tri thức + symptom_services, phiếu ở đủ 6 trạng thái (kể cả cancelled có cancel_reason), phiếu có odometer_in/fuel_level/condition_notes, hóa đơn paid có đúng 1 payment.
Xong khi: php artisan migrate:fresh --seed chạy sạch, tinker lấy được quan hệ.
Commit: feat: add database schema, models and seeders
PHASE 4: Đăng nhập + Phân quyền.
Làm: đăng nhập/đăng xuất, customer tự đăng ký, đổi mật khẩu, customer sửa thông tin liên hệ (tên, SĐT, địa chỉ), middleware phân quyền theo role, tài khoản locked không đăng nhập được (báo "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên"), chuyển về trang chủ đúng role. Admin quản lý tài khoản staff (thêm, sửa, khóa/mở khóa). Khi customer đăng ký, nếu số điện thoại trùng một customers chưa có user_id thì nối hồ sơ cũ vào tài khoản mới.
Không làm: nghiệp vụ gara.
Xong khi: 3 role đăng nhập vào đúng khu vực, vào trang của role khác bị chặn (403).
Commit: feat: add authentication and role authorization
PHASE 5: Khách hàng + Xe.
Làm:
- Staff thêm khách hàng (không cần tài khoản) và xe. Admin sửa/ẩn khách hàng và xe.
- Tìm xe theo biển số (chuẩn hóa khi lưu và khi tìm). Hiển thị xe, khách hàng hiện tại, hãng/mẫu/màu, lịch sử sửa cũ để nhân viên đối chiếu với xe thật.
- Đổi chủ xe (staff/admin): cập nhật vehicles.customer_id + ghi vehicle_owner_histories; phiếu/hóa đơn cũ không đổi. Chủ mới trùng chủ hiện tại thì báo không thay đổi. Chỉ người khác đưa xe hộ thì KHÔNG đổi chủ.
- Biển số trùng do xe cũ đã thanh lý: admin đổi biển số bản ghi cũ để nhả biển số. Xe chưa có biển: dùng mã tạm CHUABIEN-001, CHUABIEN-002... (Service tự sinh số tiếp theo).
- Customer xem xe của mình và được thêm xe: biển số đã tồn tại thuộc người khác thì từ chối, báo liên hệ gara; không sửa biển số/xóa xe đã có phiếu.
Xong khi: gõ 59a 123 45 / 59A-123.45 / 59A12345 đều ra cùng một xe; không tạo được biển trùng; customer không xem được xe người khác.
Commit: feat: customer and vehicle module with plate normalization
PHASE 6: Phiếu sửa chữa + Tiếp nhận + Luồng trạng thái.
Làm:
- Tiếp nhận (staff): biển số → tìm xe → tạo phiếu. Chưa có xe thì dùng chức năng Phase 5 tạo khách hàng/xe rồi tạo phiếu. Bắt buộc nhập odometer_in, fuel_level, condition_notes và mô tả yêu cầu. Người mang xe khác khách hàng: ghi delivered_by_name/phone. Có thể gán technician ngay khi tạo.
- Customer gửi yêu cầu: chọn xe của mình + nhập triệu chứng → tạo trực tiếp repair_orders (status received, technician_id trống, 3 trường tiếp nhận để trống). KHÔNG tạo bảng service_requests.
- Staff xem "hàng chờ tiếp nhận" (received, chưa technician), mở phiếu, bổ sung odometer_in/fuel_level/condition_notes và gán technician (tự nhận hoặc gán đồng nghiệp).
- Chuyển trạng thái chỉ hợp lệ: received→in_progress (phải đủ odometer_in, fuel_level, condition_notes và đã có technician); in_progress→waiting_parts; waiting_parts→in_progress; in_progress→completed (chỉ technician được gán hoặc admin); completed→delivered; received/in_progress/waiting_parts→cancelled (bắt buộc cancel_reason, ghi cancelled_at). Kiểm tra trong Service, không chỉ ẩn nút.
- Mỗi lần đổi: cập nhật status + tạo history trong cùng transaction. Phiếu mới có history đầu (from_status null). Ghi started_at/completed_at/delivered_at/cancelled_at.
- delivered và cancelled là trạng thái cuối: khóa phiếu hoàn toàn.
- Staff chỉ sửa phiếu được gán; admin sửa mọi phiếu; customer chỉ xem phiếu của mình kèm lịch sử trạng thái.
- Hạng mục phát sinh: nhân viên ghi vào notes việc khách hàng trên phiếu đã đồng ý (không phải người giao xe).
Lưu ý: điều kiện completed (có dịch vụ/phụ tùng) và hoàn kho khi hủy làm ở Phase 7 (ở Phase 6 hủy phiếu chỉ làm phần trạng thái + lý do, để TODO gọi InventoryService); tạo hóa đơn và điều kiện delivered làm ở Phase 8.
Xong khi: nhảy sai bước bị từ chối; hủy không có lý do bị từ chối; mỗi lần đổi có 1 dòng history; staff không sửa được phiếu của người khác.
Commit: feat: implement repair order intake and state flow
PHASE 7: Dịch vụ + Phụ tùng + Kho.
Làm:
- Admin CRUD dịch vụ và phụ tùng (ẩn mềm). Staff xem danh mục.
- Nhập kho (admin): tăng stock + inventory_transactions(import), trong transaction.
- Điều chỉnh kho (admin): bắt buộc note, ghi inventory_transactions(adjustment, quantity có dấu).
- Admin xem lịch sử inventory_transactions, lọc theo phụ tùng/loại/khoảng ngày.
- Thêm/xóa dịch vụ trong phiếu: chỉ khi phiếu in_progress và là phiếu được gán (hoặc admin). Thêm: lưu unit_price lúc thêm.
- Thêm phụ tùng vào phiếu (chỉ phiếu in_progress, được gán hoặc admin): transaction → lock dòng part → kiểm tra stock đủ → lưu part vào phiếu với giá hiện tại → trừ stock → ghi inventory_transactions(export, reference là phiếu). Không đủ: rollback, báo "Không đủ tồn kho", staff có thể chuyển phiếu sang waiting_parts.
- Xóa phụ tùng khỏi phiếu (chỉ khi in_progress): transaction → lock dòng part → cộng lại stock → ghi inventory_transactions(adjustment dương, note lý do + mã phiếu, giữ nguyên log export cũ) → xóa dòng repair_order_parts. Khác trạng thái in_progress thì báo "Chỉ được phép xóa phụ tùng khi phiếu đang ở trạng thái Đang sửa".
- Hủy phiếu (nối vào Phase 6): trong transaction hoàn toàn bộ phụ tùng của phiếu bằng cách trên, rồi đóng phiếu, không sinh hóa đơn.
- Cảnh báo cho admin khi stock_quantity <= minimum_stock. Stock không bao giờ âm.
- Chặn chuyển completed nếu phiếu chưa có dịch vụ hoặc phụ tùng. Sau completed không thêm/sửa/xóa dịch vụ, phụ tùng.
Xong khi: thêm phụ tùng thì tồn giảm đúng và có giao dịch xuất kho; xóa phụ tùng/hủy phiếu thì tồn hoàn đủ; không đủ hàng thì tồn không đổi; không có tồn âm.
Commit: feat: services, parts and inventory management
PHASE 8: Hóa đơn + Thanh toán.
Làm:
- Khi phiếu chuyển completed: tự tạo Invoice trong cùng transaction (subtotal = tổng dịch vụ + tổng phụ tùng, tính lại từ DB; tax_rate lấy từ config/garage.php default_tax_rate), status unpaid.
- Chỉ admin chỉnh discount và tax_rate khi hóa đơn còn unpaid; server tính lại tax và total (total = subtotal − discount + tax). Hỗ trợ giảm giá 100%.
- Thanh toán MỘT LẦN, đủ tiền (staff/admin): hệ thống tự lấy amount = total từ hóa đơn (không nhận số tiền từ client). Chọn payment_method, nhập payer_name nếu người trả hộ. Trong transaction: khóa invoice (lockForUpdate) → kiểm tra còn unpaid → lưu payment (amount = total, received_by, paid_at, status success) → invoice = paid. Hóa đơn đã paid thì từ chối thanh toán lại.
- Bàn giao xe: chỉ chuyển delivered khi invoice = paid, báo "Hóa đơn chưa được thanh toán đủ. Không thể bàn giao xe" nếu chưa. Sau delivered phiếu bị khóa.
- Customer xem và in hóa đơn, thanh toán của mình.
Không làm: thanh toán nhiều lần, đặt cọc.
Xong khi: bấm thanh toán hai lần chỉ ghi một payment; hóa đơn chưa paid thì không giao xe được; số tiền không sửa được từ trình duyệt.
Commit: feat: invoice and one-time payment
PHASE 9: Dashboard + Báo cáo (admin).
Làm: doanh thu theo ngày/tuần/tháng (chỉ hóa đơn paid, theo paid_at của payment), cơ cấu doanh thu tiền công dịch vụ vs tiền phụ tùng, số xe/phiếu tiếp nhận, số phiếu theo trạng thái (kể cả cancelled), top dịch vụ và top phụ tùng dùng nhiều, phụ tùng tồn thấp, lọc theo khoảng ngày. Dùng with/withCount/selectRaw, phân trang, tránh N+1.
Xong khi: số liệu khớp dữ liệu seed; staff/customer không vào được.
Commit: feat: admin dashboard and reports
PHASE 10: Trợ lý AI.
Làm:
- Admin CRUD symptom_knowledge_base và symptom_services.
- Luồng: customer nhập triệu chứng (+ chọn xe) → kiểm tra rate limit → chuẩn hóa, tìm từ khóa trong knowledge base → tạo context → AIProviderInterface (OpenAIProvider/GeminiProvider chọn bằng .env, timeout 10 giây) → kiểm tra JSON → lưu ai_consultations → hiển thị.
- Giới hạn 5 lượt hỏi/giờ/tài khoản (RateLimiter/Cache). Vượt: báo "Bạn đã vượt quá số lượt hỏi cho phép trong giờ. Vui lòng quay lại sau", không gọi API.
- CHỈ gửi AI: triệu chứng, brand/model/year, bản ghi tri thức phù hợp, tên dịch vụ liên quan. KHÔNG gửi biển số, VIN, phone, address, thanh toán, tên khách.
- AI trả JSON: summary, possible_causes, recommended_checks, suggested_services, severity, warning. Validate cấu trúc trước khi hiển thị.
- suggested_services lấy từ symptom_services (dịch vụ thật), không dùng chữ AI tự viết. AI không được tự tạo dịch vụ, phụ tùng, giá, hóa đơn.
- Staff xem tư vấn gần nhất của khách/xe khi xử lý phiếu và tự tích chọn, xác nhận trước khi thêm dịch vụ gợi ý vào phiếu.
- AI lỗi/timeout/JSON sai: ghi log (laravel.log), hiện thông báo "Trợ lý AI tạm thời không khả dụng" + dữ liệu tĩnh từ symptom_knowledge_base đã tìm được (fallback), không ảnh hưởng nghiệp vụ chính. Luôn hiện: "Kết quả AI chỉ mang tính tham khảo, cần kiểm tra thực tế tại gara."
- Customer xem lịch sử, đánh giá: feedback [helpful|not_helpful] + comment.
Xong khi: tắt mạng/sai key thì hệ thống vẫn chạy và hiện fallback; payload gửi AI không chứa dữ liệu nhạy cảm; lượt thứ 6 trong giờ bị chặn.
Commit: feat: add AI symptom consultation
PHASE 11: Thông báo (chức năng bổ sung).
Làm: tạo notification cho customer khi trạng thái phiếu đổi (kể cả completed "xe sẵn sàng bàn giao" và cancelled). Khách hàng chưa có tài khoản (customers.user_id trống) thì không tạo thông báo. Tạo SAU khi transaction commit, bọc try/catch, lỗi chỉ ghi log, không rollback phiếu. Chuông thông báo + đánh dấu đã đọc.
Xong khi: cố ý làm lỗi notification thì trạng thái phiếu vẫn đổi thành công.
Commit: feat: add notifications
PHASE 12: Kiểm thử + Bảo mật + Tối ưu.
Làm: viết test cho: chuẩn hóa biển số, đổi trạng thái sai thứ tự, chuyển in_progress thiếu odometer/fuel/technician bị từ chối, tồn kho âm, xóa phụ tùng và hủy phiếu hoàn kho đủ, thanh toán hai lần cho cùng một hóa đơn, customer xem dữ liệu người khác, customer thêm xe trùng biển số của người khác bị từ chối, đổi chủ xe không đổi customer của phiếu cũ, rate limit AI 5 lượt/giờ. Rà CSRF, XSS, mass assignment, Policy mọi route, mật khẩu băm, API key không lộ. Tối ưu N+1, thêm index còn thiếu (license_plate, status, created_at).
Xong khi: php artisan test xanh; migrate:fresh --seed chạy sạch.
Commit: test: add core tests and security review
PHASE 13: Giao diện responsive.
Làm: rà toàn bộ giao diện cho máy tính/tablet/điện thoại (bảng cuộn ngang, form dễ bấm), thông báo lỗi tiếng Việt rõ ràng, 6 trạng thái phiếu có màu phân biệt, trang in hóa đơn gọn. Không đổi nghiệp vụ.
Commit: style: responsive UI
PHASE 14: Tích hợp cuối + Dữ liệu demo + README.
Làm: rà lại toàn luồng từ tiếp nhận đến giao xe và nhánh hủy phiếu, cập nhật seeder demo, viết README.md (cài đặt, tài khoản demo, cấu hình .env, danh sách chức năng, sơ đồ luồng), tài liệu API chỉ nếu dự án có API. Liệt kê kịch bản demo 5 bước.
Commit: docs: update README and demo data