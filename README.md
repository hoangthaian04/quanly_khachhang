# Hệ Thống CRM & Shopping

Dự án PHP/MySQL mô phỏng hệ thống quản lý khách hàng mua sắm. Hệ thống có 2 khu vực chính:

- Admin: quản lý khách hàng, đơn hàng, voucher, điểm thưởng, thống kê.
- Khách hàng: đăng ký, đăng nhập, quản lý hồ sơ, đổi mật khẩu, xem đơn hàng, ví điểm, wishlist.

## 1. Yêu Cầu Cài Đặt

Máy mới cần cài:

- Windows 10/11
- XAMPP, gồm Apache, PHP, MySQL/MariaDB
- Trình duyệt web
- Git, nếu muốn clone từ GitHub
- VS Code, nếu muốn chỉnh code

Khuyến nghị dùng XAMPP bản có PHP 8.x.

## 2. Cài XAMPP

1. Tải XAMPP từ trang Apache Friends:

```text
https://www.apachefriends.org/
```

2. Cài đặt vào thư mục mặc định:

```text
C:\xampp
```

3. Mở XAMPP Control Panel.

4. Start 2 service:

```text
Apache
MySQL
```

5. Kiểm tra XAMPP chạy được bằng cách mở:

```text
http://localhost
```

## 3. Đưa Project Vào htdocs

Project cần nằm trong thư mục:

```text
C:\xampp\htdocs\quanly_khachhang
```

Nếu tải code dạng `.zip`, giải nén vào:

```text
C:\xampp\htdocs
```

và đảm bảo đường dẫn cuối cùng là:

```text
C:\xampp\htdocs\quanly_khachhang
```

Nếu clone bằng Git:

```powershell
cd C:\xampp\htdocs
git clone <URL_REPO_GITHUB> quanly_khachhang
```

## 4. Cấu Hình Kết Nối Database

File cấu hình database nằm tại:

```text
config/database.php
```

Cấu hình mặc định:

```php
const DB_HOST = '127.0.0.1';
const DB_NAME = 'quanly_khachhang';
const DB_USER = 'root';
const DB_PASS = '';
```

Với XAMPP mặc định, user MySQL là `root` và password để trống, nên không cần sửa.

Nếu máy bạn đã đặt mật khẩu MySQL, hãy sửa:

```php
const DB_PASS = 'mat_khau_mysql_cua_ban';
```

## 5. Tạo Database Và Bảng

Mở phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Chọn tab **SQL**, chạy toàn bộ đoạn sau:

```sql
CREATE DATABASE IF NOT EXISTS quanly_khachhang
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE quanly_khachhang;

CREATE TABLE ranks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rank_name VARCHAR(50) NOT NULL,
    min_spend DECIMAL(15, 2) NOT NULL,
    discount_percent INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    rank_id INT DEFAULT 1,
    points INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rank_id) REFERENCES ranks(id)
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    category VARCHAR(100),
    image_url VARCHAR(255) DEFAULT 'default-product.png'
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(15, 2) NOT NULL,
    points_earned INT DEFAULT 0,
    status VARCHAR(50) DEFAULT 'Pending',
    shipping_address TEXT NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_code VARCHAR(50) UNIQUE NOT NULL,
    discount_amount DECIMAL(15,2) NOT NULL,
    min_order_value DECIMAL(15,2) DEFAULT 0,
    expiry_date DATE NOT NULL,
    status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE wishlists (
    customer_id INT,
    product_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (customer_id, product_id),
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
```

## 6. Nạp Dữ Liệu Demo

Sau khi tạo database và bảng, cần nạp dữ liệu mẫu.

Mở terminal PowerShell tại thư mục project:

```powershell
cd C:\xampp\htdocs\quanly_khachhang
```

Chạy:

```powershell
C:\xampp\mysql\bin\mysql.exe --default-character-set=utf8mb4 -u root quanly_khachhang -e "source database/seed.sql"
```

Nếu MySQL có mật khẩu, thêm `-p`:

```powershell
C:\xampp\mysql\bin\mysql.exe --default-character-set=utf8mb4 -u root -p quanly_khachhang -e "source database/seed.sql"
```

File `database/seed.sql` sẽ nạp:

- Hạng thành viên
- Khách hàng mẫu
- Sản phẩm mẫu
- Đơn hàng mẫu
- Voucher mẫu
- Wishlist mẫu

