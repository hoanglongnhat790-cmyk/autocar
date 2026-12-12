<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class AccountModel {
    private PDO $db;

<<<<<<< HEAD
    private const FILLABLE = ['customer_id', 'username', 'email', 'password_hash', 'role', 'status'];

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(array $filters = []): array {
        $sql = "SELECT ac.*, cu.full_name AS customer_name, cu.phone AS customer_phone
                FROM accounts ac LEFT JOIN customers cu ON ac.customer_id = cu.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND (ac.username LIKE :q1 OR ac.email LIKE :q2 OR cu.full_name LIKE :q3)";
            $term = '%' . trim((string)$filters['q']) . '%';
            $params[':q1'] = $term; $params[':q2'] = $term; $params[':q3'] = $term;
        }
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $sql .= " AND ac.role = :role";
            $params[':role'] = $filters['role'];
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND ac.status = :status";
            $params[':status'] = $filters['status'];
        }

        $sql .= " ORDER BY ac.id DESC";
=======
    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function getAll(string $keyword = '', string $role = 'all', string $status = 'all'): array {
        $sql = "SELECT u.id, u.name, u.email, u.role, u.status, u.customer_id, u.last_login_at, u.created_at,
                       c.full_name AS customer_name
                FROM users u
                LEFT JOIN customers c ON u.customer_id = c.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (u.name LIKE :keyword OR u.email LIKE :keyword OR c.full_name LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        if (in_array($role, ['admin', 'user'], true)) {
            $sql .= " AND u.role = :role";
            $params[':role'] = $role;
        }
        if (in_array($status, ['active', 'locked'], true)) {
            $sql .= " AND u.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY u.id DESC";
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
<<<<<<< HEAD
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE id = :id");
=======
        $stmt = $this->db->prepare(
            "SELECT u.*, c.full_name AS customer_name
             FROM users u LEFT JOIN customers c ON u.customer_id = c.id
             WHERE u.id = :id"
        );
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

<<<<<<< HEAD
    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
=======
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $row = $stmt->fetch();
        return $row ?: null;
    }

<<<<<<< HEAD
    public function findForAdminLogin(string $identifier): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM accounts WHERE username = :username OR email = :email LIMIT 1"
        );
        $identifier = trim($identifier);
        $stmt->execute([':username' => $identifier, ':email' => $identifier]);
        return $stmt->fetch() ?: null;
    }

    /** Tìm tài khoản khách hàng theo username, SĐT hoặc email. */
    public function findForCustomerLogin(string $login): ?array {
        $login = trim($login);
        $stmt = $this->db->prepare(
            "SELECT ac.*, cu.full_name AS customer_full_name, cu.phone AS customer_phone
             FROM accounts ac
             LEFT JOIN customers cu ON ac.customer_id = cu.id
             WHERE ac.username = :u OR ac.email = :e OR cu.phone = :p
             LIMIT 1"
        );
        $stmt->execute([':u' => $login, ':e' => $login, ':p' => $login]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByCustomer(int $customerId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE customer_id = :id LIMIT 1");
        $stmt->execute([':id' => $customerId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsUsername(string $username, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM accounts WHERE username = :username";
        $params = [':username' => trim($username)];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
=======
    public function emailExists(string $email, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $params = [':email' => $email];
        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

<<<<<<< HEAD
    public function existsCustomerIdentifier(string $identifier, bool $isEmail): bool {
        if ($isEmail) {
            $stmt = $this->db->prepare(
                "SELECT
                    (SELECT COUNT(*) FROM accounts
                     WHERE username = :username OR LOWER(email) = LOWER(:email))
                    +
                    (SELECT COUNT(*) FROM customers WHERE LOWER(email) = LOWER(:customer_email))"
            );
            $stmt->execute([
                ':username' => $identifier,
                ':email' => $identifier,
                ':customer_email' => $identifier
            ]);
            return (int)$stmt->fetchColumn() > 0;
        }

        $stmt = $this->db->prepare(
            "SELECT
                (SELECT COUNT(*) FROM accounts WHERE username = :username)
                +
                (SELECT COUNT(*) FROM customers WHERE phone = :phone)"
        );
        $stmt->execute([':username' => $identifier, ':phone' => $identifier]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $data = array_merge([
            'customer_id' => null, 'email' => '', 'role' => 'customer', 'status' => 'active'
        ], $data);
        if (empty($data['password_hash'])) {
            throw new \InvalidArgumentException('Mật khẩu phải được băm trước khi tạo tài khoản.');
        }

        $columns = [];
        $placeholders = [];
        $params = [];
        foreach (self::FILLABLE as $column) {
            $columns[] = $column;
            $placeholders[] = ':' . $column;
            $params[':' . $column] = $this->castValue($column, $data[$column] ?? null);
        }
        $sql = "INSERT INTO accounts (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $this->db->prepare($sql)->execute($params);
=======
    public function create(array $data): int {
        $email = strtolower(trim($data['email']));
        if ($this->emailExists($email)) {
            throw new \InvalidArgumentException('Email này đã được đăng ký.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password_hash, role, status, customer_id)
             VALUES (:name, :email, :password_hash, :role, :status, :customer_id)"
        );
        $stmt->execute([
            ':name'          => trim($data['name']),
            ':email'         => $email,
            ':password_hash' => password_hash((string)$data['password'], PASSWORD_DEFAULT),
            ':role'          => $data['role'] ?? 'user',
            ':status'        => $data['status'] ?? 'active',
            ':customer_id'   => $this->normalizeCustomerId($data['customer_id'] ?? null),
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
        return $this->db->prepare("UPDATE accounts SET " . implode(', ', $sets) . " WHERE id = :id")->execute($params);
    }

    public function toggleStatus(int $id): bool {
        return $this->db->prepare(
            "UPDATE accounts SET status = IF(status = 'active', 'inactive', 'active') WHERE id = :id"
        )->execute([':id' => $id]);
    }

    public function touchLogin(int $id): void {
        $this->db->prepare("UPDATE accounts SET last_login_at = NOW() WHERE id = :id")->execute([':id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->db->prepare("DELETE FROM accounts WHERE id = :id")->execute([':id' => $id]);
    }


    public function countActiveAdmins(?int $excludeId = null): int {
        $sql = "SELECT COUNT(*) FROM accounts WHERE role = 'admin' AND status = 'active'";
=======
        $email = strtolower(trim($data['email']));
        if ($this->emailExists($email, $id)) {
            throw new \InvalidArgumentException('Email này đã được đăng ký.');
        }

        $passwordHash = null;
        if (!empty($data['password'])) {
            $passwordHash = password_hash((string)$data['password'], PASSWORD_DEFAULT);
        }

        $sql = "UPDATE users
                SET name = :name, email = :email, role = :role,
                    status = :status, customer_id = :customer_id";
        $params = [
            ':name'        => trim($data['name']),
            ':email'       => $email,
            ':role'        => $data['role'] ?? 'user',
            ':status'      => $data['status'] ?? 'active',
            ':customer_id' => $this->normalizeCustomerId($data['customer_id'] ?? null),
            ':id'          => $id,
        ];
        if ($passwordHash !== null) {
            $sql .= ", password_hash = :password_hash";
            $params[':password_hash'] = $passwordHash;
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function setStatus(int $id, string $status): bool {
        if (!in_array($status, ['active', 'locked'], true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE users SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countActiveAdmins(?int $excludeId = null): int {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'";
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        $params = [];
        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

<<<<<<< HEAD
    public function countAll(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM accounts")->fetchColumn();
    }

    public function countByRole(): array {
        $rows = $this->db->query("SELECT role, COUNT(*) AS total FROM accounts GROUP BY role")->fetchAll();
        $result = ['admin' => 0, 'staff' => 0, 'customer' => 0];
        foreach ($rows as $row) {
            $result[$row['role']] = (int)$row['total'];
        }
        return $result;
    }

    public function getCustomersForSelect(): array {
        return $this->db->query("SELECT id, full_name, phone FROM customers ORDER BY full_name")->fetchAll();
    }

    private function castValue(string $column, mixed $value): mixed {
        if ($column === 'customer_id') {
            return ($value === null || $value === '') ? null : (int)$value;
        }
        if ($column === 'role' && !in_array($value, ['admin', 'staff', 'customer'], true)) {
            return 'customer';
        }
        if ($column === 'status' && $value !== 'inactive') {
            return 'active';
        }
        return is_null($value) ? '' : trim((string)$value);
=======
    public function verifyCredentials(string $email, string $password): ?array {
        $account = $this->findByEmail(strtolower(trim($email)));
        if (!$account || ($account['status'] ?? 'active') !== 'active') {
            return null;
        }
        if (!password_verify($password, $account['password_hash'])) {
            return null;
        }

        $stmt = $this->db->prepare("UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id");
        $stmt->execute([':id' => $account['id']]);
        unset($account['password_hash']);
        return $account;
    }

    private function normalizeCustomerId(mixed $customerId): ?int {
        if ($customerId === null || $customerId === '' || (int)$customerId <= 0) {
            return null;
        }
        return (int)$customerId;
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    }
}
