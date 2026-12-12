ALTER TABLE bookings
    ADD COLUMN payment_method ENUM('momo', 'sepay', 'cash') NOT NULL DEFAULT 'sepay',
    ADD COLUMN payment_plan ENUM('deposit', 'full') NOT NULL DEFAULT 'full';
