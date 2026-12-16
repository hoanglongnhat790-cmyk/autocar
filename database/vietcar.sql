-- ============================================================
-- VietCar - CSDL cho hệ thống cho thuê xe + Admin Dashboard
-- Đã gộp toàn bộ schema & migration mới nhất vào một file duy nhất.
-- Chạy trực tiếp bằng phpMyAdmin (Import) hoặc:
--   mysql -uroot < database/vietcar.sql
-- Tạo thêm xe mẫu mà không xóa dữ liệu: php database/seed_fleet.php
-- ============================================================
CREATE DATABASE IF NOT EXISTS vietcar_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vietcar_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Xóa bảng con trước, bảng cha sau để tránh lỗi khóa ngoại (#3730) khi import lại
DROP TABLE IF EXISTS car_reviews;
DROP TABLE IF EXISTS support_tickets;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS booking_inspections;
DROP TABLE IF EXISTS booking_status_logs;
DROP TABLE IF EXISTS momo_payment_orders;
DROP TABLE IF EXISTS booking_payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS customer_favorites;
DROP TABLE IF EXISTS car_variants;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS promotions;
DROP TABLE IF EXISTS car_colors;
DROP TABLE IF EXISTS cars;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. Xe + thông tin giấy tờ xe
-- ------------------------------------------------------------
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    seats INT NOT NULL DEFAULT 5,
    transmission VARCHAR(50) NOT NULL DEFAULT 'Số tự động',
    fuel VARCHAR(30) NOT NULL DEFAULT 'Xăng',
    consumption VARCHAR(50) DEFAULT '6.5L/100km',
    price_per_day INT NOT NULL,
    city VARCHAR(50) NOT NULL,
    district VARCHAR(100) NOT NULL,
    rating DECIMAL(2,1) DEFAULT 5.0,
    trips INT DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    features VARCHAR(255) DEFAULT '',
    host_name VARCHAR(100) DEFAULT 'VietCar Partner',
    description TEXT,

    -- Giấy tờ & thông tin đăng ký xe
    plate_number VARCHAR(20) DEFAULT '',
    plate_type VARCHAR(20) NOT NULL DEFAULT 'white',
    color VARCHAR(30) DEFAULT 'Trắng',
    model_year INT DEFAULT 2024,
    vin VARCHAR(30) DEFAULT '',
    registration_expiry DATE DEFAULT NULL,
    insurance_expiry DATE DEFAULT NULL,
    registration_image VARCHAR(255) DEFAULT '',
    insurance_image VARCHAR(255) DEFAULT '',
    odometer INT DEFAULT 0,

    -- Vị trí GPS (dùng cho bản đồ giám sát đội xe)
    lat DECIMAL(10,6) DEFAULT NULL,
    lng DECIMAL(10,6) DEFAULT NULL,
    speed INT DEFAULT 0,

    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    maintenance_note VARCHAR(255) DEFAULT '',
    maintenance_start DATE DEFAULT NULL,
    maintenance_end DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cars_status (status),
    INDEX idx_cars_plate (plate_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 1b. Danh mục màu xe & phiên bản xe (quản lý trên admin)
-- ------------------------------------------------------------
CREATE TABLE car_colors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    hex_code VARCHAR(20) NOT NULL DEFAULT '#ffffff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE car_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    color VARCHAR(50) NOT NULL,
    plate_number VARCHAR(20) DEFAULT NULL,
    plate_type ENUM('white', 'yellow', 'blue', 'red') NOT NULL DEFAULT 'white',
    image VARCHAR(255) NOT NULL DEFAULT '',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_car_variants_plate (plate_number),
    KEY idx_car_variants_car_active (car_id, is_active),
    CONSTRAINT fk_car_variants_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Khách hàng (thông tin cá nhân + bằng lái + căn cước)
-- ------------------------------------------------------------
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    address VARCHAR(255) DEFAULT '',
    birthday DATE DEFAULT NULL,
    gender ENUM('nam', 'nữ', 'khác') DEFAULT 'nam',
    avatar VARCHAR(255) DEFAULT '',

    -- Căn cước công dân
    identity_number VARCHAR(30) DEFAULT '',
    identity_front VARCHAR(255) DEFAULT '',
    identity_back VARCHAR(255) DEFAULT '',

    -- Bằng lái xe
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Tài khoản đăng nhập & Xe yêu thích
-- ------------------------------------------------------------
CREATE TABLE accounts (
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
    KEY fk_accounts_customer (customer_id),
    CONSTRAINT fk_accounts_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customer_favorites (
    customer_id INT NOT NULL,
    car_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (customer_id, car_id),
    KEY idx_customer_favorites_car (car_id),
    CONSTRAINT fk_customer_favorites_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_customer_favorites_car
        FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Đơn thuê xe, thanh toán, lịch sử trạng thái & biên bản giao xe
-- ------------------------------------------------------------
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) NOT NULL UNIQUE,
    car_id INT NOT NULL,
    variant_id INT DEFAULT NULL,
    variant_color VARCHAR(50) DEFAULT NULL,
    variant_plate_number VARCHAR(20) DEFAULT NULL,
    customer_id INT DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    driver_license VARCHAR(50) NOT NULL,
    pickup_date DATETIME NOT NULL,
    return_date DATETIME NOT NULL,
    rental_days INT NOT NULL,
    delivery_type ENUM('pickup', 'delivery') DEFAULT 'pickup',
    promo_code VARCHAR(30) DEFAULT '',
    discount_amount INT DEFAULT 0,
    total_amount INT NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'in_rental', 'completed', 'cancelled', 'rejected') NOT NULL DEFAULT 'pending',
    archived_at DATETIME DEFAULT NULL,
    face_verification_status ENUM('pending', 'skipped', 'reviewed') NOT NULL DEFAULT 'pending',
    payment_method ENUM('momo', 'sepay', 'cash') NOT NULL DEFAULT 'sepay',
    payment_plan ENUM('deposit', 'full') NOT NULL DEFAULT 'full',
    payment_status ENUM('unpaid', 'deposit_paid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
    paid_amount INT NOT NULL DEFAULT 0,
    payment_reference VARCHAR(100) DEFAULT NULL,
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY fk_bookings_car (car_id),
    KEY fk_bookings_customer (customer_id),
    KEY idx_bookings_car_period (car_id, status, pickup_date, return_date),
    KEY idx_bookings_variant_period (variant_id, status, pickup_date, return_date),
    KEY idx_bookings_archive_status (archived_at, status, created_at),
    CONSTRAINT fk_bookings_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_variant FOREIGN KEY (variant_id) REFERENCES car_variants(id) ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    gateway VARCHAR(20) NOT NULL DEFAULT 'momo',
    gateway_transaction_id VARCHAR(100) NOT NULL,
    gateway_reference VARCHAR(100) DEFAULT NULL,
    transfer_content VARCHAR(255) DEFAULT NULL,
    amount INT NOT NULL,
    status ENUM('paid', 'deposit_paid', 'failed', 'refunded') NOT NULL,
    raw_payload JSON NULL,
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_booking_payments_gateway_tx (gateway_transaction_id),
    KEY idx_booking_payments_booking (booking_id),
    CONSTRAINT fk_booking_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE momo_payment_orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    request_id VARCHAR(100) NOT NULL UNIQUE,
    order_id VARCHAR(100) NOT NULL UNIQUE,
    transaction_id VARCHAR(100) DEFAULT NULL,
    amount INT NOT NULL,
    pay_url TEXT NOT NULL,
    status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_momo_payment_orders_booking (booking_id, status, created_at),
    CONSTRAINT fk_momo_payment_orders_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_status_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    from_status VARCHAR(20) DEFAULT NULL,
    to_status VARCHAR(20) NOT NULL,
    note VARCHAR(255) DEFAULT '',
    changed_by VARCHAR(50) DEFAULT 'system',
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY fk_logs_booking (booking_id),
    CONSTRAINT fk_logs_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_inspections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    car_condition VARCHAR(30) DEFAULT 'Tốt',
    fuel_level VARCHAR(50) DEFAULT '',
    odometer INT DEFAULT 0,
    notes TEXT,
    handover_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY fk_inspection_booking (booking_id),
    CONSTRAINT fk_inspection_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Mã khuyến mãi
-- ------------------------------------------------------------
CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    discount_type ENUM('fixed', 'percent') NOT NULL,
    discount_value INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Khôi phục mật khẩu, Hỗ trợ khách hàng & Đánh giá xe
-- ------------------------------------------------------------
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_password_resets_token (token_hash),
    KEY idx_password_resets_account (account_id, expires_at),
    CONSTRAINT fk_password_resets_account FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE support_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT DEFAULT NULL,
    booking_code VARCHAR(20) DEFAULT '',
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved') NOT NULL DEFAULT 'open',
    admin_reply TEXT,
    replied_by VARCHAR(50) DEFAULT NULL,
    replied_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_support_tickets_status (status, created_at),
    KEY fk_support_tickets_customer (customer_id),
    CONSTRAINT fk_support_tickets_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE car_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    car_id INT NOT NULL,
    customer_id INT DEFAULT NULL,
    reviewer_name VARCHAR(100) NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_car_reviews_booking (booking_id),
    KEY idx_car_reviews_car (car_id, created_at),
    CONSTRAINT fk_car_reviews_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_car_reviews_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    CONSTRAINT fk_car_reviews_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Dữ liệu mẫu
-- Mật khẩu demo: admin@gmail.com / 123456  •  staff / 123456  •  minh.nguyen / 123456
-- ------------------------------------------------------------
INSERT INTO promotions (code, discount_type, discount_value, is_active) VALUES
('CHAO2026', 'fixed', 150000, 1),
('GIAM10', 'percent', 10, 1);

INSERT INTO car_colors (name, hex_code, status) VALUES
('Trắng', '#ffffff', 'active'),
('Đen', '#0f172a', 'active'),
('Bạc', '#cbd5e1', 'active'),
('Xám', '#64748b', 'active'),
('Xanh đêm', '#1e3a8a', 'active'),
('Xanh dương', '#2563eb', 'active'),
('Đỏ', '#dc2626', 'active'),
('Nâu', '#78350f', 'active');

INSERT INTO cars
(name, brand, category, seats, transmission, fuel, consumption, price_per_day, city, district, rating, trips, image, features, host_name, description, plate_number, color, model_year, vin, registration_expiry, insurance_expiry, registration_image, insurance_image, odometer, lat, lng, speed, status) VALUES
('VinFast VF 8 Plus 2025', 'VinFast', 'Xe điện', 5, 'Số tự động', 'Điện', '420 km/lần sạc', 1150000, 'Hà Nội', 'Cầu Giấy, Hà Nội', 4.9, 68, 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=900&q=80', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Minh Tuấn Auto', 'SUV điện thông minh trang bị trợ lý ảo tiếng Việt, miễn phí sạc tại trạm V-Green.', '30A-12345', 'Xanh đêm', 2025, 'VF8E5A202500128', '2027-06-30', '2027-05-20', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 12500, 21.028500, 105.804800, 0, 'available'),
('Mazda 3 Luxury 2024', 'Mazda', '4 chỗ', 4, 'Số tự động', 'Xăng', '6.2L/100km', 750000, 'Hà Nội', 'Thanh Xuân, Hà Nội', 4.8, 112, 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80', 'Cảm biến lùi,Bản đồ GPS,Cửa sổ trời', 'Hoàng Nam Car', 'Thiết kế KODO sang trọng, vận hành êm ái, tiết kiệm nhiên liệu.', '29B-45678', 'Trắng', 2024, 'JMZBNKAA2R1234567', '2027-03-15', '2026-12-10', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 28600, 21.027800, 105.834200, 42, 'available'),
('Hyundai SantaFe Calligraphy 2025', 'Hyundai', '7 chỗ', 7, 'Số tự động', 'Dầu', '6.8L/100km', 1350000, 'TP.HCM', 'Quận 7, TP.HCM', 5.0, 54, 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=900&q=80', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Saigon Premium Fleet', 'SUV 7 chỗ thế hệ mới rộng rãi cho gia đình du lịch dài ngày.', '51G-11223', 'Đen', 2025, 'KMHS281AWLU123456', '2028-01-20', '2027-11-11', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 8900, 10.776900, 106.700900, 0, 'rented'),
('Toyota Corolla Cross 1.8V 2024', 'Toyota', '5 chỗ', 5, 'Số tự động', 'Xăng', '6.5L/100km', 890000, 'Đà Nẵng', 'Hải Châu, Đà Nẵng', 4.9, 95, 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=80', 'Camera 360,Cảm biến lùi,Bản đồ GPS', 'Đà Nẵng Travel Car', 'Gầm cao linh hoạt, giao xe miễn phí tại sân bay Quốc tế Đà Nẵng.', '43A-55667', 'Bạc', 2024, 'RKTB21A1234567890', '2027-08-08', '2027-07-30', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 34200, 16.054400, 108.202200, 35, 'available'),
('Ford Ranger Wildtrak 2024', 'Ford', 'Bán tải', 5, 'Số tự động', 'Dầu', '7.5L/100km', 1100000, 'Phú Quốc', 'Dương Đông, Phú Quốc', 4.8, 41, 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?auto=format&fit=crop&w=900&q=80', 'Camera 360,Cửa sổ trời,Bản đồ GPS', 'Đảo Ngọc Auto', 'Bán tải mạnh mẽ chinh phục mọi cung đường đảo ngọc.', '83C-99001', 'Xám', 2024, 'MCA2UXXH9R1234567', '2026-12-30', '2027-01-15', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 41800, 10.238100, 103.932800, 0, 'maintenance'),
('Kia Carnival Signature 2024', 'Kia', '7 chỗ', 7, 'Số tự động', 'Dầu', '7.0L/100km', 1650000, 'Hà Nội', 'Long Biên, Hà Nội', 4.9, 73, 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'VIP Limousine Hà Nội', 'MPV 7 ghế thương gia chỉnh điện, cửa lùa tự động.', '22A-77889', 'Đen', 2024, 'KNAMC81ADR1234567', '2027-10-05', '2027-09-22', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 19700, 21.033800, 105.849100, 28, 'available');

INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
SELECT id, color, NULLIF(plate_number, ''), plate_type, image, 1 FROM cars;

INSERT INTO customers
(full_name, phone, email, address, birthday, gender, avatar, identity_number, identity_front, identity_back, driver_license, license_class, license_expiry, license_front, license_back, notes, status) VALUES
('Nguyễn Văn Minh', '0912345678', 'minh.nguyen@example.com', '12 Nguyễn Văn Huyên, Cầu Giấy, Hà Nội', '1992-05-14', 'nam', 'https://placehold.co/200x200/10b981/ffffff?text=NM', '001092012345', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '790123456789', 'B2', '2028-04-10', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', 'Khách thân thiết, thanh toán đúng hạn.', 'active'),
('Trần Thị Hoa', '0987654321', 'hoa.tran@example.com', '45 Lê Văn Lương, Quận 7, TP.HCM', '1995-09-02', 'nữ', 'https://placehold.co/200x200/0ea5e9/ffffff?text=TH', '002095008876', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '790987654321', 'C1', '2027-11-05', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', 'Thích xe 7 chỗ cho chuyến đi gia đình.', 'active'),
('Lê Đức Anh', '0333456789', 'ducanh.le@example.com', '88 Trần Phú, Hải Châu, Đà Nẵng', '1988-01-20', 'nam', 'https://placehold.co/200x200/f59e0b/ffffff?text=LA', '003088001122', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '803345678901', 'B2', '2029-02-18', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', '', 'active'),
('Phạm Quỳnh Anh', '0909123456', 'quynh.pham@example.com', '7 Hoàng Quốc Việt, Long Biên, Hà Nội', '1999-12-30', 'nữ', 'https://placehold.co/200x200/8b5cf6/ffffff?text=PQ', '004099009988', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '820912345678', 'B1', '2026-08-15', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', 'Bằng lái sắp hết hạn, cần nhắc nhở.', 'inactive');

INSERT INTO accounts (customer_id, username, email, password_hash, role, status, last_login_at) VALUES
(NULL, 'admin@gmail.com', 'admin@gmail.com', '$2y$10$csCA71d0Zb86E72P5RzDI.o0K4aALu24GYuL3Xhs3KAAkh1cBTgRa', 'admin', 'active', '2026-11-24 09:15:00'),
(NULL, 'staff', 'staff@vietcar.vn', '$2y$10$8fy/a1QL.MJj.exTfiirreZHIjGMFTaFPJKTxP.sIW1vfYWp.HpNK', 'staff', 'active', '2026-11-23 16:40:00'),
(1, 'minh.nguyen', 'minh.nguyen@example.com', '$2y$10$8fy/a1QL.MJj.exTfiirreZHIjGMFTaFPJKTxP.sIW1vfYWp.HpNK', 'customer', 'active', NULL),
(2, 'hoa.tran', 'hoa.tran@example.com', '$2y$10$8fy/a1QL.MJj.exTfiirreZHIjGMFTaFPJKTxP.sIW1vfYWp.HpNK', 'customer', 'active', NULL);

INSERT INTO bookings
(booking_code, car_id, customer_id, customer_name, customer_phone, driver_license, pickup_date, return_date, rental_days, delivery_type, promo_code, discount_amount, total_amount, notes, status, created_at) VALUES
('VC2026001', 1, 1, 'Nguyễn Văn Minh', '0912345678', '790123456789', '2026-10-20 08:00:00', '2026-10-23 08:00:00', 3, 'delivery', 'CHAO2026', 150000, 3620000, 'Giao xe tại sân bay Nội Bài.', 'completed', '2026-10-18 10:30:00'),
('VC2026002', 3, 2, 'Trần Thị Hoa', '0987654321', '790987654321', '2026-11-25 09:00:00', '2026-11-28 09:00:00', 3, 'pickup', '', 0, 4050000, '', 'confirmed', '2026-11-22 14:05:00'),
('VC2026003', 4, 3, 'Lê Đức Anh', '0333456789', '803345678901', '2026-12-01 07:00:00', '2026-12-04 07:00:00', 3, 'delivery', 'GIAM10', 267000, 3033000, 'Nhận xe tại sân bay Đà Nẵng.', 'pending', '2026-11-24 08:45:00'),
('VC2026004', 5, 4, 'Phạm Quỳnh Anh', '0909123456', '820912345678', '2026-11-10 08:00:00', '2026-11-12 08:00:00', 2, 'pickup', '', 0, 2190000, 'Khách hủy vì thay đổi lịch trình.', 'cancelled', '2026-09-28 11:20:00');

UPDATE bookings b
JOIN car_variants v ON v.car_id = b.car_id
SET b.variant_id = v.id, b.variant_color = v.color, b.variant_plate_number = v.plate_number;

INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by, changed_at) VALUES
(1, NULL, 'confirmed', 'Đơn mới được tạo', 'system', '2026-10-18 10:30:00'),
(1, 'confirmed', 'completed', 'Khách trả xe đúng hạn', 'admin', '2026-10-23 09:10:00'),
(2, NULL, 'confirmed', 'Đã xác nhận với khách hàng', 'staff', '2026-11-22 14:20:00'),
(3, NULL, 'pending', 'Chờ thanh toán / xác nhận', 'system', '2026-11-24 08:45:00'),
(4, NULL, 'confirmed', 'Đơn mới được tạo', 'system', '2026-09-28 11:20:00'),
(4, 'confirmed', 'cancelled', 'Khách hủy chuyến', 'staff', '2026-10-01 09:00:00');

INSERT INTO car_reviews (booking_id, car_id, customer_id, reviewer_name, rating, comment, created_at) VALUES
(1, 1, 1, 'Nguyễn Văn Minh', 5, 'Xe sạch sẽ, vận hành êm, giao nhận đúng giờ tại sân bay.', '2026-10-23 11:30:00');

INSERT INTO support_tickets (customer_id, booking_code, name, phone, email, subject, message, status, admin_reply, replied_by, replied_at) VALUES
(2, 'VC2026002', 'Trần Thị Hoa', '0987654321', 'hoa.tran@example.com', 'Xác nhận điểm nhận xe', 'Nhờ nhân viên xác nhận giúp mình thời gian nhận xe sáng 25/11.', 'resolved', 'Đã xác nhận với khách qua điện thoại, xe sẵn sàng lúc 09:00.', 'staff', '2026-11-22 15:00:00');
