<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class DashboardModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getOverview(): array {
        $cars = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'available') AS available,
                    SUM(status = 'rented') AS rented,
                    SUM(status = 'maintenance') AS maintenance
             FROM cars"
        )->fetch();

        $customers = $this->db->query(
            "SELECT COUNT(*) AS total, SUM(status = 'active') AS active FROM customers"
        )->fetch();

        $bookings = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'pending') AS pending,
                    SUM(status = 'confirmed') AS confirmed,
                    SUM(status = 'in_rental') AS in_rental,
                    SUM(status = 'completed') AS completed,
                    SUM(status = 'cancelled') AS cancelled,
                    SUM(status = 'rejected') AS rejected,
                    COALESCE(SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END), 0) AS revenue
             FROM bookings"
        )->fetch();

        return [
            'cars_total'       => (int)($cars['total'] ?? 0),
            'cars_available'   => (int)($cars['available'] ?? 0),
            'cars_rented'      => (int)($cars['rented'] ?? 0),
            'cars_maintenance' => (int)($cars['maintenance'] ?? 0),
            'customers_total'  => (int)($customers['total'] ?? 0),
            'customers_active' => (int)($customers['active'] ?? 0),
            'bookings_total'   => (int)($bookings['total'] ?? 0),
            'bookings_pending' => (int)($bookings['pending'] ?? 0),
            'bookings_confirmed' => (int)($bookings['confirmed'] ?? 0),
            'bookings_in_rental' => (int)($bookings['in_rental'] ?? 0),
            'bookings_completed' => (int)($bookings['completed'] ?? 0),
            'bookings_cancelled' => (int)($bookings['cancelled'] ?? 0),
            'bookings_rejected' => (int)($bookings['rejected'] ?? 0),
            'revenue'          => (int)($bookings['revenue'] ?? 0),
        ];
    }

    /** Doanh thu 6 tháng gần nhất theo tháng hiện tại của máy chủ MySQL. */
    public function getRevenueByMonth(int $months = 6): array {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(MIN(created_at), '%m/%Y') AS label,
                    MONTH(created_at) AS month,
                    YEAR(created_at) AS year,
                    SUM(total_amount) AS amount
             FROM bookings
             WHERE status = 'completed'
               AND created_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
             GROUP BY YEAR(created_at), MONTH(created_at)
             ORDER BY year, month"
        );
        $stmt->bindValue(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTopCars(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT c.id, c.name, c.image, c.plate_number, c.trips,
                    COUNT(b.id) AS booking_count,
                    COALESCE(SUM(CASE WHEN b.status = 'completed' THEN b.total_amount ELSE 0 END), 0) AS revenue
             FROM cars c LEFT JOIN bookings b ON b.car_id = c.id
             GROUP BY c.id ORDER BY booking_count DESC, c.trips DESC LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Danh sách xe sắp/đã hết hạn đăng kiểm, bảo hiểm và bằng lái khách hàng trong N ngày tới. */
    public function getExpiringDocuments(int $days = 30): array {
        $carStmt = $this->db->prepare(
            "SELECT id, name, plate_number, registration_expiry, insurance_expiry
             FROM cars
             WHERE (registration_expiry IS NOT NULL AND registration_expiry <= DATE_ADD(CURDATE(), INTERVAL :d1 DAY))
                OR (insurance_expiry IS NOT NULL AND insurance_expiry <= DATE_ADD(CURDATE(), INTERVAL :d2 DAY))
             ORDER BY LEAST(
                COALESCE(registration_expiry, '9999-12-31'),
                COALESCE(insurance_expiry, '9999-12-31')
             ) ASC
             LIMIT 8"
        );
        $carStmt->bindValue(':d1', $days, PDO::PARAM_INT);
        $carStmt->bindValue(':d2', $days, PDO::PARAM_INT);
        $carStmt->execute();

        $custStmt = $this->db->prepare(
            "SELECT id, full_name, phone, driver_license, license_expiry
             FROM customers
             WHERE status = 'active'
               AND license_expiry IS NOT NULL
               AND license_expiry <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
             ORDER BY license_expiry ASC
             LIMIT 8"
        );
        $custStmt->bindValue(':days', $days, PDO::PARAM_INT);
        $custStmt->execute();

        return [
            'cars' => $carStmt->fetchAll(),
            'customers' => $custStmt->fetchAll(),
        ];
    }
}
