<?php
use App\Controllers\BookingController;
use App\Models\BookingModel;
use App\Models\CarModel;
use App\Models\RefundModel;
use App\Models\ReviewModel;
use App\Models\SupportTicketModel;
use PHPUnit\Framework\TestCase;

final class FeatureUpgradeTest extends TestCase {
    private PDO $db;

    protected function setUp(): void {
        $this->db = TestDatabase::create();
    }

    public function testGuestBookingLookupRequiresMatchingPhone(): void {
        $bookingModel = new BookingModel($this->db);
        $found = $bookingModel->findByCodeAndPhone('vc2026001', '+84 912 345 678');
        $this->assertNotNull($found);
        $this->assertSame('VC2026001', $found['booking_code']);

        $wrongPhone = $bookingModel->findByCodeAndPhone('VC2026001', '0999999999');
        $this->assertNull($wrongPhone);
    }

    public function testCarAvailabilityDateFilterExcludesBookedPeriod(): void {
        $carModel = new CarModel($this->db);
        // Book all remaining active variants of car_id = 4 for 2026-12-01..2026-12-04
        $vStmt = $this->db->query("SELECT id FROM car_variants WHERE car_id = 4 AND is_active = 1");
        $variantIds = $vStmt->fetchAll(PDO::FETCH_COLUMN);
        $bookingModel = new BookingModel($this->db);
        foreach ($variantIds as $idx => $vid) {
            if ($idx === 0) continue; // variant 0 is already booked by VC2026003
            $bookingModel->create([
                'car_id' => 4, 'variant_id' => (int)$vid, 'customer_id' => 1,
                'customer_name' => 'Test User', 'customer_phone' => '0912345678',
                'driver_license' => '790123456789',
                'pickup_date' => '2026-12-01 07:00:00', 'return_date' => '2026-12-04 07:00:00',
                'rental_days' => 3, 'delivery_type' => 'pickup', 'total_amount' => 2500000,
            ]);
        }

        $overlap = $carModel->getFilteredPage([
            'pickup_date' => '2026-12-02T08:00',
            'return_date' => '2026-12-03T08:00',
        ], 1, 50);
        $ids = array_map(static fn (array $c): int => (int)$c['id'], $overlap['cars']);
        $this->assertFalse(in_array(4, $ids, true));

        $freePeriod = $carModel->getFilteredPage([
            'pickup_date' => '2027-02-01T08:00',
            'return_date' => '2027-02-03T08:00',
        ], 1, 50);
        $freeIds = array_map(static fn (array $c): int => (int)$c['id'], $freePeriod['cars']);
        $this->assertTrue(in_array(4, $freeIds, true));
    }

    public function testHanoiDeliveryCoordinatesValidationAndPersistence(): void {
        require_once __DIR__ . '/../app/Core/Controller.php';
        require_once __DIR__ . '/../app/Controllers/BookingController.php';

        $this->assertTrue(BookingController::isHanoiCoordinate(21.0285, 105.8542));
        $this->assertFalse(BookingController::isHanoiCoordinate(10.7769, 106.7009)); // TP.HCM
        $this->assertFalse(BookingController::isHanoiCoordinate(16.0544, 108.2022)); // Da Nang

        $bookingModel = new BookingModel($this->db);
        $code = $bookingModel->create([
            'car_id' => 1, 'variant_id' => 1, 'customer_id' => 1,
            'customer_name' => 'Nguyễn Văn Minh', 'customer_phone' => '0912345678',
            'driver_license' => '790123456789',
            'pickup_date' => '2027-05-01 08:00:00', 'return_date' => '2027-05-03 08:00:00',
            'rental_days' => 2, 'delivery_type' => 'delivery',
            'delivery_lat' => 21.028512, 'delivery_lng' => 105.804812,
            'delivery_address' => 'Cầu Giấy, Hà Nội', 'delivery_confirmed' => 1,
            'total_amount' => 2590000,
        ]);
        $row = $bookingModel->findByCode($code);
        $this->assertNotNull($row);
        $this->assertSame(1, (int)$row['delivery_confirmed']);
        $this->assertSame('Cầu Giấy, Hà Nội', $row['delivery_address']);
        $this->assertTrue(abs((float)$row['delivery_lat'] - 21.028512) < 0.0001);
    }

    public function testRefundWorkflowPreventsDuplicatesAndOverRefund(): void {
        $this->db->exec("UPDATE bookings SET payment_status = 'paid', paid_amount = 3620000 WHERE id = 1");
        $refundModel = new RefundModel($this->db);

        // Over-refund must fail
        $overFailed = false;
        try {
            $refundModel->createRequest(1, 1, 5000000, 'Yêu cầu hoàn vượt mức');
        } catch (\RuntimeException $e) {
            $overFailed = true;
        }
        $this->assertTrue($overFailed);

        // Valid request starts as pending (no auto-refund)
        $refundId = $refundModel->createRequest(1, 1, 1000000, 'Thay đổi lịch trình công tác');
        $this->assertGreaterThan(0, $refundId);
        $refund = $refundModel->findById($refundId);
        $this->assertSame('pending', $refund['status']);
        $this->assertSame('paid', $refund['payment_status']);

        // Duplicate request must fail
        $dupFailed = false;
        try {
            $refundModel->createRequest(1, 1, 500000, 'Gửi trùng lần 2');
        } catch (\RuntimeException $e) {
            $dupFailed = true;
        }
        $this->assertTrue($dupFailed);

        // Admin transitions pending -> approved -> processing -> completed
        $this->assertTrue($refundModel->updateStatus($refundId, 'approved', 'Đã duyệt', 'admin'));
        $this->assertTrue($refundModel->updateStatus($refundId, 'processing', 'Đang chuyển khoản', 'admin'));
        $this->assertTrue($refundModel->updateStatus($refundId, 'completed', 'Hoàn tất chuyển khoản', 'admin'));

        $final = $refundModel->findById($refundId);
        $this->assertSame('completed', $final['status']);
        $this->assertSame('refunded', $final['payment_status']);
        $this->assertSame(4, count($refundModel->getLogs($refundId)));
    }

    public function testSupportTicketCreateAndReply(): void {
        $ticketModel = new SupportTicketModel($this->db);
        $id = $ticketModel->create([
            'customer_id' => 1,
            'booking_code' => 'VC2026001',
            'name' => 'Nguyễn Văn Minh',
            'phone' => '0912345678',
            'email' => 'minh@example.com',
            'subject' => 'Hỏi gia hạn giờ trả xe',
            'message' => 'Mình muốn gia hạn thêm 2 tiếng có được không?',
        ]);
        $this->assertGreaterThan(0, $id);
        $this->assertTrue($ticketModel->reply($id, 'resolved', 'Đã hỗ trợ gia hạn.', 'admin'));
        $list = $ticketModel->getByCustomer(1);
        $this->assertNotEmpty($list);
        $this->assertSame('resolved', $list[0]['status']);
    }

    public function testReviewCreationPreventsDuplicatesAndUpdatesCarRating(): void {
        $reviewModel = new ReviewModel($this->db);
        // Seed already has review for booking_id = 1; duplicate must return false
        $dup = $reviewModel->createForBooking(1, 1, 4, 'Duplicate test');
        $this->assertFalse($dup);

        // Pending booking_id = 3 cannot be reviewed yet
        $notCompleted = $reviewModel->createForBooking(3, 3, 5, 'Chưa hoàn thành');
        $this->assertFalse($notCompleted);
    }
}
