<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
<<<<<<< HEAD
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Lịch sử đặt xe & Chuyến của tôi')) ?></h1>
      <p class="text-sm text-slate-500">
        <?= e(t(!empty($isLoggedIn) ? 'Hiển thị các chuyến đi gắn với hồ sơ tài khoản của bạn.' : 'Đăng nhập để chỉ xem các chuyến đi của riêng bạn và tự động điền hồ sơ.')) ?>
      </p>
    </div>
    <div class="flex gap-2">
      <?php if (!empty($isLoggedIn)): ?>
        <a href="<?= base_url('/profile') ?>" class="px-4 py-2 border border-slate-200 bg-white text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50"><?= e(t('Hồ sơ của tôi')) ?></a>
      <?php else: ?>
        <a href="<?= base_url('/login?redirect=/bookings') ?>" class="px-4 py-2 border border-slate-200 bg-white text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50"><?= e(t('Đăng nhập')) ?></a>
      <?php endif; ?>
      <a href="<?= base_url('/') ?>" class="px-4 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700">+ <?= e(t('Đặt xe mới')) ?></a>
    </div>
=======
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-extrabold text-slate-900">Lịch sử đặt xe & Chuyến của tôi</h1>
      <p class="text-sm text-slate-500">Dữ liệu được lưu trữ trực tiếp trong bảng <code>bookings</code> của MySQL.</p>
    </div>
    <a href="<?= base_url('/') ?>" class="px-4 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700">+ Đặt xe mới</a>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  </div>

  <?php if (empty($bookings)): ?>
    <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center text-slate-500">
<<<<<<< HEAD
      <?= e(t('Chưa có đơn đặt xe nào trên hệ thống.')) ?>
=======
      Chưa có đơn đặt xe nào trên hệ thống.
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    </div>
  <?php else: ?>
    <div class="space-y-4">
      <?php foreach ($bookings as $b): ?>
