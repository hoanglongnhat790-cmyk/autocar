<?php
$baseAmount = (int)$booking['price_per_day'] * (int)$booking['rental_days'];
$insurance = 95000 * (int)$booking['rental_days'];
$deliveryFee = $booking['delivery_type'] === 'delivery' ? 100000 : 0;
$discount = (int)$booking['discount_amount'];
$customerDisplay = $booking['linked_customer_name'] ?: $booking['customer_name'];
$paidAmount = (int)($booking['paid_amount'] ?? 0);
$paymentBalance = max(0, (int)$booking['total_amount'] - $paidAmount);
$paymentMethod = (string)($booking['payment_method'] ?? 'momo');
$onlineGateway = in_array($paymentMethod, ['momo', 'sepay'], true)
    ? $paymentMethod
    : strtolower((string)env_value('PAYMENT_PROVIDER', 'momo'));
$onlineGatewayLabel = $onlineGateway === 'sepay' ? 'SePay' : 'MoMo';
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div class="flex items-center gap-3">
    <a href="<?= base_url('/admin/bookings') ?>" class="no-print w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-zinc-900 flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></a>
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900">Chi tiết đơn #<?= e($booking['booking_code']) ?></h2>
      <p class="text-sm text-slate-500 mt-0.5">Tạo ngày <?= format_date($booking['created_at']) ?> • <?= status_badge($booking['status']) ?></p>
    </div>
  </div>
  <div class="flex flex-wrap gap-2 no-print">
    <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">
      <i class="fa-solid fa-print mr-1"></i> In hóa đơn / Đơn thuê
    </button>
    <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
      <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
        <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
           target="_blank" rel="noopener noreferrer"
           class="px-4 py-2.5 rounded-xl bg-sky-600 text-white text-sm font-bold hover:bg-sky-700 inline-flex items-center gap-1.5">
          <i class="fa-solid fa-route"></i> Bắt đầu giao xe
        </a>
      <?php else: ?>
        <span class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-500 text-sm font-semibold inline-flex items-center gap-1.5">
          <i class="fa-solid fa-location-crosshairs"></i> Chưa có tọa độ giao xe
        </span>
      <?php endif; ?>
    <?php endif; ?>
    <?php if (in_array($booking['status'], ['confirmed', 'in_rental', 'completed'], true)): ?>
      <a href="<?= base_url('/admin/bookings/inspection?booking_id=' . (int)$booking['id']) ?>" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Biên bản bàn giao</a>
    <?php endif; ?>
    <a href="<?= base_url('/admin/customers') ?>" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">Danh sách khách hàng</a>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <div class="xl:col-span-2 space-y-6">
    <!-- Xe thuê + thông tin chuyến -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-6 flex flex-col sm:flex-row gap-5">
        <img src="<?= e(media_url($booking['car_image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($booking['car_name']) ?>" class="w-full sm:w-52 h-36 rounded-xl object-cover bg-slate-100" />
        <div class="flex-1">
          <p class="text-[11px] font-bold uppercase text-slate-400">Xe được thuê</p>
          <a href="<?= base_url('/admin/cars/detail?id=' . (int)$booking['car_id']) ?>" class="text-xl font-extrabold text-slate-900 hover:text-emerald-600"><?= e($booking['car_name']) ?></a>
          <div class="flex flex-wrap gap-2 mt-2">
            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold font-mono"><?= e($booking['plate_number'] ?: '—') ?></span>
            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">Màu: <?= e($booking['color'] ?: '—') ?></span>
            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold"><?= e($booking['car_district']) ?></span>
          </div>
          <p class="text-sm text-slate-500 mt-3"><i class="fa-solid fa-tag mr-1"></i> Đơn giá: <strong class="text-slate-800"><?= format_vnd((int)$booking['price_per_day']) ?>/ngày</strong></p>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 px-6 pb-6">
        <?php
        $tripInfo = [
            ['Nhận xe', format_date($booking['pickup_date']), 'fa-circle-play'],
            ['Trả xe', format_date($booking['return_date']), 'fa-circle-check'],
            ['Số ngày', (int)$booking['rental_days'] . ' ngày', 'fa-calendar-days'],
            ['Hình thức', $booking['delivery_type'] === 'delivery' ? 'Giao tận nơi' : 'Nhận tại xe', 'fa-truck'],
        ];
        foreach ($tripInfo as [$label, $value, $icon]): ?>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid <?= e($icon) ?> mr-1"></i><?= e($label) ?></p>
            <p class="font-bold text-slate-900 text-sm mt-1"><?= e($value) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Khách hàng -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <div class="flex items-center justify-between mb-5">
        <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-user text-emerald-600 mr-2"></i> Thông tin khách thuê</h3>
        <?php if (!empty($booking['linked_customer_id'])): ?>
          <a href="<?= base_url('/admin/customers/detail?id=' . (int)$booking['linked_customer_id']) ?>" class="text-xs font-bold text-emerald-600 hover:underline">Xem hồ sơ <i class="fa-solid fa-arrow-right"></i></a>
        <?php endif; ?>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php
        $customerInfo = [
            ['Họ và tên', $customerDisplay],
            ['Số điện thoại', $booking['customer_phone']],
            ['Bằng lái xe (lúc đặt)', $booking['driver_license']],
            ['Email (hồ sơ)', $booking['linked_customer_email'] ?: '—'],
            ['CCCD (hồ sơ)', $booking['identity_number'] ?: '—'],
            ['Bằng lái (hồ sơ)', $booking['linked_driver_license'] ?: '—'],
        ];
        foreach ($customerInfo as [$label, $value]): ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-[11px] font-bold uppercase text-slate-400"><?= e($label) ?></p>
            <p class="font-bold text-slate-900 text-sm mt-1 break-all"><?= e($value) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($booking['notes'])): ?>
        <p class="mt-4 p-3 rounded-xl bg-amber-50 text-amber-800 text-xs font-semibold"><i class="fa-solid fa-note-sticky mr-1"></i><?= e($booking['notes']) ?></p>
      <?php endif; ?>
      <?php if (($booking['face_verification_status'] ?? '') === 'skipped'): ?>
        <p class="mt-4 p-3 rounded-xl bg-sky-50 text-sky-800 text-xs font-semibold">
          Khách đã chọn bỏ qua bước xác minh khuôn mặt. Không cần nhân viên xác minh khuôn mặt; đơn được xử lý theo quy trình đặt xe bình thường.
        </p>
      <?php elseif (($booking['face_verification_status'] ?? '') === 'reviewed'): ?>
        <p class="mt-4 p-3 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold">
          Nhân viên đã xác nhận kiểm tra giấy tờ cho trường hợp bỏ qua xác minh khuôn mặt.
        </p>
      <?php endif; ?>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Lịch sử trạng thái -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-5"><i class="fa-solid fa-clock-rotate-left text-sky-600 mr-2"></i> Lịch sử cập nhật trạng thái</h3>
      <?php if (!$logs): ?>
        <p class="text-sm text-slate-400">Chưa có lịch sử thay đổi.</p>
      <?php else: ?>
        <ol class="relative border-l-2 border-slate-100 ml-2 space-y-5">
          <?php foreach ($logs as $log): ?>
            <li class="pl-6 relative">
              <span class="absolute -left-[7px] top-1 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white shadow"></span>
              <div class="flex flex-wrap items-center gap-2">
                <?php if (!empty($log['from_status'])): ?>
                  <span class="text-xs text-slate-400"><?= e($log['from_status']) ?></span><i class="fa-solid fa-arrow-right text-slate-300 text-[10px]"></i>
                <?php endif; ?>
                <?= status_badge($log['to_status']) ?>
                <span class="text-[11px] text-slate-400">bởi <strong><?= e($log['changed_by']) ?></strong> • <?= format_date($log['changed_at']) ?></span>
              </div>
              <?php if (!empty($log['note'])): ?>
                <p class="text-xs text-slate-600 mt-1.5"><?= e($log['note']) ?></p>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <!-- Sidebar -->
  <div class="space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-wallet text-emerald-600 mr-2"></i> Thanh toán</h3>
      <p class="text-xs text-slate-500 mb-5">Tổng đơn đã bao gồm bảo hiểm & phí giao xe.</p>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Tiền thuê (<?= (int)$booking['rental_days'] ?> ngày)</span><strong><?= format_vnd($baseAmount) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Bảo hiểm</span><strong><?= format_vnd($insurance) ?></strong></div>
        <?php if ($deliveryFee): ?>
          <div class="flex justify-between"><span class="text-slate-500">Phí giao xe</span><strong><?= format_vnd($deliveryFee) ?></strong></div>
        <?php endif; ?>
        <?php if ($discount): ?>
          <div class="flex justify-between text-emerald-600"><span>Giảm giá <?= e($booking['promo_code']) ?></span><strong>-<?= format_vnd($discount) ?></strong></div>
        <?php endif; ?>
      </div>
      <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center">
        <span class="font-bold text-slate-700">Tổng cộng</span>
        <span class="text-xl font-extrabold text-emerald-600"><?= format_vnd((int)$booking['total_amount']) ?></span>
      </div>
      <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs">
        <div class="flex justify-between gap-3">
          <span class="text-slate-500">Phương thức</span>
          <strong class="text-right"><?= $paymentMethod === 'cash' ? 'Tiền mặt (cọc ' . $onlineGatewayLabel . ' 20%)' : ($onlineGatewayLabel . (($booking['payment_plan'] ?? 'full') === 'deposit' ? ' (cọc 20%)' : ' (toàn bộ)')) ?></strong>
        </div>
        <div class="flex justify-between gap-3">
          <span class="text-slate-500">Trạng thái thanh toán</span>
          <?= status_badge($booking['payment_status'] ?? 'unpaid') ?>
        </div>
        <div class="flex justify-between gap-3">
          <span class="text-slate-500">Đã thanh toán</span>
          <strong><?= format_vnd($paidAmount) ?></strong>
        </div>
        <div class="flex justify-between gap-3">
          <span class="text-slate-500">Còn phải thu</span>
          <strong><?= format_vnd($paymentBalance) ?></strong>
        </div>
      </div>
      <?php if ($paymentMethod === 'cash' && ($booking['payment_status'] ?? 'unpaid') === 'deposit_paid'
          && $paymentBalance > 0 && in_array($booking['status'], ['in_rental', 'completed'], true)): ?>
        <form method="POST" action="<?= base_url('/admin/bookings/cash-balance') ?>" class="mt-4">
          <?= csrf_field() ?>
          <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
          <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
            Đã nhận <?= format_vnd($paymentBalance) ?> tiền mặt
          </button>
        </form>
      <?php endif; ?>
      <div class="mt-5 border-t border-slate-100 pt-4">
        <h4 class="text-sm font-extrabold text-slate-800 mb-3">Lịch sử giao dịch</h4>
        <?php if (!$payments): ?>
          <p class="text-xs text-slate-400">Chưa có giao dịch được ghi nhận.</p>
        <?php else: ?>
          <div class="space-y-3">
            <?php foreach ($payments as $payment): ?>
              <?php
                $gatewayLabel = match ($payment['gateway']) {
                    'sepay' => 'SePay',
                    'momo' => 'MoMo',
                    'cash' => 'Tiền mặt',
                    'demo' => 'Giao dịch demo cũ',
                    default => (string)$payment['gateway']
                };
              ?>
              <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <strong class="text-slate-800"><?= e($gatewayLabel) ?> • <?= format_vnd((int)$payment['amount']) ?></strong>
                  <?= status_badge($payment['status']) ?>
                </div>
                <p class="mt-1 break-all text-slate-500">Mã giao dịch: <?= e((string)$payment['gateway_transaction_id']) ?></p>
                <?php if (!empty($payment['gateway_reference'])): ?>
                  <p class="mt-1 break-all text-slate-500">Mã tham chiếu: <?= e((string)$payment['gateway_reference']) ?></p>
                <?php endif; ?>
                <?php if (!empty($payment['transfer_content'])): ?>
                  <p class="mt-1 break-all font-mono text-slate-500">Nội dung: <?= e((string)$payment['transfer_content']) ?></p>
                <?php endif; ?>
                <p class="mt-1 text-slate-400"><?= format_date($payment['paid_at'] ?: $payment['created_at']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Cập nhật trạng thái -->
    <section class="bg-slate-900 rounded-2xl p-6 text-white shadow-sm">
      <h3 class="font-extrabold mb-1"><i class="fa-solid fa-arrows-rotate text-emerald-400 mr-2"></i> Cập nhật trạng thái</h3>
      <p class="text-xs text-slate-400 mb-5">Mỗi thay đổi sẽ được ghi vào lịch sử đơn hàng.</p>
      <form method="POST" action="<?= base_url('/admin/bookings/status') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>" />
        <input type="hidden" name="from_detail" value="1" />
        <div>
          <label class="block text-xs font-bold text-slate-300 mb-1.5">Trạng thái mới</label>
          <?php
            $allowedStatuses = [
                'pending' => ['pending' => 'Chờ xác nhận', 'confirmed' => 'Xác nhận đơn', 'rejected' => 'Từ chối', 'cancelled' => 'Hủy đơn'],
                'confirmed' => ['confirmed' => 'Đã xác nhận', 'in_rental' => 'Bắt đầu bàn giao / đang thuê', 'cancelled' => 'Hủy đơn'],
                'in_rental' => ['in_rental' => 'Đang thuê', 'completed' => 'Hoàn thành'],
                'completed' => ['completed' => 'Đã hoàn thành'],
                'cancelled' => ['cancelled' => 'Đã hủy'],
                'rejected' => ['rejected' => 'Đã từ chối']
            ][$booking['status']] ?? [];
          ?>
          <select name="status" class="w-full h-11 px-3 rounded-xl bg-white text-slate-900 text-sm font-bold">
            <?php foreach ($allowedStatuses as $value => $label): ?>
              <option value="<?= e($value) ?>"><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (in_array($booking['status'], ['confirmed', 'in_rental'], true)): ?>
            <p class="text-[11px] text-slate-400 mt-2">Muốn hoàn thành đơn, cần lập biên bản bàn giao/nhận xe trước.</p>
          <?php endif; ?>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-300 mb-1.5">Ghi chú (tùy chọn)</label>
          <textarea name="note" rows="3" placeholder="VD: Khách đã nhận xe, bàn giao đầy đủ giấy tờ..." class="w-full p-3 rounded-xl bg-white text-slate-900 text-sm"></textarea>
        </div>
        <button type="submit" class="w-full h-11 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm">
          <i class="fa-solid fa-check mr-1"></i> Lưu trạng thái
        </button>
      </form>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-circle-info text-sky-600 mr-2"></i> Thông tin đơn</h3>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Mã đơn</span><strong class="font-mono"><?= e($booking['booking_code']) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Mã giảm giá</span><strong><?= e($booking['promo_code'] ?: '—') ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Ngày tạo</span><strong class="text-xs"><?= format_date($booking['created_at']) ?></strong></div>
      </div>
      <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
        <div class="mx-6 mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-xs space-y-1">
            <p class="font-extrabold text-sky-900"><i class="fa-solid fa-location-dot mr-1.5"></i>Vị trí giao xe đã xác nhận (Hà Nội)</p>
            <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
              <p class="text-sky-800">Tọa độ: <strong class="font-mono"><?= e((string)$booking['delivery_lat']) ?>, <?= e((string)$booking['delivery_lng']) ?></strong></p>
              <?php if (!empty($booking['delivery_address'])): ?>
                <p class="text-sky-700">Địa chỉ tham chiếu: <?= e($booking['delivery_address']) ?></p>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-amber-700 font-semibold">Đơn này chưa có tọa độ giao xe từ bản đồ.</p>
            <?php endif; ?>
          </div>
          <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
              <i class="fa-solid fa-route"></i> Bắt đầu giao xe (Google Maps)
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>
