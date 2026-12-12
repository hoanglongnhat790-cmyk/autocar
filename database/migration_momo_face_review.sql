ALTER TABLE bookings
    ADD COLUMN face_verification_status ENUM('pending', 'skipped', 'reviewed')
        NOT NULL DEFAULT 'pending';

ALTER TABLE booking_payments
    MODIFY gateway VARCHAR(20) NOT NULL DEFAULT 'momo';

CREATE TABLE IF NOT EXISTS momo_payment_orders (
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
    CONSTRAINT fk_momo_payment_orders_booking FOREIGN KEY (booking_id)
        REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;
