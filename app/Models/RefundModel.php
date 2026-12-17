<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class RefundModel {
    public const STATUSES = ['pending', 'approved', 'processing', 'completed', 'rejected'];
    private const TRANSITIONS = [
        'pending'    => ['approved', 'rejected'],
        'approved'   => ['processing', 'completed', 'rejected'],
        'processing' => ['completed', 'rejected'],
        'completed'  => [],
        'rejected'   => [],
    ];

    private PDO $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public static function statusTransitions(): array {
        return self::TRANSITIONS;
    }

    public function createRequest(int $bookingId, int $customerId, int $requestedAmount, string $reason): int {
        $cleanReason = trim($reason);
        if ($cleanReason === '' || mb_strlen($cleanReason, 'UTF-8') < 5) {
            throw new \RuntimeException('Vui lòng nhập lý do hoàn tiền rõ ràng (tối thiểu 5 ký tự).');
        }
        if ($requestedAmount <= 0) {
            throw new \RuntimeException('Số tiền yêu cầu hoàn phải lớn hơn 0.');
        }

        $this->db->beginTransaction();
        try {
            $bookingStmt = $this->db->prepare(
                "SELECT id, customer_id, paid_amount, payment_status, booking_code
                 FROM bookings WHERE id = :id FOR UPDATE"
            );
            $bookingStmt->execute([':id' => $bookingId]);
            $booking = $bookingStmt->fetch();

            if (!$booking || (int)$booking['customer_id'] !== $customerId) {
                throw new \RuntimeException('Không tìm thấy đơn thuê thuộc tài khoản của bạn.');
            }

            $paidAmount = (int)($booking['paid_amount'] ?? 0);
            $paymentStatus = (string)($booking['payment_status'] ?? 'unpaid');
            if ($paidAmount <= 0 || !in_array($paymentStatus, ['deposit_paid', 'paid'], true)) {
                throw new \RuntimeException('Chỉ có thể gửi yêu cầu hoàn tiền cho đơn đã thanh toán.');
            }

            if ($requestedAmount > $paidAmount) {
                throw new \RuntimeException('Số tiền yêu cầu hoàn không được vượt quá số tiền đã thanh toán (' . number_format($paidAmount) . 'đ).');
            }

            $dupStmt = $this->db->prepare(
                "SELECT id, status FROM refund_requests
                 WHERE booking_id = :booking_id
                   AND status IN ('pending', 'approved', 'processing', 'completed')
                 LIMIT 1 FOR UPDATE"
            );
            $dupStmt->execute([':booking_id' => $bookingId]);
            if ($dupStmt->fetch()) {
                throw new \RuntimeException('Đơn thuê này đã có yêu cầu hoàn tiền đang xử lý hoặc đã hoàn tất.');
            }

            $ins = $this->db->prepare(
                "INSERT INTO refund_requests (booking_id, customer_id, requested_amount, reason, status)
                 VALUES (:booking_id, :customer_id, :requested_amount, :reason, 'pending')"
            );
            $ins->execute([
                ':booking_id' => $bookingId,
                ':customer_id' => $customerId,
                ':requested_amount' => $requestedAmount,
                ':reason' => $cleanReason,
            ]);
            $refundId = (int)$this->db->lastInsertId();

            $this->addLog($refundId, null, 'pending', 'Khách hàng gửi yêu cầu hoàn tiền: ' . mb_substr($cleanReason, 0, 200, 'UTF-8'), 'customer');
            $this->db->commit();
            return $refundId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getByBooking(int $bookingId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM refund_requests WHERE booking_id = :booking_id ORDER BY id DESC"
        );
        $stmt->execute([':booking_id' => $bookingId]);
        return $stmt->fetchAll();
    }

    public function hasActiveOrCompletedForBooking(int $bookingId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM refund_requests
             WHERE booking_id = :booking_id
               AND status IN ('pending', 'approved', 'processing', 'completed')"
        );
        $stmt->execute([':booking_id' => $bookingId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getLogs(int $refundId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM refund_logs WHERE refund_id = :refund_id ORDER BY id ASC"
        );
        $stmt->execute([':refund_id' => $refundId]);
        return $stmt->fetchAll();
    }

    public function getAdminList(array $filters = []): array {
        $sql = "SELECT r.*, b.booking_code, b.customer_name, b.customer_phone, b.total_amount,
                       b.paid_amount, b.payment_status, c.name AS car_name
                FROM refund_requests r
                JOIN bookings b ON r.booking_id = b.id
                JOIN cars c ON b.car_id = c.id
                WHERE 1=1";
        $params = [];
        if (!empty($filters['status']) && $filters['status'] !== 'all' && in_array($filters['status'], self::STATUSES, true)) {
            $sql .= " AND r.status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['q'])) {
            $sql .= " AND (b.booking_code LIKE :q1 OR b.customer_name LIKE :q2 OR b.customer_phone LIKE :q3 OR r.reason LIKE :q4)";
            $term = '%' . trim((string)$filters['q']) . '%';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
        }
        $sql .= " ORDER BY FIELD(r.status, 'pending', 'approved', 'processing', 'completed', 'rejected'), r.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*, b.booking_code, b.customer_name, b.customer_phone, b.total_amount,
                    b.paid_amount, b.payment_status, b.payment_method, b.status AS booking_status,
                    b.pickup_date, b.return_date, c.name AS car_name, c.id AS car_id
             FROM refund_requests r
             JOIN bookings b ON r.booking_id = b.id
             JOIN cars c ON b.car_id = c.id
             WHERE r.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getStats(): array {
        $rows = $this->db->query(
            "SELECT status, COUNT(*) AS cnt, COALESCE(SUM(requested_amount), 0) AS amt
             FROM refund_requests GROUP BY status"
        )->fetchAll();
        $stats = [
            'all' => 0, 'pending' => 0, 'approved' => 0,
            'processing' => 0, 'completed' => 0, 'rejected' => 0,
            'completed_amount' => 0,
        ];
        foreach ($rows as $r) {
            $st = (string)$r['status'];
            $cnt = (int)$r['cnt'];
            $stats['all'] += $cnt;
            if (isset($stats[$st])) {
                $stats[$st] = $cnt;
            }
            if ($st === 'completed') {
                $stats['completed_amount'] = (int)$r['amt'];
            }
        }
        return $stats;
    }

    public function updateStatus(int $refundId, string $newStatus, string $adminNote = '', string $actor = 'admin'): bool {
        if (!in_array($newStatus, self::STATUSES, true)) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT * FROM refund_requests WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $refundId]);
            $refund = $stmt->fetch();
            if (!$refund) {
                $this->db->rollBack();
                return false;
            }
            $currentStatus = (string)$refund['status'];
            if (!in_array($newStatus, self::TRANSITIONS[$currentStatus] ?? [], true)) {
                $this->db->rollBack();
                return false;
            }

            // Re-verify paid_amount ceiling before approving or completing
            $bStmt = $this->db->prepare("SELECT paid_amount FROM bookings WHERE id = :bid FOR UPDATE");
            $bStmt->execute([':bid' => (int)$refund['booking_id']]);
            $paidAmount = (int)$bStmt->fetchColumn();
            if (in_array($newStatus, ['approved', 'processing', 'completed'], true) && (int)$refund['requested_amount'] > $paidAmount) {
                $this->db->rollBack();
                return false;
            }

            $note = trim($adminNote);
            $upd = $this->db->prepare(
                "UPDATE refund_requests
                 SET status = :status, admin_note = :note, processed_by = :actor, processed_at = NOW()
                 WHERE id = :id"
            );
            $upd->execute([
                ':status' => $newStatus,
                ':note' => $note !== '' ? $note : (string)$refund['admin_note'],
                ':actor' => $actor,
                ':id' => $refundId,
            ]);

            if ($newStatus === 'completed') {
                $this->db->prepare("UPDATE bookings SET payment_status = 'refunded' WHERE id = :bid")
                    ->execute([':bid' => (int)$refund['booking_id']]);
            }

            $defaultNotes = [
                'approved'   => 'Quản trị viên đã duyệt yêu cầu hoàn tiền',
                'processing' => 'Đang tiến hành chuyển khoản hoàn tiền cho khách',
                'completed'  => 'Đã hoàn tất hoàn tiền cho khách hàng',
                'rejected'   => 'Từ chối yêu cầu hoàn tiền',
            ];
            $this->addLog($refundId, $currentStatus, $newStatus, $note !== '' ? $note : ($defaultNotes[$newStatus] ?? ''), $actor);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function addLog(int $refundId, ?string $fromStatus, string $toStatus, string $note, string $actor): void {
        $stmt = $this->db->prepare(
            "INSERT INTO refund_logs (refund_id, from_status, to_status, note, changed_by)
             VALUES (:refund_id, :from_status, :to_status, :note, :changed_by)"
        );
        $stmt->execute([
            ':refund_id' => $refundId,
            ':from_status' => $fromStatus,
            ':to_status' => $toStatus,
            ':note' => $note,
            ':changed_by' => $actor,
        ]);
    }
}
