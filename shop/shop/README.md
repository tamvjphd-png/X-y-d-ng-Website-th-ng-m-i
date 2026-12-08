# Website Thương mại điện tử — Đồ án thực hành PHP MVC + MySQL

## 1. Yêu cầu hệ thống
- PHP **8.0 trở lên**, bật các extension: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`.
- MySQL 5.7+ hoặc MariaDB 10.3+ (hỗ trợ transaction InnoDB).
- Trình duyệt hiện đại (Chrome, Edge, Firefox bản gần đây).

## 2. Cấu hình PHP cần kiểm tra (`php.ini`)
Hai dòng sau **phải đủ lớn** để tải lên nhiều ảnh cùng lúc (tối đa 8 ảnh/sản phẩm, 2 MB/ảnh):

```
upload_max_filesize = 20M
post_max_size = 20M
max_file_uploads = 20
```

Sau khi sửa `php.ini`, khởi động lại máy chủ web.

## 3. Cài đặt
1. Clone/tải mã nguồn về máy.
2. Tạo cơ sở dữ liệu mới (ví dụ `shop_db`), import toàn bộ nội dung `database/schema.sql` (gộp đủ từ Buổi 1 đến Buổi 10).
3. Sửa `config/config.php`: điền đúng `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `BASE_URL`.
4. Cấp quyền ghi cho `public/uploads/` (và `products/`, `products/thumbs/`): `chmod -R 775 public/uploads`
5. Sinh ảnh mẫu: mở `http://localhost/shop/database/seed_images.php` (chỉ chạy một lần).

## 4. Tài khoản thử nghiệm
Điền tài khoản mẫu khai báo trong `database/schema.sql`.

| Vai trò  | Email | Mật khẩu |
| -------- | ----- | -------- |
| admin    | *(điền)* | *(điền)* |
| staff    | *(điền)* | *(điền)* |
| customer | *(điền)* | *(điền)* |

## 5. Cấu trúc thư mục chính
- `public/` — document root (index.php, assets, uploads)
- `app/core/` — khung MVC (Database, App, Controller, Model, Auth, helpers)
- `app/controllers/`, `app/controllers/admin/` — controller khách hàng và quản trị
- `app/models/` — các model dữ liệu
- `app/services/` — nghiệp vụ tách riêng (CartService, PricingService, OrderService, OrderStatusMachine, PaymentService, ReportService, ImageService)
- `app/views/` — giao diện
- `database/schema.sql` — toàn bộ CSDL
