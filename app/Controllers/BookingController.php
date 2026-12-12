<?php
namespace App\Controllers;

use App\Core\Controller;
<<<<<<< HEAD
use App\Models\AccountModel;
use App\Models\BookingModel;
use App\Models\CarModel;
use App\Models\CustomerModel;
=======
use App\Models\BookingModel;
use App\Models\CarModel;
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34

class BookingController extends Controller {
    private BookingModel $bookingModel;
    private CarModel $carModel;
<<<<<<< HEAD
    private CustomerModel $customerModel;
    private AccountModel $accountModel;
=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34

    public function __construct() {
        $this->bookingModel = new BookingModel();
        $this->carModel = new CarModel();
<<<<<<< HEAD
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
        if ($errors) {
            flash('error', implode(' ', $errors));
            $this->redirect('/car/detail?id=' . $carId);
        }

        $pickup = date('Y-m-d H:i:s', $pickupTs);
        $return = date('Y-m-d H:i:s', $returnTs);
        $days = max(1, (int)ceil(($returnTs - $pickupTs) / 86400));
        $baseTotal = (int)$car['price_per_day'] * $days;
        $insurance = 95000 * $days;
        $deliveryType = ($_POST['delivery_type'] ?? 'pickup') === 'delivery' ? 'delivery' : 'pickup';
        $deliveryFee = $deliveryType === 'delivery' ? 100000 : 0;
        $promoCode = strtoupper(trim((string)($_POST['promo_code'] ?? '')));
        $discount = $promoCode !== '' ? $this->bookingModel->checkPromo($promoCode, $baseTotal) : 0;
        if ($promoCode !== '' && $discount <= 0) {
            flash('error', 'Mã khuyến mãi không hợp lệ hoặc đã hết hiệu lực.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $totalAmount = max(0, $baseTotal + $insurance + $deliveryFee - $discount);

        $paymentChoice = (string)($_POST['payment_choice'] ?? '');
        if (!in_array($paymentChoice, ['online_deposit', 'online_full', 'momo_deposit', 'momo_full', 'cash_deposit'], true)) {
            flash('error', 'Vui lòng chọn phương thức thanh toán.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $paymentProvider = strtolower(trim((string)env_value('PAYMENT_PROVIDER', 'momo')));
        if (!in_array($paymentProvider, ['momo', 'sepay'], true)) {
            flash('error', 'Cổng thanh toán hiện chưa được cấu hình.');
            $this->redirect('/car/detail?id=' . $carId);
        }
        $paymentMethod = $paymentChoice === 'cash_deposit' ? 'cash' : $paymentProvider;
        $paymentPlan = in_array($paymentChoice, ['online_full', 'momo_full'], true) ? 'full' : 'deposit';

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
                'delivery_type' => $deliveryType, 'promo_code' => $promoCode,
                'discount_amount' => $discount, 'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod, 'payment_plan' => $paymentPlan,
                'face_verification_status' => $skipFaceVerification ? 'skipped' : 'pending',
                'notes' => trim((string)($_POST['notes'] ?? ''))
            ]);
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
        if ($customerId <= 0) {
            flash('error', 'Vui lòng hoàn thiện hồ sơ khách hàng trước khi theo dõi đơn thuê.');
            $this->redirect('/profile');
        }
        $this->view('bookings/index', [
            'title' => 'Đơn thuê của tôi - VietCar',
            'bookings' => $this->bookingModel->getByCustomer($customerId),
            'isLoggedIn' => true
=======
    }

    public function store(): void {
        $user = $this->requireLogin();
        $this->verifyCsrfToken();
        $carId = (int)($_POST['car_id'] ?? 0);
        $car = $this->carModel->findById($carId);
        if (!$car) {
            $this->redirect('/');
        }

        $pickup = $_POST['pickup_date'] ?? date('Y-m-d H:i', strtotime('+1 day'));
        $return = $_POST['return_date'] ?? date('Y-m-d H:i', strtotime('+3 days'));

        $days = (int)ceil((strtotime($return) - strtotime($pickup)) / 86400);
        if ($days < 1) $days = 1;

        $baseTotal = $car['price_per_day'] * $days;
        $insurance = 95000 * $days;
        $deliveryType = $_POST['delivery_type'] ?? 'pickup';
        $deliveryFee = ($deliveryType === 'delivery') ? 100000 : 0;

        $promoCode = strtoupper(trim($_POST['promo_code'] ?? ''));
        $discount = $promoCode ? $this->bookingModel->checkPromo($promoCode, $baseTotal) : 0;
        $totalAmount = max(0, $baseTotal + $insurance + $deliveryFee - $discount);

        $bookingCode = $this->bookingModel->create([
            'user_id'         => (int)$user['id'],
            'car_id'          => $carId,
            'customer_name'   => trim($_POST['customer_name']),
            'customer_phone'  => trim($_POST['customer_phone']),
            'driver_license'  => trim($_POST['driver_license']),
            'pickup_date'     => $pickup,
            'return_date'     => $return,
            'rental_days'     => $days,
            'delivery_type'   => $deliveryType,
            'promo_code'      => $promoCode,
            'discount_amount' => $discount,
            'total_amount'    => $totalAmount
        ]);

        $_SESSION['flash_success'] = "Đặt xe thành công! Mã đơn của bạn là #{$bookingCode}.";
        $this->redirect('/bookings');
    }

    public function index(): void {
        $user = $this->requireLogin();
        $bookings = $this->bookingModel->getForUser((int)$user['id']);
        $this->view('bookings/index', [
            'title'    => 'Chuyến đi của tôi - VietCar',
            'bookings' => $bookings
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        ]);
    }

    public function cancel(): void {
<<<<<<< HEAD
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
=======
        $user = $this->requireLogin();
        $this->verifyCsrfToken();
        $id = (int)($_POST['booking_id'] ?? 0);
        if ($id > 0) {
            if ($this->bookingModel->cancel($id, (int)$user['id'])) {
                $_SESSION['flash_success'] = "Đã hủy đơn đặt xe.";
            }
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        }
        $this->redirect('/bookings');
    }

    public function inspectionForm(): void {
<<<<<<< HEAD
        $this->requireAdmin();
        $bookingId = (int)($_GET['booking_id'] ?? 0);
        $booking = $this->bookingModel->findById($bookingId);
        if (!$booking) {
            flash('error', 'Không tìm thấy đơn thuê.');
            $this->redirect('/admin/bookings');
        }
        $this->useAdminLayout();
        $this->view('bookings/inspection', [
            'title' => 'Biên bản bàn giao xe #' . $booking['booking_code'],
            'booking' => $booking,
            'inspection' => $this->bookingModel->getInspection($bookingId)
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
        $ok = $this->bookingModel->saveInspection($bookingId, $_POST);
        flash($ok ? 'success' : 'error', $ok ? 'Đã lưu biên bản bàn giao.' : 'Không thể lưu biên bản.');
        $this->redirect('/admin/bookings/detail?id=' . $bookingId);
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
=======
    $bookingId = (int)($_GET['booking_id'] ?? 0);
    // Truy vấn lấy thông tin đơn hàng tương ứng nếu cần
    $this->view('bookings/inspection', [
        'title'   => 'Biên bản bàn giao xe',
        'booking' => ['id' => $bookingId]
    ]);
}
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
}
