START TRANSACTION;

UPDATE booking_payments
SET status = 'failed'
WHERE gateway = 'demo'
  AND status IN ('paid', 'deposit_paid');

UPDATE bookings b
LEFT JOIN (
    SELECT booking_id, SUM(amount) AS actual_paid, MAX(id) AS latest_payment_id
    FROM booking_payments
    WHERE gateway <> 'demo'
      AND status IN ('paid', 'deposit_paid')
    GROUP BY booking_id
) p ON p.booking_id = b.id
LEFT JOIN booking_payments latest_payment ON latest_payment.id = p.latest_payment_id
SET b.paid_amount = COALESCE(p.actual_paid, 0),
    b.payment_status = CASE
        WHEN COALESCE(p.actual_paid, 0) >= b.total_amount THEN 'paid'
        WHEN COALESCE(p.actual_paid, 0) > 0 THEN 'deposit_paid'
        ELSE 'unpaid'
    END,
    b.payment_reference = latest_payment.gateway_transaction_id,
    b.paid_at = latest_payment.paid_at
WHERE b.payment_status IN ('paid', 'deposit_paid')
  AND EXISTS (
      SELECT 1
      FROM booking_payments demo_payment
      WHERE demo_payment.booking_id = b.id
        AND demo_payment.gateway = 'demo'
  );

UPDATE bookings b
JOIN booking_status_logs latest_log ON latest_log.id = (
    SELECT MAX(log_id.id)
    FROM booking_status_logs log_id
    WHERE log_id.booking_id = b.id
)
SET b.status = 'pending'
WHERE b.status = 'confirmed'
  AND latest_log.to_status = 'confirmed'
  AND latest_log.changed_by = 'demo'
  AND EXISTS (
      SELECT 1
      FROM booking_payments demo_payment
      WHERE demo_payment.booking_id = b.id
        AND demo_payment.gateway = 'demo'
  );

INSERT INTO booking_status_logs (booking_id, from_status, to_status, note, changed_by, changed_at)
SELECT b.id,
       'confirmed',
       'pending',
       'Hoàn tác xác nhận tự động cũ: giao dịch demo không phải thanh toán thật.',
       'sepay_sync',
       NOW()
FROM bookings b
JOIN booking_status_logs latest_log ON latest_log.id = (
    SELECT MAX(log_id.id)
    FROM booking_status_logs log_id
    WHERE log_id.booking_id = b.id
)
WHERE b.status = 'pending'
  AND latest_log.to_status = 'confirmed'
  AND latest_log.changed_by = 'demo'
  AND EXISTS (
      SELECT 1
      FROM booking_payments demo_payment
      WHERE demo_payment.booking_id = b.id
        AND demo_payment.gateway = 'demo'
  );

COMMIT;
