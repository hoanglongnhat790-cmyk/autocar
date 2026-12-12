<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class CarColorModel {
    private PDO $db;
    private static bool $schemaChecked = false;

    private const DEFAULT_COLORS = [
        ['Trắng', '#ffffff'],
        ['Đen', '#0f172a'],
        ['Bạc', '#cbd5e1'],
        ['Xám', '#64748b'],
        ['Xanh đêm', '#1e3a8a'],
        ['Xanh dương', '#2563eb'],
        ['Đỏ', '#dc2626'],
        ['Nâu', '#78350f'],
    ];

    public function __construct() {
        $this->db = Database::getConnection();
        $this->ensureTable();
    }

    /** Lấy danh sách màu kèm số lượng xe đang sử dụng cho trang quản trị. */
    public function getAdminList(string $keyword = '', string $status = 'all'): array {
        $sql = "SELECT cc.*, COUNT(c.id) AS car_count
                FROM car_colors cc
                LEFT JOIN cars c ON c.color COLLATE utf8mb4_unicode_ci = cc.name COLLATE utf8mb4_unicode_ci
                WHERE 1=1";
        $params = [];

        if ($status !== 'all' && in_array($status, ['active', 'inactive'], true)) {
            $sql .= " AND cc.status = :status";
            $params[':status'] = $status;
        }
        if ($keyword !== '') {
            $sql .= " AND (cc.name LIKE :q OR cc.hex_code LIKE :q)";
            $params[':q'] = '%' . $keyword . '%';
        }

        $sql .= " GROUP BY cc.id ORDER BY cc.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Lấy danh sách màu đang kích hoạt để chọn ở form xe và bộ lọc khách hàng. */
    public function getActiveOptions(): array {
        return $this->db->query(
            "SELECT * FROM car_colors WHERE status = 'active' ORDER BY id ASC"
        )->fetchAll();
    }

    /** Trả về map [tên màu => mã hex] phục vụ hiển thị chấm màu nhanh. */
    public function getHexMap(): array {
        $rows = $this->db->query("SELECT name, hex_code FROM car_colors")->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['name']] = $row['hex_code'];
        }
        return $map;
    }

    public function getStats(): array {
        $rows = $this->db->query("SELECT status, COUNT(*) AS total FROM car_colors GROUP BY status")->fetchAll();
        $stats = ['total' => 0, 'active' => 0, 'inactive' => 0];
        foreach ($rows as $row) {
            $stats[$row['status']] = (int)$row['total'];
            $stats['total'] += (int)$row['total'];
        }
        return $stats;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM car_colors WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsName(string $name, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM car_colors WHERE LOWER(name) = LOWER(:name)";
        $params = [':name' => trim($name)];
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO car_colors (name, hex_code, status) VALUES (:name, :hex_code, :status)"
        );
        $stmt->execute([
            ':name'     => trim((string)$data['name']),
            ':hex_code' => $this->normalizeHex((string)($data['hex_code'] ?? '#ffffff')),
            ':status'   => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật màu xe và đồng bộ tên màu ở bảng cars nếu tên màu thay đổi. */
    public function update(int $id, array $data, ?string $previousName = null): bool {
        $newName = trim((string)$data['name']);
        $hex = $this->normalizeHex((string)($data['hex_code'] ?? '#ffffff'));
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "UPDATE car_colors SET name = :name, hex_code = :hex_code, status = :status WHERE id = :id"
            );
            $stmt->execute([
                ':id'       => $id,
                ':name'     => $newName,
                ':hex_code' => $hex,
                ':status'   => $status,
            ]);

            if ($previousName !== null && $previousName !== '' && $previousName !== $newName) {
                $sync = $this->db->prepare("UPDATE cars SET color = :new_name WHERE color = :old_name");
                $sync->execute([':new_name' => $newName, ':old_name' => $previousName]);
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function toggleStatus(int $id): ?string {
        $color = $this->findById($id);
        if (!$color) {
            return null;
        }
        $next = $color['status'] === 'active' ? 'inactive' : 'active';
        $stmt = $this->db->prepare("UPDATE car_colors SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $next, ':id' => $id]);
        return $next;
    }

    public function countCarsUsing(string $colorName): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM cars WHERE color = :color");
        $stmt->execute([':color' => $colorName]);
        return (int)$stmt->fetchColumn();
    }

    public function delete(int $id): bool {
        return $this->db->prepare("DELETE FROM car_colors WHERE id = :id")->execute([':id' => $id]);
    }

    private function normalizeHex(string $hex): string {
        $hex = trim($hex);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            return strtolower($hex);
        }
        if (preg_match('/^#([0-9a-fA-F])([0-9a-fA-F])([0-9a-fA-F])$/', $hex, $m)) {
            return strtolower('#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3]);
        }
        return '#ffffff';
    }

    /** Tự động tạo bảng car_colors và đồng bộ màu mặc định / màu hiện có trên xe. */
    private function ensureTable(): void {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $this->db->exec(
                "CREATE TABLE IF NOT EXISTS car_colors (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(50) NOT NULL UNIQUE,
                    hex_code VARCHAR(20) NOT NULL DEFAULT '#ffffff',
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );

            $count = (int)$this->db->query("SELECT COUNT(*) FROM car_colors")->fetchColumn();
            if ($count === 0) {
                $insert = $this->db->prepare(
                    "INSERT IGNORE INTO car_colors (name, hex_code, status) VALUES (:name, :hex_code, 'active')"
                );
                foreach (self::DEFAULT_COLORS as [$name, $hex]) {
                    $insert->execute([':name' => $name, ':hex_code' => $hex]);
                }

                // Bổ sung các màu đang có sẵn trong bảng cars nếu chưa nằm trong danh sách mặc định
                $existingColors = $this->db->query(
                    "SELECT DISTINCT color FROM cars WHERE color IS NOT NULL AND TRIM(color) != ''"
                )->fetchAll(PDO::FETCH_COLUMN);
                foreach ($existingColors as $carColor) {
                    $insert->execute([':name' => trim((string)$carColor), ':hex_code' => '#94a3b8']);
                }
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu kết nối không có quyền DDL
        }
    }
}
