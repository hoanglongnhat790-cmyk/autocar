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
    delivery_lat DECIMAL(10, 7) DEFAULT NULL,
    delivery_lng DECIMAL(10, 7) DEFAULT NULL,
    delivery_address VARCHAR(255) DEFAULT NULL,
    delivery_confirmed TINYINT(1) NOT NULL DEFAULT 0,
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

CREATE TABLE refund_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    customer_id INT DEFAULT NULL,
    requested_amount INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'processing', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
    admin_note VARCHAR(500) DEFAULT '',
    processed_by VARCHAR(100) DEFAULT NULL,
    processed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_refund_booking (booking_id, status),
    KEY idx_refund_customer (customer_id, created_at),
    CONSTRAINT fk_refund_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_refund_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE refund_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    refund_id INT NOT NULL,
    from_status VARCHAR(30) DEFAULT NULL,
    to_status VARCHAR(30) NOT NULL,
    note VARCHAR(500) DEFAULT '',
    changed_by VARCHAR(100) DEFAULT 'system',
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_refund_logs_refund (refund_id, changed_at),
    CONSTRAINT fk_refund_logs_refund FOREIGN KEY (refund_id) REFERENCES refund_requests(id) ON DELETE CASCADE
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
('VinFast VF 8 Plus 2025', 'VinFast', 'Xe điện', 5, 'Số tự động', 'Điện', '420 km/lần sạc', 1150000, 'Hà Nội', 'Cầu Giấy, Hà Nội', 4.9, 68, 'images/cars/vf8-xanh-dem.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Minh Tuấn Auto', 'SUV điện thông minh trang bị trợ lý ảo tiếng Việt, miễn phí sạc tại trạm V-Green khắp Hà Nội.', '30A-12345', 'Xanh đêm', 2025, 'VF8E5A202500128', '2027-06-30', '2027-05-20', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 12500, 21.028500, 105.804800, 0, 'available'),
('Mazda 3 Luxury 2024', 'Mazda', '4 chỗ', 4, 'Số tự động', 'Xăng', '6.2L/100km', 750000, 'Hà Nội', 'Thanh Xuân, Hà Nội', 4.8, 112, 'images/cars/mazda3-trang.jpg', 'Cảm biến lùi,Bản đồ GPS,Cửa sổ trời', 'Hoàng Nam Car', 'Thiết kế KODO sang trọng, vận hành êm ái, tiết kiệm nhiên liệu trên phố Hà Nội.', '29B-45678', 'Trắng', 2024, 'JMZBNKAA2R1234567', '2027-03-15', '2026-12-10', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 28600, 21.001200, 105.811500, 42, 'available'),
('Hyundai SantaFe Calligraphy 2025', 'Hyundai', '7 chỗ', 7, 'Số tự động', 'Dầu', '6.8L/100km', 1350000, 'Hà Nội', 'Đống Đa, Hà Nội', 5.0, 54, 'images/cars/santafe-den.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'VietCar Đống Đa', 'SUV 7 chỗ thế hệ mới rộng rãi cho gia đình di chuyển nội đô và ngoại thành Hà Nội.', '30G-11223', 'Đen', 2025, 'KMHS281AWLU123456', '2028-01-20', '2027-11-11', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 8900, 21.018100, 105.829200, 0, 'rented'),
('Toyota Corolla Cross 1.8V 2024', 'Toyota', '5 chỗ', 5, 'Số tự động', 'Xăng', '6.5L/100km', 890000, 'Hà Nội', 'Tây Hồ, Hà Nội', 4.9, 95, 'images/cars/corollacross-xam.jpg', 'Camera 360,Cảm biến lùi,Bản đồ GPS', 'Tây Hồ Auto', 'Gầm cao linh hoạt, hỗ trợ giao xe tận nơi tại khu vực Tây Hồ và sân bay Nội Bài.', '30H-55667', 'Xám', 2024, 'RKTB21A1234567890', '2027-08-08', '2027-07-30', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 34200, 21.069500, 105.818600, 35, 'available'),
('Ford Ranger Wildtrak 2024', 'Ford', 'Bán tải', 5, 'Số tự động', 'Dầu', '7.5L/100km', 1100000, 'Hà Nội', 'Nam Từ Liêm, Hà Nội', 4.8, 41, 'images/cars/ranger-xam.jpg', 'Camera 360,Cửa sổ trời,Bản đồ GPS', 'Thủ Đô Auto', 'Bán tải mạnh mẽ phù hợp công tác và những chuyến đi cuối tuần quanh Hà Nội.', '30C-99001', 'Xám', 2024, 'MCA2UXXH9R1234567', '2026-12-30', '2027-01-15', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 41800, 21.015600, 105.764400, 0, 'maintenance'),
('Kia Carnival Signature 2024', 'Kia', '7 chỗ', 7, 'Số tự động', 'Dầu', '7.0L/100km', 1650000, 'Hà Nội', 'Long Biên, Hà Nội', 4.9, 73, 'images/cars/carnival-den.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'VIP Limousine Hà Nội', 'MPV 7 ghế thương gia chỉnh điện, cửa lùa tự động, đón tiễn sân bay Nội Bài.', '30E-77889', 'Đen', 2024, 'KNAMC81ADR1234567', '2027-10-05', '2027-09-22', 'https://placehold.co/600x400/0f766e/ffffff?text=Dang+ky+xe', 'https://placehold.co/600x400/1e3a8a/ffffff?text=Bao+hiem', 19700, 21.038800, 105.879100, 28, 'available'),
('Toyota Camry 2.5Q 2023', 'Toyota', '4 chỗ', 5, 'Số tự động', 'Xăng', '7.5L/100km', 1050000, 'Hà Nội', 'Hai Bà Trưng, Hà Nội', 4.9, 32, 'images/cars/camry-xam.jpg', 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Cửa sổ trời', 'VietCar Premium', 'Sedan hạng D rộng rãi, nội thất tiện nghi, phù hợp công tác và đón đối tác tại Hà Nội.', '30K-88001', 'Xám', 2023, 'JTNB11HK803012345', '2027-09-15', '2027-08-20', '', '', 22100, 21.009100, 105.854800, 0, 'available'),
('Honda City RS 2024', 'Honda', '4 chỗ', 5, 'Số tự động', 'Xăng', '5.7L/100km', 680000, 'Hà Nội', 'Cầu Giấy, Hà Nội', 4.8, 48, 'images/cars/city-trang.jpg', 'Camera lùi,Cảm biến lùi,Kết nối Bluetooth,Bản đồ GPS', 'Hanoi City Car', 'Sedan đô thị tiết kiệm nhiên liệu, dễ lái và thuận tiện cho những chuyến đi trong nội thành Hà Nội.', '30K-88004', 'Trắng', 2024, 'MRHGN2680RT100234', '2027-11-10', '2027-10-15', '', '', 14300, 21.035200, 105.792400, 0, 'available'),
('Kia Seltos Premium 2024', 'Kia', '5 chỗ', 5, 'Số tự động', 'Xăng', '6.5L/100km', 820000, 'Hà Nội', 'Ba Đình, Hà Nội', 4.9, 27, 'images/cars/seltos-xam.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Ba Đình Drive', 'SUV đô thị gầm cao, khoang hành khách rộng và tiện nghi cho mọi cung đường Hà Nội.', '30K-88007', 'Xám', 2024, 'KNAPB813MRT200345', '2027-07-22', '2027-06-30', '', '', 18400, 21.034100, 105.819800, 0, 'available'),
('Mitsubishi Xpander Cross 2023', 'Mitsubishi', '7 chỗ', 7, 'Số tự động', 'Xăng', '7.0L/100km', 900000, 'Hà Nội', 'Hà Đông, Hà Nội', 4.8, 39, 'images/cars/xpander-bac.jpg', 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Điều hòa tự động', 'Hanoi Family Fleet', 'MPV 7 chỗ linh hoạt, nhiều không gian hành lý cho gia đình và nhóm bạn tại Hà Nội.', '30K-88010', 'Bạc', 2023, 'MK2LRNC1WRJ000456', '2027-08-18', '2027-08-01', '', '', 25600, 20.971200, 105.778900, 0, 'available'),
('Ford Everest Titanium 2024', 'Ford', '7 chỗ', 7, 'Số tự động', 'Dầu', '8.5L/100km', 1450000, 'Hà Nội', 'Long Biên, Hà Nội', 5.0, 29, 'images/cars/everest-den.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Capital SUV', 'SUV 7 chỗ mạnh mẽ, phù hợp đường dài từ Hà Nội đi các tỉnh lân cận.', '30H-88013', 'Đen', 2024, 'MNBUMFF80RW100567', '2028-02-14', '2027-12-20', '', '', 11200, 21.046200, 105.890200, 0, 'available'),
('Hyundai Tucson 2.0 Đặc biệt 2024', 'Hyundai', '5 chỗ', 5, 'Số tự động', 'Xăng', '7.8L/100km', 980000, 'Hà Nội', 'Hoàng Mai, Hà Nội', 4.9, 34, 'images/cars/tucson-bac.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'VietCar Premium', 'Crossover 5 chỗ thiết kế hiện đại, vận hành êm và nhiều tiện nghi an toàn.', '30L-88016', 'Bạc', 2024, 'KMHJC81EARU100678', '2027-12-01', '2027-11-15', '', '', 15900, 20.976500, 105.847600, 0, 'available'),
('VinFast VF e34 Plus 2023', 'VinFast', 'Xe điện', 5, 'Số tự động', 'Điện', '285 km/lần sạc', 880000, 'Hà Nội', 'Bắc Từ Liêm, Hà Nội', 4.8, 52, 'images/cars/vfe34-xanh-dem.jpg', 'Camera 360,Cảm biến lùi,Bản đồ GPS,Trợ lý giọng nói', 'Green Mobility Hà Nội', 'Xe điện êm ái, thân thiện môi trường, phù hợp di chuyển hằng ngày trong nội thành Hà Nội.', '30K-88019', 'Xanh đêm', 2023, 'VF34E5A202300789', '2027-07-05', '2027-06-25', '', '', 21400, 21.070200, 105.774500, 0, 'available'),
('Honda CR-V G 2023', 'Honda', '7 chỗ', 7, 'Số tự động', 'Xăng', '7.4L/100km', 1180000, 'Hà Nội', 'Thanh Xuân, Hà Nội', 4.9, 44, 'images/cars/crv-bac.jpg', 'Camera lùi,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Hanoi Family Car', 'SUV gia đình 7 chỗ, khoang lái rộng, xuất phát thuận tiện từ khu vực Thanh Xuân, Hà Nội.', '30K-88022', 'Bạc', 2023, 'MRHRW1830PT100890', '2027-09-28', '2027-09-10', '', '', 27300, 20.996800, 105.803200, 0, 'available'),
('Mazda CX-5 Premium 2024', 'Mazda', '5 chỗ', 5, 'Số tự động', 'Xăng', '7.0L/100km', 920000, 'Hà Nội', 'Mỹ Đình, Nam Từ Liêm, Hà Nội', 4.9, 61, 'images/cars/cx5-do.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Mỹ Đình Fleet', 'Crossover sang trọng, cân bằng giữa sự thoải mái và khả năng vận hành linh hoạt.', '30K-88025', 'Đỏ', 2024, 'JM6KF2W7AR0100901', '2028-01-12', '2027-12-30', '', '', 13800, 21.021800, 105.770400, 0, 'available'),
('Toyota Vios G 2024', 'Toyota', '4 chỗ', 5, 'Số tự động', 'Xăng', '5.8L/100km', 620000, 'Hà Nội', 'Đống Đa, Hà Nội', 4.7, 79, 'images/cars/vios-trang.jpg', 'Camera lùi,Cảm biến lùi,Bluetooth,Bản đồ GPS', 'Hanoi City Drive', 'Sedan tiết kiệm, dễ sử dụng và phù hợp cho nhu cầu di chuyển hằng ngày tại Hà Nội.', '30K-88028', 'Trắng', 2024, 'RL4B23F30R1101012', '2027-10-20', '2027-10-05', '', '', 16500, 21.014500, 105.823500, 0, 'available'),
('Mercedes-Benz C300 AMG 2024', 'Mercedes', '4 chỗ', 5, 'Số tự động', 'Xăng', '7.6L/100km', 2250000, 'Hà Nội', 'Ba Đình, Hà Nội', 5.0, 24, 'images/cars/c300-den.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Hanoi Luxury Fleet', 'Sedan thể thao hạng sang với gói ngoại thất AMG, nội thất da cao cấp và âm thanh Burmester.', '30K-88031', 'Đen', 2024, 'W1KWF8HB5RR101123', '2028-03-18', '2028-02-28', '', '', 9200, 21.037800, 105.838400, 0, 'available'),
('Mercedes-Benz GLC 300 4MATIC 2024', 'Mercedes', '5 chỗ', 5, 'Số tự động', 'Xăng', '8.2L/100km', 2650000, 'Hà Nội', 'Hoàn Kiếm, Hà Nội', 5.0, 19, 'images/cars/glc300-trang.jpg', 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS', 'Hanoi Luxury Auto', 'SUV hạng sang dẫn động 4 bánh toàn thời gian, êm ái và đẳng cấp cho công tác, sự kiện tại Hà Nội.', '30K-88034', 'Trắng', 2024, 'W1N0G8EB6RF101234', '2028-04-22', '2028-03-15', '', '', 7800, 21.028900, 105.852500, 0, 'available');

INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
SELECT id, color, NULLIF(plate_number, ''), plate_type, image, 1 FROM cars;

INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
SELECT c.id, v.color, v.plate, 'white', v.image, 1
FROM cars c
JOIN (
    SELECT '30A-12345' AS base_plate, 'Đen' AS color, '30A-12346' AS plate, 'images/cars/vf8-den.jpg' AS image
    UNION ALL SELECT '30A-12345', 'Đỏ', '30A-12347', 'images/cars/vf8-do.jpg'
    UNION ALL SELECT '29B-45678', 'Xám', '29B-45679', 'images/cars/mazda3-xam.jpg'
    UNION ALL SELECT '29B-45678', 'Đỏ', '29B-45680', 'images/cars/mazda3-do.jpg'
    UNION ALL SELECT '30G-11223', 'Trắng', '30G-11224', 'images/cars/santafe-trang.jpg'
    UNION ALL SELECT '30G-11223', 'Xám', '30G-11225', 'images/cars/santafe-xam.jpg'
    UNION ALL SELECT '30H-55667', 'Trắng', '30H-55668', 'images/cars/corollacross-trang.jpg'
    UNION ALL SELECT '30H-55667', 'Đen', '30H-55669', 'images/cars/corollacross-den.jpg'
    UNION ALL SELECT '30C-99001', 'Đen', '30C-99002', 'images/cars/ranger-den.jpg'
    UNION ALL SELECT '30C-99001', 'Xanh dương', '30C-99003', 'images/cars/ranger-xanh-duong.jpg'
    UNION ALL SELECT '30E-77889', 'Bạc', '30E-77890', 'images/cars/carnival-bac.jpg'
    UNION ALL SELECT '30E-77889', 'Xanh đêm', '30E-77891', 'images/cars/carnival-xanh-dem.jpg'
    UNION ALL SELECT '30K-88001', 'Bạc', '30K-88002', 'images/cars/camry-bac.jpg'
    UNION ALL SELECT '30K-88001', 'Xanh dương', '30K-88003', 'images/cars/camry-xanh-duong.jpg'
    UNION ALL SELECT '30K-88004', 'Đỏ', '30K-88005', 'images/cars/city-do.jpg'
    UNION ALL SELECT '30K-88004', 'Đen', '30K-88006', 'images/cars/city-den.jpg'
    UNION ALL SELECT '30K-88007', 'Trắng', '30K-88008', 'images/cars/seltos-trang.jpg'
    UNION ALL SELECT '30K-88007', 'Xanh đêm', '30K-88009', 'images/cars/seltos-xanh-dem.jpg'
    UNION ALL SELECT '30K-88010', 'Trắng', '30K-88011', 'images/cars/xpander-trang.jpg'
    UNION ALL SELECT '30K-88010', 'Nâu', '30K-88012', 'images/cars/xpander-nau.jpg'
    UNION ALL SELECT '30H-88013', 'Trắng', '30H-88014', 'images/cars/everest-trang.jpg'
    UNION ALL SELECT '30H-88013', 'Bạc', '30H-88015', 'images/cars/everest-bac.jpg'
    UNION ALL SELECT '30L-88016', 'Đen', '30L-88017', 'images/cars/tucson-den.jpg'
    UNION ALL SELECT '30L-88016', 'Đỏ', '30L-88018', 'images/cars/tucson-do.jpg'
    UNION ALL SELECT '30K-88019', 'Trắng', '30K-88020', 'images/cars/vfe34-trang.jpg'
    UNION ALL SELECT '30K-88019', 'Đỏ', '30K-88021', 'images/cars/vfe34-do.jpg'
    UNION ALL SELECT '30K-88022', 'Trắng', '30K-88023', 'images/cars/crv-trang.jpg'
    UNION ALL SELECT '30K-88022', 'Xám', '30K-88024', 'images/cars/crv-xam.jpg'
    UNION ALL SELECT '30K-88025', 'Trắng', '30K-88026', 'images/cars/cx5-trang.jpg'
    UNION ALL SELECT '30K-88025', 'Xám', '30K-88027', 'images/cars/cx5-xam.jpg'
    UNION ALL SELECT '30K-88028', 'Bạc', '30K-88029', 'images/cars/vios-bac.jpg'
    UNION ALL SELECT '30K-88028', 'Đen', '30K-88030', 'images/cars/vios-den.jpg'
    UNION ALL SELECT '30K-88031', 'Trắng', '30K-88032', 'images/cars/c300-trang.jpg'
    UNION ALL SELECT '30K-88031', 'Xanh đêm', '30K-88033', 'images/cars/c300-xanh-dem.jpg'
    UNION ALL SELECT '30K-88034', 'Đen', '30K-88035', 'images/cars/glc300-den.jpg'
    UNION ALL SELECT '30K-88034', 'Xanh dương', '30K-88036', 'images/cars/glc300-xanh-duong.jpg'
) v ON v.base_plate = c.plate_number;

INSERT INTO customers
(full_name, phone, email, address, birthday, gender, avatar, identity_number, identity_front, identity_back, driver_license, license_class, license_expiry, license_front, license_back, notes, status) VALUES
('Nguyễn Văn Minh', '0912345678', 'minh.nguyen@example.com', '12 Nguyễn Văn Huyên, Cầu Giấy, Hà Nội', '1992-05-14', 'nam', 'https://placehold.co/200x200/10b981/ffffff?text=NM', '001092012345', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '790123456789', 'B2', '2028-04-10', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', 'Khách thân thiết, thanh toán đúng hạn.', 'active'),
('Trần Thị Hoa', '0987654321', 'hoa.tran@example.com', '45 Lê Văn Lương, Thanh Xuân, Hà Nội', '1995-09-02', 'nữ', 'https://placehold.co/200x200/0ea5e9/ffffff?text=TH', '002095008876', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '790987654321', 'C1', '2027-11-05', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', 'Thích xe 7 chỗ cho chuyến đi gia đình.', 'active'),
('Lê Đức Anh', '0333456789', 'ducanh.le@example.com', '88 Trần Duy Hưng, Cầu Giấy, Hà Nội', '1988-01-20', 'nam', 'https://placehold.co/200x200/f59e0b/ffffff?text=LA', '003088001122', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau', '803345678901', 'B2', '2029-02-18', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc', 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau', '', 'active'),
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
('VC2026003', 4, 3, 'Lê Đức Anh', '0333456789', '803345678901', '2026-12-01 07:00:00', '2026-12-04 07:00:00', 3, 'delivery', 'GIAM10', 267000, 3033000, 'Nhận xe tại Mỹ Đình, Hà Nội.', 'pending', '2026-11-24 08:45:00'),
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
