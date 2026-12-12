<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class CarModel {
    private PDO $db;

<<<<<<< HEAD
    /** Các cột được phép ghi từ form quản trị (chống SQL injection cho query động). */
    private const FILLABLE = [
        'name', 'brand', 'category', 'seats', 'transmission', 'fuel', 'consumption',
        'price_per_day', 'city', 'district', 'image', 'features', 'host_name', 'description',
        'plate_number', 'plate_type', 'color', 'model_year', 'vin', 'registration_expiry',
        'insurance_expiry', 'registration_image', 'insurance_image', 'odometer',
        'lat', 'lng', 'speed', 'status',
        'maintenance_note', 'maintenance_start', 'maintenance_end'
    ];

    private const NUMERIC = ['seats', 'price_per_day', 'model_year', 'odometer', 'rating', 'trips', 'speed'];

    private static bool $maintenanceSchemaChecked = false;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->ensureMaintenanceColumns();
    }

    public function getFilteredPage(array $filters, int $page = 1, int $perPage = 9): array {
        $where = "FROM cars c
                WHERE c.status = 'available'
                  AND EXISTS (SELECT 1 FROM car_variants cv WHERE cv.car_id = c.id AND cv.is_active = 1)
                  AND NOT EXISTS (
                    SELECT 1 FROM bookings b
                    WHERE b.car_id = c.id
                      AND b.status IN ('pending', 'confirmed', 'in_rental')
                      AND b.pickup_date < NOW()
                      AND b.return_date > NOW()
                  )";
        $params = [];

        if (!empty($filters['city']) && $filters['city'] !== 'all') {
            $where .= " AND c.city = :city";
            $params[':city'] = $filters['city'];
        }
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $where .= " AND c.category = :category";
            $params[':category'] = $filters['category'];
        }
