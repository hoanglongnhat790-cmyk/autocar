<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class ReviewModel {
    private PDO $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?? Database::getConnection();
    }

    public function getByCar(int $carId, int $limit = 20): array {
        $stmt = $this->db->prepare(
            "SELECT r.*, b.booking_code
             FROM car_reviews r
             JOIN bookings b ON b.id = r.booking_id
             WHERE r.car_id = :car_id
             ORDER BY r.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':car_id', $carId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findByBooking(int $bookingId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM car_reviews WHERE booking_id = :bid LIMIT 1");
        $stmt->execute([':bid' => $bookingId]);
        return $stmt->fetch() ?: null;
    }

    /** Trả về danh sách booking_id đã được đánh giá. */
    public function getReviewedBookingIds(array $bookingIds): array {
        $ids = array_values(array_unique(array_filter(array_map('intval', $bookingIds), static fn (int $id) => $id > 0)));
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT booking_id FROM car_reviews WHERE booking_id IN ($placeholders)");
        $stmt->execute($ids);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function createForBooking(int $bookingId, int $customerId, int $rating, string $comment): bool {
        if ($rating < 1 || $rating > 5) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            $bookingStmt = $this->db->prepare(
                "SELECT b.id, b.car_id, b.customer_id, b.customer_name, b.status, cu.full_name
                 FROM bookings b
                 LEFT JOIN customers cu ON cu.id = b.customer_id
                 WHERE b.id = :id AND b.customer_id = :cid
                 LIMIT 1 FOR UPDATE"
            );
            $bookingStmt->execute([':id' => $bookingId, ':cid' => $customerId]);
            $booking = $bookingStmt->fetch();
            if (!$booking || $booking['status'] !== 'completed') {
                $this->db->rollBack();
                return false;
            }

            $exists = $this->db->prepare("SELECT id FROM car_reviews WHERE booking_id = :bid LIMIT 1");
            $exists->execute([':bid' => $bookingId]);
            if ($exists->fetch()) {
                $this->db->rollBack();
                return false;
            }

            $reviewer = trim((string)($booking['full_name'] ?: $booking['customer_name'] ?: 'Khách hàng'));
            $insert = $this->db->prepare(
                "INSERT INTO car_reviews (booking_id, car_id, customer_id, reviewer_name, rating, comment)
                 VALUES (:bid, :car_id, :cid, :name, :rating, :comment)"
            );
            $insert->execute([
                ':bid' => $bookingId,
                ':car_id' => (int)$booking['car_id'],
                ':cid' => $customerId,
                ':name' => $reviewer,
                ':rating' => $rating,
                ':comment' => trim($comment),
            ]);

            $avgStmt = $this->db->prepare("SELECT ROUND(AVG(rating), 1) FROM car_reviews WHERE car_id = :car_id");
            $avgStmt->execute([':car_id' => (int)$booking['car_id']]);
            $avg = (float)$avgStmt->fetchColumn();
            if ($avg > 0) {
                $this->db->prepare("UPDATE cars SET rating = :rating WHERE id = :car_id")
                    ->execute([':rating' => $avg, ':car_id' => (int)$booking['car_id']]);
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
