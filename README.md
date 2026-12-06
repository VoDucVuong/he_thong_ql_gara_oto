# Hệ Thống Quản Lý Gara Ô Tô Tích Hợp Trợ Lý AI

Ứng dụng web quản lý quy trình tiếp nhận, sửa chữa, kho phụ tùng, hóa đơn thanh toán một lần và tư vấn triệu chứng xe bằng Trí tuệ nhân tạo (AI) dành cho gara ô tô.

---

## 1. Công nghệ sử dụng

- **Backend:** PHP `^8.3`, Laravel `^13.17`
- **Database:** MySQL (hỗ trợ SQLite cho môi trường test)
- **Frontend:** Blade Templates, Bootstrap 5.3, Bootstrap Icons
- **AI Provider:** Google Gemini API / OpenAI API (tùy chọn qua `.env`, có cơ chế fallback về cơ sở tri thức nội bộ)
- **Testing:** PHPUnit `^12.5`

---

## 2. Hướng dẫn cài đặt

### Yêu cầu môi trường
- PHP >= 8.3 (bật các extension: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`)
- Composer
- MySQL >= 8.0 hoặc MariaDB

### Các bước cài đặt

```bash
# 1. Clone dự án
git clone <url-repository-cua-ban>
cd htql_garaoto

# 2. Cài đặt thư viện PHP
composer install

# 3. Tạo file cấu hình môi trường
cp .env.example .env

# 4. Tạo APP_KEY
php artisan key:generate

# 5. Tạo database MySQL tên `gara_oto` rồi chạy migration & seeder dữ liệu mẫu
php artisan migrate:fresh --seed

# 6. Khởi động server phát triển
php artisan serve
```

Truy cập ứng dụng tại: `http://127.0.0.1:8000`

---

## 3. Cấu hình `.env`

Các biến môi trường quan trọng trong file `.env` (xem mẫu tại [`.env.example`](.env.example)):

```env
APP_NAME="Gara Auto"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Ho_Chi_Minh
APP_URL=http://localhost:8000
APP_LOCALE=vi

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gara_oto
DB_USERNAME=root
DB_PASSWORD=

# Cấu hình Trợ lý AI (gemini hoặc openai)
AI_PROVIDER=gemini
AI_TIMEOUT=10
GEMINI_API_KEY=your_gemini_api_key_here
OPENAI_API_KEY=
```

> **Lưu ý bảo mật:** File `.env` đã được khai báo trong `.gitignore` nên không bị đẩy lên Git. API key chỉ được đọc ở backend (`config/services.php`) và không bao giờ lộ ra trình duyệt. Nếu chưa cấu hình API key hoặc mất mạng, hệ thống tự động chuyển sang chế độ **fallback** từ bảng tri thức `symptom_knowledge_base`.

---

## 4. Tài khoản demo

Sau khi chạy `php artisan migrate:fresh --seed`, hệ thống tạo sẵn các tài khoản mẫu (mật khẩu chung: **`password`**):

| Vai trò | Email | Mật khẩu | Ghi chú |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@gara.vn` | `password` | Toàn quyền quản trị, báo cáo, chiết khấu/VAT, tri thức AI |
| **Staff (Kỹ thuật viên)** | `staff1@gara.vn` | `password` | Tiếp nhận xe, nhận phiếu, sửa chữa, thanh toán |
| **Staff (Tiếp nhận)** | `staff2@gara.vn` | `password` | Tiếp nhận xe, tra cứu khách/xe, thu tiền, bàn giao |
| **Customer 1** | `customer1@gara.vn` | `password` | Khách hàng Lê Văn An (có 2 xe & phiếu sửa chữa mẫu) |
| **Customer 2** | `customer2@gara.vn` | `password` | Khách hàng Phạm Thị Bình (có xe & phiếu mẫu) |

---

## 5. Danh sách chức năng

### Quản trị viên (Admin)
- **Dashboard & Báo cáo doanh thu:** Doanh thu theo ngày/tuần/tháng (tính theo hóa đơn đã thanh toán), cơ cấu tiền công vs phụ tùng, thống kê phiếu theo 6 trạng thái, top dịch vụ/phụ tùng, cảnh báo tồn kho thấp, lọc theo khoảng ngày.
- **Quản lý Nhân sự, Khách hàng & Xe:** Tạo/sửa/khóa tài khoản Staff; quản lý khách hàng, xe (chuẩn hóa biển số tự động, chuyển chủ sở hữu giữ nguyên lịch sử phiếu cũ).
- **Quản lý Dịch vụ, Phụ tùng & Kho:** CRUD dịch vụ, phụ tùng; nhập kho & điều chỉnh tồn kho có ghi nhận lịch sử `inventory_transactions`.
- **Quản lý Phiếu sửa chữa & Hóa đơn:** Theo dõi toàn bộ phiếu, chuyển trạng thái, chỉnh sửa chiết khấu (`discount`) và thuế VAT (`tax_rate`) khi hóa đơn chưa thanh toán, in hóa đơn A4.
- **Quản lý Tri thức AI (`symptom_knowledge_base`):** CRUD 29+ mẫu triệu chứng gắn với các dịch vụ thực tế của gara.

### Nhân viên / Kỹ thuật viên (Staff)
- **Tiếp nhận & Hàng chờ:** Tra cứu xe theo biển số, tạo phiếu tiếp nhận mới (kiểm tra ODO, mức nhiên liệu, tình trạng xe), nhận xử lý phiếu từ hàng chờ.
- **Xử lý sửa chữa:** Chẩn đoán, xem gợi ý từ Trợ lý AI của khách để tích chọn thêm dịch vụ vào phiếu, thêm/xóa phụ tùng (tự động trừ/hoàn kho trong transaction).
- **Thanh toán & Bàn giao:** Thu tiền một lần theo đúng tổng hóa đơn (`lockForUpdate` chống thanh toán trùng), in hóa đơn, bàn giao xe khi đã thanh toán đủ.

### Khách hàng (Customer)
- **Theo dõi xe & Tiến độ sửa chữa:** Xem danh sách xe cá nhân, lịch sử bảo dưỡng, chi tiết trạng thái phiếu sửa chữa theo thời gian thực.
- **Hóa đơn & Thông báo:** Xem và in hóa đơn dịch vụ; nhận thông báo khi trạng thái phiếu thay đổi (kể cả khi hoàn tất sẵn sàng bàn giao hoặc hủy phiếu).
- **Trợ lý AI chẩn đoán triệu chứng:** Nhập triệu chứng + chọn xe để nhận phân tích nguyên nhân, hạng mục cần kiểm tra và gợi ý dịch vụ thực tế của gara (giới hạn 5 lượt/giờ, lọc dữ liệu nhạy cảm PII trước khi gửi AI), đánh giá hữu ích/không hữu ích.

---

## 6. Sơ đồ luồng nghiệp vụ

### Luồng trạng thái phiếu sửa chữa

```mermaid
flowchart LR
    A["Đã tiếp nhận (received)"] -->|"Đủ ODO, xăng, tình trạng & KTV"| B["Đang sửa chữa (in_progress)"]
    B -->|"Thiếu linh kiện"| C["Chờ phụ tùng (waiting_parts)"]
    C -->|"Có phụ tùng"| B
    B -->|"Có >= 1 dịch vụ hoặc phụ tùng\n+ Tự tạo Hóa đơn (unpaid)"| D["Đã sửa xong (completed)"]
    D -->|"Thanh toán 1 lần đủ tiền (paid)"| E["Đã bàn giao xe (delivered)"]
    A -->|"Nhập lý do hủy"| F["Đã hủy (cancelled)"]
    B -->|"Nhập lý do hủy\n(Hoàn kho phụ tùng)"| F
    C -->|"Nhập lý do hủy\n(Hoàn kho phụ tùng)"| F
```

### Luồng tư vấn Trợ lý AI

```mermaid
flowchart TD
    U["Khách hàng mô tả triệu chứng (+ chọn xe)"] --> R["Kiểm tra Rate Limit (5 lượt/giờ)"]
    R --> K["Tìm kiếm từ khóa trong symptom_knowledge_base"]
    K --> P["Lọc PII (chỉ gửi triệu chứng, hãng/mẫu/năm xe, tri thức & dịch vụ thật)"]
    P --> AI{"Gọi AI Provider (timeout 10s)"}
    AI -->|"JSON hợp lệ"| V["Ánh xạ suggested_services về ID dịch vụ thật"]
    AI -->|"Lỗi / Timeout / Sai JSON"| FB["Fallback về tri thức tĩnh trong DB"]
    V --> S["Lưu ai_consultations & hiển thị kèm cảnh báo tham khảo"]
    FB --> S
```

---

## 7. Kịch bản demo 5 bước

1. **Bước 1 — Tư vấn AI (Customer):** Đăng nhập `customer1@gara.vn`, vào **Trợ lý AI**, chọn xe `30F-888.88` và nhập triệu chứng *"Đạp phanh kêu rít két két ở bánh trước"*, xem kết quả chẩn đoán & dịch vụ gợi ý, sau đó đánh giá phản hồi.
2. **Bước 2 — Tiếp nhận & Nhận việc (Staff):** Đăng nhập `staff1@gara.vn`, kiểm tra **Hàng chờ** hoặc tạo phiếu tiếp nhận mới (nhập đủ số ODO, mức nhiên liệu, tình trạng xe) rồi chuyển trạng thái sang **Đang sửa chữa**.
3. **Bước 3 — Thêm dịch vụ, phụ tùng & Hoàn tất (Staff):** Tại chi tiết phiếu, xem phần gợi ý từ **Tư vấn AI** của khách để thêm dịch vụ vào phiếu, thêm phụ tùng (quan sát tồn kho tự động trừ), sau đó bấm **Hoàn tất sửa chữa** (hệ thống tự động sinh hóa đơn `unpaid` và gửi thông báo cho khách).
4. **Bước 4 — Thanh toán, In hóa đơn & Bàn giao (Staff / Admin):** Thử bấm bàn giao khi chưa thanh toán để kiểm tra cơ chế chặn; sau đó thực hiện **Thanh toán 1 lần**, mở trang **In hóa đơn** kiểm tra bản in A4, rồi chuyển phiếu sang **Đã bàn giao xe**.
5. **Bước 5 — Nhánh hủy phiếu & Báo cáo (Admin):** Đăng nhập `admin@gara.vn`, thử tạo/hủy một phiếu có gắn phụ tùng để xác nhận hệ thống hoàn trả đủ số lượng tồn kho, cuối cùng mở **Dashboard / Báo cáo** để xem doanh thu và cơ cấu trạng thái phiếu cập nhật tức thì.

---

## 8. Kiểm thử

Chạy toàn bộ bộ kiểm thử tự động (Feature & Unit tests):

```bash
php artisan test
```
