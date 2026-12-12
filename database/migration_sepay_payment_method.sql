ALTER TABLE bookings
    MODIFY COLUMN payment_method ENUM('momo', 'sepay', 'cash') NOT NULL DEFAULT 'sepay';
