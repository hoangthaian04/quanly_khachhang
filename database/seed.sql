USE quanly_khachhang;
SET NAMES utf8mb4;

INSERT INTO ranks (id, rank_name, min_spend, discount_percent) VALUES
(1, 'Đồng', 0, 0),
(2, 'Bạc', 5000000, 3),
(3, 'Vàng', 15000000, 5),
(4, 'Kim Cương', 30000000, 10)
ON DUPLICATE KEY UPDATE
rank_name = VALUES(rank_name),
min_spend = VALUES(min_spend),
discount_percent = VALUES(discount_percent);

INSERT INTO customers (id, fullname, email, password, phone, address, rank_id, points, status, created_at) VALUES
(1, 'Nguyễn Văn A', 'vana@gmail.com', '$2y$10$/4j8IHLQ7YHxcKJUbmBZluE7ns6TYcUbJXkByMFlgsxEfPWg9Oc2W', '0901234567', '123 Đường Láng, Đống Đa, Hà Nội', 1, 2450, 1, '2025-07-12 09:00:00'),
(2, 'Trần Thị B', 'tranthib@gmail.com', '$2y$10$/4j8IHLQ7YHxcKJUbmBZluE7ns6TYcUbJXkByMFlgsxEfPWg9Oc2W', '0912345678', '45 Nguyễn Trãi, Thanh Xuân, Hà Nội', 1, 1800, 1, '2026-06-03 10:30:00'),
(3, 'Lê Minh C', 'leminhc@gmail.com', '$2y$10$/4j8IHLQ7YHxcKJUbmBZluE7ns6TYcUbJXkByMFlgsxEfPWg9Oc2W', '0923456789', '88 Cầu Giấy, Hà Nội', 1, 0, 1, '2026-07-01 14:20:00')
ON DUPLICATE KEY UPDATE
fullname = VALUES(fullname),
email = VALUES(email),
phone = VALUES(phone),
address = VALUES(address),
rank_id = VALUES(rank_id),
points = VALUES(points),
status = VALUES(status);

INSERT INTO products (id, product_name, price, category, image_url) VALUES
(1, 'Giày Sneaker X Đỏ', 1200000, 'Giày', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&q=80'),
(2, 'Áo thun Basic', 250000, 'Thời trang', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&q=80'),
(3, 'Kính mát Urban', 650000, 'Phụ kiện', 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&q=80'),
(4, 'Balo City Pack', 890000, 'Phụ kiện', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&q=80')
ON DUPLICATE KEY UPDATE
product_name = VALUES(product_name),
price = VALUES(price),
category = VALUES(category),
image_url = VALUES(image_url);

INSERT INTO orders (id, customer_id, order_date, total_amount, points_earned, status, shipping_address) VALUES
(1, 1, '2026-07-12 08:30:00', 1200000, 1200, 'Shipping', '123 Đường Láng, Đống Đa, Hà Nội'),
(2, 1, '2026-06-18 15:45:00', 2450000, 2450, 'Completed', '123 Đường Láng, Đống Đa, Hà Nội'),
(3, 2, '2026-07-05 11:10:00', 1800000, 1800, 'Completed', '45 Nguyễn Trãi, Thanh Xuân, Hà Nội'),
(4, 3, '2026-07-14 16:00:00', 890000, 890, 'Pending', '88 Cầu Giấy, Hà Nội')
ON DUPLICATE KEY UPDATE
customer_id = VALUES(customer_id),
order_date = VALUES(order_date),
total_amount = VALUES(total_amount),
points_earned = VALUES(points_earned),
status = VALUES(status),
shipping_address = VALUES(shipping_address);

INSERT INTO order_details (id, order_id, product_id, quantity, price) VALUES
(1, 1, 1, 1, 1200000),
(2, 2, 1, 1, 1200000),
(3, 2, 2, 5, 250000),
(4, 3, 3, 2, 650000),
(5, 3, 2, 2, 250000),
(6, 4, 4, 1, 890000)
ON DUPLICATE KEY UPDATE
order_id = VALUES(order_id),
product_id = VALUES(product_id),
quantity = VALUES(quantity),
price = VALUES(price);

INSERT INTO vouchers (id, voucher_code, discount_amount, min_order_value, expiry_date, status) VALUES
(1, 'VIPMEMBER10', 100000, 1000000, '2026-12-31', 1),
(2, 'HELLO2026', 50000, 500000, '2026-09-30', 1),
(3, 'OLDPROMO', 75000, 700000, '2026-01-31', 0)
ON DUPLICATE KEY UPDATE
voucher_code = VALUES(voucher_code),
discount_amount = VALUES(discount_amount),
min_order_value = VALUES(min_order_value),
expiry_date = VALUES(expiry_date),
status = VALUES(status);

INSERT INTO wishlists (customer_id, product_id, created_at) VALUES
(1, 1, '2026-07-15 09:00:00'),
(1, 3, '2026-07-16 10:00:00'),
(2, 4, '2026-07-10 11:00:00')
ON DUPLICATE KEY UPDATE
created_at = VALUES(created_at);

SOURCE database/upgrade_admin.sql;
SOURCE database/upgrade_settings.sql;
