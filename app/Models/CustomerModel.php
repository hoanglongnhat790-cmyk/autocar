<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class CustomerModel {
    private PDO $db;

<<<<<<< HEAD
    private const FILLABLE = [
        'full_name', 'phone', 'email', 'address', 'birthday', 'gender', 'avatar',
        'identity_number', 'identity_front', 'identity_back',
        'driver_license', 'license_class', 'license_expiry', 'license_front', 'license_back',
        'notes', 'status'
    ];

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(array $filters = []): array {
        $sql = "SELECT cu.*, ac.username, ac.role AS account_role, ac.status AS account_status
                FROM customers cu
                LEFT JOIN accounts ac ON ac.customer_id = cu.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND (cu.full_name LIKE :q1 OR cu.phone LIKE :q2 OR cu.email LIKE :q3
                           OR cu.identity_number LIKE :q4 OR cu.driver_license LIKE :q5)";
            $term = '%' . trim((string)$filters['q']) . '%';
            foreach ([':q1', ':q2', ':q3', ':q4', ':q5'] as $key) $params[$key] = $term;
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND cu.status = :status";
            $params[':status'] = $filters['status'];
        }

        $sql .= " ORDER BY cu.id DESC";
=======
    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function getAll(string $keyword = '', string $status = 'all'): array {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM users u WHERE u.customer_id = c.id) AS account_count
                FROM customers c WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (c.full_name LIKE :keyword OR c.email LIKE :keyword OR c.phone LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $sql .= " AND c.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY c.id DESC";
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

<<<<<<< HEAD
    public function documentIsReferencedByAnotherCustomer(int $customerId, string $path): bool {
        $fields = ['identity_front', 'identity_back', 'license_front', 'license_back'];
        $conditions = [];
        $params = [':customer_id' => $customerId];

        foreach ($fields as $fieldIndex => $field) {
            $placeholder = ':path_' . $fieldIndex;
            $conditions[] = $field . ' = ' . $placeholder;
            $params[$placeholder] = $path;
        }

        if (!$conditions) {
            return false;
        }

        $sql = 'SELECT COUNT(*) FROM customers WHERE id <> :customer_id AND (' . implode(' OR ', $conditions) . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function findByPhone(string $phone): ?array {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE phone = :phone LIMIT 1");
        $stmt->execute([':phone' => trim($phone)]);
=======
    public function findByEmail(string $email, ?int $excludeId = null): ?array {
        $sql = "SELECT * FROM customers WHERE email = :email";
        $params = [':email' => $email];
        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $row = $stmt->fetch();
        return $row ?: null;
    }

<<<<<<< HEAD
    public function findDetailed(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT cu.*, ac.id AS account_id, ac.username, ac.role AS account_role,
                    ac.status AS account_status, ac.last_login_at
             FROM customers cu LEFT JOIN accounts ac ON ac.customer_id = cu.id
             WHERE cu.id = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsPhone(string $phone, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM customers WHERE phone = :phone";
        $params = [':phone' => $phone];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsIdentity(string $identity, ?int $excludeId = null): bool {
        if ($identity === '') {
            return false;
        }
        $sql = "SELECT COUNT(*) FROM customers WHERE identity_number = :identity";
        $params = [':identity' => $identity];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $columns = [];
        $placeholders = [];
        $params = [];
        foreach (self::FILLABLE as $column) {
            $columns[] = $column;
            $placeholders[] = ':' . $column;
            $params[':' . $column] = $this->castValue($column, $data[$column] ?? null);
        }
        $sql = "INSERT INTO customers (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $this->db->prepare($sql)->execute($params);
=======
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO customers (full_name, email, phone, address, identity_number, status)
             VALUES (:full_name, :email, :phone, :address, :identity_number, :status)"
        );
        $stmt->execute([
            ':full_name'      => trim($data['full_name']),
            ':email'          => strtolower(trim($data['email'])),
            ':phone'          => trim($data['phone']),
            ':address'        => trim($data['address'] ?? ''),
            ':identity_number'=> trim($data['identity_number'] ?? ''),
            ':status'         => $data['status'] ?? 'active',
        ]);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
<<<<<<< HEAD
        $sets = [];
        $params = [':id' => $id];
        foreach (self::FILLABLE as $column) {
            if (!array_key_exists($column, $data)) {
                continue;
            }
            $sets[] = "$column = :$column";
            $params[':' . $column] = $this->castValue($column, $data[$column]);
        }
        if (!$sets) {
            return false;
        }
        return $this->db->prepare("UPDATE customers SET " . implode(', ', $sets) . " WHERE id = :id")->execute($params);
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM accounts WHERE customer_id = :id")->execute([':id' => $id]);
            $this->db->prepare("DELETE FROM customers WHERE id = :id")->execute([':id' => $id]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getBookings(int $id): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name AS car_name, c.image AS car_image,
                    COALESCE(b.variant_plate_number, c.plate_number) AS plate_number
             FROM bookings b JOIN cars c ON b.car_id = c.id
             WHERE b.customer_id = :id ORDER BY b.id DESC"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public function countAll(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    private function castValue(string $column, mixed $value): mixed {
        if (in_array($column, ['birthday', 'license_expiry'], true)) {
            return ($value === null || $value === '') ? null : (string)$value;
        }
        if ($column === 'gender' && !in_array($value, ['nam', 'nữ', 'khác'], true)) {
            return 'nam';
        }
        if ($column === 'status' && $value !== 'inactive') {
            return 'active';
        }
        return is_null($value) ? '' : trim((string)$value);
=======
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET full_name = :full_name, email = :email, phone = :phone,
                 address = :address, identity_number = :identity_number, status = :status
             WHERE id = :id"
        );
        return $stmt->execute([
            ':full_name'      => trim($data['full_name']),
            ':email'          => strtolower(trim($data['email'])),
            ':phone'          => trim($data['phone']),
            ':address'        => trim($data['address'] ?? ''),
            ':identity_number'=> trim($data['identity_number'] ?? ''),
            ':status'         => $data['status'] ?? 'active',
            ':id'             => $id,
        ]);
    }

    public function setStatus(int $id, string $status): bool {
        if (!in_array($status, ['active', 'inactive'], true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE customers SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    }
}
