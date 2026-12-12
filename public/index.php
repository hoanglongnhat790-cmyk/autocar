<?php
<<<<<<< HEAD
declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(self), microphone=(), geolocation=()');

require_once __DIR__ . '/../app/Core/helpers.php';

// Load .env for local Laragon hosting. Apache environment variables take precedence.
$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if (!array_key_exists($key, $_ENV) && getenv($key) === false) {
            $value = trim($value, "\"'");
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

=======
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

require_once __DIR__ . '/../app/Core/helpers.php';

>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\CarController;
use App\Controllers\BookingController;
<<<<<<< HEAD
use App\Controllers\CustomerAuthController;
use App\Controllers\FavoriteController;
use App\Controllers\AdminController;
use App\Controllers\AdminAuthController;
use App\Controllers\AdminCarController;
use App\Controllers\AdminColorController;
use App\Controllers\AdminPromotionController;
use App\Controllers\AdminCustomerController;
use App\Controllers\AdminAccountController;
use App\Controllers\AdminBookingController;
use App\Controllers\PaymentController;
use App\Controllers\LanguageController;

$router = new Router();

/* ---------- Trang dành cho khách ---------- */
$router->post('/language', [LanguageController::class, 'set']);
$router->get('/', [CarController::class, 'index']);
=======
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\SupportController;
use App\Controllers\CustomerController;
use App\Controllers\AccountController;

$router = new Router();

$router->get('/', [CarController::class, 'home']);
$router->get('/xe', [CarController::class, 'index']);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
$router->get('/car/detail', [CarController::class, 'detail']);
$router->post('/booking/store', [BookingController::class, 'store']);
$router->get('/bookings', [BookingController::class, 'index']);
$router->post('/booking/cancel', [BookingController::class, 'cancel']);
<<<<<<< HEAD
$router->get('/payment', [PaymentController::class, 'show']);
$router->get('/payment/momo-return', [PaymentController::class, 'momoReturn']);
$router->post('/api/payments/momo/ipn', [PaymentController::class, 'momoIpn']);
$router->post('/api/payments/sepay/webhook', [PaymentController::class, 'sepayWebhook']);
$router->get('/admin/bookings/inspection', [BookingController::class, 'inspectionForm']);
$router->post('/admin/bookings/inspection/save', [BookingController::class, 'saveInspection']);

/* ---------- Khách hàng: đăng nhập, đăng ký & hồ sơ ---------- */
$router->get('/login', [CustomerAuthController::class, 'loginForm']);
$router->post('/login', [CustomerAuthController::class, 'login']);
$router->get('/register', [CustomerAuthController::class, 'registerForm']);
$router->post('/register', [CustomerAuthController::class, 'register']);
$router->get('/forgot-password', [CustomerAuthController::class, 'forgotPasswordForm']);
$router->post('/forgot-password', [CustomerAuthController::class, 'forgotPassword']);
$router->post('/logout', [CustomerAuthController::class, 'logout']);
$router->get('/profile', [CustomerAuthController::class, 'profile']);
$router->post('/profile', [CustomerAuthController::class, 'updateProfile']);
$router->get('/customer-document', [CustomerAuthController::class, 'document']);
$router->get('/favorites', [FavoriteController::class, 'index']);
$router->post('/favorites/update', [FavoriteController::class, 'update']);

/* ---------- Đăng nhập quản trị ---------- */
$router->get('/admin/login', [AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);

/* ---------- Admin: tổng quan ---------- */
$router->get('/admin', [AdminController::class, 'index']);
$router->get('/api/cars/locations', [AdminController::class, 'getLocations']);

/* ---------- Admin: quản lý xe ---------- */
$router->get('/admin/cars', [AdminCarController::class, 'index']);
$router->get('/admin/cars/create', [AdminCarController::class, 'create']);
$router->post('/admin/cars/store', [AdminCarController::class, 'store']);
$router->get('/admin/cars/detail', [AdminCarController::class, 'show']);
$router->get('/admin/cars/edit', [AdminCarController::class, 'edit']);
$router->post('/admin/cars/update', [AdminCarController::class, 'update']);
$router->post('/admin/cars/status', [AdminCarController::class, 'updateStatus']);
$router->post('/admin/cars/delete', [AdminCarController::class, 'delete']);
$router->post('/admin/cars/variants/store', [AdminCarController::class, 'storeVariant']);
$router->post('/admin/cars/variants/update', [AdminCarController::class, 'updateVariant']);
$router->post('/admin/cars/variants/toggle', [AdminCarController::class, 'toggleVariant']);
$router->post('/admin/cars/variants/delete', [AdminCarController::class, 'deleteVariant']);
// Alias tương thích với form quản trị cũ
$router->post('/admin/car/store', [AdminCarController::class, 'store']);
$router->post('/admin/car/delete', [AdminCarController::class, 'delete']);

/* ---------- Admin: quản lý màu xe ---------- */
$router->get('/admin/colors', [AdminColorController::class, 'index']);
$router->post('/admin/colors/store', [AdminColorController::class, 'store']);
$router->post('/admin/colors/update', [AdminColorController::class, 'update']);
$router->post('/admin/colors/toggle', [AdminColorController::class, 'toggleStatus']);
$router->post('/admin/colors/delete', [AdminColorController::class, 'delete']);

/* ---------- Admin: quản lý voucher ---------- */
$router->get('/admin/promotions', [AdminPromotionController::class, 'index']);
$router->post('/admin/promotions/store', [AdminPromotionController::class, 'store']);
$router->post('/admin/promotions/update', [AdminPromotionController::class, 'update']);
$router->post('/admin/promotions/toggle', [AdminPromotionController::class, 'toggleStatus']);
$router->post('/admin/promotions/delete', [AdminPromotionController::class, 'delete']);

/* ---------- Admin: khách hàng ---------- */
$router->get('/admin/customers', [AdminCustomerController::class, 'index']);
$router->get('/admin/customers/create', [AdminCustomerController::class, 'create']);
$router->post('/admin/customers/store', [AdminCustomerController::class, 'store']);
$router->get('/admin/customers/detail', [AdminCustomerController::class, 'show']);
$router->get('/admin/customers/edit', [AdminCustomerController::class, 'edit']);
$router->post('/admin/customers/update', [AdminCustomerController::class, 'update']);
$router->post('/admin/customers/delete', [AdminCustomerController::class, 'delete']);

/* ---------- Admin: tài khoản ---------- */
$router->get('/admin/accounts', [AdminAccountController::class, 'index']);
$router->get('/admin/accounts/create', [AdminAccountController::class, 'create']);
$router->post('/admin/accounts/store', [AdminAccountController::class, 'store']);
$router->get('/admin/accounts/edit', [AdminAccountController::class, 'edit']);
$router->post('/admin/accounts/update', [AdminAccountController::class, 'update']);
$router->post('/admin/accounts/toggle', [AdminAccountController::class, 'toggleStatus']);
$router->post('/admin/accounts/delete', [AdminAccountController::class, 'delete']);

/* ---------- Admin: đơn thuê ---------- */
$router->get('/admin/bookings', [AdminBookingController::class, 'index']);
$router->get('/admin/bookings/detail', [AdminBookingController::class, 'show']);
$router->post('/admin/bookings/status', [AdminBookingController::class, 'updateStatus']);
$router->post('/admin/bookings/cash-balance', [AdminBookingController::class, 'recordCashBalance']);

// Dispatch phải đặt sau khi đã đăng ký toàn bộ route
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
=======
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/car/store', [AdminController::class, 'storeCar']);
$router->post('/admin/car/delete', [AdminController::class, 'deleteCar']);
$router->get('/api/cars/locations', [AdminController::class, 'getLocations']);
$router->post('/api/cars/simulate', [AdminController::class, 'simulateMovement']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/support', [SupportController::class, 'index']);
$router->post('/support/send', [SupportController::class, 'send']);
$router->get('/admin/support', [AdminController::class, 'supportHistory']);

$router->get('/customers', [CustomerController::class, 'index']);
$router->get('/customers/create', [CustomerController::class, 'createForm']);
$router->post('/customer/store', [CustomerController::class, 'store']);
$router->get('/customers/edit', [CustomerController::class, 'editForm']);
$router->post('/customer/update', [CustomerController::class, 'update']);
$router->post('/customer/status', [CustomerController::class, 'toggleStatus']);
$router->post('/customer/delete', [CustomerController::class, 'delete']);

$router->get('/accounts', [AccountController::class, 'index']);
$router->get('/accounts/create', [AccountController::class, 'createForm']);
$router->post('/account/store', [AccountController::class, 'store']);
$router->get('/accounts/edit', [AccountController::class, 'editForm']);
$router->post('/account/update', [AccountController::class, 'update']);
$router->post('/account/status', [AccountController::class, 'toggleStatus']);
$router->post('/account/delete', [AccountController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