=======
    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getFiltered(array $filters): array {
        $sql = "SELECT * FROM cars WHERE 1=1";
        $params = [];

        // Lọc theo thành phố
        if (!empty($filters['city']) && $filters['city'] !== 'all') {
            $sql .= " AND city = :city";
            $params[':city'] = $filters['city'];
        }

        // Lọc theo loại xe
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $sql .= " AND category = :category";
            $params[':category'] = $filters['category'];
        }

        // Lọc theo Hãng xe (mảng checkbox)
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        if (!empty($filters['brands']) && is_array($filters['brands'])) {
            $brandPlaceholders = [];
            foreach ($filters['brands'] as $i => $brand) {
                $key = ":brand_$i";
                $brandPlaceholders[] = $key;
                $params[$key] = $brand;
            }
<<<<<<< HEAD
            $where .= " AND c.brand IN (" . implode(',', $brandPlaceholders) . ")";
        }
        if (!empty($filters['fuel']) && $filters['fuel'] !== 'all') {
            $where .= " AND c.fuel = :fuel";
            $params[':fuel'] = $filters['fuel'];
        }
        if (!empty($filters['color']) && $filters['color'] !== 'all') {
            $where .= " AND EXISTS (
                SELECT 1 FROM car_variants cv_color
                WHERE cv_color.car_id = c.id AND cv_color.is_active = 1 AND cv_color.color = :color
            )";
            $params[':color'] = $filters['color'];
        }
        if (!empty($filters['max_price'])) {
            $where .= " AND c.price_per_day <= :max_price";
            $params[':max_price'] = (int)$filters['max_price'];
        }
        if (!empty($filters['features']) && is_array($filters['features'])) {
            foreach ($filters['features'] as $i => $feat) {
                $key = ":feat_$i";
                $where .= " AND c.features LIKE $key";
=======
            $sql .= " AND brand IN (" . implode(',', $brandPlaceholders) . ")";
        }

        // Lọc theo Nhiên liệu
        if (!empty($filters['fuel']) && $filters['fuel'] !== 'all') {
            $sql .= " AND fuel = :fuel";
            $params[':fuel'] = $filters['fuel'];
        }

        // Lọc theo mức giá tối đa
        if (!empty($filters['max_price'])) {
            $sql .= " AND price_per_day <= :max_price";
            $params[':max_price'] = (int)$filters['max_price'];
        }

        // Lọc theo Tính năng nổi bật (checkbox)
        if (!empty($filters['features']) && is_array($filters['features'])) {
            foreach ($filters['features'] as $i => $feat) {
                $key = ":feat_$i";
                $sql .= " AND features LIKE $key";
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
                $params[$key] = "%$feat%";
            }
        }

<<<<<<< HEAD
        $keyword = trim((string)($filters['q'] ?? ''));
        if ($keyword !== '') {
            $where .= " AND (c.name LIKE :q_name OR c.brand LIKE :q_brand OR c.district LIKE :q_district OR c.city LIKE :q_city)";
            $term = '%' . $keyword . '%';
            $params[':q_name'] = $term;
            $params[':q_brand'] = $term;
            $params[':q_district'] = $term;
            $params[':q_city'] = $term;
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) " . $where);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $orderBy = [
            'newest' => 'c.id DESC',
            'price_asc' => 'c.price_per_day ASC, c.id DESC',
            'price_desc' => 'c.price_per_day DESC, c.id DESC',
        ][$filters['sort'] ?? 'newest'] ?? 'c.id DESC';
        $page = max(1, $page);
        $perPage = max(1, min(30, $perPage));
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT c.* " . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return [
            'cars' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    /** Danh sách xe trong admin kèm tìm kiếm, lọc và tình trạng thuê / bảo dưỡng. */
    public function getAdminList(array $filters = []): array {
        $sql = "SELECT * FROM cars WHERE 1=1";
        $params = [];

        if (!empty($filters['brand']) && $filters['brand'] !== 'all') {
            $sql .= " AND brand = :brand";
            $params[':brand'] = $filters['brand'];
        }
        if (!empty($filters['city']) && $filters['city'] !== 'all') {
            $sql .= " AND city = :city";
            $params[':city'] = $filters['city'];
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $cars = $this->attachRentalInfo($stmt->fetchAll());

        $tab = $filters['tab'] ?? 'all';
        $statusFilter = $filters['status'] ?? 'all';
        $rentalStateFilter = $filters['rental_state'] ?? 'all';
        $colorFilter = trim((string)($filters['color'] ?? 'all'));
        $keyword = mb_strtolower(trim((string)($filters['q'] ?? '')), 'UTF-8');

        $filtered = array_values(array_filter($cars, static function (array $car) use ($tab, $statusFilter, $rentalStateFilter, $colorFilter, $keyword): bool {
            if ($tab === 'rented' && !$car['is_rented_view']) {
                return false;
            }
            if ($tab === 'maintenance' && $car['status'] !== 'maintenance') {
                return false;
            }

            if ($statusFilter !== 'all') {
                if ($statusFilter === 'rented') {
                    if (!$car['is_rented_view']) {
                        return false;
                    }
                } elseif ($car['status'] !== $statusFilter) {
                    return false;
                }
            }

            if ($rentalStateFilter !== 'all' && $car['rental_state'] !== $rentalStateFilter) {
                return false;
            }

            if ($colorFilter !== '' && $colorFilter !== 'all') {
                if (mb_strtolower((string)($car['color'] ?? ''), 'UTF-8') !== mb_strtolower($colorFilter, 'UTF-8')) {
                    return false;
                }
            }

            if ($keyword !== '') {
                $booking = $car['active_booking'];
                $haystack = mb_strtolower(implode(' ', [
                    $car['name'] ?? '',
                    $car['brand'] ?? '',
                    $car['color'] ?? '',
                    $car['plate_number'] ?? '',
                    $car['vin'] ?? '',
                    $car['district'] ?? '',
                    $car['maintenance_note'] ?? '',
                    $booking['booking_code'] ?? '',
                    $booking['customer_name'] ?? '',
                    $booking['linked_customer_name'] ?? '',
                    $booking['customer_phone'] ?? '',
                ]), 'UTF-8');
                if (!str_contains($haystack, $keyword)) {
                    return false;
                }
            }

            return true;
        }));

        if ($tab === 'rented') {
            $priority = ['overdue' => 1, 'in_trip' => 2, 'upcoming' => 3, 'pending' => 4, 'manual' => 5];
            usort($filtered, static function (array $a, array $b) use ($priority): int {
                $pa = $priority[$a['rental_state']] ?? 9;
                $pb = $priority[$b['rental_state']] ?? 9;
                return $pa !== $pb ? $pa <=> $pb : ((int)$b['id'] <=> (int)$a['id']);
            });
        }

        return $filtered;
=======
        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getFeatured(int $limit = 8): array {
        $stmt = $this->db->prepare("SELECT * FROM cars WHERE status = 'available' ORDER BY trips DESC, rating DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM cars WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $car = $stmt->fetch();
        return $car ?: null;
    }

<<<<<<< HEAD
    /** Lấy chi tiết 1 xe kèm trạng thái thuê hiện tại. */
    public function findByIdWithRental(int $id): ?array {
        $car = $this->findById($id);
        if (!$car) {
            return null;
        }
        return $this->attachRentalInfo([$car])[0];
    }

    /** Gợi ý các xe khác để khách tham khảo ở trang chi tiết xe. */
    public function getRelated(int $excludeId, int $limit = 3): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM cars WHERE id != :id AND status != 'maintenance' ORDER BY trips DESC, id DESC LIMIT :limit"
        );
        $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $data = array_merge([
            'transmission' => 'Số tự động', 'fuel' => 'Xăng', 'consumption' => '6.5L/100km',
            'color' => 'Trắng', 'model_year' => 2024, 'odometer' => 0, 'status' => 'available',
            'image' => 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar',
            'features' => '', 'host_name' => 'VietCar Partner', 'description' => '',
            'plate_number' => '', 'plate_type' => 'white', 'vin' => '', 'registration_expiry' => null,
            'insurance_expiry' => null, 'registration_image' => '', 'insurance_image' => '',
            'maintenance_note' => '', 'maintenance_start' => null, 'maintenance_end' => null
        ], $data);

        $columns = [];
        $placeholders = [];
        $params = [];
        foreach (self::FILLABLE as $column) {
            $columns[] = $column;
            $placeholders[] = ':' . $column;
            $params[':' . $column] = $this->castValue($column, $data[$column] ?? null);
        }

        $sql = "INSERT INTO cars (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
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
        $sql = "UPDATE cars SET " . implode(', ', $sets) . " WHERE id = :id";
        return $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare("SELECT id FROM cars WHERE id = :id FOR UPDATE");
            $lock->execute([':id' => $id]);
            if (!$lock->fetchColumn() || $this->hasBookings($id)) {
                $this->db->rollBack();
                return false;
            }
            $deleted = $this->db->prepare("DELETE FROM cars WHERE id = :id")->execute([':id' => $id]);
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function hasBookings(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE car_id = :id");
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getStatusCounts(): array {
        $rows = $this->db->query("SELECT status, COUNT(*) AS total FROM cars GROUP BY status")->fetchAll();
        $result = ['available' => 0, 'rented' => 0, 'maintenance' => 0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['total'];
        }
        return $result;
    }

    /** Thống kê tổng hợp đội xe gồm trạng thái thuê thực tế và bảo dưỡng. */
    public function getFleetSummary(): array {
        $cars = $this->attachRentalInfo($this->db->query("SELECT * FROM cars")->fetchAll());
        $summary = [
            'total'       => count($cars),
            'available'   => 0,
            'rented'      => 0,
            'maintenance' => 0,
            'in_trip'     => 0,
            'overdue'     => 0,
            'upcoming'    => 0,
            'pending'     => 0,
            'manual'      => 0,
        ];

        foreach ($cars as $car) {
            if ($car['status'] === 'available' && !$car['is_rented_view']) {
                $summary['available']++;
            }
            if ($car['is_rented_view']) {
                $summary['rented']++;
            }
            if ($car['status'] === 'maintenance') {
                $summary['maintenance']++;
            }
            $state = $car['rental_state'];
            if (isset($summary[$state])) {
                $summary[$state]++;
            }
        }
        return $summary;
    }

    /** Cập nhật nhanh trạng thái xe (sẵn sàng / đang thuê / bảo dưỡng). */
    public function updateStatus(int $id, string $status, string $note = '', ?string $start = null, ?string $end = null): bool {
        if (!in_array($status, ['available', 'rented', 'maintenance'], true)) {
            return false;
        }
        if ($status === 'maintenance') {
            $maintenanceStart = $start ?: date('Y-m-d');
            $maintenanceEndExclusive = $end ? date('Y-m-d', strtotime($end . ' +1 day')) : null;
            $conflictSql = "SELECT COUNT(*) FROM bookings
                            WHERE car_id = :id AND status IN ('pending', 'confirmed', 'in_rental')
                              AND return_date > :maintenance_start";
            $conflictParams = [':id' => $id, ':maintenance_start' => $maintenanceStart . ' 00:00:00'];
            if ($maintenanceEndExclusive !== null) {
                $conflictSql .= " AND pickup_date < :maintenance_end";
                $conflictParams[':maintenance_end'] = $maintenanceEndExclusive . ' 00:00:00';
            }
            $conflictStmt = $this->db->prepare($conflictSql);
            $conflictStmt->execute($conflictParams);
            if ((int)$conflictStmt->fetchColumn() > 0) return false;

            $data = [
                'status'            => 'maintenance',
                'maintenance_note'  => trim($note),
                'maintenance_start' => $maintenanceStart,
                'maintenance_end'   => $end ?: null,
            ];
        } else {
            $data = [
                'status'            => $status,
                'maintenance_note'  => '',
                'maintenance_start' => null,
                'maintenance_end'   => null,
            ];
        }
        return $this->update($id, $data);
    }

    public function getBookings(int $id): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, cu.full_name AS linked_customer_name
             FROM bookings b LEFT JOIN customers cu ON b.customer_id = cu.id
             WHERE b.car_id = :id ORDER BY b.id DESC"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public function getLocations(): array {
        return $this->db->query(
            "SELECT id, name, city, district, status, lat, lng, speed FROM cars WHERE lat IS NOT NULL"
        )->fetchAll();
    }

    // GPS chỉ đọc dữ liệu được lưu trong CSDL; không giả lập vị trí xe.

    /** Gắn thông tin đơn thuê đang hoạt động / sắp tới cho danh sách xe. */
    private function attachRentalInfo(array $cars): array {
        if (!$cars) {
            return [];
        }

        $carIds = array_map(static fn(array $c): int => (int)$c['id'], $cars);
        $placeholders = implode(',', array_fill(0, count($carIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT b.*, cu.full_name AS linked_customer_name, cu.phone AS linked_customer_phone
             FROM bookings b
             LEFT JOIN customers cu ON b.customer_id = cu.id
             WHERE b.car_id IN ($placeholders) AND b.status IN ('confirmed', 'pending')
             ORDER BY b.pickup_date ASC, b.id DESC"
        );
        $stmt->execute($carIds);

        $now = time();
        $priorityMap = ['in_trip' => 1, 'overdue' => 2, 'upcoming' => 3, 'pending' => 4];
        $byCar = [];

        foreach ($stmt->fetchAll() as $booking) {
            $booking['rental_state'] = $this->classifyBookingState($booking, $now);
            $cid = (int)$booking['car_id'];
            $byCar[$cid][] = $booking;
        }

        foreach ($cars as &$car) {
            $cid = (int)$car['id'];
            $activeBookings = $byCar[$cid] ?? [];
            usort($activeBookings, static function (array $a, array $b) use ($priorityMap): int {
                $pa = $priorityMap[$a['rental_state']] ?? 9;
                $pb = $priorityMap[$b['rental_state']] ?? 9;
                if ($pa !== $pb) {
                    return $pa <=> $pb;
                }
                return ($a['rental_state'] === 'overdue')
                    ? strcmp((string)$b['return_date'], (string)$a['return_date'])
                    : strcmp((string)$a['pickup_date'], (string)$b['pickup_date']);
            });

            $primary = $activeBookings[0] ?? null;
            if ($car['status'] === 'maintenance') {
                $rentalState = 'maintenance';
            } elseif ($primary !== null) {
                $rentalState = $primary['rental_state'];
            } elseif ($car['status'] === 'rented') {
                $rentalState = 'manual';
            } else {
                $rentalState = 'idle';
            }

            $car['active_booking'] = $primary;
            $car['active_bookings'] = $activeBookings;
            $car['active_bookings_count'] = count($activeBookings);
            $car['rental_state'] = $rentalState;
            $car['is_rented_view'] = ($car['status'] === 'rented' || $primary !== null) && $car['status'] !== 'maintenance';
        }
        unset($car);

        return $cars;
    }

    private function classifyBookingState(array $booking, int $now): string {
        if (($booking['status'] ?? '') === 'pending') {
            return 'pending';
        }
        $pickupTs = strtotime((string)($booking['pickup_date'] ?? ''));
        $returnTs = strtotime((string)($booking['return_date'] ?? ''));
        if ($pickupTs && $returnTs) {
            if ($pickupTs <= $now && $returnTs >= $now) {
                return 'in_trip';
            }
            if ($returnTs < $now) {
                return 'overdue';
            }
        }
        return 'upcoming';
    }

    /** Tự động bổ sung cột bảo dưỡng nếu CSDL chưa chạy migration. */
    private function ensureMaintenanceColumns(): void {
        if (self::$maintenanceSchemaChecked) {
            return;
        }
        self::$maintenanceSchemaChecked = true;
        try {
            $hasCol = $this->db->query("SHOW COLUMNS FROM cars LIKE 'maintenance_note'")->fetch();
            if (!$hasCol) {
                $this->db->exec(
                    "ALTER TABLE cars
                     ADD COLUMN maintenance_note VARCHAR(255) DEFAULT '',
                     ADD COLUMN maintenance_start DATE DEFAULT NULL,
                     ADD COLUMN maintenance_end DATE DEFAULT NULL"
                );
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu không có quyền ALTER TABLE
        }
    }

    private function castValue(string $column, mixed $value): mixed {
        if (in_array($column, ['registration_expiry', 'insurance_expiry', 'maintenance_start', 'maintenance_end'], true)) {
            return ($value === null || $value === '') ? null : (string)$value;
        }
        if (in_array($column, ['lat', 'lng'], true)) {
            return ($value === null || $value === '') ? null : (float)$value;
        }
        if (in_array($column, self::NUMERIC, true)) {
            return (int)$value;
        }
        return is_null($value) ? '' : trim((string)$value);
    }
}
=======
    public function create(array $data): bool {
        $sql = "INSERT INTO cars (name, brand, category, seats, transmission, fuel, consumption, price_per_day, city, district, image, features, host_name, description)
                VALUES (:name, :brand, :category, :seats, :transmission, :fuel, :consumption, :price_per_day, :city, :district, :image, :features, :host_name, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'          => $data['name'],
            ':brand'         => $data['brand'],
            ':category'      => $data['category'],
            ':seats'         => (int)$data['seats'],
            ':transmission'  => $data['transmission'] ?? 'Số tự động',
            ':fuel'          => $data['fuel'],
            ':consumption'   => $data['consumption'] ?? '6.5L/100km',
            ':price_per_day' => (int)$data['price_per_day'],
            ':city'          => $data['city'],
            ':district'      => $data['district'],
            ':image'         => $data['image'],
            ':features'      => $data['features'] ?? 'Camera 360,Cảm biến lùi,Bản đồ GPS',
            ':host_name'     => $data['host_name'] ?? 'Chủ xe đối tác',
            ':description'   => $data['description'] ?? 'Xe gia đình bảo dưỡng chính hãng, sạch sẽ.'
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM cars WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getLocations(): array {
    $stmt = $this->db->query("SELECT id, name, city, district, status, lat, lng, speed FROM cars");
    return $stmt->fetchAll();
}

public function simulateMove(): void {
    // Giả lập xe di chuyển nhích nhẹ tọa độ mỗi lần gọi
    $sql = "UPDATE cars 
            SET lat = lat + (RAND() - 0.5) * 0.004,
                lng = lng + (RAND() - 0.5) * 0.004,
                speed = FLOOR(25 + RAND() * 45)";
    $this->db->query($sql);
}
}
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
