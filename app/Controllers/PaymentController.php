<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;
use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Services\MomoGateway;

class PaymentController extends Controller {
    public function show(): void {
        $code = strtoupper(trim((string)($_GET['code'] ?? '')));
        $bookingModel = new BookingModel();
        $booking = $code !== '' ? $bookingModel->findByCode($code) : null;
        if (!$this->ownsBooking($booking)) {
            flash('error', 'Không tìm thấy đơn thanh toán thuộc tài khoản của bạn.');
            $this->redirect('/bookings');
        }

        $paymentMethod = ($booking['payment_method'] ?? 'momo') === 'cash' ? 'cash' : 'momo';
        $paymentPlan = $paymentMethod === 'cash' ? 'deposit' : (($booking['payment_plan'] ?? 'full') === 'deposit' ? 'deposit' : 'full');
        $depositPercent = max(1, min(99, (int)env_value('PAYMENT_DEPOSIT_PERCENT', 20)));
        $paymentMode = strtolower(trim((string)env_value('PAYMENT_MODE', 'demo')));
        $paymentProvider = strtolower(trim((string)env_value('PAYMENT_PROVIDER', 'momo')));
        $isSepay = $paymentProvider === 'sepay';
        $amount = $paymentPlan === 'deposit'
            ? (int)ceil(((int)$booking['total_amount'] * $depositPercent) / 100)
            : (int)$booking['total_amount'];
        $remainingAmount = max(0, (int)$booking['total_amount'] - (int)($booking['paid_amount'] ?? 0));
        $paymentStatus = $booking['payment_status'] ?? 'unpaid';
        $isFullyPaid = $paymentStatus === 'paid';
        $isDepositPaid = $paymentStatus === 'deposit_paid';
        $paymentModel = new PaymentModel();
        $paymentSummary = $paymentModel->getPaymentSummary((int)$booking['id']);
        $intent = null;
        $paymentError = '';
        $transferContent = 'VC-' . $booking['booking_code'] . '-XE' . (int)$booking['car_id'];
        $qrImageUrl = '';
        $bankCode = trim((string)env_value('SEPAY_BANK_CODE', ''));
        $bankId = trim((string)env_value('SEPAY_BANK_ID', ''));
        $bankAccount = trim((string)env_value('SEPAY_ACCOUNT_NUMBER', ''));
        $accountHolder = trim((string)env_value('SEPAY_ACCOUNT_HOLDER', ''));
        $webhookConfigured = trim((string)env_value('SEPAY_WEBHOOK_API_KEY', '')) !== ''
            && filter_var(trim((string)env_value('APP_PUBLIC_URL', '')), FILTER_VALIDATE_URL) !== false
            && parse_url(trim((string)env_value('APP_PUBLIC_URL', '')), PHP_URL_SCHEME) === 'https';

        if ($isSepay) {
            if ($paymentMode !== 'live') {
                $paymentError = 'Chế độ thanh toán chưa được bật.';
            } elseif (in_array($booking['status'], ['cancelled', 'rejected'], true)) {
                $paymentError = 'Đơn đã bị hủy hoặc từ chối, không thể thanh toán.';
            } elseif ($isFullyPaid || $isDepositPaid) {
                // Payment has already been confirmed by the server.
            } elseif ($bankCode === '' || $bankId === '' || $bankAccount === '' || $accountHolder === '') {
                $paymentError = 'Chưa cấu hình tài khoản nhận tiền SePay trong .env.';
            } else {
                $qrPath = 'https://img.vietqr.io/image/'
                    . rawurlencode($bankId) . '-'
                    . rawurlencode($bankAccount) . '-compact2.png';
                $qrParams = [
                    'amount' => $amount,
                    'addInfo' => $transferContent,
                    'accountName' => $accountHolder
                ];
                $qrImageUrl = $qrPath . '?' . http_build_query($qrParams, '', '&', PHP_QUERY_RFC3986);
            }
        } else {
            if ($paymentMode !== 'live') {
                $paymentError = 'Chế độ thanh toán chưa được bật.';
            } elseif ($paymentProvider !== 'momo') {
                $paymentError = 'Cổng thanh toán MoMo hiện không được bật.';
            } elseif (in_array($booking['status'], ['cancelled', 'rejected'], true)) {
                $paymentError = 'Đơn đã bị hủy hoặc từ chối, không thể thanh toán.';
            } else {
                $gateway = new MomoGateway();
                if (!$isFullyPaid && !$isDepositPaid && !$gateway->isConfigured()) {
                    $paymentError = 'Chưa cấu hình MoMo Sandbox. Cần điền Partner Code, Access Key, Secret Key và APP_PUBLIC_URL HTTPS trong .env.';
                } elseif (!$isFullyPaid && !$isDepositPaid) {
                    $intent = $paymentModel->findPendingMomoIntent((int)$booking['id'], $amount);
                    if (!$intent) {
                        try {
                            $created = $gateway->createPayment($booking, $amount);
                            $paymentModel->createMomoIntent((int)$booking['id'], $created);
                            $intent = $created;
                        } catch (\Throwable $e) {
                            error_log('[VietCar MoMo checkout] ' . $e->getMessage());
                            $paymentError = $e instanceof \RuntimeException
                                ? $e->getMessage()
                                : 'Không thể khởi tạo thanh toán MoMo lúc này.';
                        }
                    }
                }
            }
        }

        $this->view('payments/show', [
            'title' => 'Thanh toán - đơn #' . $code,
            'booking' => $booking,
            'paymentAmount' => $amount,
            'paymentPlan' => $paymentPlan,
            'paymentMethod' => $paymentMethod,
            'depositPercent' => $depositPercent,
            'remainingAmount' => $remainingAmount,
            'paymentSummary' => $paymentSummary,
            'isSepay' => $isSepay,
            'bankCode' => $bankCode,
            'bankAccount' => $bankAccount,
            'accountHolder' => $accountHolder,
            'webhookConfigured' => $webhookConfigured,
            'transferContent' => $transferContent,
            'qrImageUrl' => $qrImageUrl,
            'isSandbox' => strtolower(trim((string)env_value('MOMO_ENVIRONMENT', 'sandbox'))) === 'sandbox',
            'isFullyPaid' => $isFullyPaid,
            'isDepositPaid' => $isDepositPaid,
            'paymentUrl' => (string)($intent['pay_url'] ?? ''),
            'paymentError' => $paymentError,
            'returnedFromMomo' => ($_GET['return'] ?? '') === '1'
        ]);
    }

