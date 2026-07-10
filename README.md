# 🛒 Nền tảng Thương mại Điện Tử Laravel

Dự án thương mại điện tử **laravel-ecommerce** được xây dựng bằng **Laravel 12** và **Inertia.js (Vue 3)**. Mục tiêu chính là loại bỏ mọi logic cứng nhắc và đưa toàn bộ cấu hình quản trị vào dashboard: dữ liệu, sản phẩm, đơn hàng, ưu đãi và thiết lập hiển thị đều có thể thay đổi mà không cần chỉnh sửa code.

---

## Giới thiệu ngắn gọn

Laravel-ecommerce vận hành theo nguyên lý **zero hardcoded logic**. Tất cả cấu hình quản trị và nội dung hiển thị được lưu trữ trong cơ sở dữ liệu và điều khiển qua giao diện admin. Điều này giúp:

- Giảm sự phụ thuộc vào code khi mở rộng tính năng.
- Cho phép thay đổi layout, thông tin sản phẩm, coupon, cài đặt vận chuyển mà không deploy lại.
- Tạo ra một hệ thống quản trị toàn diện và linh hoạt.

---

## Công nghệ sử dụng

- Backend: **Laravel 12**
- Frontend: **Inertia.js + Vue 3**
- CSS: **Tailwind CSS**
- Database: **MySQL**
- Cache/Queue: **Redis**
- Build tool: **Vite**
- Kiểm thử: **PHPUnit**
- CI/CD: **GitHub Actions**

---

## Kiến trúc hệ thống

Dự án được tổ chức theo mô hình rõ ràng, tách biệt giữa controller, service, model và cấu hình.

### Cây thư mục chính

- `app/Http/Controllers` — quản lý request/response, phân tách controller cho frontend và admin.
- `app/Http/Middleware` — kiểm tra phân quyền, xác thực, bảo mật route.
- `app/Models` — model dữ liệu: `Product`, `Category`, `Brand`, `Order`, `User`, `Coupon`, `HomeSetting`.
- `app/Services` — chứa logic nghiệp vụ chuyên biệt, không để business logic trong controller.
- `resources/js/Pages` — trang Vue của ứng dụng người dùng và admin.
- `resources/js/Layouts` — bố cục chung cho guest, auth, admin.
- `database/seeders` — khởi tạo dữ liệu demo, khách hàng mẫu, sản phẩm mẫu.

### Vai trò chính

- `Services`: xử lý nghiệp vụ như giỏ hàng, thanh toán, đồng bộ đơn hàng, quản lý trạng thái.
- `Admin Controllers`: cấu hình dashboard, điều khiển data table, cập nhật cài đặt động.
- `Middleware`: quản lý quyền truy cập, giới hạn guest, chuyển hướng auth.

---

## Bảng điều khiển quản trị

Dashboard admin trong laravel-ecommerce hỗ trợ quản trị toàn diện trên các module chính sau:

| Module | Chức năng chính |
|---|---|
| Tổng quan | Báo cáo doanh thu, đơn hàng, khách hàng, số liệu KPI |
| Sản phẩm | Quản lý sản phẩm, danh mục, thương hiệu, thuộc tính size/color |
| Đơn hàng | Xem đơn, cập nhật trạng thái, xử lý logistic |
| Khách hàng & VIP | Quản lý tài khoản, phân quyền, nhóm khách hàng |
| Kho hàng | Quản lý tồn kho, cập nhật số lượng, đồng bộ biến động |
| Phân tích | Báo cáo bán chạy, doanh thu theo thời gian, analytics cơ bản |
| Cài đặt | Cấu hình cửa hàng, logo, tiền tệ, thiết lập thông tin hiển thị |

---

## Trải nghiệm người dùng & Tối ưu chuyển đổi (CRO)

laravel-ecommerce được thiết kế để tăng chuyển đổi với các tính năng sau:

- Giỏ hàng thông minh tự động cập nhật giá, mã coupon và miễn phí vận chuyển.
- Tiến trình mua sắm rõ ràng với các bước checkout tối ưu.
- Hỗ trợ wishlist/ yêu thích sản phẩm (nếu đã triển khai) giúp lưu lại sản phẩm tiềm năng.
- Coupon linh hoạt: giảm giá theo phần trăm hoặc giá trị cố định.
- Form đăng nhập/đăng ký và thanh toán gọn nhẹ, hỗ trợ khách mua hàng nhanh.

---

