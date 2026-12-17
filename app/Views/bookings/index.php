<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-2xl font-extrabold text-slate-900">
        <?= e(t(!empty($isGuestLookup) ? 'Tra cứu đơn thuê xe' : 'Lịch sử đặt xe & Chuyến của tôi')) ?>
      </h1>
      <p class="text-sm text-slate-500">
        <?php if (empty($isGuestLookup)): ?>
          <?= e(t('Hiển thị các chuyến đi gắn với hồ sơ tài khoản của bạn.')) ?>
        <?php elseif (!empty($isLoggedIn)): ?>
          <?= e(t('Bạn chưa hoàn thiện hồ sơ khách hàng. Hãy cập nhật hồ sơ hoặc tra cứu nhanh theo mã đơn và SĐT.')) ?>
        <?php else: ?>
          <?= e(t('Nhập mã đơn và số điện thoại đặt xe để kiểm tra trạng thái, hoặc đăng nhập để quản lý toàn bộ chuyến đi.')) ?>
        <?php endif; ?>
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
  </div>

  <?php if (!empty($isGuestLookup)): ?>
    <form method="GET" action="<?= base_url('/bookings') ?>" class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 mb-6">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <div>
          <label for="lookupCode" class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mã đơn thuê')) ?></label>
          <input id="lookupCode" type="text" name="code" required value="<?= e($lookupCode ?? '') ?>"
                 placeholder="VC2026001"
                 class="w-full h-11 px-3 rounded-xl border border-slate-200 text-sm uppercase focus:border-emerald-500 outline-none" />
        </div>
        <div>
          <label for="lookupPhone" class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Số điện thoại đặt xe')) ?></label>
          <input id="lookupPhone" type="text" name="phone" required value="<?= e($lookupPhone ?? '') ?>"
                 placeholder="0912345678"
                 class="w-full h-11 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 outline-none" />
        </div>
        <button type="submit" class="h-11 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
          <i class="fa-solid fa-magnifying-glass mr-1.5"></i> <?= e(t('Tra cứu đơn')) ?>
        </button>
      </div>
      <?php if (!empty($lookupError)): ?>
        <p class="mt-3 text-xs font-semibold text-rose-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?= e(t($lookupError)) ?></p>
      <?php endif; ?>
    </form>
  <?php endif; ?>

  <?php if (empty($bookings)): ?>
    <?php if (empty($isGuestLookup)): ?>
      <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center text-slate-500">
        <?= e(t('Chưa có đơn đặt xe nào trên hệ thống.')) ?>
      </div>
    <?php elseif (empty($hasLookupSubmitted)): ?>
      <div class="bg-white p-10 rounded-2xl border border-dashed border-slate-200 text-center text-slate-500 text-sm">
        <?= e(t('Ví dụ tra cứu nhanh: nhập mã đơn (như VC2026001) và số điện thoại bạn đã dùng khi đặt xe.')) ?>
      </div>
    <?php endif; ?>
  <?php else: ?>
    <div class="space-y-4">
      <?php foreach ($bookings as $b): ?>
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
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-bold">#<?= e($b['booking_code']) ?></span>
                <?= status_badge($b['status'], true) ?>
                <?= status_badge($b['payment_status'] ?? 'unpaid', true) ?>
                <?php if (!empty($b['refund_status'])): ?>
                  <?= refund_status_badge($b['refund_status']) ?>
                <?php endif; ?>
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
            <?php if (empty($isGuestLookup)): ?>
              <div class="flex flex-wrap gap-2 mt-2 justify-end">
                <a href="<?= base_url('/bookings/detail?id=' . (int)$b['id']) ?>" class="px-3 py-1 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50">
                  <?= e(t('Chi tiết')) ?>
                </a>
                <?php if (($b['status'] ?? '') === 'completed' && !in_array((int)$b['id'], $reviewedBookingIds ?? [], true)): ?>
                  <a href="<?= base_url('/bookings/detail?id=' . (int)$b['id'] . '#review-form') ?>" class="px-3 py-1 rounded-lg border border-amber-200 bg-amber-50 text-amber-700 text-xs font-semibold hover:bg-amber-100">
                    <i class="fa-solid fa-star mr-1"></i><?= e(t('Đánh giá xe')) ?>
                  </a>
                <?php endif; ?>
                <?php if (!empty($b['refund_status'])): ?>
                  <a href="<?= base_url('/bookings/detail?id=' . (int)$b['id'] . '#refund-section') ?>" class="px-3 py-1 rounded-lg border border-sky-200 bg-sky-50 text-sky-700 text-xs font-semibold hover:bg-sky-100">
                    <i class="fa-solid fa-rotate-left mr-1"></i><?= e(t('Theo dõi hoàn tiền')) ?>
                  </a>
                <?php elseif ((int)($b['paid_amount'] ?? 0) > 0 && in_array($b['payment_status'] ?? 'unpaid', ['deposit_paid', 'paid'], true)): ?>
                  <a href="<?= base_url('/bookings/detail?id=' . (int)$b['id'] . '#refund-section') ?>" class="px-3 py-1 rounded-lg border border-slate-300 bg-slate-50 text-slate-700 text-xs font-semibold hover:bg-slate-100">
                    <i class="fa-solid fa-rotate-left mr-1"></i><?= e(t('Yêu cầu hoàn tiền')) ?>
                  </a>
                <?php endif; ?>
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
            <?php elseif (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
              <div class="mt-2">
                <a href="<?= base_url('/login?redirect=/bookings') ?>" class="text-xs font-semibold text-emerald-700 hover:underline"><?= e(t('Đăng nhập để thanh toán / hủy đơn')) ?></a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

