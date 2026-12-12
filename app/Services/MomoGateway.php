<?php
namespace App\Services;

class MomoGateway {
    private string $partnerCode;
    private string $accessKey;
    private string $secretKey;
    private string $endpoint;

    public function __construct() {
        $this->partnerCode = trim((string)env_value('MOMO_PARTNER_CODE', ''));
        $this->accessKey = trim((string)env_value('MOMO_ACCESS_KEY', ''));
        $this->secretKey = trim((string)env_value('MOMO_SECRET_KEY', ''));
        $environment = strtolower(trim((string)env_value('MOMO_ENVIRONMENT', 'sandbox')));
        $defaultEndpoint = $environment === 'production'
            ? 'https://payment.momo.vn/v2/gateway/api/create'
            : 'https://test-payment.momo.vn/v2/gateway/api/create';
        $configuredEndpoint = trim((string)env_value('MOMO_ENDPOINT', ''));
        $this->endpoint = $configuredEndpoint !== '' ? $configuredEndpoint : $defaultEndpoint;
    }

    public function isConfigured(): bool {
        $publicUrl = rtrim(trim((string)env_value('APP_PUBLIC_URL', '')), '/');
        return $this->partnerCode !== ''
            && $this->accessKey !== ''
            && $this->secretKey !== ''
            && filter_var($publicUrl, FILTER_VALIDATE_URL) !== false
            && parse_url($publicUrl, PHP_URL_SCHEME) === 'https';
    }

    public function createPayment(array $booking, int $amount): array {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('MoMo sandbox chưa cấu hình credentials hoặc APP_PUBLIC_URL HTTPS.');
        }
        if (!function_exists('curl_init')) {
            throw new \RuntimeException('PHP cURL extension chưa được bật.');
        }

        $requestId = 'VCREQ-' . $booking['booking_code'] . '-' . strtoupper(bin2hex(random_bytes(5)));
        $orderId = 'VC-' . $booking['booking_code'] . '-' . strtoupper(bin2hex(random_bytes(4)));
        $publicUrl = rtrim((string)env_value('APP_PUBLIC_URL'), '/');
        $redirectUrl = $publicUrl . base_url('/payment/momo-return');
        $ipnUrl = $publicUrl . base_url('/api/payments/momo/ipn');
        $extraData = base64_encode(json_encode([
            'booking_code' => $booking['booking_code'],
            'car_id' => (int)$booking['car_id']
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $orderInfo = 'VietCar ' . $booking['booking_code'] . ' - ' . $booking['car_name'];
        $requestType = 'captureWallet';
        $rawHash = $this->signatureBase([
            'accessKey' => $this->accessKey,
            'amount' => (string)$amount,
            'extraData' => $extraData,
            'ipnUrl' => $ipnUrl,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'partnerCode' => $this->partnerCode,
            'redirectUrl' => $redirectUrl,
            'requestId' => $requestId,
            'requestType' => $requestType
        ]);
        $request = [
            'partnerCode' => $this->partnerCode,
            'accessKey' => $this->accessKey,
            'requestId' => $requestId,
            'amount' => (string)$amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'partnerName' => trim((string)env_value('MOMO_PARTNER_NAME', 'VietCar')),
            'storeId' => trim((string)env_value('MOMO_STORE_ID', 'VietCarWeb')),
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'extraData' => $extraData,
            'requestType' => $requestType,
            'lang' => 'vi',
            'autoCapture' => true,
            'signature' => hash_hmac('sha256', $rawHash, $this->secretKey)
        ];

        $curl = curl_init($this->endpoint);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        $body = curl_exec($curl);
        $curlError = curl_error($curl);
        $httpCode = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (!is_string($body) || $body === '' || $httpCode < 200 || $httpCode >= 300) {
            error_log('[VietCar MoMo create] HTTP ' . $httpCode . ' ' . $curlError);
            throw new \RuntimeException('Không kết nối được MoMo sandbox. Vui lòng thử lại sau.');
        }
        $response = json_decode($body, true);
        if (!is_array($response) || (int)($response['resultCode'] ?? -1) !== 0) {
            error_log('[VietCar MoMo create] ' . $body);
            throw new \RuntimeException('MoMo không tạo được yêu cầu thanh toán. Kiểm tra cấu hình sandbox.');
        }
        $payUrl = (string)($response['payUrl'] ?? '');
        $host = strtolower((string)parse_url($payUrl, PHP_URL_HOST));
        if (parse_url($payUrl, PHP_URL_SCHEME) !== 'https'
            || !($host === 'momo.vn' || str_ends_with($host, '.momo.vn'))) {
            error_log('[VietCar MoMo create] Invalid payment URL returned.');
            throw new \RuntimeException('MoMo trả về địa chỉ thanh toán không hợp lệ.');
        }

        return [
            'request_id' => $requestId,
            'order_id' => $orderId,
            'amount' => $amount,
            'pay_url' => $payUrl,
            'response' => $response
        ];
    }

    public function verifyIpn(array $payload): bool {
        if ($this->partnerCode === '' || $this->accessKey === '' || $this->secretKey === ''
            || !hash_equals($this->partnerCode, (string)($payload['partnerCode'] ?? ''))
            || !hash_equals($this->accessKey, (string)($payload['accessKey'] ?? ''))) {
            return false;
        }
        $rawHash = $this->signatureBase([
            'accessKey' => (string)($payload['accessKey'] ?? ''),
            'amount' => (string)($payload['amount'] ?? ''),
            'extraData' => (string)($payload['extraData'] ?? ''),
            'message' => (string)($payload['message'] ?? ''),
            'orderId' => (string)($payload['orderId'] ?? ''),
            'orderInfo' => (string)($payload['orderInfo'] ?? ''),
            'orderType' => (string)($payload['orderType'] ?? ''),
            'partnerCode' => (string)($payload['partnerCode'] ?? ''),
            'payType' => (string)($payload['payType'] ?? ''),
            'requestId' => (string)($payload['requestId'] ?? ''),
            'responseTime' => (string)($payload['responseTime'] ?? ''),
            'resultCode' => (string)($payload['resultCode'] ?? ''),
            'transId' => (string)($payload['transId'] ?? '')
        ]);
        $expected = hash_hmac('sha256', $rawHash, $this->secretKey);
        return isset($payload['signature'])
            && hash_equals($expected, strtolower((string)$payload['signature']));
    }

    private function signatureBase(array $fields): string {
        $parts = [];
        foreach ($fields as $key => $value) {
            $parts[] = $key . '=' . $value;
        }
        return implode('&', $parts);
    }
}
