<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class FavoriteModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getCarsForCustomer(int $customerId): array {
        $stmt = $this->db->prepare(
            "SELECT c.*, cf.created_at AS favorited_at
             FROM customer_favorites cf
             JOIN cars c ON c.id = cf.car_id
             WHERE cf.customer_id = :customer_id
             ORDER BY cf.created_at DESC, c.id DESC"
        );
        $stmt->execute([':customer_id' => $customerId]);
        return $stmt->fetchAll();
    }

    public function getFavoriteCarIds(int $customerId, array $carIds): array {
        $carIds = array_values(array_unique(array_filter(array_map('intval', $carIds), static fn(int $id): bool => $id > 0)));
        if ($customerId <= 0 || !$carIds) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($carIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT car_id FROM customer_favorites WHERE customer_id = ? AND car_id IN ($placeholders)"
        );
        $stmt->execute(array_merge([$customerId], $carIds));
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function add(int $customerId, int $carId): bool {
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO customer_favorites (customer_id, car_id)
             SELECT :customer_id, c.id FROM cars c WHERE c.id = :car_id"
        );
        $stmt->execute([':customer_id' => $customerId, ':car_id' => $carId]);
        $check = $this->db->prepare("SELECT COUNT(*) FROM cars WHERE id = :car_id");
        $check->execute([':car_id' => $carId]);
        return (int)$check->fetchColumn() === 1;
    }

    public function remove(int $customerId, int $carId): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM customer_favorites WHERE customer_id = :customer_id AND car_id = :car_id"
        );
        return $stmt->execute([':customer_id' => $customerId, ':car_id' => $carId]);
    }
}