Cuối file này cũng tự chạy:

- `database/upgrade_admin.sql`
- `database/upgrade_settings.sql`

## 7. Tác Dụng Các File Trong database

```text
database/seed.sql
```

Dùng để nạp dữ liệu demo ban đầu.

```text
database/upgrade_admin.sql
```

Dùng để thêm cột `role` vào bảng `customers` và tạo tài khoản admin mẫu.

```text
database/upgrade_settings.sql
```

Dùng để tạo bảng `settings` và thêm cấu hình mặc định:

```text
1 điểm = 1.000 VNĐ
```

## 8. Truy Cập Website

Trang khách hàng:

```text
http://localhost/quanly_khachhang/client/login.php
```

Trang admin:

```text
http://localhost/quanly_khachhang/admin/login.php
```

## 9. Tài Khoản Demo

Admin:

```text
Email: admin@gmail.com
Mật khẩu: 123456
```

Khách hàng:

```text
Email: vana@gmail.com
Mật khẩu: 123456
```

```text
Email: tranthib@gmail.com
Mật khẩu: 123456
```

```text
Email: leminhc@gmail.com
Mật khẩu: 123456
```

## 10. Các Chức Năng Chính

Admin:

- Đăng nhập, đăng xuất admin.
- Xem dashboard thống kê.
- Lọc và xem hồ sơ khách hàng.
- Khóa hoặc mở tài khoản khách hàng.
- Xem lịch sử đơn hàng của khách.
- Cập nhật trạng thái đơn hàng.
- Quản lý voucher: thêm, sửa, khóa/mở, xóa.
- Cấu hình mức quy đổi điểm.

Khách hàng:

- Đăng ký, đăng nhập, đăng xuất.
- Cập nhật hồ sơ cá nhân.
- Đổi mật khẩu.
- Xem ví điểm và hạng thành viên.
- Xem tiến độ lên hạng.
- Xem đơn hàng của mình.
- Xem wishlist.
- Xóa sản phẩm khỏi wishlist.
- Đặt hàng từ wishlist.

## 11. Quy Tắc Điểm Và Hạng

Mức quy đổi mặc định:

```text
1 điểm = 1.000 VNĐ
```

Ví dụ:

```text
Đơn 1.200.000đ = 1.200 điểm
```

Điểm chỉ được cộng khi đơn hàng được admin chuyển sang trạng thái:

```text
Completed
```

Các mốc hạng mặc định:

```text
Đồng       từ 0đ
Bạc        từ 5.000.000đ
Vàng       từ 15.000.000đ
Kim Cương  từ 30.000.000đ
```

Hạng thành viên được tính theo tổng chi tiêu của các đơn `Completed`.

## 12. Lỗi Thường Gặp

### Không vào được website

Kiểm tra Apache đã start trong XAMPP chưa.

Đường dẫn đúng phải là:

```text
http://localhost/quanly_khachhang/client/login.php
```

### Không kết nối được database

Kiểm tra MySQL đã start chưa.

Kiểm tra lại file:

```text
config/database.php
```

Nếu MySQL có mật khẩu, sửa `DB_PASS`.

### Lỗi tiếng Việt trong database

Khi import SQL, dùng:

```powershell
--default-character-set=utf8mb4
```

Ví dụ:

```powershell
C:\xampp\mysql\bin\mysql.exe --default-character-set=utf8mb4 -u root quanly_khachhang -e "source database/seed.sql"
```

### Port Apache hoặc MySQL bị chiếm

Nếu Apache không start được, thường do port `80` hoặc `443` bị chiếm.

Nếu MySQL không start được, thường do port `3306` bị chiếm.

Có thể đổi port trong XAMPP Control Panel hoặc tắt ứng dụng đang chiếm port.

## 13. Kiểm Tra Cú Pháp PHP

Có thể kiểm tra một file:

```powershell
C:\xampp\php\php.exe -l client\login.php
```

Kiểm tra toàn bộ project:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\xampp\php\php.exe -l $_.FullName }
```

## 14. Ghi Chú

Dự án này dùng PHP thuần, không dùng Composer và không cần cài package PHP bên ngoài.

Các thư viện giao diện được lấy qua CDN:

- Bootstrap
- Bootstrap Icons
- Google Fonts

Vì vậy khi chạy giao diện lần đầu, máy cần có kết nối internet để tải CSS/icon/font từ CDN.
