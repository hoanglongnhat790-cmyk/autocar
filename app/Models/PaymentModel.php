<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class PaymentModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findPendingMomoIntent(int $bookingId, int $amount): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM momo_payment_orders
             WHERE booking_id = :booking_id AND amount = :amount AND status = 'pending'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
             ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([':booking_id' => $bookingId, ':amount' => $amount]);
        return $stmt->fetch() ?: null;
    }

    public function createMomoIntent(int $bookingId, array $intent): void {
        $stmt = $this->db->prepare(
            "INSERT INTO momo_payment_orders
                (booking_id, request_id, order_id, amount, pay_url, status)
             VALUES (:booking_id, :request_id, :order_id, :amount, :pay_url, 'pending')"
        );
        $stmt->execute([
            ':booking_id' => $bookingId,
            ':request_id' => $intent['request_id'],
            ':order_id' => $intent['order_id'],
            ':amount' => (int)$intent['amount'],
            ':pay_url' => $intent['pay_url']
        ]);
    }

    public function getPaymentSummary(int $bookingId): array {
        $stmt = $this->db->prepare(
            "SELECT
                COALESCE(SUM(CASE WHEN gateway = 'momo' THEN amount ELSE 0 END), 0) AS momo_paid,
                COALESCE(SUM(CASE WHEN gateway = 'sepay' THEN amount ELSE 0 END), 0) AS sepay_paid,
                COALESCE(SUM(CASE WHEN gateway = 'cash' THEN amount ELSE 0 END), 0) AS cash_paid
             FROM booking_payments
             WHERE booking_id = :booking_id AND status IN ('paid', 'deposit_paid')"
        );
        $stmt->execute([':booking_id' => $bookingId]);
        $summary = $stmt->fetch() ?: [];
        return [
            'momo_paid' => (int)($summary['momo_paid'] ?? 0),
            'sepay_paid' => (int)($summary['sepay_paid'] ?? 0),
            'cash_paid' => (int)($summary['cash_paid'] ?? 0)
        ];
    }

    public function getPaymentsForBooking(int $bookingId): array {
        $stmt = $this->db->prepare(
            "SELECT id, gateway, gateway_transaction_id, gateway_reference, transfer_content,
                    amount, status, paid_at, created_at
             FROM booking_payments
             WHERE booking_id = :booking_id
             ORDER BY id DESC"
        );
        $stmt->execute([':booking_id' => $bookingId]);
        return $stmt->fetchAll();
    }

    public function settleSepayPayment(
        int $bookingId,
        string $bookingCode,
        int $amount,
        string $transactionId,
        string $transferContent,
        array $payload
    ): bool {
        $this->db->beginTransaction();
        try {
            $bookingQuery = $this->db->prepare("SELECT * FROM bookings WHERE id = :id FOR UPDATE");
            $bookingQuery->execute([':id' => $bookingId]);
            $booking = $bookingQuery->fetch();
            if (!$booking || !hash_equals((string)$booking['booking_code'], $bookingCode)
                || in_array($booking['status'], ['cancelled', 'rejected'], true)) {
                $this->db->rollBack();
                return false;
            }

            if (in_array($booking['payment_status'], ['paid', 'deposit_paid'], true)) {
                $existing = $this->db->prepare(
                    "SELECT booking_id, amount FROM booking_payments
                     WHERE gateway_transaction_id = :transaction_id LIMIT 1"
                );
                $existing->execute([':transaction_id' => $transactionId]);
                $existingPayment = $existing->fetch();
                $alreadyRecorded = $existingPayment
                    && (int)$existingPayment['booking_id'] === $bookingId
                    && (int)$existingPayment['amount'] === $amount;
                $this->db->commit();
                return $alreadyRecorded;
            }
            if ($booking['payment_status'] !== 'unpaid') {
                $this->db->rollBack();
                return false;
            }

            $paymentMethod = ($booking['payment_method'] ?? 'momo') === 'cash' ? 'cash' : 'momo';
            $paymentPlan = $paymentMethod === 'cash' ? 'deposit' : (($booking['payment_plan'] ?? 'full') === 'deposit' ? 'deposit' : 'full');
            $depositPercent = max(1, min(99, (int)env_value('PAYMENT_DEPOSIT_PERCENT', 20)));
            $expectedAmount = $paymentPlan === 'deposit'
                ? (int)ceil(((int)$booking['total_amount'] * $depositPercent) / 100)
                : (int)$booking['total_amount'];
            $expectedContent = 'VC-' . $booking['booking_code'] . '-XE' . (int)$booking['car_id'];
            $normalizedContent = strtoupper(preg_replace('/[^A-Z0-9]/', '', $transferContent));
            $normalizedExpectedContent = strtoupper(preg_replace('/[^A-Z0-9]/', '', $expectedContent));
            if ($amount !== $expectedAmount || strpos($normalizedContent, $normalizedExpectedContent) === false) {
                $this->db->rollBack();
                return false;
            }

            $paymentStatus = $amount >= (int)$booking['total_amount'] ? 'paid' : 'deposit_paid';
            $referenceCode = trim((string)($payload['referenceCode'] ?? ''));
            $insert = $this->db->prepare(
                "INSERT INTO booking_payments
                    (booking_id, gateway, gateway_transaction_id, gateway_reference, transfer_content,
                     amount, status, raw_payload, paid_at)
                 VALUES
                    (:booking_id, 'sepay', :transaction_id, :reference, :content,
                     :amount, :status, :payload, NOW())"
            );
            $insert->execute([
                ':booking_id' => $bookingId,
                ':transaction_id' => $transactionId,
                ':reference' => $referenceCode !== '' ? $referenceCode : $transactionId,
                ':content' => $transferContent,
                ':amount' => $amount,
                ':status' => $paymentStatus,
                ':payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ]);

            $update = $this->db->prepare(
                "UPDATE bookings SET payment_status = :payment_status, paid_amount = :amount,
                    payment_reference = :reference, paid_at = NOW() WHERE id = :id"
            );
            $update->execute([
                ':payment_status' => $paymentStatus,
                ':amount' => $amount,
                ':reference' => $transactionId,
                ':id' => $bookingId
            ]);

            if ($booking['status'] === 'pending') {
                $confirm = $this->db->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = :id");
                $confirm->execute([':id' => $bookingId]);
                $log = $this->db->prepare(
                    "INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by)
                     VALUES (:booking_id, 'pending', 'confirmed', :note, 'sepay')"
                );
                $log->execute([
                    ':booking_id' => $bookingId,
                    ':note' => $paymentStatus === 'paid'
                        ? 'SePay xác nhận đã nhận đủ thanh toán.'
                        : 'SePay xác nhận đã nhận tiền đặt cọc.'
                ]);
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('[VietCar SePay payment] ' . $e->getMessage());
            return false;
        }
    }

    public function findMomoIntentByOrderId(string $orderId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM momo_payment_orders WHERE order_id = :order_id LIMIT 1");
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetch() ?: null;
    }

    public function recordCashBalance(int $bookingId, string $actor): bool {
        $this->db->beginTransaction();
        try {
            $bookingQuery = $this->db->prepare(
                "SELECT booking_code, payment_method, payment_status, paid_amount, total_amount, status
                 FROM bookings WHERE id = :id FOR UPDATE"
            );
            $bookingQuery->execute([':id' => $bookingId]);
            $booking = $bookingQuery->fetch();
            if (!$booking || $booking['payment_method'] !== 'cash' || $booking['payment_status'] !== 'deposit_paid'
                || (int)$booking['paid_amount'] >= (int)$booking['total_amount']
                || !in_array($booking['status'], ['in_rental', 'completed'], true)) {
                $this->db->rollBack();
                return false;
            }

            $cashTransactionId = 'CASH-' . $booking['booking_code'];
            $cashAmount = (int)$booking['total_amount'] - (int)$booking['paid_amount'];
            $insert = $this->db->prepare(
                "INSERT INTO booking_payments
                    (booking_id, gateway, gateway_transaction_id, gateway_reference, transfer_content,
                     amount, status, raw_payload, paid_at)
                 VALUES
                    (:booking_id, 'cash', :transaction_id, :reference, :content,
                     :amount, 'paid', :payload, NOW())"
            );
            $insert->execute([
                ':booking_id' => $bookingId,
                ':transaction_id' => $cashTransactionId,
                ':reference' => $actor,
                ':content' => 'Cash balance for ' . $booking['booking_code'],
                ':amount' => $cashAmount,
                ':payload' => json_encode(['recorded_by' => $actor], JSON_UNESCAPED_UNICODE)
            ]);

            $update = $this->db->prepare(
                "UPDATE bookings SET payment_status = 'paid', paid_amount = total_amount, paid_at = NOW()
                 WHERE id = :id"
            );
            $update->execute([':id' => $bookingId]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('[VietCar cash balance] ' . $e->getMessage());
            return false;
        }
    }

    public function settleMomoPayment(string $orderId, string $requestId, int $amount, string $transactionId, array $payload): bool {
        $this->db->beginTransaction();
        try {
            $intentQuery = $this->db->prepare("SELECT * FROM momo_payment_orders WHERE order_id = :order_id FOR UPDATE");
            $intentQuery->execute([':order_id' => $orderId]);
            $intent = $intentQuery->fetch();
            if (!$intent || !hash_equals((string)$intent['request_id'], $requestId) || (int)$intent['amount'] !== $amount) {
                $this->db->rollBack();
                return false;
            }
            if ($intent['status'] === 'paid') {
                if (!hash_equals((string)$intent['transaction_id'], $transactionId)) {
                    $this->db->rollBack();
                    return false;
                }
                $this->db->commit();
                return true;
            }
            if ($intent['status'] !== 'pending') {
                $this->db->rollBack();
                return false;
            }

            $bookingQuery = $this->db->prepare("SELECT * FROM bookings WHERE id = :id FOR UPDATE");
            $bookingQuery->execute([':id' => (int)$intent['booking_id']]);
            $booking = $bookingQuery->fetch();
            if (!$booking || in_array($booking['status'], ['cancelled', 'rejected'], true)) {
                $this->db->rollBack();
                return false;
            }

            $paymentStatus = $amount >= (int)$booking['total_amount'] ? 'paid' : 'deposit_paid';
            $gatewayTransactionId = 'MOMO-' . $transactionId;
            $insert = $this->db->prepare(
                "INSERT INTO booking_payments
                    (booking_id, gateway, gateway_transaction_id, gateway_reference, transfer_content,
                     amount, status, raw_payload, paid_at)
                 VALUES
                    (:booking_id, 'momo', :transaction_id, :reference, :content,
                     :amount, :status, :payload, NOW())"
            );
            $insert->execute([
                ':booking_id' => (int)$booking['id'],
                ':transaction_id' => $gatewayTransactionId,
                ':reference' => $transactionId,
                ':content' => $orderId,
                ':amount' => $amount,
                ':status' => $paymentStatus,
                ':payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ]);

            $updateBooking = $this->db->prepare(
                "UPDATE bookings SET payment_status = :payment_status, paid_amount = :amount,
                    payment_reference = :reference, paid_at = NOW() WHERE id = :id"
            );
            $updateBooking->execute([
                ':payment_status' => $paymentStatus,
                ':amount' => $amount,
                ':reference' => $transactionId,
                ':id' => (int)$booking['id']
            ]);
            $updateIntent = $this->db->prepare(
                "UPDATE momo_payment_orders SET status = 'paid', transaction_id = :transaction_id WHERE id = :id"
            );
            $updateIntent->execute([':transaction_id' => $transactionId, ':id' => (int)$intent['id']]);

            if ($booking['status'] === 'pending') {
                $confirm = $this->db->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = :id");
                $confirm->execute([':id' => (int)$booking['id']]);
                $log = $this->db->prepare(
                    "INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by)
                     VALUES (:booking_id, 'pending', 'confirmed', :note, 'momo')"
                );
                $log->execute([
                    ':booking_id' => (int)$booking['id'],
                    ':note' => $paymentStatus === 'paid'
                        ? 'MoMo xác nhận thanh toán đủ.'
                        : 'MoMo xác nhận thanh toán đặt cọc.'
                ]);
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('[VietCar MoMo settle] ' . $e->getMessage());
            return false;
        }
    }
}
