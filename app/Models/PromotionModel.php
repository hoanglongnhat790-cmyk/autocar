<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class PromotionModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAdminList(string $keyword = '', string $status = 'all', string $type = 'all'): array {
        $sql = "SELECT p.id, p.code, p.discount_type, p.discount_value, p.is_active,
                       COUNT(b.id) AS usage_count,
                       COALESCE(SUM(b.discount_amount), 0) AS total_discount
                FROM promotions p
                LEFT JOIN bookings b ON UPPER(b.promo_code) = p.code
                WHERE 1 = 1";
        $params = [];

        if (in_array($status, ['active', 'inactive'], true)) {
            $sql .= " AND p.is_active = :is_active";
            $params[':is_active'] = $status === 'active' ? 1 : 0;
        }
        if (in_array($type, ['fixed', 'percent'], true)) {
            $sql .= " AND p.discount_type = :discount_type";
            $params[':discount_type'] = $type;
        }
        if ($keyword !== '') {
            $sql .= " AND p.code LIKE :keyword";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        $sql .= " GROUP BY p.id, p.code, p.discount_type, p.discount_value, p.is_active
                  ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getStats(): array {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(is_active = 1), 0) AS active,
                    COALESCE(SUM(is_active = 0), 0) AS inactive
             FROM promotions"
        )->fetch();
        return [
            'total' => (int)($row['total'] ?? 0),
            'active' => (int)($row['active'] ?? 0),
            'inactive' => (int)($row['inactive'] ?? 0),
        ];
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function codeExists(string $code, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM promotions WHERE code = :code";
        $params = [':code' => $code];
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function countBookingsUsing(string $code): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE UPPER(promo_code) = :code");
        $stmt->execute([':code' => $code]);
        return (int)$stmt->fetchColumn();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO promotions (code, discount_type, discount_value, is_active)
             VALUES (:code, :discount_type, :discount_value, :is_active)"
        );
        $stmt->execute([
            ':code' => $data['code'],
            ':discount_type' => $data['discount_type'],
            ':discount_value' => $data['discount_value'],
            ':is_active' => $data['is_active'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE promotions
             SET code = :code, discount_type = :discount_type,
                 discount_value = :discount_value, is_active = :is_active
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':code' => $data['code'],
            ':discount_type' => $data['discount_type'],
            ':discount_value' => $data['discount_value'],
            ':is_active' => $data['is_active'],
        ]);
    }

    public function toggleStatus(int $id): ?int {
        $promotion = $this->findById($id);
        if (!$promotion) {
            return null;
        }
        $next = (int)$promotion['is_active'] === 1 ? 0 : 1;
        $stmt = $this->db->prepare("UPDATE promotions SET is_active = :is_active WHERE id = :id");
        $stmt->execute([':is_active' => $next, ':id' => $id]);
        return $next;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM promotions
             WHERE id = :id
               AND NOT EXISTS (
                   SELECT 1 FROM bookings WHERE UPPER(bookings.promo_code) = promotions.code
               )"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
