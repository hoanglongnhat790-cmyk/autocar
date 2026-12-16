<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class SupportTicketModel {
    private PDO $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO support_tickets (customer_id, booking_code, name, phone, email, subject, message, status)
             VALUES (:customer_id, :booking_code, :name, :phone, :email, :subject, :message, 'open')"
        );
        $stmt->execute([
            ':customer_id' => !empty($data['customer_id']) ? (int)$data['customer_id'] : null,
            ':booking_code' => strtoupper(ltrim(trim((string)($data['booking_code'] ?? '')), '#')),
            ':name' => trim((string)$data['name']),
            ':phone' => trim((string)$data['phone']),
            ':email' => trim((string)($data['email'] ?? '')),
            ':subject' => trim((string)$data['subject']),
            ':message' => trim((string)$data['message']),
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getByCustomer(int $customerId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM support_tickets WHERE customer_id = :cid ORDER BY id DESC LIMIT 10"
        );
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function getAdminList(array $filters = []): array {
        $sql = "SELECT t.*, cu.full_name AS linked_customer_name
                FROM support_tickets t
                LEFT JOIN customers cu ON cu.id = t.customer_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND t.status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['q'])) {
            $term = '%' . trim((string)$filters['q']) . '%';
            $sql .= " AND (t.name LIKE :q1 OR t.phone LIKE :q2 OR t.booking_code LIKE :q3 OR t.subject LIKE :q4)";
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
        }
        $sql .= " ORDER BY FIELD(t.status, 'open', 'in_progress', 'resolved'), t.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getStats(): array {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'open') AS open_count,
                    SUM(status = 'in_progress') AS in_progress_count,
                    SUM(status = 'resolved') AS resolved_count
             FROM support_tickets"
        )->fetch();
        return [
            'total' => (int)($row['total'] ?? 0),
            'open' => (int)($row['open_count'] ?? 0),
            'in_progress' => (int)($row['in_progress_count'] ?? 0),
            'resolved' => (int)($row['resolved_count'] ?? 0),
        ];
    }

    public function reply(int $id, string $status, string $reply, string $actor): bool {
        if (!in_array($status, ['open', 'in_progress', 'resolved'], true)) {
            return false;
        }
        $stmt = $this->db->prepare(
            "UPDATE support_tickets
             SET status = :status,
                 admin_reply = :reply,
                 replied_by = :actor,
                 replied_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute([
            ':status' => $status,
            ':reply' => trim($reply),
            ':actor' => trim($actor) ?: 'admin',
            ':id' => $id,
        ]);
        return $stmt->rowCount() > 0;
    }
}
