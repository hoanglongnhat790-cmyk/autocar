CREATE TABLE IF NOT EXISTS booking_payments (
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
    CONSTRAINT fk_booking_payments_booking FOREIGN KEY (booking_id)
        REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE bookings
    ADD COLUMN payment_status ENUM('unpaid', 'deposit_paid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
    ADD COLUMN paid_amount INT NOT NULL DEFAULT 0,
    ADD COLUMN payment_reference VARCHAR(100) DEFAULT NULL,
    ADD COLUMN paid_at DATETIME DEFAULT NULL;
