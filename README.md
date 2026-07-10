# 🛒 laravel-ecommerce

`laravel-ecommerce` là dự án thương mại điện tử bán giày và sneaker được xây dựng bằng **Laravel 12** và **Inertia.js (Vue 3)**. Mục tiêu của dự án là tạo ra một nền tảng bán giày không cứng nhắc, toàn bộ logic nghiệp vụ tập trung tại Service class và phần cấu hình quản trị được điều chỉnh qua dashboard.

---

## Giới thiệu ngắn gọn

Dự án này vận hành theo nguyên lý **zero hardcoded logic**. Các quy tắc hiển thị, quản lý sản phẩm, đơn hàng, khách hàng và coupon đều được điều hành qua admin dashboard. Điều này giúp:

- Giảm tối đa code cố định trong controller và view.
- Cho phép thay đổi hành vi cửa hàng mà không phải deploy lại nhiều lần.
- Tập trung business logic vào các service riêng biệt để dễ bảo trì và kiểm thử.

---

## Công nghệ sử dụng

- **Laravel 12**
- **Inertia.js** với **Vue 3**
- **Tailwind CSS v4**
- **Vite**
- **MySQL** (production / dev)
- **Redis** (cache/queue/session)
- **PHPUnit**
- **GitHub Actions** (khuyến nghị cho CI/CD)

---

## Kiến trúc hệ thống

Dự án được tổ chức theo kiến trúc Laravel chuẩn, với tách biệt rõ giữa controller, service và model.

### Cây thư mục chính

- `app/Http/Controllers` — xử lý request, điều phối dịch vụ và trả về Inertia response.
- `app/Http/Middleware` — phân quyền, kiểm tra đăng nhập, bảo vệ admin route.
- `app/Models` — định nghĩa dữ liệu: `Product`, `Category`, `Brand`, `Order`, `OrderItem`, `Cart`, `Coupon`, `HomeSetting`, `User`, v.v.
- `app/Services` — chứa logic nghiệp vụ: `CartService`, `CustomerService`, `AnalyticsService`.
- `resources/js/Pages` — trang Vue cho người dùng và admin.
- `resources/js/Layouts` — bố cục chung cho guest, auth, admin.
- `database/seeders` — tạo dữ liệu mẫu cho phát triển và demo.

### Vai trò chính

- `Services`: xử lý logic giỏ hàng, coupon, tổng tiền, thống kê khách hàng.
- `Admin Controllers`: điều hành dashboard, quản lý sản phẩm, đơn hàng, khách hàng, analytics.
- `Middleware`: phân quyền `auth`, `verified`, `admin`, bảo vệ truy cập dashboard.

---

## Bảng điều khiển quản trị

Admin dashboard của `laravel-ecommerce` hỗ trợ nhiều module quản trị:

| Module | Chức năng chính |
|---|---|
| Dashboard | Báo cáo KPI, doanh thu, đơn hàng, khách hàng hoạt động |
| Home Content | Quản lý nội dung homepage, hero banner và sản phẩm nổi bật |
| Sản phẩm | Tạo/sửa/xóa sản phẩm, quản lý danh mục và thương hiệu |
| Đơn hàng | Xem danh sách đơn, cập nhật trạng thái, xử lý đơn hàng |
| Khách hàng & VIP | Quản lý khách, lọc VIP, cấm/mở cấm |
| Kho hàng | Quản lý tồn kho, cập nhật stock và trạng thái |
| Phân tích | Báo cáo doanh thu, đơn hàng, sản phẩm bán chạy |
| Cài đặt | Cấu hình cửa hàng, logo, tiền tệ, thông tin hiển thị |
| Tin nhắn | Quản lý hội thoại hỗ trợ nội bộ |

---

## Trải nghiệm người dùng & tối ưu chuyển đổi (CRO)

`laravel-ecommerce` là trang thương mại điện tử bán giày/sneaker, hướng đến chuyển đổi cao với các yếu tố sau:

- Giỏ hàng thông minh, tự động cập nhật tổng tiền và coupon.
- Tiến trình thanh toán rõ ràng, tập trung vào trải nghiệm đơn giản.
- Hỗ trợ yêu thích / favorite sản phẩm để khách lưu lại lựa chọn.
- Coupon linh hoạt, tương thích cả giảm giá phần trăm và giá trị cố định.
- Thanh toán nhanh cho khách hoặc người dùng đã đăng nhập.

---

## Luồng dữ liệu từ Giỏ hàng đến Đơn hàng

Checkout được thiết kế theo quy trình an toàn:

