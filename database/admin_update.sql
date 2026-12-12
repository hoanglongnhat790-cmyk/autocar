-- ============================================================
-- Migration nâng cấp CSDL VietCar cũ -> hỗ trợ Admin Dashboard
-- Dùng khi bạn đã import database/vietcar.sql phiên bản cũ.
-- Chạy 1 lần trong phpMyAdmin (SQL tab) hoặc mysql CLI.
-- Lệnh này KHÔNG xóa dữ liệu hiện có và có thể chạy lại nhiều lần.
-- ============================================================
USE vietcar_db;

DROP PROCEDURE IF EXISTS vc_add_column;
DROP PROCEDURE IF EXISTS vc_add_index;

DELIMITER //
CREATE PROCEDURE vc_add_column(IN tbl VARCHAR(64), IN col VARCHAR(64), IN definition TEXT)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = tbl AND COLUMN_NAME = col
    ) THEN
        SET @vc_sql = CONCAT('ALTER TABLE `', tbl, '` ADD COLUMN `', col, '` ', definition);
        PREPARE vc_stmt FROM @vc_sql;
        EXECUTE vc_stmt;
        DEALLOCATE PREPARE vc_stmt;
    END IF;
END//

CREATE PROCEDURE vc_add_index(IN tbl VARCHAR(64), IN idx VARCHAR(64), IN cols TEXT)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = tbl AND INDEX_NAME = idx
    ) THEN
        SET @vc_sql = CONCAT('CREATE INDEX `', idx, '` ON `', tbl, '` (', cols, ')');
        PREPARE vc_stmt FROM @vc_sql;
        EXECUTE vc_stmt;
        DEALLOCATE PREPARE vc_stmt;
    END IF;
END//
DELIMITER ;

-- 1. Bổ sung giấy tờ xe, GPS cho bảng cars
CALL vc_add_column('cars', 'plate_number', "VARCHAR(20) DEFAULT ''");
CALL vc_add_column('cars', 'plate_type', "VARCHAR(20) NOT NULL DEFAULT 'white'");
CALL vc_add_column('cars', 'color', "VARCHAR(30) DEFAULT 'Trắng'");
CALL vc_add_column('cars', 'model_year', 'INT DEFAULT 2024');
CALL vc_add_column('cars', 'vin', "VARCHAR(30) DEFAULT ''");
CALL vc_add_column('cars', 'registration_expiry', 'DATE DEFAULT NULL');
CALL vc_add_column('cars', 'insurance_expiry', 'DATE DEFAULT NULL');
CALL vc_add_column('cars', 'registration_image', "VARCHAR(255) DEFAULT ''");
CALL vc_add_column('cars', 'insurance_image', "VARCHAR(255) DEFAULT ''");
CALL vc_add_column('cars', 'odometer', 'INT DEFAULT 0');
CALL vc_add_column('cars', 'lat', 'DECIMAL(10,6) DEFAULT NULL');
CALL vc_add_column('cars', 'lng', 'DECIMAL(10,6) DEFAULT NULL');
CALL vc_add_column('cars', 'speed', 'INT DEFAULT 0');
CALL vc_add_column('cars', 'maintenance_note', "VARCHAR(255) DEFAULT ''");
CALL vc_add_column('cars', 'maintenance_start', 'DATE DEFAULT NULL');
CALL vc_add_column('cars', 'maintenance_end', 'DATE DEFAULT NULL');
CALL vc_add_index('cars', 'idx_cars_status', 'status');

-- 1b. Danh mục màu xe
CREATE TABLE IF NOT EXISTS car_colors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    hex_code VARCHAR(20) NOT NULL DEFAULT '#ffffff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO car_colors (name, hex_code, status) VALUES
('Trắng', '#ffffff', 'active'),
('Đen', '#0f172a', 'active'),
('Bạc', '#cbd5e1', 'active'),
('Xám', '#64748b', 'active'),
('Xanh đêm', '#1e3a8a', 'active'),
('Xanh dương', '#2563eb', 'active'),
('Đỏ', '#dc2626', 'active'),
('Nâu', '#78350f', 'active');

-- 2. Khách hàng
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    address VARCHAR(255) DEFAULT '',
    birthday DATE DEFAULT NULL,
    gender ENUM('nam', 'nữ', 'khác') DEFAULT 'nam',
    avatar VARCHAR(255) DEFAULT '',
    identity_number VARCHAR(30) DEFAULT '',
    identity_front VARCHAR(255) DEFAULT '',
    identity_back VARCHAR(255) DEFAULT '',
    driver_license VARCHAR(50) DEFAULT '',
    license_class VARCHAR(20) DEFAULT '',
    license_expiry DATE DEFAULT NULL,
    license_front VARCHAR(255) DEFAULT '',
    license_back VARCHAR(255) DEFAULT '',
    notes TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_customers_phone (phone),
    INDEX idx_customers_identity (identity_number)
) ENGINE=InnoDB;

