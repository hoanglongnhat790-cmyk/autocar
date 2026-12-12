<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class BookingModel {
<<<<<<< HEAD
    private const STATUSES = ['pending', 'confirmed', 'in_rental', 'completed', 'cancelled', 'rejected'];

=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function checkPromo(string $code, int $baseTotal): int {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE code = :code AND is_active = 1");
        $stmt->execute([':code' => strtoupper(trim($code))]);
        $promo = $stmt->fetch();
<<<<<<< HEAD
        if (!$promo) {
            return 0;
        }
        if ($promo['discount_type'] === 'fixed') {
            return min($baseTotal, max(0, (int)$promo['discount_value']));
        }
        $percent = min(100, max(0, (int)$promo['discount_value']));
        return min($baseTotal, (int)round($baseTotal * ($percent / 100)));
    }

    public function create(array $data): string {
        $this->db->beginTransaction();
        try {
            // Lock xe để tránh hai yêu cầu đồng thời cùng đặt một xe.
            $carStmt = $this->db->prepare("SELECT id, status, price_per_day FROM cars WHERE id = :id FOR UPDATE");
            $carStmt->execute([':id' => (int)$data['car_id']]);
            $car = $carStmt->fetch();
            if (!$car || $car['status'] === 'maintenance') {
                throw new \RuntimeException('Xe không khả dụng để đặt.');
            }
            if ($car['status'] === 'rented') {
                $currentRental = $this->db->prepare(
                    "SELECT COUNT(*) FROM bookings
                     WHERE car_id = :car_id AND status IN ('confirmed', 'in_rental')
                       AND pickup_date <= NOW() AND return_date > NOW()"
                );
                $currentRental->execute([':car_id' => (int)$data['car_id']]);
                if ((int)$currentRental->fetchColumn() === 0) {
                    throw new \RuntimeException('Xe không khả dụng để đặt.');
                }
            }

            $variantStmt = $this->db->prepare(
                "SELECT id, color, plate_number FROM car_variants
                 WHERE id = :variant_id AND car_id = :car_id AND is_active = 1 FOR UPDATE"
            );
            $variantStmt->execute([
                ':variant_id' => (int)($data['variant_id'] ?? 0),
                ':car_id' => (int)$data['car_id']
            ]);
            $variant = $variantStmt->fetch();
            if (!$variant) {
                throw new \RuntimeException('Vui lòng chọn phiên bản màu xe còn khả dụng.');
            }

            $overlap = $this->db->prepare(
                "SELECT COUNT(*) FROM bookings
                 WHERE car_id = :car_id AND (variant_id = :variant_id OR variant_id IS NULL)
                   AND status IN ('pending', 'confirmed', 'in_rental')
                   AND pickup_date < :return_date
                   AND return_date > :pickup_date"
            );
            $overlap->execute([
                ':variant_id' => (int)$variant['id'],
                ':car_id' => (int)$data['car_id'],
                ':pickup_date' => $data['pickup_date'],
                ':return_date' => $data['return_date']
            ]);
            if ((int)$overlap->fetchColumn() > 0) {
                throw new \RuntimeException('Xe đã có đơn thuê trong khoảng thời gian này.');
            }

            $code = 'VC' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
            $sql = "INSERT INTO bookings
                    (booking_code, car_id, variant_id, variant_color, variant_plate_number,
                     customer_id, customer_name, customer_phone, driver_license,
                     pickup_date, return_date, rental_days, delivery_type, promo_code, discount_amount,
                     total_amount, notes, payment_method, payment_plan, face_verification_status, status)
                    VALUES
                    (:booking_code, :car_id, :variant_id, :variant_color, :variant_plate_number,
                     :customer_id, :customer_name, :customer_phone, :driver_license,
                     :pickup_date, :return_date, :rental_days, :delivery_type, :promo_code, :discount_amount,
                     :total_amount, :notes, :payment_method, :payment_plan, :face_verification_status, 'pending')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':booking_code' => $code,
                ':car_id' => (int)$data['car_id'],
                ':variant_id' => (int)$variant['id'],
                ':variant_color' => $variant['color'],
                ':variant_plate_number' => $variant['plate_number'],
                ':customer_id' => !empty($data['customer_id']) ? (int)$data['customer_id'] : null,
                ':customer_name' => trim($data['customer_name']),
                ':customer_phone' => trim($data['customer_phone']),
                ':driver_license' => trim($data['driver_license']),
                ':pickup_date' => $data['pickup_date'],
                ':return_date' => $data['return_date'],
                ':rental_days' => (int)$data['rental_days'],
                ':delivery_type' => $data['delivery_type'] ?? 'pickup',
                ':promo_code' => $data['promo_code'] ?? '',
                ':discount_amount' => (int)($data['discount_amount'] ?? 0),
                ':total_amount' => (int)$data['total_amount'],
                ':notes' => $data['notes'] ?? '',
                ':payment_method' => ($data['payment_method'] ?? '') === 'cash' ? 'cash' : 'momo',
                ':payment_plan' => ($data['payment_plan'] ?? '') === 'deposit' ? 'deposit' : 'full',
                ':face_verification_status' => in_array($data['face_verification_status'] ?? '', ['skipped', 'pending'], true)
                    ? $data['face_verification_status']
                    : 'pending'
            ]);
            $bookingId = (int)$this->db->lastInsertId();
            $this->addLog($bookingId, null, 'pending', 'Yêu cầu đặt xe mới, chờ quản trị viên xác nhận', 'customer');
            $this->db->commit();
            return $code;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Danh sách dùng cho trang khách. */
    public function getAll(): array {
        $sql = "SELECT b.*, c.name AS car_name, c.image AS car_image, c.district AS car_district
                FROM bookings b JOIN cars c ON b.car_id = c.id
=======
        if (!$promo) return 0;

        if ($promo['discount_type'] === 'fixed') {
            return (int)$promo['discount_value'];
        }
        return (int)round($baseTotal * ($promo['discount_value'] / 100));
    }

    public function create(array $data): string {
        $code = 'VC' . rand(100000, 999999);
        $sql = "INSERT INTO bookings (user_id, booking_code, car_id, customer_name, customer_phone, driver_license, pickup_date, return_date, rental_days, delivery_type, promo_code, discount_amount, total_amount)
                VALUES (:user_id, :booking_code, :car_id, :customer_name, :customer_phone, :driver_license, :pickup_date, :return_date, :rental_days, :delivery_type, :promo_code, :discount_amount, :total_amount)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id'         => $data['user_id'],
            ':booking_code'    => $code,
            ':car_id'          => $data['car_id'],
            ':customer_name'   => $data['customer_name'],
            ':customer_phone'  => $data['customer_phone'],
            ':driver_license'  => $data['driver_license'],
            ':pickup_date'     => $data['pickup_date'],
            ':return_date'     => $data['return_date'],
            ':rental_days'     => $data['rental_days'],
            ':delivery_type'   => $data['delivery_type'],
            ':promo_code'      => $data['promo_code'],
            ':discount_amount' => $data['discount_amount'],
            ':total_amount'    => $data['total_amount'],
        ]);

        // Tăng số chuyến của xe
        $this->db->prepare("UPDATE cars SET trips = trips + 1 WHERE id = :id")->execute([':id' => $data['car_id']]);
        return $code;
    }

    public function getAll(): array {
        $sql = "SELECT b.*, c.name AS car_name, c.image AS car_image, c.district AS car_district
                FROM bookings b
                JOIN cars c ON b.car_id = c.id
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
                ORDER BY b.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

<<<<<<< HEAD
    /** Danh sách đơn thuê của khách hàng đang đăng nhập. */
    public function getByCustomer(int $customerId, string $phone = ''): array {
        $sql = "SELECT b.*, c.name AS car_name, c.image AS car_image, c.district AS car_district
                FROM bookings b JOIN cars c ON b.car_id = c.id
                WHERE b.customer_id = :cid ORDER BY b.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function findOwnedByCustomer(int $bookingId, int $customerId): ?array {
        $stmt = $this->db->prepare("SELECT id, status, booking_code FROM bookings WHERE id = :id AND customer_id = :cid");
        $stmt->execute([':id' => $bookingId, ':cid' => $customerId]);
        return $stmt->fetch() ?: null;
    }

    /** Danh sách dùng cho admin, kèm tìm kiếm & lọc trạng thái. */
    public function getAdminList(array $filters = []): array {
        $sql =         "SELECT b.*, c.name AS car_name, c.image AS car_image,
               COALESCE(b.variant_plate_number, c.plate_number) AS plate_number,
                       cu.full_name AS customer_full_name, cu.phone AS linked_customer_phone
                FROM bookings b
                JOIN cars c ON b.car_id = c.id
                LEFT JOIN customers cu ON b.customer_id = cu.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND (b.booking_code LIKE :q1 OR b.customer_name LIKE :q2 OR b.customer_phone LIKE :q3
                           OR c.name LIKE :q4 OR c.plate_number LIKE :q5 OR b.variant_plate_number LIKE :q6)";
            $term = '%' . trim((string)$filters['q']) . '%';
            foreach ([':q1', ':q2', ':q3', ':q4', ':q5', ':q6'] as $key) $params[$key] = $term;
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND b.status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['from'])) {
            $sql .= " AND b.pickup_date >= :from";
            $params[':from'] = $filters['from'] . ' 00:00:00';
        }
        if (!empty($filters['to'])) {
            $sql .= " AND b.return_date <= :to";
            $params[':to'] = $filters['to'] . ' 23:59:59';
        }

        $sql .= " ORDER BY b.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name AS car_name, c.image AS car_image,
                    COALESCE(b.variant_plate_number, c.plate_number) AS plate_number,
                    COALESCE(b.variant_color, c.color) AS color,
                    c.district AS car_district, c.price_per_day,
                    cu.id AS linked_customer_id, cu.full_name AS linked_customer_name,
                    cu.phone AS linked_customer_phone, cu.email AS linked_customer_email,
                    cu.identity_number, cu.driver_license AS linked_driver_license
             FROM bookings b
             JOIN cars c ON b.car_id = c.id
             LEFT JOIN customers cu ON b.customer_id = cu.id
             WHERE b.id = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByCode(string $code): ?array {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name AS car_name, c.image AS car_image
             FROM bookings b JOIN cars c ON b.car_id = c.id
             WHERE b.booking_code = :code LIMIT 1"
        );
        $stmt->execute([':code' => strtoupper(trim($code))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function cancel(int $id, ?int $customerId = null): bool {
        $sql = "SELECT id, status, pickup_date FROM bookings WHERE id = :id";
        $params = [':id' => $id];
        if ($customerId !== null) {
            $sql .= " AND customer_id = :cid";
            $params[':cid'] = $customerId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $booking = $stmt->fetch();
        if (!$booking || !in_array($booking['status'], ['pending', 'confirmed'], true)
            || strtotime($booking['pickup_date']) <= time()) return false;
        return $this->updateStatus($id, 'cancelled', 'Khách hàng hủy yêu cầu thuê xe', 'customer');
    }

    public function updateStatus(int $id, string $status, string $note = '', string $changedBy = 'admin'): bool {
        if (!in_array($status, self::STATUSES, true)) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $current = $this->db->prepare("SELECT status, car_id, pickup_date, return_date FROM bookings WHERE id = :id FOR UPDATE");
            $current->execute([':id' => $id]);
            $row = $current->fetch();
            if (!$row) {
                $this->db->rollBack();
                return false;
            }
            $oldStatus = $row['status'];
            if ($oldStatus === $status) {
                $this->db->commit();
                return true;
            }
            if ($status === 'completed') {
                $inspectionCheck = $this->db->prepare("SELECT COUNT(*) FROM booking_inspections WHERE booking_id = :id");
                $inspectionCheck->execute([':id' => $id]);
                if ((int)$inspectionCheck->fetchColumn() === 0) {
                    $this->db->rollBack();
                    return false;
                }
            }
            $transitions = [
                'pending' => ['confirmed', 'cancelled', 'rejected'],
                'confirmed' => ['in_rental', 'cancelled', 'rejected'],
                'in_rental' => ['completed'],
                'completed' => [],
                'cancelled' => [],
                'rejected' => []
            ];
            if ($oldStatus !== $status && !in_array($status, $transitions[$oldStatus] ?? [], true)) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare("UPDATE bookings SET status = :status WHERE id = :id");
            $stmt->execute([':status' => $status, ':id' => $id]);

            if ($oldStatus !== $status) {
                $this->addLog($id, $oldStatus, $status, $note, $changedBy);
                $this->syncCarStatusAfterBookingChange((int)$row['car_id'], $status, $row['pickup_date'], $row['return_date']);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getStatusLogs(int $bookingId): array {
        $stmt = $this->db->prepare("SELECT * FROM booking_status_logs WHERE booking_id = :id ORDER BY id DESC");
        $stmt->execute([':id' => $bookingId]);
        return $stmt->fetchAll();
    }

    public function getStats(): array {
        $rows = $this->db->query("SELECT status, COUNT(*) AS total, COALESCE(SUM(total_amount), 0) AS amount
                                  FROM bookings GROUP BY status")->fetchAll();
        $result = [
            'total' => 0, 'revenue' => 0,
            'pending' => 0, 'confirmed' => 0, 'in_rental' => 0,
            'completed' => 0, 'cancelled' => 0, 'rejected' => 0
        ];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['total'];
            $result['total'] += (int)$row['total'];
            if ($row['status'] === 'completed') {
                $result['revenue'] += (int)$row['amount'];
            }
        }
        return $result;
    }

    public function getRecent(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name AS car_name, c.image AS car_image
             FROM bookings b JOIN cars c ON b.car_id = c.id
             ORDER BY b.id DESC LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Biên bản bàn giao xe giữa khách và hệ thống. */
    public function saveInspection(int $bookingId, array $data): bool {
        $handoverAt = trim((string)($data['handover_at'] ?? ''));
        $handoverAt = $handoverAt !== '' ? str_replace('T', ' ', $handoverAt) : null;
        $stmt = $this->db->prepare(
            "INSERT INTO booking_inspections (booking_id, car_condition, fuel_level, odometer, notes, handover_at)
             VALUES (:booking_id, :car_condition, :fuel_level, :odometer, :notes, :handover_at)"
        );
        return $stmt->execute([
            ':booking_id'    => $bookingId,
            ':car_condition' => trim((string)($data['car_condition'] ?? 'Tốt')),
            ':fuel_level'    => trim((string)($data['fuel_level'] ?? '')),
            ':odometer'      => max(0, (int)($data['odometer'] ?? 0)),
            ':notes'         => trim((string)($data['notes'] ?? '')),
            ':handover_at'   => $handoverAt
        ]);
    }

    public function getInspection(int $bookingId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM booking_inspections WHERE booking_id = :id ORDER BY id DESC LIMIT 1");
        $stmt->execute([':id' => $bookingId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function syncCarStatusAfterBookingChange(int $carId, string $bookingStatus, string $pickupDate, string $returnDate): void {
        $carStmt = $this->db->prepare("SELECT status FROM cars WHERE id = :id");
        $carStmt->execute([':id' => $carId]);
        $carStatus = $carStmt->fetchColumn();
        if (!$carStatus || $carStatus === 'maintenance') {
            return;
        }

        if (in_array($bookingStatus, ['confirmed', 'in_rental'], true)) {
            $now = time();
            if (strtotime($pickupDate) <= $now && strtotime($returnDate) >= $now && $carStatus === 'available') {
                $this->db->prepare("UPDATE cars SET status = 'rented' WHERE id = :id")->execute([':id' => $carId]);
            }
            return;
        }

        if (in_array($bookingStatus, ['completed', 'cancelled'], true) && $carStatus === 'rented') {
            $activeStmt = $this->db->prepare(
                "SELECT COUNT(*) FROM bookings
                 WHERE car_id = :id AND status IN ('confirmed', 'in_rental')
                   AND pickup_date <= NOW() AND return_date >= NOW()"
            );
            $activeStmt->execute([':id' => $carId]);
            if ((int)$activeStmt->fetchColumn() === 0) {
                $this->db->prepare("UPDATE cars SET status = 'available' WHERE id = :id")->execute([':id' => $carId]);
            }
        }
    }

    private function addLog(int $bookingId, ?string $from, string $to, string $note, string $changedBy): void {
        $stmt = $this->db->prepare(
            "INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by)
             VALUES (:booking_id, :from_status, :to_status, :note, :changed_by)"
        );
        $stmt->execute([
            ':booking_id'  => $bookingId,
            ':from_status' => $from,
            ':to_status'   => $to,
            ':note'        => trim($note),
            ':changed_by'  => $changedBy
        ]);
=======
    public function getForUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name AS car_name, c.image AS car_image, c.district AS car_district
             FROM bookings b
             JOIN cars c ON b.car_id = c.id
             WHERE b.user_id = :user_id
             ORDER BY b.id DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function cancel(int $id, int $userId): bool {
        $stmt = $this->db->prepare(
            "UPDATE bookings SET status = 'cancelled' WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    }
}