    public function status(): void {
        header('Content-Type: application/json; charset=utf-8');
        $code = strtoupper(trim((string)($_GET['code'] ?? '')));
        $booking = $code !== '' ? (new BookingModel())->findByCode($code) : null;
        $status = $booking ? (string)($booking['payment_status'] ?? 'unpaid') : 'unpaid';
        $paid = in_array($status, ['deposit_paid', 'paid'], true);
        echo json_encode(['paid' => $paid, 'payment_status' => $status]);
    }

    public function sepayWebhook(): void {
        header('Content-Type: application/json; charset=utf-8');
        $expectedKey = trim((string)env_value('SEPAY_WEBHOOK_API_KEY', ''));
        $authorization = trim((string)($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''));
        if ($expectedKey === '' || !preg_match('/^Apikey\s+(.+)$/i', $authorization, $matches)
            || !hash_equals($expectedKey, trim($matches[1]))) {
            http_response_code($expectedKey === '' ? 503 : 401);
            echo json_encode(['success' => false]);
            return;
        }

        $rawPayload = (string)file_get_contents('php://input');
        $payload = json_decode($rawPayload, true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }
        if (!is_array($payload) || strtolower(trim((string)($payload['transferType'] ?? ''))) !== 'in') {
            http_response_code(200);
            echo json_encode(['success' => false]);
            return;
        }

        $accountNumber = preg_replace('/\s+/', '', (string)($payload['accountNumber'] ?? ''));
        $configuredAccount = preg_replace('/\s+/', '', trim((string)env_value('SEPAY_ACCOUNT_NUMBER', '')));
        $content = trim((string)($payload['content'] ?? ''));
        $transactionId = trim((string)($payload['id'] ?? ''));
        $amount = filter_var($payload['transferAmount'] ?? null, FILTER_VALIDATE_INT);
        if ($configuredAccount === '' || !hash_equals($configuredAccount, $accountNumber)
            || !preg_match('/VC[- ]?([A-Z0-9]+)[- ]?XE([0-9]+)/i', $content, $matches)
            || !ctype_digit($transactionId) || $amount === false || $amount <= 0) {
            http_response_code(200);
            echo json_encode(['success' => false]);
            return;
        }

        $bookingCode = strtoupper($matches[1]);
        $carId = (int)$matches[2];
        $booking = (new BookingModel())->findByCode($bookingCode);
        $expectedContent = $booking
            ? 'VC-' . $booking['booking_code'] . '-XE' . (int)$booking['car_id']
            : '';
        $contentMatches = $expectedContent !== ''
            && strpos(
                strtoupper(preg_replace('/[^A-Z0-9]/', '', $content)),
                strtoupper(preg_replace('/[^A-Z0-9]/', '', $expectedContent))
            ) !== false;
        if (!$booking || (int)$booking['car_id'] !== $carId || !$contentMatches) {
            http_response_code(200);
            echo json_encode(['success' => false]);
            return;
        }

        $ok = (new PaymentModel())->settleSepayPayment(
            (int)$booking['id'],
            (string)$booking['booking_code'],
            (int)$amount,
            'SEPAY-' . $transactionId,
            $content,
            $payload
        );
        http_response_code(200);
        echo json_encode(['success' => $ok]);
    }

