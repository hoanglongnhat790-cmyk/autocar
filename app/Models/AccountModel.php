<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class AccountModel {
    private PDO $db;

    private const FILLABLE = ['customer_id', 'username', 'email', 'password_hash', 'role', 'status'];

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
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
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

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
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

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
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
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

    /** Tạo token đặt lại mật khẩu (30 phút) cho tài khoản đang hoạt động. */
    public function createPasswordResetToken(int $accountId): string {
        $token = bin2hex(random_bytes(24));
        $tokenHash = hash('sha256', $token);

        $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE account_id = :id AND used_at IS NULL")
            ->execute([':id' => $accountId]);
        $this->db->prepare(
            "INSERT INTO password_resets (account_id, token_hash, expires_at) VALUES (:id, :hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))"
        )->execute([
            ':id' => $accountId,
            ':hash' => $tokenHash,
        ]);

        return $token;
    }

    public function findValidResetToken(string $token): ?array {
        $token = trim($token);
        if ($token === '') {
            return null;
        }
        $stmt = $this->db->prepare(
            "SELECT pr.id AS reset_id, pr.account_id, pr.expires_at, ac.username, ac.email, ac.role, ac.status
             FROM password_resets pr
             JOIN accounts ac ON ac.id = pr.account_id
             WHERE pr.token_hash = :hash
               AND pr.used_at IS NULL
               AND pr.expires_at > NOW()
             LIMIT 1"
        );
        $stmt->execute([':hash' => hash('sha256', $token)]);
        $row = $stmt->fetch();
        if (!$row || $row['status'] !== 'active') {
            return null;
        }
        return $row;
    }

    public function consumeResetTokenAndUpdatePassword(string $token, string $newPassword): bool {
        $this->db->beginTransaction();
        try {
            $tokenHash = hash('sha256', trim($token));
            $stmt = $this->db->prepare(
                "SELECT pr.id, pr.account_id
                 FROM password_resets pr
                 JOIN accounts ac ON ac.id = pr.account_id
                 WHERE pr.token_hash = :hash
                   AND pr.used_at IS NULL
                   AND pr.expires_at > NOW()
                   AND ac.status = 'active'
                 LIMIT 1 FOR UPDATE"
            );
            $stmt->execute([':hash' => $tokenHash]);
            $row = $stmt->fetch();
            if (!$row) {
                $this->db->rollBack();
                return false;
            }

            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $this->db->prepare("UPDATE accounts SET password_hash = :pw WHERE id = :id")
                ->execute([':pw' => $hash, ':id' => (int)$row['account_id']]);
            $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = :rid")
                ->execute([':rid' => (int)$row['id']]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }


    public function countActiveAdmins(?int $excludeId = null): int {
        $sql = "SELECT COUNT(*) FROM accounts WHERE role = 'admin' AND status = 'active'";
        $params = [];
        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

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
    }
}
