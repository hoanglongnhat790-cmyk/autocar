<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;
use App\Models\BookingModel;
use App\Models\CarModel;
use App\Models\CustomerModel;
use App\Models\RefundModel;
use App\Models\ReviewModel;

class BookingController extends Controller {
    private BookingModel $bookingModel;
    private CarModel $carModel;
    private CustomerModel $customerModel;
    private AccountModel $accountModel;

    public function __construct() {
        $this->bookingModel = new BookingModel();
        $this->carModel = new CarModel();
        $this->customerModel = new CustomerModel();
        $this->accountModel = new AccountModel();
    }

    public function store(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('/');
        }
        $carId = (int)($_POST['car_id'] ?? 0);
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        if ($accountId <= 0) {
            flash('error', 'Bạn cần đăng nhập trước khi gửi yêu cầu thuê xe.');
            $this->redirect('/login?redirect=' . urlencode('/car/detail?id=' . $carId));
        }

        $account = $this->accountModel->findById($accountId);
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer') {
            flash('error', 'Tài khoản khách hàng không hợp lệ.');
            $this->redirect('/login');
        }

        $car = $this->carModel->findById($carId);
        if (!$car || $car['status'] === 'maintenance') {
            flash('error', 'Xe không tồn tại hoặc đang bảo dưỡng.');
            $this->redirect('/');
        }

        $linkedCustomerId = (int)($account['customer_id'] ?? 0);
        $linkedCustomer = null;
        if ($linkedCustomerId > 0) {
            $linkedCustomer = $this->customerModel->findById($linkedCustomerId);
            if (!$linkedCustomer || $linkedCustomer['status'] !== 'active') {
                flash('error', 'Hồ sơ khách hàng đang bị tạm khóa. Vui lòng liên hệ VietCar.');
                $this->redirect('/profile');
            }
        }
        $identityFront = (string)($linkedCustomer['identity_front'] ?? '');
        $hasLocalIdentityFront = (
            str_starts_with($identityFront, 'private/customer_docs/')
            || str_starts_with($identityFront, 'uploads/customers/')
        ) && is_file(__DIR__ . '/../../storage/private/customer_docs/' . basename($identityFront));
        $licenseFront = (string)($linkedCustomer['license_front'] ?? '');
        $hasLocalLicenseFront = (
            str_starts_with($licenseFront, 'private/customer_docs/')
            || str_starts_with($licenseFront, 'uploads/customers/')
        ) && is_file(__DIR__ . '/../../storage/private/customer_docs/' . basename($licenseFront));
        $hasUploadedDocs = $hasLocalIdentityFront && $hasLocalLicenseFront;

        $customerName = trim((string)($_POST['customer_name'] ?? ''));
        $customerPhone = trim((string)($_POST['customer_phone'] ?? ''));
        $normalizedPhone = normalize_contact_phone($customerPhone);
        $customerEmail = trim((string)($_POST['customer_email'] ?? ''));
        $customerAddress = trim((string)($_POST['customer_address'] ?? ''));
        $identityNumber = trim((string)($_POST['identity_number'] ?? ''));
        $driverLicense = trim((string)($_POST['driver_license'] ?? ''));
        $licenseClass = trim((string)($_POST['license_class'] ?? ''));
        $errors = [];
        $skipFaceVerification = ($_POST['face_skip'] ?? '') === '1';
        if (!$skipFaceVerification && !$hasLocalIdentityFront) {
            $errors[] = 'Hãy tải ảnh CCCD mặt trước hoặc chọn bỏ qua xác minh khuôn mặt.';
        }
        if (!$skipFaceVerification && (($_POST['face_consent'] ?? '') !== '1' || ($_POST['face_verified'] ?? '') !== '1')) {
            $errors[] = 'Vui lòng hoàn tất so khớp khuôn mặt hoặc chọn bỏ qua bước này.';
        }
        if ($customerName === '' || mb_strlen($customerName, 'UTF-8') < 2) $errors[] = 'Vui lòng nhập họ tên hợp lệ.';
        if ($normalizedPhone === null) $errors[] = 'Số điện thoại không hợp lệ. Hãy dùng mã quốc gia cho số nước ngoài.';
        if ($customerEmail !== '' && !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
        if ($driverLicense === '') $errors[] = 'Vui lòng nhập số giấy phép lái xe.';
        if ($identityNumber === '') $errors[] = 'Vui lòng nhập số CCCD/CMND.';

        $pickupRaw = trim((string)($_POST['pickup_date'] ?? ''));
        $returnRaw = trim((string)($_POST['return_date'] ?? ''));
        $pickupTs = $pickupRaw !== '' ? strtotime($pickupRaw) : false;
        $returnTs = $returnRaw !== '' ? strtotime($returnRaw) : false;
        if (!$pickupTs || !$returnTs || $pickupTs < time() + 3600 || $returnTs <= $pickupTs) {
            $errors[] = 'Thời gian nhận xe phải từ hiện tại trở đi và thời gian trả phải sau thời gian nhận.';
        }
        if ($pickupTs && $returnTs && ($returnTs - $pickupTs) > 60 * 86400) {
            $errors[] = 'Thời gian thuê tối đa là 60 ngày cho mỗi đơn.';
        }
        $deliveryType = ($_POST['delivery_type'] ?? 'pickup') === 'delivery' ? 'delivery' : 'pickup';
        $deliveryLat = null;
        $deliveryLng = null;
        $deliveryAddress = null;
        $deliveryConfirmed = 0;

        if ($deliveryType === 'delivery') {
            $latRaw = trim((string)($_POST['delivery_lat'] ?? ''));
            $lngRaw = trim((string)($_POST['delivery_lng'] ?? ''));
            $confirmedFlag = ($_POST['delivery_confirmed'] ?? '') === '1';
            if ($latRaw === '' || $lngRaw === '' || !is_numeric($latRaw) || !is_numeric($lngRaw)) {
                $errors[] = 'Vui lòng chọn vị trí giao xe trên bản đồ.';
            } else {
                $deliveryLat = round((float)$latRaw, 7);
                $deliveryLng = round((float)$lngRaw, 7);
                if (!self::isHanoiCoordinate($deliveryLat, $deliveryLng)) {
                    $errors[] = 'VietCar chỉ hỗ trợ giao xe trong khu vực Hà Nội. Vui lòng chọn lại vị trí thuộc Hà Nội.';
                }
            }
            if (!$confirmedFlag) {
                $errors[] = 'Vui lòng bấm xác nhận vị trí giao xe trên bản đồ trước khi đặt xe.';
            } else {
                $deliveryConfirmed = 1;
            }
            $addrRaw = trim((string)($_POST['delivery_address'] ?? ''));
            $deliveryAddress = $addrRaw !== '' ? mb_substr($addrRaw, 0, 255, 'UTF-8') : null;
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            $this->redirect('/car/detail?id=' . $carId);
        }

        $pickup = date('Y-m-d H:i:s', $pickupTs);
        $return = date('Y-m-d H:i:s', $returnTs);
        $days = max(1, (int)ceil(($returnTs - $pickupTs) / 86400));
        $baseTotal = (int)$car['price_per_day'] * $days;
        $insurance = 95000 * $days;
        $deliveryFee = $deliveryType === 'delivery' ? 100000 : 0;
        $promoCode = strtoupper(trim((string)($_POST['promo_code'] ?? '')));
        $discount = $promoCode !== '' ? $this->bookingModel->checkPromo($promoCode, $baseTotal) : 0;
        if ($promoCode !== '' && $discount <= 0) {
            flash('error', 'Mã khuyến mãi không hợp lệ hoặc đã hết hiệu lực.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $totalAmount = max(0, $baseTotal + $insurance + $deliveryFee - $discount);

        $paymentChoice = (string)($_POST['payment_choice'] ?? '');
        if (!in_array($paymentChoice, ['online_deposit', 'online_full', 'momo_deposit', 'momo_full', 'cash_deposit', 'cash_pickup'], true)) {
            flash('error', 'Vui lòng chọn phương thức thanh toán.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        if ($paymentChoice === 'cash_pickup' && !$hasUploadedDocs) {
            flash('error', 'Vui lòng tải đầy đủ ảnh CCCD và GPLX trong hồ sơ để thanh toán khi nhận xe không cần cọc 20%.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $paymentProvider = strtolower(trim((string)env_value('PAYMENT_PROVIDER', 'momo')));
        if (!in_array($paymentProvider, ['momo', 'sepay'], true)) {
            flash('error', 'Cổng thanh toán hiện chưa được cấu hình.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $isCashPickupNoDeposit = $paymentChoice === 'cash_pickup';
        $paymentMethod = in_array($paymentChoice, ['cash_deposit', 'cash_pickup'], true) ? 'cash' : $paymentProvider;
        $paymentPlan = in_array($paymentChoice, ['online_full', 'momo_full', 'cash_pickup'], true) ? 'full' : 'deposit';

        try {
            $customerId = $this->syncCustomerFromBooking([
                'full_name' => $customerName, 'phone' => (string)$normalizedPhone,
                'email' => $customerEmail, 'address' => $customerAddress,
                'identity_number' => $identityNumber, 'driver_license' => $driverLicense,
                'license_class' => $licenseClass
            ], $accountId);
            $bookingCode = $this->bookingModel->create([
                'car_id' => $carId, 'customer_id' => $customerId,
                'variant_id' => (int)($_POST['variant_id'] ?? 0),
                'customer_name' => $customerName, 'customer_phone' => (string)$normalizedPhone,
                'driver_license' => $driverLicense, 'pickup_date' => $pickup,
                'return_date' => $return, 'rental_days' => $days,
                'delivery_type' => $deliveryType,
                'delivery_lat' => $deliveryLat,
                'delivery_lng' => $deliveryLng,
                'delivery_address' => $deliveryAddress,
                'delivery_confirmed' => $deliveryConfirmed,
                'promo_code' => $promoCode,
                'discount_amount' => $discount, 'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod, 'payment_plan' => $paymentPlan,
                'face_verification_status' => $skipFaceVerification ? 'skipped' : 'pending',
                'notes' => trim((string)($_POST['notes'] ?? ''))
            ]);
            if ($isCashPickupNoDeposit) {
                flash('success', "Đã gửi yêu cầu thuê xe. Mã đơn: #{$bookingCode}. Bạn đã có ảnh CCCD & GPLX nên thanh toán khi nhận xe, không cần cọc 20%.");
                $this->redirect('/bookings');
            }
            flash('success', "Đã gửi yêu cầu thuê xe. Mã đơn: #{$bookingCode}. Đơn đang chờ VietCar xác nhận.");
            $this->redirect('/payment?code=' . urlencode($bookingCode));
        } catch (\Throwable $e) {
            $message = $e instanceof \RuntimeException ? $e->getMessage() : '';
            $availabilityMessages = [
                'Xe không khả dụng để đặt.',
                'Vui lòng chọn phiên bản màu xe còn khả dụng.',
                'Xe đã có đơn thuê trong khoảng thời gian này.'
            ];
            if (in_array($message, $availabilityMessages, true)) {
                flash('booking_unavailable', $message);
            } elseif ($e instanceof \PDOException
                && (int)($e->errorInfo[1] ?? 0) === 1062
                && str_contains($e->getMessage(), 'uq_customers_phone')) {
                error_log('[VietCar booking create] Existing customer phone conflict.');
                flash('error', 'Số điện thoại này đã thuộc một hồ sơ khách hàng khác. Vui lòng dùng số gắn với tài khoản của bạn hoặc liên hệ VietCar để kiểm tra hồ sơ.');
            } else {
                error_log('[VietCar booking create] ' . $e->getMessage());
                flash('error', 'Không thể tạo đơn thuê lúc này. Vui lòng thử lại hoặc liên hệ hỗ trợ.');
            }
            $this->redirect('/car/detail?id=' . $carId);
        }
    }

    public function index(): void {
        $customerId = $this->currentCustomerId();
        if ($customerId > 0) {
            $bookings = $this->bookingModel->getByCustomer($customerId);
            $bookingIds = array_map(static fn (array $b): int => (int)$b['id'], $bookings);
            $reviewedBookingIds = (new ReviewModel())->getReviewedBookingIds($bookingIds);
            $this->view('bookings/index', [
                'title' => 'Đơn thuê của tôi - VietCar',
                'bookings' => $bookings,
                'reviewedBookingIds' => $reviewedBookingIds,
                'isLoggedIn' => true,
                'isGuestLookup' => false,
                'lookupCode' => '',
                'lookupPhone' => '',
                'lookupError' => '',
                'hasLookupSubmitted' => false,
            ]);
            return;
        }

        $hasAccountSession = !empty($_SESSION['customer_account_id']);
        $lookupCode = strtoupper(ltrim(trim((string)($_GET['code'] ?? '')), '#'));
        $lookupPhone = trim((string)($_GET['phone'] ?? ''));
        $hasSubmitted = isset($_GET['code']) || isset($_GET['phone']);
        $lookupError = '';
        $bookings = [];

        if ($hasSubmitted) {
            if ($lookupCode === '' || $lookupPhone === '') {
                $lookupError = 'Vui lòng nhập đầy đủ mã đơn thuê và số điện thoại đặt xe.';
            } elseif (normalize_contact_phone($lookupPhone) === null) {
                $lookupError = 'Số điện thoại không hợp lệ.';
            } else {
                $found = $this->bookingModel->findByCodeAndPhone($lookupCode, $lookupPhone);
                if ($found) {
                    $bookings = [$found];
                } else {
                    $lookupError = 'Không tìm thấy đơn thuê khớp với mã đơn và số điện thoại đã nhập.';
                }
            }
        }

        $this->view('bookings/index', [
            'title' => 'Tra cứu đơn thuê - VietCar',
            'bookings' => $bookings,
            'isLoggedIn' => $hasAccountSession,
            'isGuestLookup' => true,
            'lookupCode' => $lookupCode,
            'lookupPhone' => $lookupPhone,
            'lookupError' => $lookupError,
            'hasLookupSubmitted' => $hasSubmitted,
        ]);
    }

    public function detail(): void {
        $customerId = $this->currentCustomerId();
        if ($customerId <= 0) {
            flash('error', 'Vui lòng đăng nhập và hoàn thiện hồ sơ để xem chi tiết đơn.');
            $this->redirect('/login?redirect=/bookings');
        }
        $id = (int)($_GET['id'] ?? 0);
        $booking = $id > 0 ? $this->bookingModel->findById($id) : null;
        if (!$booking || (int)($booking['customer_id'] ?? 0) !== $customerId) {
            flash('error', 'Không tìm thấy đơn thuê thuộc tài khoản của bạn.');
            $this->redirect('/bookings');
        }

        $refundModel = new RefundModel();
        $refundRequests = $refundModel->getByBooking($id);
        $refundLogs = !empty($refundRequests) ? $refundModel->getLogs((int)$refundRequests[0]['id']) : [];

        $this->view('bookings/detail', [
            'title' => 'Chi tiết đơn #' . $booking['booking_code'] . ' - VietCar',
            'booking' => $booking,
            'logs' => $this->bookingModel->getStatusLogs($id),
            'inspection' => $this->bookingModel->getInspection($id),
            'review' => (new ReviewModel())->findByBooking($id),
            'refundRequests' => $refundRequests,
            'refundLogs' => $refundLogs,
            'hasActiveRefund' => $refundModel->hasActiveOrCompletedForBooking($id),
        ]);
    }

    public function requestRefund(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/bookings');
        }
        $customerId = $this->currentCustomerId();
        if ($customerId <= 0) {
            flash('error', 'Vui lòng đăng nhập để gửi yêu cầu hoàn tiền.');
            $this->redirect('/login?redirect=/bookings');
        }
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $requestedAmount = (int)($_POST['requested_amount'] ?? 0);
        $reason = trim((string)($_POST['reason'] ?? ''));

        if (!empty($_FILES['qr_image']['tmp_name']) && (int)($_FILES['qr_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo((string)($_FILES['qr_image']['name'] ?? ''), PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && (int)($_FILES['qr_image']['size'] ?? 0) <= 5 * 1024 * 1024) {
                $uploadDir = __DIR__ . '/../../public/uploads/refunds';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $fileName = 'refund_' . $bookingId . '_' . time() . '.' . $ext;
                if (@move_uploaded_file($_FILES['qr_image']['tmp_name'], $uploadDir . '/' . $fileName)) {
                    $reason .= "\n[QR nhận tiền: /uploads/refunds/" . $fileName . "]";
                }
            }
        }

        try {
            (new RefundModel())->createRequest($bookingId, $customerId, $requestedAmount, $reason);
            flash('success', 'Đã gửi yêu cầu hoàn tiền. Quản trị viên sẽ xem xét và phản hồi.');
        } catch (\Throwable $e) {
            flash('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Không thể gửi yêu cầu hoàn tiền lúc này.');
        }
        $this->redirect('/bookings/detail?id=' . $bookingId);
    }

    public function submitReview(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/bookings');
        }
        $customerId = $this->currentCustomerId();
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 5);
        $comment = trim((string)($_POST['comment'] ?? ''));

        if ($customerId <= 0 || $bookingId <= 0) {
            flash('error', 'Không thể gửi đánh giá cho đơn này.');
            $this->redirect('/bookings');
        }
        if ($rating < 1 || $rating > 5) {
            flash('error', 'Điểm đánh giá phải từ 1 đến 5 sao.');
            $this->redirect('/bookings/detail?id=' . $bookingId);
        }

        if ((new ReviewModel())->createForBooking($bookingId, $customerId, $rating, $comment)) {
            flash('success', 'Cảm ơn bạn đã gửi đánh giá chuyến đi!');
        } else {
            flash('error', 'Chỉ có thể đánh giá một lần sau khi đơn đã hoàn thành.');
        }
        $this->redirect('/bookings/detail?id=' . $bookingId);
    }

    public function cancel(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('/bookings');
        }
        $customerId = $this->currentCustomerId();
        $id = (int)($_POST['booking_id'] ?? 0);
        if ($customerId > 0 && $id > 0 && $this->bookingModel->cancel($id, $customerId)) {
            flash('success', 'Đã hủy yêu cầu thuê xe.');
        } else {
            flash('error', 'Không thể hủy đơn này. Có thể đơn không thuộc tài khoản của bạn hoặc đã được xử lý.');
        }
        $this->redirect('/bookings');
    }

    public function inspectionForm(): void {
        $this->requireAdmin();
        $bookingId = (int)($_GET['booking_id'] ?? 0);
        $booking = $this->bookingModel->findById($bookingId);
        if (!$booking) {
            flash('error', 'Không tìm thấy đơn thuê.');
            $this->redirect('/admin/bookings');
        }
        $completeAfterSave = ($_GET['complete_after_save'] ?? '') === '1'
            && in_array($booking['status'], ['confirmed', 'in_rental'], true);
        $returnTo = trim((string)($_GET['return_to'] ?? ''));
        if (!str_starts_with($returnTo, '/admin/')) {
            $returnTo = '/admin/bookings/detail?id=' . $bookingId;
        }
        $this->useAdminLayout();
        $this->view('bookings/inspection', [
            'title' => 'Biên bản bàn giao xe #' . $booking['booking_code'],
            'booking' => $booking,
            'inspection' => $this->bookingModel->getInspection($bookingId),
            'completeAfterSave' => $completeAfterSave,
            'returnTo' => $returnTo
        ]);
    }

    public function saveInspection(): void {
        $this->requireAdmin();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn.');
            $this->redirect('/admin/bookings');
        }
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $booking = $bookingId > 0 ? $this->bookingModel->findById($bookingId) : null;
        if (!$booking || !in_array($booking['status'], ['confirmed', 'in_rental', 'completed'], true)) {
            flash('error', 'Chỉ có thể lập biên bản cho đơn đã được xác nhận.');
            $this->redirect('/admin/bookings');
        }
        $completeAfterSave = ($_POST['complete_after_save'] ?? '') === '1';
        $returnTo = trim((string)($_POST['return_to'] ?? ''));
        if (!str_starts_with($returnTo, '/admin/')) {
            $returnTo = '/admin/bookings/detail?id=' . $bookingId;
        }
        if (!$this->bookingModel->saveInspection($bookingId, $_POST)) {
            flash('error', 'Không thể lưu biên bản bàn giao.');
            $this->redirect('/admin/bookings/detail?id=' . $bookingId);
        }

        if ($completeAfterSave) {
            $updated = true;
            if ($booking['status'] === 'confirmed') {
                $updated = $this->bookingModel->updateStatus(
                    $bookingId,
                    'in_rental',
                    'Bắt đầu bàn giao xe trước khi xác nhận trả xe',
                    'admin'
                );
            }
            if ($updated) {
                $updated = $this->bookingModel->updateStatus(
                    $bookingId,
                    'completed',
                    'Xác nhận trả xe từ quản lý xe',
                    'admin'
                );
            }
            if (!$updated) {
                flash('error', 'Đã lưu biên bản nhưng không thể cập nhật trạng thái trả xe. Vui lòng kiểm tra đơn.');
                $this->redirect('/admin/bookings/detail?id=' . $bookingId);
            }
            flash('success', 'Đã lưu biên bản và xác nhận trả xe.');
            $this->redirect($returnTo);
        }

        flash('success', 'Đã lưu biên bản bàn giao.');
        $this->redirect('/admin/bookings/detail?id=' . $bookingId);
    }

    public static function isHanoiCoordinate(float $lat, float $lng): bool {
        return $lat >= 20.53 && $lat <= 21.39 && $lng >= 105.28 && $lng <= 106.03;
    }

    private function currentCustomerId(): int {
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        $account = $accountId > 0 ? $this->accountModel->findById($accountId) : null;
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer'
            || empty($account['customer_id']) || (int)$account['customer_id'] !== (int)($_SESSION['customer_id'] ?? 0)) {
            unset($_SESSION['customer_id']);
            return 0;
        }
        return (int)$account['customer_id'];
    }

    private function requireAdmin(): void {
        $adminId = (int)($_SESSION['admin_id'] ?? 0);
        $admin = $adminId > 0 ? $this->accountModel->findById($adminId) : null;
        if (!$admin || $admin['status'] !== 'active' || !in_array($admin['role'], ['admin', 'staff'], true)) {
            unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_role']);
            flash('error', 'Bạn không có quyền thực hiện thao tác này.');
            $this->redirect('/admin/login');
        }
        $_SESSION['admin_role'] = $admin['role'];
    }

    private function syncCustomerFromBooking(array $info, int $accountId): int {
        $account = $this->accountModel->findById($accountId);
        $sessionCustomerId = (int)($account['customer_id'] ?? 0);
        // Không tự liên kết hồ sơ chỉ dựa trên số điện thoại chưa được xác minh.
        $existing = $sessionCustomerId > 0 ? $this->customerModel->findById($sessionCustomerId) : null;

        $customerData = [
            'full_name' => $info['full_name'], 'phone' => $info['phone'],
            'email' => $info['email'], 'address' => $info['address'],
            'identity_number' => $info['identity_number'],
            'driver_license' => $info['driver_license'],
            'license_class' => $info['license_class']
        ];
        if ($existing) {
            $customerId = (int)$existing['id'];
            $this->customerModel->update($customerId, $customerData);
        } else {
            $customerData['status'] = 'active';
            $customerData['avatar'] = 'https://placehold.co/200x200?text=KH';
            $customerId = $this->customerModel->create($customerData);
        }
        $this->accountModel->update($accountId, ['customer_id' => $customerId, 'email' => $info['email']]);
        $_SESSION['customer_id'] = $customerId;
        $_SESSION['customer_name'] = $info['full_name'];
        return $customerId;
    }
}