<<<<<<< HEAD
        <?php
          $storedPaymentMethod = (string)($b['payment_method'] ?? 'momo');
          $onlineGateway = in_array($storedPaymentMethod, ['momo', 'sepay'], true)
              ? $storedPaymentMethod
              : strtolower((string)env_value('PAYMENT_PROVIDER', 'momo'));
          $onlineGatewayLabel = $onlineGateway === 'sepay' ? 'SePay' : 'MoMo';
        ?>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <img src="<?= e(media_url($b['car_image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" class="w-24 h-20 rounded-xl object-cover shrink-0" />
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-bold">#<?= e($b['booking_code']) ?></span>
                <?= status_badge($b['status'], true) ?>
                <?= status_badge($b['payment_status'] ?? 'unpaid', true) ?>
              </div>
              <h3 class="font-extrabold text-slate-900"><?= e($b['car_name']) ?></h3>
              <p class="text-xs text-slate-600 mt-0.5"><?= e(t('Phiên bản:')) ?> <strong><?= e(t($b['variant_color'] ?: '—')) ?></strong> • <?= e(t('Biển số:')) ?> <strong class="font-mono"><?= e($b['variant_plate_number'] ?: '—') ?></strong></p>
              <p class="text-xs text-slate-500 mt-0.5"><?= e(t('Nhận:')) ?> <?= e($b['pickup_date']) ?> → <?= e(t('Trả:')) ?> <?= e($b['return_date']) ?> (<?= (int)$b['rental_days'] ?> <?= e(t('ngày')) ?>)</p>
              <p class="text-xs text-slate-500"><?= e(t('Khách:')) ?> <strong><?= e($b['customer_name']) ?></strong> • <?= e(t('SĐT:')) ?> <?= e($b['customer_phone']) ?></p>
              <p class="text-xs text-slate-500">
                <?= e(t('Thanh toán:')) ?>
                <strong><?php
                  if ($storedPaymentMethod === 'cash') {
                      echo e($language === 'en' ? 'Cash (20% deposit via ' . $onlineGatewayLabel . ')' : 'Tiền mặt (cọc ' . $onlineGatewayLabel . ' 20%)');
                  } else {
                      echo e($onlineGatewayLabel . (($b['payment_plan'] ?? 'full') === 'deposit'
                          ? ($language === 'en' ? ' (20% deposit)' : ' (cọc 20%)')
                          : ($language === 'en' ? ' (paid in full)' : ' (toàn bộ)')));
                  }
                ?></strong>
                • <?= e(t('Đã trả')) ?> <?= e(format_display_currency((int)($b['paid_amount'] ?? 0))) ?>
                • <?= e(t('Còn lại')) ?> <?= e(format_display_currency(max(0, (int)$b['total_amount'] - (int)($b['paid_amount'] ?? 0)))) ?>
              </p>
            </div>
          </div>
          <div class="text-left sm:text-right w-full sm:w-auto border-t sm:border-t-0 pt-3 sm:pt-0">
            <div class="text-lg font-extrabold text-emerald-600"><?= e(format_display_currency((int)$b['total_amount'])) ?></div>
            <?php if ((int)$b['discount_amount'] > 0): ?>
              <div class="text-xs text-emerald-700"><?= e(t('Đã giảm:')) ?> -<?= e(format_display_currency((int)$b['discount_amount'])) ?></div>
            <?php endif; ?>
            <div class="flex flex-wrap gap-2 mt-2 justify-end">
              <?php if (($b['payment_status'] ?? 'unpaid') === 'unpaid' && in_array(strtolower((string)env_value('PAYMENT_PROVIDER', 'momo')), ['momo', 'sepay'], true)): ?>
                <a href="<?= base_url('/payment?code=' . urlencode($b['booking_code'])) ?>" class="px-3 py-1 rounded-lg border border-pink-200 text-pink-700 text-xs font-semibold hover:bg-pink-50">
                  <?= $storedPaymentMethod === 'cash' || ($b['payment_plan'] ?? 'full') === 'deposit' ? e(t('Thanh toán cọc')) . ' ' . $onlineGatewayLabel : e(t('Thanh toán')) . ' ' . $onlineGatewayLabel ?>
                </a>
              <?php endif; ?>
              <?php if (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
                <form method="POST" action="<?= base_url('/booking/cancel') ?>" onsubmit="return confirm('<?= e(t('Xác nhận hủy đơn đặt xe này?')) ?>')">
<?= csrf_field() ?>
                  <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                  <button type="submit" class="px-3 py-1 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50"><?= e(t('Hủy chuyến')) ?></button>
                </form>
              <?php endif; ?>
            </div>
=======
        <div class="bg-white p-5 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <img src="<?= e($b['car_image']) ?>" class="w-24 h-20 rounded-xl object-cover shrink-0" />
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-bold">#<?= e($b['booking_code']) ?></span>
                <?php if ($b['status'] === 'confirmed'): ?>
                  <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-bold">Đã xác nhận</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-xs font-bold">Đã hủy</span>
                <?php endif; ?>
              </div>
              <h3 class="font-extrabold text-slate-900"><?= e($b['car_name']) ?></h3>
              <p class="text-xs text-slate-500 mt-0.5">Nhận: <?= e($b['pickup_date']) ?> → Trả: <?= e($b['return_date']) ?> (<?= (int)$b['rental_days'] ?> ngày)</p>
              <p class="text-xs text-slate-500">Khách: <strong><?= e($b['customer_name']) ?></strong> • SĐT: <?= e($b['customer_phone']) ?></p>
            </div>
          </div>
          <div class="text-left sm:text-right w-full sm:w-auto border-t sm:border-t-0 pt-3 sm:pt-0">
            <div class="text-lg font-extrabold text-emerald-600"><?= format_vnd((int)$b['total_amount']) ?></div>
            <?php if ((int)$b['discount_amount'] > 0): ?>
              <div class="text-xs text-emerald-700">Đã giảm: -<?= format_vnd((int)$b['discount_amount']) ?></div>
            <?php endif; ?>
            <?php if ($b['status'] === 'confirmed'): ?>
              <form method="POST" action="<?= base_url('/booking/cancel') ?>" class="mt-2" onsubmit="return confirm('Xác nhận hủy đơn đặt xe này?')">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                <button type="submit" class="px-3 py-1 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50">Hủy chuyến</button>
              </form>
            <?php endif; ?>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<<<<<<< HEAD
=======
<!-- Nút dẫn tới biên bản bàn giao gắn trong danh sách chuyến đi -->
<a href="<?= base_url('/booking/inspection?booking_id=' . $booking['id']) ?>" 
   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-teal-50 text-teal-700 hover:bg-teal-100 font-bold text-xs rounded-xl transition">
    <i class="fa-solid fa-clipboard-check"></i> Lập biên bản bàn giao xe
</a>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
