<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class CarVariantModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getActiveByCar(int $carId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM car_variants WHERE car_id = :car_id AND is_active = 1 ORDER BY id ASC"
        );
        $stmt->execute([':car_id' => $carId]);
        return $stmt->fetchAll();
    }

    public function getByCar(int $carId): array {
        $stmt = $this->db->prepare("SELECT * FROM car_variants WHERE car_id = :car_id ORDER BY id ASC");
        $stmt->execute([':car_id' => $carId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM car_variants WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $carId, array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
             VALUES (:car_id, :color, :plate_number, :plate_type, :image, :is_active)"
        );
        $stmt->execute([
            ':car_id' => $carId,
            ':color' => trim((string)$data['color']),
            ':plate_number' => trim((string)$data['plate_number']) ?: null,
            ':plate_type' => $data['plate_type'],
            ':image' => trim((string)$data['image']),
            ':is_active' => (int)$data['is_active'],
        ]);
        $this->syncPrimary((int)$data['car_id']);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $existing = $this->findById($id);
        if (!$existing) return false;
        $stmt = $this->db->prepare(
            "UPDATE car_variants
             SET color = :color, plate_number = :plate_number, plate_type = :plate_type,
                 image = :image, is_active = :is_active
             WHERE id = :id"
        );
        $updated = $stmt->execute([
            ':id' => $id,
            ':color' => trim((string)$data['color']),
            ':plate_number' => trim((string)$data['plate_number']) ?: null,
            ':plate_type' => $data['plate_type'],
            ':image' => trim((string)$data['image']),
            ':is_active' => (int)$data['is_active'],
        ]);
        if ($updated) $this->syncPrimary((int)$existing['car_id']);
        return $updated;
    }

    public function toggleStatus(int $id): bool {
        $variant = $this->findById($id);
        if (!$variant) return false;
        $stmt = $this->db->prepare("UPDATE car_variants SET is_active = 1 - is_active WHERE id = :id");
        $updated = $stmt->execute([':id' => $id]) && $stmt->rowCount() === 1;
        if ($updated) $this->syncPrimary((int)$variant['car_id']);
        return $updated;
    }

    public function hasBookings(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE variant_id = :id");
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare("SELECT car_id FROM car_variants WHERE id = :id FOR UPDATE");
            $lock->execute([':id' => $id]);
            $carId = $lock->fetchColumn();
            if (!$carId || $this->hasBookings($id)) {
                $this->db->rollBack();
                return false;
            }
            $stmt = $this->db->prepare("DELETE FROM car_variants WHERE id = :id");
            $deleted = $stmt->execute([':id' => $id]) && $stmt->rowCount() === 1;
            if ($deleted) $this->syncPrimary((int)$carId);
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function plateExists(string $plate, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM car_variants WHERE plate_number = :plate";
        $params = [':plate' => trim($plate)];
        if ($excludeId !== null) {
            $sql .= " AND id <> :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function updatePrimaryFromCar(int $carId, array $data): void {
        $stmt = $this->db->prepare("SELECT * FROM car_variants WHERE car_id = :car_id ORDER BY id ASC LIMIT 1");
        $stmt->execute([':car_id' => $carId]);
        $primary = $stmt->fetch();
        $values = [
            'color' => $data['color'],
            'plate_number' => $data['plate_number'],
            'plate_type' => $data['plate_type'],
            'image' => $data['image'],
            'is_active' => $primary ? (int)$primary['is_active'] : 1,
        ];
        if ($primary) {
            $values['is_active'] = (int)$primary['is_active'];
            $this->update((int)$primary['id'], $values);
        } else {
            $this->create($carId, $values);
        }
    }

    public function imageIsUsed(string $image): bool {
        $stmt = $this->db->prepare(
            "SELECT (SELECT COUNT(*) FROM car_variants WHERE image = :variant_image)
                  + (SELECT COUNT(*) FROM cars WHERE image = :car_image)"
        );
        $stmt->execute([':variant_image' => $image, ':car_image' => $image]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function syncPrimary(int $carId): void {
        $stmt = $this->db->prepare(
            "SELECT color, plate_number, plate_type, image FROM car_variants
             WHERE car_id = :car_id AND is_active = 1 ORDER BY id ASC LIMIT 1"
        );
        $stmt->execute([':car_id' => $carId]);
        $variant = $stmt->fetch();
        if (!$variant) return;

        $update = $this->db->prepare(
            "UPDATE cars SET color = :color, plate_number = :plate_number,
             plate_type = :plate_type, image = :image WHERE id = :id"
        );
        $update->execute([
            ':color' => $variant['color'],
            ':plate_number' => $variant['plate_number'] ?? '',
            ':plate_type' => $variant['plate_type'],
            ':image' => $variant['image'],
            ':id' => $carId,
        ]);
    }
}