    public function momoReturn(): void {
        $orderId = trim((string)($_GET['orderId'] ?? $_GET['order_id'] ?? ''));
        $intent = $orderId !== '' ? (new PaymentModel())->findMomoIntentByOrderId($orderId) : null;
        if (!$intent) {
            flash('error', 'Không tìm thấy giao dịch MoMo. Trạng thái thanh toán chỉ được cập nhật sau khi hệ thống xác nhận.');
            $this->redirect('/bookings');
        }
        $booking = (new BookingModel())->findById((int)$intent['booking_id']);
        if (!$this->ownsBooking($booking)) {
            flash('error', 'Không tìm thấy đơn thanh toán thuộc tài khoản của bạn.');
            $this->redirect('/bookings');
        }
        $this->redirect('/payment?code=' . urlencode($booking['booking_code']) . '&return=1');
    }

    public function momoIpn(): void {
        header('Content-Type: application/json; charset=utf-8');
        if (strtolower(trim((string)env_value('PAYMENT_MODE', 'demo'))) === 'demo'
            || strtolower(trim((string)env_value('PAYMENT_PROVIDER', 'momo'))) !== 'momo') {
            http_response_code(404);
            echo json_encode(['resultCode' => 99, 'message' => 'Payment provider disabled']);
            return;
        }

        $rawPayload = (string)file_get_contents('php://input');
        $payload = json_decode($rawPayload, true);
        if (!is_array($payload)) {
            parse_str($rawPayload, $formPayload);
            $payload = $formPayload ?: $_POST;
        }
        $gateway = new MomoGateway();
        if (!is_array($payload) || !$gateway->verifyIpn($payload)) {
            http_response_code(200);
            echo json_encode(['resultCode' => 97, 'message' => 'Invalid signature']);
            return;
        }
        if ((int)($payload['resultCode'] ?? -1) !== 0) {
            http_response_code(200);
            echo json_encode(['resultCode' => 0, 'message' => 'Payment not completed']);
            return;
        }

        $orderId = trim((string)($payload['orderId'] ?? ''));
        $requestId = trim((string)($payload['requestId'] ?? ''));
        $transactionId = trim((string)($payload['transId'] ?? ''));
        $amount = (int)($payload['amount'] ?? 0);
        if ($orderId === '' || $requestId === '' || $transactionId === '' || $amount <= 0) {
            http_response_code(200);
            echo json_encode(['resultCode' => 97, 'message' => 'Missing payment fields']);
            return;
        }

        $ok = (new PaymentModel())->settleMomoPayment($orderId, $requestId, $amount, $transactionId, $payload);
        http_response_code(200);
        echo json_encode($ok
            ? ['resultCode' => 0, 'message' => 'Success']
            : ['resultCode' => 1, 'message' => 'Payment not matched']);
    }

    private function ownsBooking(?array $booking): bool {
        if (!$booking) {
            return false;
        }
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        $account = $accountId > 0 ? (new AccountModel())->findById($accountId) : null;
        return $account
            && $account['role'] === 'customer'
            && $account['status'] === 'active'
            && !empty($account['customer_id'])
            && !empty($booking['customer_id'])
            && (int)$booking['customer_id'] === (int)$account['customer_id'];
    }
}