## Luồng dữ liệu từ Giỏ hàng đến Đơn hàng

Dòng dữ liệu chính đi qua các bước sau:

1. Người dùng thêm sản phẩm vào giỏ hàng.
2. Logic `CartService` xử lý số lượng, màu sắc, size và tổng tiền.
3. Tại checkout, hệ thống sử dụng `DB::transaction` để thực thi toàn bộ quy trình thanh toán.
4. Với `lockForUpdate`, mỗi bản ghi tồn kho được khóa trước khi cập nhật để tránh bán quá số lượng.
5. Nếu thành công, đơn hàng được ghi vào bảng `orders` và `order_items`.
6. Nếu lỗi xảy ra, transaction rollback để giữ dữ liệu nguyên vẹn.

> Mục tiêu: đảm bảo checkout an toàn, nhất quán và tránh race condition khi nhiều đơn cùng thao tác tồn kho.

---

## Xác thực & Phân quyền

Dự án dùng middleware stack để phân quyền rõ ràng:

- `auth` — bảo vệ route cho người dùng đã đăng nhập.
- `guest` — cho phép truy cập trang đăng ký/đăng nhập.
- `admin` — bảo vệ dashboard quản trị.
- Middleware bổ sung có thể kiểm tra role, trạng thái người dùng hoặc quyền VIP.

Guest access được thiết kế để khách vẫn xem sản phẩm, thêm giỏ hàng và khởi tạo thanh toán trước khi đăng nhập nếu cần.

---

## Kiểm thử & CI/CD

- PHPUnit được sử dụng cho kiểm thử backend.
- Test case sử dụng SQLite in-memory để chạy nhanh và độc lập.
- Một số test nên gọi `withoutVite()` để bỏ qua bước build asset trong môi trường kiểm thử.
- CI/CD có thể chạy trên **GitHub Actions** để tự động kiểm thử và deploy.

---

## Hướng dẫn cài đặt

1. Clone repository:

```bash
git clone https://github.com/your-org/your-repo.git
cd your-repo
```

2. Cài dependencies PHP:

```bash
composer install
```

3. Cài dependencies JS:

```bash
npm install
```

4. Copy file môi trường và tạo app key:

```bash
cp .env.example .env
php artisan key:generate
```

5. Cập nhật cấu hình database/Redis/mail trong `.env`.

6. Chạy migration và seed dữ liệu mẫu:

```bash
php artisan migrate --seed
```

7. Build assets frontend:

```bash
npm run build
```

8. Chạy server local:

```bash
php artisan serve
```

Hoặc chạy đồng thời front-end và backend:

```bash
npm run dev
php artisan serve
```

---

## Biến môi trường quan trọng

| Biến | Mô tả |
|---|---|
| `DB_CONNECTION` | Loại driver database (mysql) |
| `DB_HOST` | Host database |
| `DB_PORT` | Cổng database |
| `DB_DATABASE` | Tên database |
| `DB_USERNAME` | Tên user database |
| `DB_PASSWORD` | Mật khẩu database |
| `REDIS_HOST` | Host Redis |
| `REDIS_PASSWORD` | Mật khẩu Redis |
| `REDIS_PORT` | Cổng Redis |
| `MAIL_MAILER` | Driver mail |
| `MAIL_HOST` | SMTP host |
| `MAIL_PORT` | SMTP port |
| `MAIL_USERNAME` | Tài khoản gửi mail |
| `MAIL_PASSWORD` | Mật khẩu mail |
| `APP_URL` | URL ứng dụng |

---

## Các quyết định thiết kế

- Sử dụng **Service class** thay vì đổ hết logic vào controller để dễ bảo trì, tái sử dụng và test.
- Lưu trữ **dynamic settings** trong database để toàn bộ dashboard có thể thay đổi giao diện và vận hành mà không cần sửa code.
- Dùng **Inertia** thay vì REST API truyền thống để giữ nguyên route Laravel, tận dụng server-side routing và vẫn có trải nghiệm SPA mượt mà.
- Tách biệt rõ ràng giữa backend và frontend nhưng vẫn giữ được một luồng dữ liệu nhất quán qua Inertia responses.

---

## Ghi chú

- Dự án này ưu tiên cấu hình động và admin-driven experience.
- Các test nên dùng SQLite in-memory và `withoutVite()` để chạy gọn nhẹ trong CI.
- Kiến trúc dự án cho phép mở rộng dễ dàng với các module mới như campaign, flash sale, review và multi-vendor.