-- 3. Tài khoản
CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT DEFAULT NULL,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'customer') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_accounts_username (username),
    KEY fk_accounts_customer (customer_id)
) ENGINE=InnoDB;

-- 4. Đơn thuê bổ sung liên kết khách hàng + trạng thái pending
CALL vc_add_column('bookings', 'customer_id', 'INT DEFAULT NULL AFTER customer_phone');
CALL vc_add_column('bookings', 'notes', 'TEXT AFTER total_amount');
ALTER TABLE bookings
  MODIFY COLUMN status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'confirmed',
  MODIFY COLUMN driver_license VARCHAR(50) NOT NULL;

-- 5. Log trạng thái + biên bản bàn giao
CREATE TABLE IF NOT EXISTS booking_status_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    from_status VARCHAR(20) DEFAULT NULL,
    to_status VARCHAR(20) NOT NULL,
    note VARCHAR(255) DEFAULT '',
    changed_by VARCHAR(50) DEFAULT 'system',
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY fk_logs_booking (booking_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_inspections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    car_condition VARCHAR(30) DEFAULT 'Tốt',
    fuel_level VARCHAR(50) DEFAULT '',
    odometer INT DEFAULT 0,
    notes TEXT,
    handover_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY fk_inspection_booking (booking_id)
) ENGINE=InnoDB;

-- 6. Thêm khóa ngoại (có kiểm tra tồn tại để chạy lại không lỗi)
SET @vc_sql = IF((SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'accounts' AND CONSTRAINT_NAME = 'fk_accounts_customer') = 0,
    'ALTER TABLE accounts ADD CONSTRAINT fk_accounts_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL',
    'SELECT 1');
PREPARE vc_stmt FROM @vc_sql; EXECUTE vc_stmt; DEALLOCATE PREPARE vc_stmt;

SET @vc_sql = IF((SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'bookings' AND CONSTRAINT_NAME = 'fk_bookings_customer') = 0,
    'ALTER TABLE bookings ADD CONSTRAINT fk_bookings_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL',
    'SELECT 1');
PREPARE vc_stmt FROM @vc_sql; EXECUTE vc_stmt; DEALLOCATE PREPARE vc_stmt;

SET @vc_sql = IF((SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'booking_status_logs' AND CONSTRAINT_NAME = 'fk_logs_booking') = 0,
    'ALTER TABLE booking_status_logs ADD CONSTRAINT fk_logs_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE',
    'SELECT 1');
PREPARE vc_stmt FROM @vc_sql; EXECUTE vc_stmt; DEALLOCATE PREPARE vc_stmt;

SET @vc_sql = IF((SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'booking_inspections' AND CONSTRAINT_NAME = 'fk_inspection_booking') = 0,
    'ALTER TABLE booking_inspections ADD CONSTRAINT fk_inspection_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE',
    'SELECT 1');
PREPARE vc_stmt FROM @vc_sql; EXECUTE vc_stmt; DEALLOCATE PREPARE vc_stmt;

-- 7. Tài khoản admin mặc định (nếu chưa có): admin / admin123
INSERT INTO accounts (username, email, password_hash, role, status)
SELECT 'admin', 'admin@vietcar.vn', '$2y$10$gBsRdgwWy5A43TDCBmWIL.bFkXsE15aGmTLAMRMmD7n/2KYhHBVPa', 'admin', 'active'
WHERE NOT EXISTS (SELECT 1 FROM accounts WHERE username = 'admin');

-- 8. Gán tọa độ mặc định cho xe cũ (để bản đồ không bị trống)
UPDATE cars SET lat = 10.776900, lng = 106.700900 WHERE lat IS NULL AND city LIKE '%CM%';
UPDATE cars SET lat = 16.054400, lng = 108.202200 WHERE lat IS NULL AND city LIKE '%Nang%';
UPDATE cars SET lat = 10.238100, lng = 103.932800 WHERE lat IS NULL AND city LIKE '%Quoc%';
UPDATE cars SET lat = 21.028500, lng = 105.804800 WHERE lat IS NULL;
UPDATE cars SET plate_number = CONCAT('30A-', LPAD(id, 5, '0')) WHERE plate_number = '' OR plate_number IS NULL;

DROP PROCEDURE IF EXISTS vc_add_column;
DROP PROCEDURE IF EXISTS vc_add_index;

SELECT 'Migration hoàn tất. Đăng nhập: admin / admin123' AS thong_bao;
