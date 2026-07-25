USE quanly_khachhang;
SET NAMES utf8mb4;

ALTER TABLE customers
ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'customer' AFTER status;

INSERT INTO customers (id, fullname, email, password, phone, address, rank_id, points, status, role, created_at) VALUES
(99, 'Quản trị viên', 'admin@gmail.com', '$2y$10$9hp5aQATU69Ywg4hGt4LLukFnchyWqVtmkpmeAbE/Mza2K5uFxUzq', '0900000000', 'Admin Portal', 1, 0, 1, 'admin', '2026-07-01 08:00:00')
ON DUPLICATE KEY UPDATE
fullname = VALUES(fullname),
email = VALUES(email),
phone = VALUES(phone),
address = VALUES(address),
status = VALUES(status),
role = VALUES(role);
