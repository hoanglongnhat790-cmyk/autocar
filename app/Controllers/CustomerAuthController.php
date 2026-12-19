<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;
use App\Models\BookingModel;
use App\Models\CustomerModel;

class CustomerAuthController extends Controller {
    private AccountModel $accountModel;
    private CustomerModel $customerModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->accountModel = new AccountModel();
        $this->customerModel = new CustomerModel();
        $this->bookingModel = new BookingModel();
    }

    public function loginForm(): void {
        if (!empty($_SESSION['customer_account_id'])) {
            $this->redirect('/profile');
        }
        $redirectTo = is_string($_GET['redirect'] ?? null) ? $_GET['redirect'] : '';
        $this->layoutHeader = 'layouts/auth_header';
        $this->layoutFooter = 'layouts/auth_footer';
        $this->view('auth/login', [
            'title'      => 'Đăng nhập VietCar',
            'redirectTo' => $this->sanitizeRedirect($redirectTo)
        ]);
    }

    public function login(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/login');
        }

        $login = trim((string)($_POST['login'] ?? ''));
        $login = $this->normalizePhone($login) ?? $login;
        $password = (string)($_POST['password'] ?? '');
        $redirectTo = $this->sanitizeRedirect((string)($_POST['redirect'] ?? ''));

        $account = $login !== '' ? $this->accountModel->findForCustomerLogin($login) : null;
        $valid = $account
            && $account['status'] === 'active'
            && password_verify($password, $account['password_hash']);

        if ($valid && in_array($account['role'], ['admin', 'staff'], true)) {
            unset($_SESSION['old_input']);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$account['id'];
            $_SESSION['admin_name'] = $account['username'];
            $_SESSION['admin_role'] = $account['role'];
            $this->accountModel->touchLogin((int)$account['id']);

            flash('success', 'Chào mừng ' . $account['username'] . ' trở lại VietCar Admin!');
            $this->redirect('/admin');
        }

        $valid = $valid && $account['role'] === 'customer';
        if (!$valid) {
            $_SESSION['old_input'] = ['login' => $login];
            flash('error', 'Sai tên đăng nhập/SĐT hoặc mật khẩu (hoặc tài khoản đang tạm khóa).');
            $this->redirect('/login' . ($redirectTo !== '' ? '?redirect=' . urlencode($redirectTo) : ''));
        }

        unset($_SESSION['old_input']);
        session_regenerate_id(true);
        $_SESSION['customer_account_id'] = (int)$account['id'];
        $_SESSION['customer_id']         = !empty($account['customer_id']) ? (int)$account['customer_id'] : null;
        $_SESSION['customer_username']   = $account['username'];
        $_SESSION['customer_name']       = $account['customer_full_name'] ?: $account['username'];
        $this->accountModel->touchLogin((int)$account['id']);

        flash('success', 'Chào mừng ' . $_SESSION['customer_name'] . ' quay trở lại VietCar!');
        $this->redirect($redirectTo !== '' ? $redirectTo : '/profile');
    }

    public function googleRedirect(): void {
        $clientId = trim((string)env_value('GOOGLE_CLIENT_ID', ''));
        $publicUrl = rtrim(trim((string)env_value('APP_PUBLIC_URL', '')), '/');
        if ($publicUrl === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $publicUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        }
        if ($clientId === '') {
            flash('error', 'Chưa cấu hình GOOGLE_CLIENT_ID trong file .env.');
            $this->redirect('/login');
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;
        $params = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $publicUrl . '/auth/google/callback',
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
        exit;
    }

    public function googleCallback(): void {
        $state = (string)($_GET['state'] ?? '');
        $expectedState = (string)($_SESSION['google_oauth_state'] ?? '');
        unset($_SESSION['google_oauth_state']);
        if ($state === '' || $expectedState === '' || !hash_equals($expectedState, $state)) {
            flash('error', 'Phiên đăng nhập Google không hợp lệ. Vui lòng thử lại.');
            $this->redirect('/login');
        }

        $code = trim((string)($_GET['code'] ?? ''));
        $clientId = trim((string)env_value('GOOGLE_CLIENT_ID', ''));
        $clientSecret = trim((string)env_value('GOOGLE_CLIENT_SECRET', ''));
        $publicUrl = rtrim(trim((string)env_value('APP_PUBLIC_URL', '')), '/');
        if ($publicUrl === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $publicUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        }
        if ($code === '' || $clientId === '' || $clientSecret === '') {
            flash('error', 'Thiếu thông tin xác thực Google OAuth.');
            $this->redirect('/login');
        }

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $publicUrl . '/auth/google/callback',
                'grant_type' => 'authorization_code',
            ]),
        ]);
        $tokenResp = curl_exec($ch);
        curl_close($ch);
        $tokenData = json_decode((string)$tokenResp, true);
        $accessToken = (string)($tokenData['access_token'] ?? '');
        if ($accessToken === '') {
            flash('error', 'Không thể lấy token từ Google.');
            $this->redirect('/login');
        }

        $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $accessToken],
        ]);
        $userResp = curl_exec($ch);
        curl_close($ch);
        $userData = json_decode((string)$userResp, true);
        $email = strtolower(trim((string)($userData['email'] ?? '')));
        $name = trim((string)($userData['name'] ?? $email));
        if ($email === '') {
            flash('error', 'Không lấy được email từ tài khoản Google.');
            $this->redirect('/login');
        }

        $account = $this->accountModel->findForCustomerLogin($email);
        if (!$account) {
            $db = \App\Config\Database::getConnection();
            $stmt = $db->prepare('INSERT INTO customers (full_name, phone, email) VALUES (?, ?, ?)');
            $stmt->execute([$name, '', $email]);
            $customerId = (int)$db->lastInsertId();
            $accountId = $this->accountModel->create([
                'customer_id' => $customerId,
                'username' => $email,
                'email' => $email,
                'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                'role' => 'customer',
                'status' => 'active',
            ]);
            $account = $this->accountModel->findById($accountId);
        }

        if (!$account || $account['status'] !== 'active') {
            flash('error', 'Tài khoản đang bị tạm khóa.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['customer_account_id'] = (int)$account['id'];
        $_SESSION['customer_id'] = !empty($account['customer_id']) ? (int)$account['customer_id'] : null;
        $_SESSION['customer_username'] = $account['username'];
        $_SESSION['customer_name'] = $account['customer_full_name'] ?? $name;
        $this->accountModel->touchLogin((int)$account['id']);

        flash('success', 'Chào mừng ' . $_SESSION['customer_name'] . ' đăng nhập bằng Google!');
        $this->redirect('/profile');
    }

    public function registerForm(): void {
        if (!empty($_SESSION['customer_account_id'])) {
            $this->redirect('/profile');
        }
        $this->view('auth/register', [
            'title' => 'Đăng ký tài khoản khách hàng - VietCar'
        ]);
    }

    public function register(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/register');
        }

        $identifier = trim((string)($_POST['identifier'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $passwordConfirm = (string)($_POST['password_confirm'] ?? '');
        $errors = [];
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $normalizedPhone = $isEmail ? null : $this->normalizePhone($identifier);
        if ($isEmail && strlen($identifier) > 120) {
            $errors[] = 'Email không được vượt quá 120 ký tự.';
        } elseif (!$isEmail && $normalizedPhone === null) {
            $errors[] = 'Hãy nhập email hợp lệ hoặc số điện thoại di động Việt Nam.';
        } elseif ($this->accountModel->existsCustomerIdentifier($isEmail ? strtolower($identifier) : $normalizedPhone, $isEmail)) {
            $errors[] = 'Email hoặc số điện thoại này đã được đăng ký.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($password !== $passwordConfirm) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

        if ($errors) {
            $this->saveOldInput();
            flash('error', implode(' ', $errors));
            $this->redirect('/register');
        }

        $identifier = $isEmail ? strtolower($identifier) : (string)$normalizedPhone;
        $username = $isEmail
            ? 'customer_' . substr(hash('sha256', $identifier), 0, 40)
            : $identifier;
        try {
            $accountId = $this->accountModel->create([
                'customer_id'   => null,
                'username'      => $username,
                'email'         => $isEmail ? $identifier : '',
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role'          => 'customer',
                'status'        => 'active',
            ]);
        } catch (\Throwable $e) {
            $this->saveOldInput();
            flash('error', 'Không thể tạo tài khoản lúc này. Vui lòng thử lại.');
            $this->redirect('/register');
        }

        unset($_SESSION['old_input']);
        session_regenerate_id(true);
        $_SESSION['customer_account_id'] = $accountId;
        $_SESSION['customer_id']         = null;
        $_SESSION['customer_username']   = $username;
        $_SESSION['customer_name']       = $identifier;
        $this->accountModel->touchLogin($accountId);

        flash('success', 'Đăng ký tài khoản thành công! Bạn có thể bổ sung thông tin cá nhân, CCCD và bằng lái sau trong mục Hồ sơ.');
        $this->redirect('/');
    }

    public function forgotPasswordForm(): void {
        $demoResetUrl = (string)($_SESSION['demo_reset_url'] ?? '');
        unset($_SESSION['demo_reset_url']);
        $this->view('auth/forgot_password', [
            'title' => 'Quên mật khẩu - VietCar',
            'demoResetUrl' => $demoResetUrl,
        ]);
    }

    public function forgotPassword(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/forgot-password');
        }

        $identifier = trim((string)($_POST['identifier'] ?? ''));
        if ($identifier === '') {
            flash('error', 'Vui lòng nhập email, số điện thoại hoặc tên đăng nhập.');
            $this->redirect('/forgot-password');
        }

        $lookup = $identifier;
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $lookup = strtolower($identifier);
        } else {
            $normalizedPhone = normalize_contact_phone($identifier);
            if ($normalizedPhone !== null) {
                $lookup = $normalizedPhone;
            }
        }

        $account = $this->accountModel->findForCustomerLogin($lookup);
        if (!$account && $lookup !== $identifier) {
            $account = $this->accountModel->findForCustomerLogin($identifier);
        }

        if ($account && $account['status'] === 'active' && $account['role'] === 'customer') {
            $token = $this->accountModel->createPasswordResetToken((int)$account['id']);
            if (env_value('APP_ENV', 'development') === 'development') {
                $_SESSION['demo_reset_url'] = base_url('/reset-password?token=' . urlencode($token));
            }
        }

        flash('success', 'Nếu thông tin khớp với tài khoản khách hàng đang hoạt động, liên kết đặt lại mật khẩu (hiệu lực 30 phút) đã được tạo.');
        $this->redirect('/forgot-password');
    }

    public function resetPasswordForm(): void {
        $token = trim((string)($_GET['token'] ?? ''));
        $reset = $this->accountModel->findValidResetToken($token);
        if (!$reset || $reset['role'] !== 'customer') {
            flash('error', 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect('/forgot-password');
        }

        $this->view('auth/reset_password', [
            'title' => 'Đặt lại mật khẩu - VietCar',
            'token' => $token,
            'accountLabel' => $reset['email'] ?: $reset['username'],
        ]);
    }

    public function resetPassword(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/forgot-password');
        }

        $token = trim((string)($_POST['token'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');

        if (strlen($password) < 6) {
            flash('error', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
            $this->redirect('/reset-password?token=' . urlencode($token));
        }
        if ($password !== $confirm) {
            flash('error', 'Xác nhận mật khẩu mới không khớp.');
            $this->redirect('/reset-password?token=' . urlencode($token));
        }

        $reset = $this->accountModel->findValidResetToken($token);
        if (!$reset || $reset['role'] !== 'customer'
            || !$this->accountModel->consumeResetTokenAndUpdatePassword($token, $password)) {
            flash('error', 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect('/forgot-password');
        }

        flash('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập bằng mật khẩu mới.');
        $this->redirect('/login');
    }

    public function profile(): void {
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        if ($accountId <= 0) {
            flash('error', 'Vui lòng đăng nhập để xem và cập nhật hồ sơ khách hàng.');
            $this->redirect('/login?redirect=/profile');
        }

        $account = $this->accountModel->findById($accountId);
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer') {
            $this->clearCustomerSession();
            flash('error', 'Tài khoản không khả dụng.');
            $this->redirect('/login');
        }

        $customerId = !empty($account['customer_id']) ? (int)$account['customer_id'] : 0;
        $customer = $customerId > 0 ? $this->customerModel->findById($customerId) : null;
        $bookings = $customer ? $this->bookingModel->getByCustomer($customerId, $customer['phone']) : [];

        $this->view('auth/profile', [
            'title'    => 'Hồ sơ & Giấy tờ khách hàng - VietCar',
            'account'  => $account,
            'customer' => $customer,
            'bookings' => $bookings
        ]);
    }

    public function updateProfile(): void {
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        if ($accountId <= 0) {
            $this->redirect('/login');
        }
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/profile');
        }

        $account = $this->accountModel->findById($accountId);
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer') {
            $this->clearCustomerSession();
            $this->redirect('/login');
        }

        $customerId = !empty($account['customer_id']) ? (int)$account['customer_id'] : null;
        $existingCustomer = $customerId ? $this->customerModel->findById($customerId) : null;
        $data = $this->collectCustomerData($existingCustomer ?? []);
        $errors = $this->validateCustomerData($data, $customerId);

        $newPassword = (string)($_POST['new_password'] ?? '');
        if ($newPassword !== '') {
            $currentPassword = (string)($_POST['current_password'] ?? '');
            $confirmPassword = (string)($_POST['new_password_confirm'] ?? '');
            if (!password_verify($currentPassword, (string)$account['password_hash'])) {
                $errors[] = 'Mật khẩu hiện tại không chính xác.';
            }
            if (strlen($newPassword) < 6) {
                $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            }
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'Mật khẩu mới và xác nhận mật khẩu không khớp.';
            }
        }

        $uploads = $this->handleDocumentUploads($existingCustomer ?? [], $errors);

        if ($errors) {
            $this->saveOldInput();
            flash('error', implode(' ', $errors));
            $this->redirect('/profile');
        }

        $data = array_merge($data, $uploads);
        if ($data['avatar'] === '') {
            $data['avatar'] = $existingCustomer['avatar'] ?? ('https://placehold.co/200x200/10b981/ffffff?text=' . urlencode($this->initials($data['full_name'])));
        }

        if ($existingCustomer) {
            $this->customerModel->update($customerId, $data);
        } else {
            $customerId = $this->customerModel->create($data);
        }

        $accountUpdate = [
            'customer_id' => $customerId,
            'email'       => $data['email']
        ];
        if ($newPassword !== '') {
            $accountUpdate['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        $this->accountModel->update($accountId, $accountUpdate);

        $_SESSION['customer_id']   = $customerId;
        $_SESSION['customer_name'] = $data['full_name'];
        unset($_SESSION['old_input']);

        flash('success', 'Đã lưu thông tin khách hàng, liên lạc, CCCD và bằng lái xe.');
        $this->redirect('/profile');
    }

    public function document(): void {
        $customerId = (int)($_GET['customer_id'] ?? 0);
        $file = basename((string)($_GET['file'] ?? ''));
        $adminAccount = !empty($_SESSION['admin_id']) ? $this->accountModel->findById((int)$_SESSION['admin_id']) : null;
        $isAdmin = $adminAccount && $adminAccount['status'] === 'active' && in_array($adminAccount['role'], ['admin', 'staff'], true);
        $customerAccount = !empty($_SESSION['customer_account_id']) ? $this->accountModel->findById((int)$_SESSION['customer_account_id']) : null;
        $isOwner = $customerAccount && $customerAccount['status'] === 'active'
            && $customerAccount['role'] === 'customer'
            && (int)($customerAccount['customer_id'] ?? 0) === $customerId
            && !empty($_SESSION['customer_id']) && (int)$_SESSION['customer_id'] === $customerId;
        if ($customerId <= 0 || $file === '' || (!$isAdmin && !$isOwner)) {
            http_response_code(403);
            exit('Bạn không có quyền xem tài liệu này.');
        }
        $customer = $this->customerModel->findById($customerId);
        $allowed = false;
        foreach (['identity_front', 'identity_back', 'license_front', 'license_back'] as $field) {
            if (in_array(($customer[$field] ?? ''), ['private/customer_docs/' . $file, 'uploads/customers/' . $file], true)) $allowed = true;
        }
        $documentPaths = ['private/customer_docs/' . $file, 'uploads/customers/' . $file];
        $sharedWithAnotherCustomer = false;
        if ($customer !== null) {
            foreach (['identity_front', 'identity_back', 'license_front', 'license_back'] as $field) {
                if (in_array($customer[$field] ?? '', $documentPaths, true)
                    && $this->customerModel->documentIsReferencedByAnotherCustomer($customerId, (string)$customer[$field])) {
                    $sharedWithAnotherCustomer = true;
                    break;
                }
            }
        }
        $path = __DIR__ . '/../../storage/private/customer_docs/' . $file;
        if (!$allowed || $sharedWithAnotherCustomer || !is_file($path)) {
            http_response_code(404);
            exit('Không tìm thấy tài liệu.');
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $path) : 'application/octet-stream';
        if ($finfo) finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            http_response_code(415);
            exit('Định dạng tài liệu không được hỗ trợ.');
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: inline; filename="' . $file . '"');
        header('Cache-Control: private, no-store, max-age=0');
        readfile($path);
        exit;
    }

    public function logout(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn.');
            $this->redirect('/');
        }
        $this->clearCustomerSession();
        flash('success', 'Bạn đã đăng xuất tài khoản khách hàng.');
        $this->redirect('/');
    }

    private function collectCustomerData(array $existing = []): array {
        return [
            'full_name'       => trim((string)($_POST['full_name'] ?? '')),
            'phone'           => trim((string)($_POST['phone'] ?? '')),
            'email'           => trim((string)($_POST['email'] ?? '')),
            'address'         => trim((string)($_POST['address'] ?? '')),
            'birthday'        => trim((string)($_POST['birthday'] ?? '')),
            'gender'          => in_array($_POST['gender'] ?? '', ['nam', 'nữ', 'khác'], true) ? $_POST['gender'] : ($existing['gender'] ?? 'nam'),
            'avatar'          => trim((string)($_POST['avatar'] ?? ($existing['avatar'] ?? ''))),
            'identity_number' => trim((string)($_POST['identity_number'] ?? '')),
            'identity_front'  => $existing['identity_front'] ?? '',
            'identity_back'   => $existing['identity_back'] ?? '',
            'driver_license'  => trim((string)($_POST['driver_license'] ?? '')),
            'license_class'   => trim((string)($_POST['license_class'] ?? '')),
            'license_expiry'  => trim((string)($_POST['license_expiry'] ?? '')),
            'license_front'   => $existing['license_front'] ?? '',
            'license_back'    => $existing['license_back'] ?? '',
            'notes'           => $existing['notes'] ?? '',
            'status'          => $existing['status'] ?? 'active',
        ];
    }

    private function validateCustomerData(array &$data, ?int $excludeCustomerId): array {
        $errors = [];
        if ($data['full_name'] === '') {
            $errors[] = 'Họ và tên khách hàng không được để trống.';
        }
        if ($data['phone'] === '') {
            $errors[] = 'Số điện thoại liên lạc không được để trống.';
        } else {
            $normalizedPhone = normalize_contact_phone($data['phone']);
            if ($normalizedPhone === null) {
                $errors[] = 'Số điện thoại không hợp lệ. Hãy nhập mã quốc gia cho số nước ngoài.';
            } else {
                $data['phone'] = $normalizedPhone;
                if ($this->customerModel->existsPhone($data['phone'], $excludeCustomerId)) {
                    $errors[] = 'Số điện thoại này đã được sử dụng bởi hồ sơ khác.';
                }
            }
        }
        if ($data['identity_number'] === '') {
            $errors[] = 'Số căn cước công dân (CCCD) không được để trống.';
        } elseif ($this->customerModel->existsIdentity($data['identity_number'], $excludeCustomerId)) {
            $errors[] = 'Số CCCD này đã tồn tại trong hệ thống.';
        }
        if ($data['driver_license'] === '') {
            $errors[] = 'Số bằng lái xe không được để trống.';
        }
        return $errors;
    }

    private function handleDocumentUploads(array $existing, array &$errors): array {
        $fields = [
            'identity_front_file' => 'identity_front',
            'identity_back_file'  => 'identity_back',
            'license_front_file'  => 'license_front',
            'license_back_file'   => 'license_back',
            'avatar_file'         => 'avatar',
        ];
        $result = [];
        $privateDir = __DIR__ . '/../../storage/private/customer_docs';
        $avatarDir = __DIR__ . '/../../public/uploads/avatars';

        foreach ($fields as $fileInput => $column) {
            if (empty($_FILES[$fileInput]) || ($_FILES[$fileInput]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $file = $_FILES[$fileInput];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Tải ảnh (' . $column . ') thất bại.';
                continue;
            }
            if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
                $errors[] = 'Ảnh tải lên không được vượt quá 5MB.';
                continue;
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];
            if (!isset($extMap[$mime])) {
                $errors[] = 'Chỉ hỗ trợ ảnh JPG, PNG hoặc WEBP.';
                continue;
            }
            $isAvatar = $column === 'avatar';
            $uploadDir = $isAvatar ? $avatarDir : $privateDir;
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0770, true) && !is_dir($uploadDir)) {
                $errors[] = 'Không thể tạo thư mục lưu ảnh.';
                continue;
            }
            $filename = $column . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
            $targetPath = $uploadDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                $errors[] = 'Không thể lưu file ảnh tải lên.';
                continue;
            }
            $result[$column] = $isAvatar ? 'uploads/avatars/' . $filename : 'private/customer_docs/' . $filename;
        }
        return $result;
    }

    private function saveOldInput(): void {
        $_SESSION['old_input'] = $_POST;
        unset(
            $_SESSION['old_input']['password'],
            $_SESSION['old_input']['password_confirm'],
            $_SESSION['old_input']['current_password'],
            $_SESSION['old_input']['new_password'],
            $_SESSION['old_input']['new_password_confirm'],
            $_SESSION['old_input']['csrf_token']
        );
    }

    private function clearCustomerSession(): void {
        unset(
            $_SESSION['customer_account_id'],
            $_SESSION['customer_id'],
            $_SESSION['customer_username'],
            $_SESSION['customer_name']
        );
    }

    private function sanitizeRedirect(string $path): string {
        $path = trim($path);
        if ($path === '' || !str_starts_with($path, '/') || str_starts_with($path, '//')
            || str_contains($path, '\\') || preg_match('/[\\x00-\\x1F\\x7F]/', $path)
            || parse_url($path, PHP_URL_HOST) !== null) {
            return '';
        }
        return $path;
    }

    private function normalizePhone(string $value): ?string {
        return normalize_contact_phone($value);
    }

    private function initials(string $name): string {
        $parts = preg_split('/\s+/', trim($name));
        if (!$parts) {
            return 'KH';
        }
        $last = end($parts);
        $first = $parts[0];
        $ch1 = mb_strtoupper(mb_substr($first, 0, 1, 'UTF-8'), 'UTF-8');
        $ch2 = count($parts) > 1 ? mb_strtoupper(mb_substr($last, 0, 1, 'UTF-8'), 'UTF-8') : '';
        return $ch1 . $ch2;
    }
}
