<?php
$baseAmount = (int)$booking['price_per_day'] * (int)$booking['rental_days'];
$insurance = 95000 * (int)$booking['rental_days'];
$deliveryFee = ($booking['delivery_type'] ?? 'pickup') === 'delivery' ? 100000 : 0;
$discount = (int)($booking['discount_amount'] ?? 0);
$paidAmount = (int)($booking['paid_amount'] ?? 0);
$remainingAmount = max(0, (int)$booking['total_amount'] - $paidAmount);
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6 no-print">
    <a href="<?= base_url('/bookings') ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-600">
      <i class="fa-solid fa-arrow-left"></i> <?= e(t('Quay lại danh sách chuyến')) ?>
    </a>
    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50">
      <i class="fa-solid fa-print mr-1.5"></i> <?= e(t('In đơn thuê / Hóa đơn')) ?>
    </button>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
      <div>
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">VietCar · <?= e(t('Phiếu xác nhận thuê xe')) ?></span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1">#<?= e($booking['booking_code']) ?></h1>
        <p class="text-xs text-slate-500 mt-1"><?= e(t('Ngày tạo:')) ?> <?= format_date($booking['created_at']) ?></p>
      </div>
      <div class="flex flex-wrap gap-2">
        <?= status_badge($booking['status'], true) ?>
        <?= status_badge($booking['payment_status'] ?? 'unpaid', true) ?>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-5 border-b border-slate-100">
      <div class="flex gap-4">
        <img src="<?= e(media_url($booking['car_image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($booking['car_name']) ?>" class="w-28 h-24 rounded-xl object-cover shrink-0 bg-slate-100" />
        <div class="text-sm">
          <p class="font-extrabold text-slate-900"><?= e($booking['car_name']) ?></p>
          <p class="text-xs text-slate-500 mt-1"><?= e(t('Phiên bản:')) ?> <strong><?= e($booking['color'] ?: '—') ?></strong></p>
          <p class="text-xs text-slate-500"><?= e(t('Biển số:')) ?> <strong class="font-mono"><?= e($booking['plate_number'] ?: '—') ?></strong></p>
          <p class="text-xs text-slate-500"><?= e(t('Khu vực:')) ?> <?= e($booking['car_district'] ?? '—') ?></p>
        </div>
      </div>

      <div class="text-xs space-y-2 bg-slate-50 p-4 rounded-xl border border-slate-100">
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Nhận xe:')) ?></span><strong><?= format_date($booking['pickup_date']) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Trả xe:')) ?></span><strong><?= format_date($booking['return_date']) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Thời lượng:')) ?></span><strong><?= (int)$booking['rental_days'] ?> <?= e(t('ngày')) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Hình thức:')) ?></span><strong><?= ($booking['delivery_type'] ?? 'pickup') === 'delivery' ? e(t('Giao tận nơi')) : e(t('Nhận tại điểm xe')) ?></strong></div>
      </div>
    </div>

    <div class="pt-5 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
      <div class="space-y-1.5">
        <p class="font-extrabold text-sm text-slate-900 mb-2"><?= e(t('Chi phí chuyến đi')) ?></p>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Tiền thuê xe:')) ?></span><span><?= format_display_currency($baseAmount) ?></span></div>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Bảo hiểm chuyến đi:')) ?></span><span><?= format_display_currency($insurance) ?></span></div>
        <div class="flex justify-between"><span class="text-slate-500"><?= e(t('Phí giao nhận:')) ?></span><span><?= format_display_currency($deliveryFee) ?></span></div>
        <?php if ($discount > 0): ?>
          <div class="flex justify-between text-emerald-700"><span><?= e(t('Giảm giá')) ?> (<?= e($booking['promo_code']) ?>):</span><span>-<?= format_display_currency($discount) ?></span></div>
        <?php endif; ?>
        <div class="flex justify-between pt-2 border-t border-slate-100 text-sm font-extrabold text-slate-900">
          <span><?= e(t('Tổng tiền:')) ?></span>
          <span class="text-emerald-600"><?= format_display_currency((int)$booking['total_amount']) ?></span>
        </div>
        <div class="flex justify-between text-slate-600"><span><?= e(t('Đã thanh toán:')) ?></span><strong><?= format_display_currency($paidAmount) ?></strong></div>
        <div class="flex justify-between text-slate-600"><span><?= e(t('Còn lại:')) ?></span><strong><?= format_display_currency($remainingAmount) ?></strong></div>
      </div>

      <div>
        <p class="font-extrabold text-sm text-slate-900 mb-2"><?= e(t('Biên bản bàn giao & Lịch sử')) ?></p>
        <?php if (!empty($inspection)): ?>
          <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 mb-3">
            <p class="font-bold"><?= e(t('Tình trạng xe:')) ?> <?= e($inspection['car_condition']) ?> • ODO: <?= number_format((int)$inspection['odometer']) ?> km</p>
            <?php if (!empty($inspection['fuel_level'])): ?>
              <p><?= e(t('Nhiên liệu:')) ?> <?= e($inspection['fuel_level']) ?></p>
            <?php endif; ?>
            <?php if (!empty($inspection['notes'])): ?>
              <p class="mt-1"><?= e($inspection['notes']) ?></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($logs)): ?>
          <ul class="space-y-1.5 text-slate-600">
            <?php foreach ($logs as $log): ?>
              <li>• <strong><?= e($log['to_status']) ?></strong> (<?= format_date($log['changed_at']) ?>): <?= e($log['note'] ?: '—') ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php
    $canShowRefundSection = $paidAmount > 0 || !empty($refundRequests);
    $canSubmitRefund = $paidAmount > 0
        && in_array($booking['payment_status'] ?? 'unpaid', ['deposit_paid', 'paid'], true)
        && empty($hasActiveRefund);
  ?>
  <?php if ($canShowRefundSection): ?>
    <section id="refund-section" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6 no-print">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
          <h2 class="text-lg font-extrabold text-slate-900"><i class="fa-solid fa-rotate-left text-emerald-600 mr-2"></i><?= e(t('Yêu cầu hoàn tiền')) ?></h2>
          <p class="text-xs text-slate-500 mt-0.5"><?= e(t('Áp dụng cho đơn đã thanh toán. Tối đa bằng số tiền đã thanh toán:')) ?> <strong><?= format_display_currency($paidAmount) ?></strong></p>
        </div>
      </div>

      <?php if (!empty($refundRequests)): ?>
        <?php $latestRefund = $refundRequests[0]; ?>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 mb-4 space-y-2 text-xs">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="font-extrabold text-slate-900">Yêu cầu #<?= (int)$latestRefund['id'] ?> • Số tiền: <?= format_display_currency((int)$latestRefund['requested_amount']) ?></span>
            <?= refund_status_badge($latestRefund['status']) ?>
          </div>
          <p class="text-slate-700"><strong>Lý do:</strong> <?= e($latestRefund['reason']) ?></p>
          <?php if (!empty($latestRefund['admin_note'])): ?>
            <p class="text-slate-700"><strong>Phản hồi từ VietCar:</strong> <?= e($latestRefund['admin_note']) ?></p>
          <?php endif; ?>
          <?php if (!empty($latestRefund['processed_by'])): ?>
            <p class="text-slate-500">Người xử lý: <strong><?= e($latestRefund['processed_by']) ?></strong><?= !empty($latestRefund['processed_at']) ? ' • ' . format_date($latestRefund['processed_at']) : '' ?></p>
          <?php endif; ?>
          <?php if (!empty($refundLogs)): ?>
            <div class="pt-2 border-t border-slate-200">
              <p class="font-bold text-slate-700 mb-1">Lịch sử xử lý:</p>
              <ul class="space-y-1 text-slate-600">
                <?php foreach ($refundLogs as $rlog): ?>
                  <li>• <strong><?= e($rlog['to_status']) ?></strong> (<?= format_date($rlog['changed_at']) ?> — <?= e($rlog['changed_by']) ?>): <?= e($rlog['note'] ?: '—') ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($canSubmitRefund): ?>
        <form method="POST" action="<?= base_url('/booking/refund') ?>" enctype="multipart/form-data" class="space-y-4 text-sm">
          <?= csrf_field() ?>
          <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Số tiền yêu cầu hoàn (VND) *</label>
              <input type="number" name="requested_amount" required min="1000" max="<?= $paidAmount ?>" value="<?= $paidAmount ?>"
                     class="w-full h-10 px-3 rounded-xl border border-slate-200 font-bold" />
              <p class="text-[11px] text-slate-400 mt-1">Tối đa <?= format_vnd($paidAmount) ?></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Ảnh QR ngân hàng nhận tiền (tùy chọn)</label>
              <input type="file" name="qr_image" accept="image/png,image/jpeg,image/webp"
                     class="w-full h-10 px-3 py-1.5 rounded-xl border border-slate-200 text-xs bg-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" />
              <p class="text-[11px] text-slate-400 mt-1">PNG, JPG, WEBP (tối đa 5MB)</p>
            </div>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">Lý do yêu cầu hoàn tiền *</label>
            <textarea name="reason" rows="3" required minlength="5" placeholder="Nhập lý do bạn muốn yêu cầu hoàn tiền..."
                      class="w-full p-3 rounded-xl border border-slate-200"></textarea>
          </div>
          <button type="submit" class="px-5 h-10 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs font-extrabold transition">
            <i class="fa-solid fa-paper-plane mr-1.5"></i> Gửi yêu cầu hoàn tiền
          </button>
        </form>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if (($booking['status'] ?? '') === 'completed'): ?>
    <section id="review-form" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm no-print">
      <h2 class="text-lg font-extrabold text-slate-900 mb-2"><?= e(t('Đánh giá trải nghiệm thuê xe')) ?></h2>
      <?php if (!empty($review)): ?>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm">
          <div class="flex items-center justify-between mb-1">
            <strong class="text-amber-900"><?= e(t('Đánh giá của bạn')) ?></strong>
            <span class="text-amber-500">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="fa-<?= $s <= (int)$review['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
              <?php endfor; ?>
            </span>
          </div>
          <p class="text-xs text-amber-900"><?= e($review['comment'] ?: 'Không có nhận xét.') ?></p>
        </div>
      <?php else: ?>
        <form method="POST" action="<?= base_url('/booking/review') ?>" class="space-y-4 text-sm">
          <?= csrf_field() ?>
          <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mức độ hài lòng (1 - 5 sao)')) ?></label>
            <select name="rating" class="h-10 px-3 rounded-xl border border-slate-200">
              <option value="5">5 ★ - Rất hài lòng</option>
              <option value="4">4 ★ - Hài lòng</option>
              <option value="3">3 ★ - Bình thường</option>
              <option value="2">2 ★ - Chưa tốt</option>
              <option value="1">1 ★ - Không hài lòng</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Nhận xét của bạn')) ?></label>
            <textarea name="comment" rows="3" placeholder="<?= e(t('Chia sẻ cảm nhận về chất lượng xe, thủ tục giao nhận...')) ?>"
                      class="w-full p-3 rounded-xl border border-slate-200"></textarea>
          </div>
          <button type="submit" class="px-6 h-10 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
            <i class="fa-solid fa-star mr-1.5"></i> <?= e(t('Gửi đánh giá')) ?>
          </button>
        </form>
      <?php endif; ?>
    </section>
  <?php endif; ?>
</div>
