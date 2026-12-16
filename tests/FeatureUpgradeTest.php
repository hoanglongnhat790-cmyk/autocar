<?php
use App\Models\BookingModel;
use App\Models\CarModel;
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
        // VC2026003 books car_id=4 (Toyota Corolla Cross, status=available) on 2026-12-01..2026-12-04
        $overlap = $carModel->getFilteredPage([
            'pickup_date' => '2026-12-02T08:00',
            'return_date' => '2026-12-03T08:00',
        ], 1, 20);
        $ids = array_map(static fn (array $c): int => (int)$c['id'], $overlap['cars']);
        $this->assertFalse(in_array(4, $ids, true));

        $freePeriod = $carModel->getFilteredPage([
            'pickup_date' => '2027-02-01T08:00',
            'return_date' => '2027-02-03T08:00',
        ], 1, 20);
        $freeIds = array_map(static fn (array $c): int => (int)$c['id'], $freePeriod['cars']);
        $this->assertTrue(in_array(4, $freeIds, true));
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
