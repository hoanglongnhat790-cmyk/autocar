<?php
$specs = [
    ['Số ghế', (int)$car['seats'] . ' chỗ', 'fa-users'],
    ['Hộp số', $car['transmission'], 'fa-gears'],
    ['Nhiên liệu', $car['fuel'], 'fa-gas-pump'],
    ['Tiêu hao', $car['consumption'] ?: '—', 'fa-gauge'],
    ['Năm sản xuất', (int)$car['model_year'], 'fa-calendar'],
    ['Số km đã đi', number_format((int)$car['odometer']) . ' km', 'fa-road'],
];
$documents = [
    ['Biển số xe', $car['plate_number'] ?: '—', 'fa-id-card'],
    ['Loại biển số', ['white' => 'Biển trắng - Cá nhân', 'yellow' => 'Biển vàng - Kinh doanh vận tải', 'blue' => 'Biển xanh - Cơ quan nhà nước', 'red' => 'Biển đỏ - Quân đội'][$car['plate_type'] ?? 'white'] ?? 'Biển trắng - Cá nhân', 'fa-id-card'],
    ['Màu xe', $car['color'] ?: '—', 'fa-palette'],
    ['Số VIN', $car['vin'] ?: '—', 'fa-barcode'],
    ['Hạn đăng kiểm', format_date($car['registration_expiry'], 'd/m/Y'), 'fa-file-check'],
    ['Hạn bảo hiểm', format_date($car['insurance_expiry'], 'd/m/Y'), 'fa-shield-heart'],
    ['Đánh giá', (float)$car['rating'] . ' / 5 (' . (int)$car['trips'] . ' chuyến)', 'fa-star'],
];
$colorHex = ($colorHexMap ?? [])[$car['color'] ?? ''] ?? '';
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div class="flex items-center gap-3">
    <a href="<?= base_url('/admin/cars') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 flex items-center justify-center">
      <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900">Chi tiết xe #<?= (int)$car['id'] ?></h2>
      <p class="text-sm text-slate-500 mt-0.5">Thông tin xe, giấy tờ và lịch sử cho thuê.</p>
    </div>
  </div>
  <div class="flex gap-2">
    <a href="<?= base_url('/admin/cars/edit?id=' . (int)$car['id']) ?>" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600">
      <i class="fa-solid fa-pen mr-1"></i> Sửa xe
    </a>
    <form method="POST" action="<?= base_url('/admin/cars/delete') ?>" data-confirm="Xóa xe &quot;<?= e($car['name']) ?>&quot;?">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
      <button type="submit" class="px-4 py-2.5 rounded-xl bg-white border border-rose-200 text-rose-600 text-sm font-bold hover:bg-rose-50">
        <i class="fa-solid fa-trash mr-1"></i> Xóa
      </button>
    </form>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <div class="xl:col-span-2 space-y-6">
    <?php
    $activeBooking = $car['active_booking'] ?? null;
    $rentalState = $car['rental_state'] ?? 'idle';
    $timeHint = $activeBooking ? rental_time_hint($activeBooking['pickup_date'], $activeBooking['return_date'], $rentalState) : '';
    ?>

    <?php if ($car['status'] === 'maintenance'): ?>
      <section class="bg-amber-50 border border-amber-200 rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <?= rental_state_badge('maintenance') ?>
            <?php if (!empty($car['maintenance_end'])): ?>
              <span class="text-xs font-bold text-amber-800">Dự kiến xong: <?= format_date($car['maintenance_end'], 'd/m/Y') ?></span>
            <?php endif; ?>
          </div>
          <h3 class="font-extrabold text-amber-950 text-base">Xe đang tạm ngừng cho thuê để bảo dưỡng</h3>
          <p class="text-xs text-amber-800 mt-1">
            <strong>Hạng mục:</strong> <?= e(!empty($car['maintenance_note']) ? $car['maintenance_note'] : 'Bảo dưỡng định kỳ / kiểm tra kỹ thuật') ?>
            <?php if (!empty($car['maintenance_start'])): ?>
              • <strong>Bắt đầu:</strong> <?= format_date($car['maintenance_start'], 'd/m/Y') ?>
            <?php endif; ?>
          </p>
        </div>
        <form method="POST" action="<?= base_url('/admin/cars/status') ?>" data-confirm="Xác nhận xe đã bảo dưỡng xong và sẵn sàng cho thuê?">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
          <input type="hidden" name="status" value="available" />
          <input type="hidden" name="redirect_to" value="/admin/cars/detail?id=<?= (int)$car['id'] ?>" />
          <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold whitespace-nowrap shadow-sm">
            <i class="fa-solid fa-check mr-1"></i> Hoàn tất bảo dưỡng
          </button>
        </form>
      </section>
    <?php endif; ?>

    <?php if ($activeBooking): ?>
      <section class="bg-white border border-sky-200 rounded-2xl p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
          <div class="flex flex-wrap items-center gap-2">
            <?= rental_state_badge($rentalState) ?>
            <?php if ($timeHint !== ''): ?>
              <span class="text-xs font-bold <?= $rentalState === 'overdue' ? 'text-rose-600' : 'text-sky-700' ?>"><?= e($timeHint) ?></span>
            <?php endif; ?>
            <?php if (($car['active_bookings_count'] ?? 0) > 1): ?>
              <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">+<?= (int)$car['active_bookings_count'] - 1 ?> đơn đang mở khác</span>
            <?php endif; ?>
          </div>
          <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$activeBooking['id']) ?>" class="text-xs font-bold text-emerald-600 hover:underline">
            Xem đơn #<?= e($activeBooking['booking_code']) ?> <i class="fa-solid fa-arrow-right ml-1"></i>
          </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-slate-400 font-bold uppercase text-[10px]">Khách đang thuê</p>
            <p class="font-bold text-slate-900 mt-1"><?= e($activeBooking['linked_customer_name'] ?: $activeBooking['customer_name']) ?></p>
            <p class="text-slate-500 mt-0.5"><?= e($activeBooking['customer_phone']) ?></p>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-slate-400 font-bold uppercase text-[10px]">Thời gian nhận → trả</p>
            <p class="font-bold text-slate-900 mt-1"><?= format_date($activeBooking['pickup_date']) ?></p>
            <p class="text-slate-500 mt-0.5">→ <?= format_date($activeBooking['return_date']) ?></p>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-slate-400 font-bold uppercase text-[10px]">Tổng giá trị đơn</p>
            <p class="font-extrabold text-emerald-600 text-sm mt-1"><?= format_vnd((int)$activeBooking['total_amount']) ?></p>
            <p class="text-slate-500 mt-0.5"><?= (int)$activeBooking['rental_days'] ?> ngày • <?= $activeBooking['delivery_type'] === 'delivery' ? 'Giao tận nơi' : 'Nhận tại xe' ?></p>
          </div>
        </div>
      </section>
    <?php elseif ($car['status'] === 'rented'): ?>
      <section class="bg-sky-50 border border-sky-200 rounded-2xl p-4 text-xs text-sky-800 font-semibold flex items-center justify-between gap-3">
        <span><i class="fa-solid fa-key mr-2"></i>Xe đang được đánh dấu <strong>Đang thuê (thủ công)</strong> nhưng chưa có đơn đặt xe đang mở gắn với xe này.</span>
        <form method="POST" action="<?= base_url('/admin/cars/status') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
          <input type="hidden" name="status" value="available" />
          <input type="hidden" name="redirect_to" value="/admin/cars/detail?id=<?= (int)$car['id'] ?>" />
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-white border border-sky-200 text-sky-700 font-bold hover:bg-sky-100">Trả về sẵn sàng</button>
        </form>
      </section>
    <?php endif; ?>

    <!-- Ảnh + tiêu đề -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <img src="<?= e(media_url($car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($car['name']) ?>" class="w-full h-72 object-cover bg-slate-100" />
      <div class="p-6">
        <div class="flex flex-wrap items-center gap-2 mb-3">
          <?= status_badge($car['status']) ?>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold"><?= e($car['brand']) ?> • <?= e($car['category']) ?></span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900"><?= e($car['name']) ?></h1>
        <p class="text-sm text-slate-500 mt-1"><i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i><?= e($car['district']) ?> • Chủ xe: <strong><?= e($car['host_name']) ?></strong></p>
        <p class="text-sm text-slate-600 leading-relaxed mt-4"><?= e($car['description'] ?: 'Chưa có mô tả chi tiết.') ?></p>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6">
          <?php foreach ($specs as [$label, $value, $icon]): ?>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
              <p class="text-[11px] text-slate-500"><i class="fa-solid <?= e($icon) ?> mr-1 text-emerald-600"></i><?= e($label) ?></p>
              <p class="font-bold text-slate-900 text-sm mt-1"><?= e($value) ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($car['features'])): ?>
          <div class="mt-6">
            <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">Tính năng tiện nghi</h3>
            <div class="flex flex-wrap gap-2">
              <?php foreach (explode(',', $car['features']) as $feature): ?>
                <?php if (trim($feature)): ?>
                  <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold"><i class="fa-solid fa-check mr-1"></i><?= e(trim($feature)) ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-5">
        <div>
          <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-palette text-emerald-600 mr-2"></i> Phiên bản màu & biển số</h3>
          <p class="text-xs text-slate-500 mt-1">Mỗi phiên bản có biển số riêng; xe đã xuất hiện trong đơn chỉ có thể tắt, không thể xóa.</p>
        </div>
      </div>

      <form method="POST" action="<?= base_url('/admin/cars/variants/store') ?>" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-4 mb-5 rounded-xl bg-slate-50 border border-slate-200">
        <?= csrf_field() ?>
        <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
        <label class="text-xs font-bold text-slate-600">Màu
          <input name="color" maxlength="50" required placeholder="Ví dụ: Trắng ngọc trai" class="mt-1 w-full h-10 px-3 rounded-lg border border-slate-200 text-sm" />
        </label>
        <label class="text-xs font-bold text-slate-600">Biển số
          <input name="plate_number" maxlength="20" placeholder="30A-12345" class="mt-1 w-full h-10 px-3 rounded-lg border border-slate-200 text-sm font-mono" />
        </label>
        <label class="text-xs font-bold text-slate-600">Loại biển
          <select name="plate_type" class="mt-1 w-full h-10 px-3 rounded-lg border border-slate-200 text-sm">
            <option value="white">Biển trắng</option><option value="yellow">Biển vàng</option>
            <option value="blue">Biển xanh</option><option value="red">Biển đỏ</option>
          </select>
        </label>
        <label class="text-xs font-bold text-slate-600">Ảnh riêng (tùy chọn)
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full text-xs" />
        </label>
        <div class="flex items-end">
          <button type="submit" class="w-full h-10 rounded-lg bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Thêm phiên bản</button>
        </div>
      </form>

      <?php if (empty($variants)): ?>
        <p class="py-6 text-center text-sm text-slate-400">Xe chưa có phiên bản màu/biển số.</p>
      <?php else: ?>
        <div class="space-y-3">
          <?php foreach ($variants as $variant): ?>
            <div class="grid grid-cols-1 lg:grid-cols-[112px_1fr_auto] gap-4 p-4 rounded-xl border border-slate-200">
              <img src="<?= e(media_url($variant['image'] ?: $car['image'])) ?>" alt="<?= e($variant['color']) ?>" class="w-full lg:w-28 h-20 rounded-lg object-cover bg-slate-100" />
              <form id="variant-form-<?= (int)$variant['id'] ?>" method="POST" action="<?= base_url('/admin/cars/variants/update') ?>" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <?= csrf_field() ?>
                <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
                <input type="hidden" name="variant_id" value="<?= (int)$variant['id'] ?>" />
                <label class="text-xs font-bold text-slate-600">Màu
                  <input name="color" maxlength="50" required value="<?= e($variant['color']) ?>" class="mt-1 w-full h-9 px-2.5 rounded-lg border border-slate-200 text-sm" />
                </label>
                <label class="text-xs font-bold text-slate-600">Biển số
                  <input name="plate_number" maxlength="20" value="<?= e($variant['plate_number'] ?? '') ?>" class="mt-1 w-full h-9 px-2.5 rounded-lg border border-slate-200 text-sm font-mono" />
                </label>
                <label class="text-xs font-bold text-slate-600">Loại biển
                  <select name="plate_type" class="mt-1 w-full h-9 px-2 rounded-lg border border-slate-200 text-sm">
                    <?php foreach (['white' => 'Trắng', 'yellow' => 'Vàng', 'blue' => 'Xanh', 'red' => 'Đỏ'] as $type => $label): ?>
                      <option value="<?= e($type) ?>" <?= $variant['plate_type'] === $type ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                  </select>
                </label>
                <label class="text-xs font-bold text-slate-600">Thay ảnh riêng
                  <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full text-xs" />
                </label>
                <input type="hidden" name="is_active" value="0" />
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 sm:col-span-2 lg:col-span-4">
                  <input type="checkbox" name="is_active" value="1" <?= (int)$variant['is_active'] === 1 ? 'checked' : '' ?> class="rounded border-slate-300 text-emerald-600" />
                  Đang cho phép khách chọn
                </label>
              </form>
              <div class="flex lg:flex-col gap-2">
                <button type="submit" form="variant-form-<?= (int)$variant['id'] ?>" class="px-3 py-2 rounded-lg bg-slate-900 text-white text-xs font-bold">Lưu</button>
                <form method="POST" action="<?= base_url('/admin/cars/variants/toggle') ?>">
                  <?= csrf_field() ?><input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" /><input type="hidden" name="variant_id" value="<?= (int)$variant['id'] ?>" />
                  <button type="submit" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-bold"><?= (int)$variant['is_active'] === 1 ? 'Tắt' : 'Bật' ?></button>
                </form>
                <form method="POST" action="<?= base_url('/admin/cars/variants/delete') ?>" data-confirm="Xóa phiên bản màu <?= e($variant['color']) ?>?">
                  <?= csrf_field() ?><input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" /><input type="hidden" name="variant_id" value="<?= (int)$variant['id'] ?>" />
                  <button type="submit" class="px-3 py-2 rounded-lg bg-rose-50 text-rose-700 text-xs font-bold">Xóa</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Giấy tờ xe -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-file-lines text-sky-600 mr-2"></i> Giấy tờ xe</h3>
      <p class="text-xs text-slate-500 mb-5">Thông tin đối chiếu khi bàn giao xe cho khách thuê.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php foreach ($documents as [$label, $value, $icon]): ?>
          <div class="p-4 rounded-xl border border-slate-200">
            <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid <?= e($icon) ?> mr-1"></i><?= e($label) ?></p>
            <p class="font-bold text-slate-900 text-sm mt-1.5 break-all flex items-center gap-2">
              <?php if ($label === 'Màu xe' && $colorHex !== ''): ?>
                <span class="w-3.5 h-3.5 rounded-full border border-slate-300 shrink-0" style="background-color: <?= e($colorHex) ?>"></span>
              <?php endif; ?>
              <span><?= e($value) ?></span>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Ảnh đăng ký xe</p>
          <?php if (!empty($car['registration_image'])): ?>
            <a href="<?= e($car['registration_image']) ?>" target="_blank" rel="noopener">
              <img src="<?= e($car['registration_image']) ?>" class="doc-thumb hover:opacity-80" alt="Đăng ký xe" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="Đăng ký xe" />
          <?php endif; ?>
        </div>
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Ảnh bảo hiểm</p>
          <?php if (!empty($car['insurance_image'])): ?>
            <a href="<?= e($car['insurance_image']) ?>" target="_blank" rel="noopener">
              <img src="<?= e($car['insurance_image']) ?>" class="doc-thumb hover:opacity-80" alt="Bảo hiểm xe" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="Bảo hiểm xe" />
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Lịch sử thuê -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-6 py-5 border-b border-slate-100">
        <h3 class="font-extrabold text-slate-900">Lịch sử cho thuê <span class="text-slate-400 font-normal text-sm">(<?= count($bookings) ?>)</span></h3>
      </div>
      <div class="overflow-x-auto">
        <table class="data-table w-full text-left text-sm min-w-[640px]">
          <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
            <tr>
              <th class="px-6 py-3 font-bold">Mã đơn</th>
              <th class="px-4 py-3 font-bold">Khách hàng</th>
              <th class="px-4 py-3 font-bold">Thời gian</th>
              <th class="px-4 py-3 font-bold">Trạng thái</th>
              <th class="px-6 py-3 font-bold text-right">Tổng</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (!$bookings): ?>
              <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Xe này chưa có đơn thuê nào.</td></tr>
            <?php else: ?>
              <?php foreach ($bookings as $booking): ?>
                <tr>
                  <td class="px-6 py-3"><a href="<?= base_url('/admin/bookings/detail?id=' . (int)$booking['id']) ?>" class="font-bold text-emerald-600 hover:underline">#<?= e($booking['booking_code']) ?></a></td>
                  <td class="px-4 py-3"><?= e($booking['linked_customer_name'] ?: $booking['customer_name']) ?></td>
                  <td class="px-4 py-3 text-xs text-slate-500"><?= format_date($booking['pickup_date'], 'd/m/Y') ?> → <?= format_date($booking['return_date'], 'd/m/Y') ?></td>
                  <td class="px-4 py-3"><?= status_badge($booking['status']) ?></td>
                  <td class="px-6 py-3 text-right font-bold"><?= format_vnd((int)$booking['total_amount']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Sidebar -->
  <div class="space-y-6">
    <section class="bg-slate-900 rounded-2xl p-6 text-white shadow-sm">
      <p class="text-xs uppercase tracking-widest text-slate-400 font-bold">Giá thuê / ngày</p>
      <p class="text-3xl font-extrabold text-emerald-400 mt-2"><?= format_vnd((int)$car['price_per_day']) ?></p>
      <div class="mt-5 pt-5 border-t border-white/10 space-y-2 text-xs text-slate-300">
        <p class="flex justify-between"><span>Lượt thuê</span><strong class="text-white"><?= (int)$car['trips'] ?></strong></p>
        <p class="flex justify-between"><span>Đánh giá</span><strong class="text-amber-400"><i class="fa-solid fa-star"></i> <?= (float)$car['rating'] ?></strong></p>
        <p class="flex justify-between"><span>Ngày thêm</span><strong class="text-white"><?= format_date($car['created_at'], 'd/m/Y') ?></strong></p>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-satellite-dish text-emerald-600 mr-2"></i> Vị trí & vận hành</h3>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Tọa độ GPS</span><strong class="font-mono text-xs"><?= e($car['lat'] ? $car['lat'] . ', ' . $car['lng'] : '—') ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Tốc độ hiện tại</span><strong><?= (int)$car['speed'] ?> km/h</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Thành phố</span><strong><?= e($car['city']) ?></strong></div>
      </div>
      <a href="<?= base_url('/admin') ?>" class="mt-5 block text-center px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
        <i class="fa-solid fa-map mr-1"></i> Xem trên bản đồ
      </a>
    </section>

    <?php if ($car['status'] !== 'maintenance'): ?>
      <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-extrabold text-slate-900 mb-3"><i class="fa-solid fa-wrench text-amber-600 mr-2"></i> Chuyển sang bảo dưỡng</h3>
        <form method="POST" action="<?= base_url('/admin/cars/status') ?>" class="space-y-3">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
          <input type="hidden" name="status" value="maintenance" />
          <input type="hidden" name="redirect_to" value="/admin/cars/detail?id=<?= (int)$car['id'] ?>" />
          <div>
            <label class="block text-[11px] font-bold text-slate-500 mb-1">Hạng mục / Lý do</label>
            <input type="text" name="maintenance_note" placeholder="VD: Bảo dưỡng 20.000km, thay lốp..." class="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs" />
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="block text-[11px] font-bold text-slate-500 mb-1">Từ ngày</label>
              <input type="date" name="maintenance_start" value="<?= date('Y-m-d') ?>" class="w-full h-9 px-2 rounded-xl border border-slate-200 text-xs" />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-500 mb-1">Dự kiến xong</label>
              <input type="date" name="maintenance_end" class="w-full h-9 px-2 rounded-xl border border-slate-200 text-xs" />
            </div>
          </div>
          <button type="submit" class="w-full h-10 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold">
            <i class="fa-solid fa-screwdriver-wrench mr-1"></i> Đưa xe vào bảo dưỡng
          </button>
        </form>
      </section>
    <?php endif; ?>
  </div>
</div>
