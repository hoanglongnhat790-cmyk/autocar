-- Safe one-time migration: keeps existing cars and bookings.
-- Back up vietcar_db before applying this migration.
USE vietcar_db;

SET @has_plate_type = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'cars'
      AND column_name = 'plate_type'
);
SET @migration_sql = IF(
    @has_plate_type = 0,
    "ALTER TABLE cars ADD COLUMN plate_type ENUM('white', 'yellow', 'blue', 'red') NOT NULL DEFAULT 'white'",
    "SELECT 1"
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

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

-- Create one version for each existing car. Duplicate legacy plates are left
-- unset so every car is migrated and an administrator can correct the data.
INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
SELECT id, COALESCE(NULLIF(TRIM(color), ''), 'Trắng'), NULL,
       COALESCE(NULLIF(plate_type, ''), 'white'), COALESCE(image, ''), 1
FROM cars;

UPDATE car_variants v
JOIN cars c ON c.id = v.car_id
SET v.plate_number = NULLIF(TRIM(c.plate_number), '')
WHERE TRIM(COALESCE(c.plate_number, '')) <> ''
  AND (SELECT COUNT(*) FROM cars c2 WHERE TRIM(c2.plate_number) = TRIM(c.plate_number)) = 1;

-- Keep any color/plate selection recorded by the earlier booking flow as a
-- non-rentable historical version where the database has those legacy fields.
SET @has_legacy_variant_fields = (
    SELECT COUNT(*) = 2
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'bookings'
      AND column_name IN ('selected_color', 'selected_license_plate')
);
SET @migration_sql = IF(
    @has_legacy_variant_fields,
    "INSERT IGNORE INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
     SELECT DISTINCT b.car_id, COALESCE(NULLIF(TRIM(b.selected_color), ''), c.color),
            NULLIF(TRIM(b.selected_license_plate), ''), c.plate_type, c.image, 0
     FROM bookings b JOIN cars c ON c.id = b.car_id
     WHERE NULLIF(TRIM(b.selected_color), '') IS NOT NULL
        OR NULLIF(TRIM(b.selected_license_plate), '') IS NOT NULL",
    "SELECT 1"
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

ALTER TABLE bookings
    ADD COLUMN variant_id INT DEFAULT NULL,
    ADD COLUMN variant_color VARCHAR(50) DEFAULT NULL,
    ADD COLUMN variant_plate_number VARCHAR(20) DEFAULT NULL,
    ADD KEY idx_bookings_variant_period (variant_id, status, pickup_date, return_date),
    ADD CONSTRAINT fk_bookings_variant FOREIGN KEY (variant_id) REFERENCES car_variants(id) ON DELETE RESTRICT;

CREATE TABLE IF NOT EXISTS booking_status_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    from_status VARCHAR(20) DEFAULT NULL,
    to_status VARCHAR(20) NOT NULL,
    note VARCHAR(255) DEFAULT '',
    changed_by VARCHAR(50) DEFAULT 'system',
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_booking_status_logs_booking (booking_id),
    CONSTRAINT fk_booking_status_logs_booking
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS booking_inspections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    car_condition VARCHAR(30) DEFAULT 'Tốt',
    fuel_level VARCHAR(50) DEFAULT '',
    odometer INT DEFAULT 0,
    notes TEXT,
    handover_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_booking_inspections_booking (booking_id),
    CONSTRAINT fk_booking_inspections_booking
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    discount_type ENUM('fixed', 'percent') NOT NULL,
    discount_value INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by, changed_at)
SELECT b.id, NULL, b.status, 'Trạng thái hiện tại khi bật nhật ký lịch sử', 'migration', NOW()
FROM bookings b
WHERE NOT EXISTS (
    SELECT 1 FROM booking_status_logs l WHERE l.booking_id = b.id
);

SET @migration_sql = IF(
    @has_legacy_variant_fields,
    "UPDATE bookings b
     JOIN car_variants fallback_v ON fallback_v.car_id = b.car_id
     LEFT JOIN car_variants chosen_v
       ON chosen_v.car_id = b.car_id
      AND chosen_v.color = COALESCE(NULLIF(TRIM(b.selected_color), ''), fallback_v.color)
      AND chosen_v.plate_number <=> NULLIF(TRIM(b.selected_license_plate), '')
     SET b.variant_id = COALESCE(chosen_v.id, fallback_v.id),
         b.variant_color = COALESCE(NULLIF(TRIM(b.selected_color), ''), chosen_v.color, fallback_v.color),
         b.variant_plate_number = COALESCE(NULLIF(TRIM(b.selected_license_plate), ''), chosen_v.plate_number, fallback_v.plate_number)
     WHERE b.variant_id IS NULL",
    "UPDATE bookings b
     JOIN car_variants v ON v.car_id = b.car_id
     SET b.variant_id = v.id, b.variant_color = v.color, b.variant_plate_number = v.plate_number
     WHERE b.variant_id IS NULL"
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

ALTER TABLE bookings
    MODIFY status ENUM('pending', 'confirmed', 'in_rental', 'completed', 'cancelled', 'rejected')
    NOT NULL DEFAULT 'pending';