1. Khách/đăng nhập thêm sản phẩm vào giỏ hàng.
2. `CartService` xử lý giỏ hàng, coupon, phí vận chuyển và tổng tiền.
3. Tại bước checkout, `CheckoutController` bắt đầu `DB::beginTransaction()`.
4. Với `lockForUpdate`, mỗi sản phẩm trong giỏ được khóa để đảm bảo không bị tranh chấp khi trừ stock.
5. Ghi đơn vào `orders`, thêm từng dòng vào `order_items` và giảm `stock` sản phẩm.
6. Xóa giỏ hàng hiện tại và gửi thông báo cho admin nếu thành công.
7. Nếu có lỗi, `DB::rollBack()` sẽ khôi phục toàn bộ giao dịch.

> `DB::transaction` và `lockForUpdate` là điểm then chốt để đảm bảo consistency khi nhiều người cùng mua sản phẩm.

---

## Xác thực & phân quyền

Hệ thống bảo mật dựa trên middleware và route group:

- `auth` — bảo vệ route người dùng.
- `guest` — cho phép truy cập trang đăng nhập/đăng ký.
- `verified` — áp dụng với dashboard nếu cần xác minh email.
- `admin` — `AdminMiddleware` chỉ cho phép user có `role === 'admin'` truy cập admin.

Guest vẫn có thể xem sản phẩm, thêm giỏ hàng và vào checkout. Chỉ dashboard admin mới yêu cầu quyền quản trị.

---

## Kiểm thử & CI/CD

- Dự án dùng **PHPUnit** cho kiểm thử backend.
- `config/database.php` đã cấu hình `sqlite` để test nhanh, và repo có thể dùng `SQLite in-memory` trong test suite.
- Với Inertia/Vite, các test nên dùng `withoutVite()` nơi cần bỏ qua asset build.
- Khuyến nghị chạy CI bằng **GitHub Actions** để tự động hóa kiểm thử và kiểm tra code.

---

## Hướng dẫn cài đặt

```bash
git clone https://github.com/anhlnph58376/datt
cd datt
```

### 1. Cài dependencies PHP

```bash
composer install
```

### 2. Cài dependencies JS

```bash
npm install
```

### 3. Thiết lập môi trường

Linux/macOS:
```bash
cp .env.example .env
```

Windows PowerShell:
```powershell
Copy-Item .env.example .env
```

```bash
php artisan key:generate
```

### 4. Cấu hình `.env`

Cập nhật các giá trị:
- `APP_URL`
- `DB_CONNECTION=mysql`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `REDIS_HOST`
- `REDIS_PASSWORD`
- `MAIL_MAILER`
- `MAIL_HOST`
- `MAIL_PORT`
- `MAIL_USERNAME`
- `MAIL_PASSWORD`

### 5. Chạy migration và seed

```bash
php artisan migrate --seed
```

### 6. Build assets

```bash
npm run build
```

### 7. Chạy server

```bash
php artisan serve
```

Hoặc phát triển đồng thời:

```bash
npm run dev
php artisan serve
```

---

## Biến môi trường quan trọng

| Biến | Mô tả |
|---|---|
| `APP_NAME` | Tên ứng dụng |
| `APP_URL` | URL gốc của ứng dụng |
| `DB_CONNECTION` | Driver database (mysql/sqlite) |
| `DB_HOST` | Host database |
| `DB_PORT` | Cổng database |
| `DB_DATABASE` | Tên database |
| `DB_USERNAME` | Tên user database |
| `DB_PASSWORD` | Mật khẩu database |
| `REDIS_HOST` | Host Redis |
| `REDIS_PASSWORD` | Mật khẩu Redis |
| `REDIS_PORT` | Cổng Redis |
| `MAIL_MAILER` | Driver gửi email |
| `MAIL_HOST` | SMTP host |
| `MAIL_PORT` | SMTP port |
| `MAIL_USERNAME` | Tên tài khoản mail |
| `MAIL_PASSWORD` | Mật khẩu mail |

---

## Các quyết định thiết kế

- **Tách Service class** để giữ controller nhẹ, tăng testability và dễ mở rộng.
- **Tập trung logic checkout, coupon, giỏ hàng** vào `CartService` để tránh trùng lặp.
- **Dùng Inertia** để giữ route Laravel và vẫn có trải nghiệm SPA mượt mà.
- **Admin-driven**: mọi module quản trị chính được triển khai qua dashboard, ít hardcode giao diện.
- **SettingsController** hiện mô phỏng cấu hình admin trong code để chạy nhanh, nhưng kiến trúc vẫn hỗ trợ mở rộng sang lưu DB.
- **Không để business logic trong view**; toàn bộ xử lý tiền tệ, tồn kho và coupon nằm trong service/controller.

---

## Ghi chú

- README này phản ánh dự án `laravel-ecommerce` hiện tại.
- Test nên dùng `SQLite in-memory` và `withoutVite()` để chạy nhẹ trong CI.
- Kiến trúc phù hợp mở rộng với các module mới: campaign, flash sale, review, hệ thống thông báo.
