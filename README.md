# MotoZone - Website Quản Lý Bán Xe Máy (Laravel 8)

Hệ thống quản lý và bán xe máy trực tuyến xây dựng bằng **Laravel 8 (PHP 8.0)**, **HTML5, CSS3, JavaScript, jQuery, Bootstrap 5**.

## 1. Đáp ứng yêu cầu đồ án

- **Framework:** Laravel 8 (`laravel/framework v8.83.29`). Không sử dụng WordPress, Drupal, Joomla, OpenCart.
- **Số lượng thành phần:**
  - **10 Models / Entities:** `User`, `Brand`, `Category`, `Motorcycle`, `MotorcycleSpec`, `Promotion`, `Customer`, `Order`, `OrderItem`, `Warranty`.
  - **10 Controllers:** `StorefrontController`, `AuthController`, `Admin\DashboardController`, `Admin\BrandController`, `Admin\CategoryController`, `Admin\MotorcycleController`, `Admin\PromotionController`, `Admin\CustomerController`, `Admin\OrderController`, `Admin\WarrantyController`.
  - **25+ Blade Views:** Trang chủ cửa hàng, chi tiết xe máy, đặt hàng thành công, đăng nhập, dashboard thống kê, sơ đồ ERD, và đầy đủ các trang CRUD (index/create/edit/show) cho Hãng xe, Loại xe, Xe máy, Khuyến mãi, Khách hàng, Đơn hàng, Bảo hành.
- **Sơ đồ quan hệ Database (`1–1`, `1–n`, `n–1`, `n–n`), mỗi bảng >= 4 thuộc tính:**
  - **1–1:** `motorcycles` ↔ `motorcycle_specs` (`motorcycle_id` unique) và `orders` ↔ `warranties` (`order_id` unique).
  - **1–n:** `brands` → `motorcycles`, `categories` → `motorcycles`, `customers` → `orders`, `users` → `orders`, `orders` → `order_items`.
  - **n–1:** `motorcycles` → `brands`, `motorcycles` → `categories`, `orders` → `customers`, `order_items` → `orders` & `motorcycles`.
  - **n–n:** `motorcycles` ↔ `promotions` qua bảng trung gian `motorcycle_promotion`.

## 2. Sơ đồ ERD

```mermaid
erDiagram
    BRANDS ||--o{ MOTORCYCLES : "1-n"
    CATEGORIES ||--o{ MOTORCYCLES : "1-n"
    MOTORCYCLES ||--|| MOTORCYCLE_SPECS : "1-1"
    MOTORCYCLES }o--o{ PROMOTIONS : "n-n"
    CUSTOMERS ||--o{ ORDERS : "1-n"
    USERS ||--o{ ORDERS : "1-n"
    ORDERS ||--|{ ORDER_ITEMS : "1-n"
    MOTORCYCLES ||--o{ ORDER_ITEMS : "1-n"
    ORDERS ||--|| WARRANTIES : "1-1"
```

## 3. Hướng dẫn cài đặt và chạy dự án

### Cấu hình mặc định (SQLite - chạy ngay)
Dự án đã cấu hình sẵn SQLite tại `.env` (`DB_CONNECTION=sqlite`) và file `database/database.sqlite`.
```bash
php artisan migrate:fresh --seed
php artisan serve
```

### Nếu dùng MySQL (XAMPP)
1. Khởi động MySQL trong XAMPP và tạo database `motozone`.
2. Cập nhật `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=motozone
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Chạy `php artisan migrate:fresh --seed` và `php artisan serve`.

### Tài khoản quản trị mẫu
- **Admin:** `admin@motozone.vn` / `123456`
- **Nhân viên:** `staff@motozone.vn` / `123456`

## 4. Kiểm thử tự động (PHPUnit)

```bash
php artisan test
```
