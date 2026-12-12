-- VietCar one-time migration for an existing installation.
-- BACK UP vietcar_db before running. Run this script only once.
USE vietcar_db;

ALTER TABLE bookings
    MODIFY status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending';

CREATE INDEX idx_bookings_car_period
    ON bookings (car_id, status, pickup_date, return_date);
