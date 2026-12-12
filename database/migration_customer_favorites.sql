-- Add customer favorites without changing existing VietCar records.
CREATE TABLE IF NOT EXISTS customer_favorites (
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
