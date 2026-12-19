<?php
$paymentTitle = $language === 'en'
    ? 'Booking #' . $booking['booking_code']
    : 'Đơn #' . $booking['booking_code'];
$paymentHeading = $language === 'en'
    ? ($paymentPlan === 'deposit'
        ? 'Pay ' . (int)$depositPercent . '% deposit via ' . ($isSepay ? 'bank transfer' : 'MoMo')
        : 'Pay in full via ' . ($isSepay ? 'bank transfer' : 'MoMo'))
    : ($isSepay
        ? ($paymentPlan === 'deposit' ? 'Cọc ' . (int)$depositPercent . '% bằng chuyển khoản' : 'Thanh toán toàn bộ bằng chuyển khoản')
        : ($paymentPlan === 'deposit' ? 'Cọc ' . (int)$depositPercent . '% qua MoMo' : 'Thanh toán toàn bộ qua MoMo'));
?>
<div class="max-w-3xl mx-auto px-4 py-10">
  <a href="<?= base_url('/bookings') ?>" class="text-sm font-bold text-emerald-700 hover:underline">← <?= e(t('Quay lại đơn thuê')) ?></a>

  <div class="mt-4 bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <p class="text-xs font-bold text-pink-700 uppercase">
          <?php if ($isSepay): ?>
            <?= e(t($paymentMethod === 'cash' ? 'Cọc chuyển khoản, phần còn lại tiền mặt' : 'Chuyển khoản qua SePay')) ?>
          <?php else: ?>
            <?= e(t($paymentMethod === 'cash' ? 'Cọc MoMo, phần còn lại tiền mặt' : 'Thanh toán MoMo')) ?>
          <?php endif; ?>
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1"><?= e($paymentTitle) ?></h1>
      </div>
      <div class="flex flex-wrap gap-2">
        <?php if ($isSepay): ?>
          <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold text-emerald-800">SEPAY • <?= e($bankCode) ?></span>
        <?php elseif ($isSandbox): ?>
          <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-800">SANDBOX</span>
        <?php endif; ?>
        <?= status_badge($booking['payment_status'] ?? 'unpaid', true) ?>
      </div>
    </div>

    <?php if (!$isSepay && $returnedFromMomo && !$isFullyPaid && !$isDepositPaid): ?>
      <div class="mt-5 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900">
        <?= e(t('MoMo đã chuyển bạn quay lại. Hệ thống đang chờ IPN xác thực; trạng thái chỉ đổi khi MoMo xác nhận giao dịch ở máy chủ.')) ?>
      </div>
    <?php endif; ?>

    <?php if ($isFullyPaid): ?>
      <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-center">
        <p class="text-lg font-extrabold text-emerald-800"><?= e(t('Đơn đã được thanh toán đủ')) ?></p>
        <?php if ($paymentMethod === 'cash'): ?>
          <p class="mt-1 text-sm text-emerald-700">
            <?= $isSepay ? e(t('SePay đã nhận')) . ' ' . e(format_display_currency((int)$paymentSummary['sepay_paid'])) : e(t('MoMo đã nhận')) . ' ' . e(format_display_currency((int)$paymentSummary['momo_paid'])) ?>
            ; <?= e(t('nhân viên đã ghi nhận')) ?> <?= e(format_display_currency((int)$paymentSummary['cash_paid'])) ?> <?= e(t('tiền mặt')) ?>.
            <?php if ($language === 'en'): ?><span class="block"><?= e(t('VND paid')) ?>: <?= format_vnd((int)$booking['paid_amount']) ?></span><?php endif; ?>
          </p>
        <?php else: ?>
          <p class="mt-1 text-sm text-emerald-700">
            <?= $isSepay ? e(t('SePay đã nhận')) . ' ' . e(format_display_currency((int)$paymentSummary['sepay_paid'])) : e(t('MoMo đã nhận')) . ' ' . e(format_display_currency((int)$paymentSummary['momo_paid'])) ?>.
            <?php if ($language === 'en'): ?><span class="block"><?= e(t('VND paid')) ?>: <?= format_vnd((int)$booking['paid_amount']) ?></span><?php endif; ?>
          </p>
        <?php endif; ?>
        <p class="mt-1 text-xs text-emerald-700"><?= e(t('Mã giao dịch:')) ?> <?= e((string)($booking['payment_reference'] ?? '—')) ?></p>
      </div>
    <?php elseif ($isDepositPaid): ?>
      <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5">
        <p class="text-lg font-extrabold text-emerald-800"><?= e(t('Đã nhận cọc ')) ?><?= (int)$depositPercent ?>% <?= e(t('qua ')) ?><?= $isSepay ? 'SePay' : 'MoMo' ?></p>
        <p class="mt-1 text-sm text-emerald-700"><?= e(t('Đã trả')) ?> <?= e(format_display_currency((int)$booking['paid_amount'])) ?> • <?= e(t('Còn lại')) ?> <?= e(format_display_currency((int)$remainingAmount)) ?> <?= e(t('thanh toán tiền mặt khi nhận xe.')) ?></p>
        <?php if ($language === 'en'): ?><p class="text-xs text-emerald-700"><?= e(t('VND paid')) ?>: <?= format_vnd((int)$booking['paid_amount']) ?> · <?= e(t('VND remaining')) ?>: <?= format_vnd((int)$remainingAmount) ?></p><?php endif; ?>
        <p class="mt-1 text-xs text-emerald-700"><?= e(t('Mã giao dịch:')) ?> <?= e((string)($booking['payment_reference'] ?? '—')) ?></p>
      </div>
    <?php else: ?>
      <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
          <p class="text-xs font-bold uppercase text-slate-500"><?= e(t('Xe')) ?></p>
          <p class="mt-1 font-extrabold text-slate-900"><?= e($booking['car_name']) ?></p>
          <p class="mt-4 text-xs font-bold uppercase text-slate-500"><?= e(t('Mã đơn')) ?></p>
          <p class="mt-1 font-mono font-bold text-slate-900"><?= e($booking['booking_code']) ?></p>
        </div>
        <div class="rounded-xl border border-pink-200 bg-pink-50 p-5">
          <p class="text-xs font-bold uppercase text-pink-700">
            <?= e($paymentHeading) ?>
          </p>
          <p class="mt-1 text-2xl font-extrabold text-pink-800"><?= e(format_display_currency((int)$paymentAmount)) ?></p>
          <?php if ($language === 'en'): ?>
            <p class="mt-1 text-xs font-semibold text-pink-800"><?= e(t('Exact amount to pay in VND:')) ?> <?= format_vnd((int)$paymentAmount) ?></p>
          <?php endif; ?>
          <?php if ($paymentPlan === 'deposit'): ?>
            <p class="mt-2 text-xs text-pink-700"><?= e(t('Còn lại')) ?> <?= e(format_display_currency(max(0, (int)$booking['total_amount'] - (int)$paymentAmount))) ?> <?= e(t('trả tiền mặt khi nhận xe.')) ?></p>
            <?php if ($language === 'en'): ?><p class="text-xs text-pink-700"><?= e(t('Remaining in VND:')) ?> <?= format_vnd(max(0, (int)$booking['total_amount'] - (int)$paymentAmount)) ?></p><?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($paymentError !== ''): ?>
        <div class="mt-5 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm leading-relaxed text-amber-900">
          <p class="font-extrabold"><?= e(t('Chưa thể mở thanh toán')) ?> <?= $isSepay ? 'SePay' : 'MoMo' ?></p>
          <p class="mt-1"><?= e($paymentError) ?></p>
          <?php if (!$isSepay && $isSandbox): ?>
            <p class="mt-2 text-xs"><?= e(t('Cần MoMo Partner Code, Access Key, Secret Key và URL public HTTPS để MoMo gọi IPN.')) ?></p>
          <?php endif; ?>
        </div>
      <?php elseif ($isSepay && $qrImageUrl !== ''): ?>
        <div class="mt-5 grid gap-5 rounded-xl border border-emerald-200 bg-emerald-50 p-5 sm:grid-cols-[220px_1fr] sm:items-center">
          <div class="mx-auto rounded-xl bg-white p-3 shadow-sm">
            <img src="<?= e($qrImageUrl) ?>" alt="<?= e(t('Mã QR thanh toán VietQR')) ?>" width="220" height="220" class="h-[220px] w-[220px] object-contain" />
          </div>
          <div class="text-sm text-slate-700">
            <p class="text-lg font-extrabold text-slate-900"><?= e(t('Quét mã QR để chuyển khoản')) ?></p>
            <p class="mt-2"><?= e(t('Ngân hàng:')) ?> <strong><?= e($bankCode) ?></strong></p>
            <p><?= e(t('Số tài khoản:')) ?> <strong class="font-mono"><?= e($bankAccount) ?></strong></p>
            <p><?= e(t('Chủ tài khoản:')) ?> <strong><?= e($accountHolder) ?></strong></p>
            <p class="mt-2"><?= e(t('Số tiền:')) ?> <strong class="text-emerald-800"><?= format_vnd((int)$paymentAmount) ?></strong></p>
            <?php if ($language === 'en'): ?>
              <p class="text-xs"><?= e(t('Estimated equivalent')) ?>: <?= e(format_display_currency((int)$paymentAmount)) ?></p>
            <?php endif; ?>
            <p class="mt-1"><?= e(t('Nội dung chuyển khoản:')) ?></p>
            <p class="mt-1 break-all rounded-lg bg-white p-3 font-mono font-bold text-slate-900"><?= e($transferContent) ?></p>
            <p class="mt-3 text-xs leading-relaxed text-slate-600">
              <?= $webhookConfigured
                ? e(t('Đơn được cập nhật khi webhook SePay đã đăng ký xác nhận giao dịch chuyển khoản hợp lệ.'))
                : e(t('Vui lòng chuyển đúng số tiền và nội dung. Tự động xác nhận chỉ hoạt động sau khi cấu hình webhook SePay.')) ?>
            </p>
          </div>
        </div>
      <?php elseif ($paymentUrl !== ''): ?>
        <a href="<?= e($paymentUrl) ?>" rel="noopener noreferrer"
           class="mt-5 flex min-h-12 items-center justify-center rounded-xl bg-pink-600 px-5 py-3 text-center font-extrabold text-white hover:bg-pink-700">
          <?= e(t($paymentPlan === 'deposit' ? 'Thanh toán cọc trên MoMo' : 'Thanh toán toàn bộ trên MoMo')) ?>
        </a>
        <p class="mt-3 text-center text-xs text-slate-500">
          <?= e(t('Sau khi thanh toán, VietCar chỉ xác nhận đơn khi nhận được IPN hợp lệ từ MoMo.')) ?>
        </p>
      <?php endif; ?>
      <div class="mt-4 text-center">
        <a href="/bookings" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">
          <?= e(t('Hủy thanh toán')) ?>
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php if ($isSepay && !$isFullyPaid && !$isDepositPaid): ?>
<script>
(function () {
  var code = <?= json_encode((string)($booking['booking_code'] ?? '')) ?>;
  if (!code) return;
  var timer = setInterval(function () {
    fetch('/api/payments/status?code=' + encodeURIComponent(code), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && data.paid) {
          clearInterval(timer);
          window.location.reload();
        }
      })
      .catch(function () {});
  }, 3000);
})();
</script>
<?php endif; ?>
