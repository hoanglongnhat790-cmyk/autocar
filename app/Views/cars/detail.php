<<<<<<< HEAD
<?php
$customer = $loggedCustomer ?? null;
$prefillName = $customer['full_name'] ?? ($_SESSION['customer_name'] ?? '');
$prefillPhone = $customer['phone'] ?? '';
$prefillEmail = $customer['email'] ?? '';
$prefillAddress = $customer['address'] ?? '';
$prefillIdentity = $customer['identity_number'] ?? '';
$prefillLicense = $customer['driver_license'] ?? '';
$prefillLicenseClass = $customer['license_class'] ?? '';
$activeVariants = $variants ?? [];
$selectedVariant = $activeVariants[0] ?? null;
$heroImage = $selectedVariant['image'] ?? $car['image'];
$plateTypeLabels = [
    'white' => 'Biển trắng',
    'yellow' => 'Biển vàng',
    'blue' => 'Biển xanh',
    'red' => 'Biển đỏ',
];
?>

<?php if (!empty($bookingUnavailable)): ?>
  <div id="booking-unavailable-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="booking-unavailable-title">
    <div class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
      <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-rose-600 text-2xl">
        <i class="fa-solid fa-calendar-xmark"></i>
      </div>
      <h2 id="booking-unavailable-title" class="mt-4 text-xl font-extrabold text-slate-900"><?= e(t('Xe đã có người đặt')) ?></h2>
      <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= e($bookingUnavailable) ?></p>
      <p class="mt-2 text-sm text-slate-500"><?= e(t('Vui lòng chọn khung giờ khác hoặc tìm một xe khác.')) ?></p>
      <div class="mt-6 grid grid-cols-2 gap-3">
        <button type="button" data-close-booking-modal class="h-11 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 hover:bg-slate-50">
          <?= e(t('Chọn lịch khác')) ?>
        </button>
        <a href="<?= base_url('/') ?>" class="flex h-11 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white hover:bg-emerald-700">
          <?= e(t('Xem xe khác')) ?>
        </a>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-600 mb-6">
    <i class="fa-solid fa-arrow-left"></i> <?= e(t('Quay lại danh sách xe')) ?>
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Chi tiết xe bên trái -->
    <div class="lg:col-span-7 space-y-6">
      <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="relative mb-5">
          <img id="car-main-image" src="<?= e(media_url($heroImage, 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($car['name']) ?>" class="w-full h-80 object-cover rounded-xl bg-slate-100 transition-opacity duration-300" />
          <?php if (count($activeVariants) > 1): ?>
            <button type="button" data-variant-prev aria-label="Phiên bản trước" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 text-slate-900"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" data-variant-next aria-label="Phiên bản tiếp theo" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 text-slate-900"><i class="fa-solid fa-chevron-right"></i></button>
          <?php endif; ?>
          <div class="absolute top-3 left-3 flex gap-2">
            <?= status_badge($car['status'] ?? 'available', true) ?>
            <?php if (!empty($car['model_year'])): ?>
              <span class="px-2.5 py-1 rounded-full bg-slate-900/80 text-white text-[11px] font-bold backdrop-blur"><?= e(t('Đời ')) ?><?= (int)$car['model_year'] ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
          <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold"><?= e($car['brand']) ?> • <?= e($car['category']) ?></span>
          <span class="text-amber-500 font-bold text-sm"><i class="fa-solid fa-star"></i> <?= e($car['rating']) ?> (<?= (int)$car['trips'] ?> chuyến)</span>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900"><?= e($car['name']) ?></h1>
          <?php if ($customer): ?>
            <form method="POST" action="<?= base_url('/favorites/update') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
              <input type="hidden" name="action" value="<?= !empty($isFavorite) ? 'remove' : 'add' ?>" />
              <input type="hidden" name="return_to" value="/car/detail?id=<?= (int)$car['id'] ?>" />
              <button type="submit" class="inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-bold <?= !empty($isFavorite) ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-slate-200 bg-white text-slate-700 hover:border-rose-200 hover:text-rose-700' ?>">
                <i class="<?= !empty($isFavorite) ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                <?= e(t(!empty($isFavorite) ? 'Đã yêu thích' : 'Yêu thích')) ?>
              </button>
            </form>
          <?php else: ?>
            <a href="<?= base_url('/login?redirect=' . rawurlencode('/car/detail?id=' . (int)$car['id'])) ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 hover:text-rose-700">
              <i class="fa-regular fa-heart"></i> <?= e(t('Yêu thích')) ?>
            </a>
          <?php endif; ?>
        </div>
        <p class="text-sm text-slate-500 mb-4">
          <i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i><?= e($car['district']) ?>, <?= e($car['city']) ?>
          • <?= e(t('Chủ xe:')) ?> <strong><?= e($car['host_name']) ?></strong>
        </p>
        <p class="text-sm text-slate-700 leading-relaxed mb-6"><?= e($car['description'] ?: 'Xe được bảo dưỡng định kỳ, sạch sẽ và đầy đủ giấy tờ lưu hành hợp lệ.') ?></p>

        <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400 mb-3"><?= e(t('Thông số chi tiết xe')) ?></h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs mb-6">
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-users text-emerald-600 mr-1"></i><?= e(t('Số ghế')) ?></span>
            <strong class="text-sm text-slate-900"><?= (int)$car['seats'] ?> <?= e(t('chỗ')) ?></strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-gears text-emerald-600 mr-1"></i><?= e(t('Hộp số')) ?></span>
            <strong class="text-sm text-slate-900"><?= e(t((string)$car['transmission'])) ?></strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-gas-pump text-emerald-600 mr-1"></i><?= e(t('Nhiên liệu')) ?></span>
            <strong class="text-sm text-slate-900"><?= e(t((string)$car['fuel'])) ?></strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-gauge text-emerald-600 mr-1"></i><?= e(t('Tiêu hao')) ?></span>
            <strong class="text-sm text-slate-900"><?= e($car['consumption'] ?: '—') ?></strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-palette text-emerald-600 mr-1"></i><?= e(t('Màu ngoại thất')) ?></span>
            <?php $currentColor = $selectedVariant['color'] ?? $car['color']; $carColorHex = ($colorHexMap ?? [])[$currentColor] ?? ''; ?>
            <strong class="text-sm text-slate-900 inline-flex items-center gap-1.5 mt-0.5">
              <span id="car-color-swatch" class="w-3 h-3 rounded-full border border-slate-300 inline-block shrink-0" style="background-color: <?= e($carColorHex ?: '#cbd5e1') ?>"></span>
              <span id="car-color-label"><?= e(t($currentColor ?: '—')) ?></span>
            </strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-calendar text-emerald-600 mr-1"></i><?= e(t('Năm sản xuất')) ?></span>
            <strong class="text-sm text-slate-900"><?= !empty($car['model_year']) ? (int)$car['model_year'] : '—' ?></strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-road text-emerald-600 mr-1"></i><?= e(t('Số ODO')) ?></span>
            <strong class="text-sm text-slate-900"><?= number_format((int)($car['odometer'] ?? 0)) ?> km</strong>
          </div>
          <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
            <span class="block text-slate-400"><i class="fa-solid fa-id-card text-emerald-600 mr-1"></i><?= e(t('Biển số')) ?></span>
            <strong id="car-plate-label" class="text-sm font-mono text-slate-900"><?= e(t(($selectedVariant['plate_number'] ?? '') ?: ($car['plate_number'] ?: 'Đang cập nhật'))) ?></strong>
            <span id="car-plate-type" class="block text-slate-500 mt-1"><?= e(t($plateTypeLabels[$selectedVariant['plate_type'] ?? ($car['plate_type'] ?? 'white')] ?? 'Biển trắng')) ?></span>
          </div>
        </div>

        <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400 mb-3"><?= e(t('Tính năng & Tiện nghi')) ?></h3>
        <div class="flex flex-wrap gap-2">
          <?php foreach (explode(',', (string)$car['features']) as $feat): ?>
            <?php if (trim($feat)): ?>
              <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold"><i class="fa-solid fa-check mr-1"></i><?= e(t(trim($feat))) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Giấy tờ xe & Thủ tục nhận xe -->
      <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
        <div>
          <h3 class="font-extrabold text-base text-slate-900 mb-3"><i class="fa-solid fa-shield-halved text-emerald-600 mr-2"></i><?= e(t('Giấy tờ & Pháp lý xe')) ?></h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
              <span class="text-slate-500"><?= e(t('Hạn đăng kiểm')) ?></span>
              <strong class="text-slate-900"><?= !empty($car['registration_expiry']) ? format_date($car['registration_expiry'], 'd/m/Y') : e(t('Còn hiệu lực')) ?></strong>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
              <span class="text-slate-500"><?= e(t('Hạn bảo hiểm')) ?></span>
              <strong class="text-slate-900"><?= !empty($car['insurance_expiry']) ? format_date($car['insurance_expiry'], 'd/m/Y') : e(t('Đã mua bảo hiểm')) ?></strong>
            </div>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
          <h3 class="font-extrabold text-base text-slate-900 mb-3"><i class="fa-solid fa-clipboard-list text-sky-600 mr-2"></i><?= e(t('Giấy tờ khách thuê cần chuẩn bị')) ?></h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="p-3.5 rounded-xl bg-sky-50/60 border border-sky-100">
              <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-id-card text-sky-600 mr-1.5"></i><?= e(t('Căn cước công dân (CCCD)')) ?></p>
              <p class="text-slate-600"><?= e(t('Bản gốc gắn chip hoặc VNeID định danh mức 2 để đối chiếu khi nhận xe.')) ?></p>
            </div>
            <div class="p-3.5 rounded-xl bg-violet-50/60 border border-violet-100">
              <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-address-card text-violet-600 mr-1.5"></i><?= e(t('Giấy phép lái xe (GPLX)')) ?></p>
              <p class="text-slate-600"><?= e(t('Bằng lái hạng B1/B2 trở lên còn hiệu lực theo quy định.')) ?></p>
            </div>
          </div>
        </div>
      </section>

      <!-- Bản đồ vị trí xe -->
      <?php if (!empty($car['lat']) && !empty($car['lng'])): ?>
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-extrabold text-base text-slate-900"><i class="fa-solid fa-map-location-dot text-emerald-600 mr-2"></i><?= e(t('Khu vực giao nhận xe')) ?></h3>
            <span class="text-xs text-slate-500"><?= e($car['district']) ?>, <?= e($car['city']) ?></span>
          </div>
          <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
          <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
          <div id="car-detail-map" class="w-full h-56 rounded-xl border border-slate-200 z-0"></div>
          <script>
            document.addEventListener('DOMContentLoaded', () => {
              const lat = <?= (float)$car['lat'] ?>, lng = <?= (float)$car['lng'] ?>;
              const map = L.map('car-detail-map').setView([lat, lng], 13);
              L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
              L.circle([lat, lng], { radius: 800, color: '#059669', fillColor: '#10b981', fillOpacity: 0.2 }).addTo(map);
            });
          </script>
        </section>
      <?php endif; ?>
    </div>

    <!-- Form đặt xe bên phải -->
    <div class="lg:col-span-5 lg:sticky lg:top-20">
        <?php if (($car['status'] ?? '') === 'maintenance'): ?>
          <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-800"><?= e(t('Xe đang được bảo dưỡng và tạm thời không nhận đặt thuê.')) ?></div>
        <?php elseif (!$activeVariants): ?>
          <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 text-sm text-slate-600"><?= e(t('Xe hiện chưa có phiên bản màu/biển số đang hoạt động để đặt thuê.')) ?></div>
        <?php else: ?>
      <form method="POST" action="<?= base_url('/booking/store') ?>" id="booking-form" data-price="<?= (int)$car['price_per_day'] ?>" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-lg space-y-4 text-sm">
<?= csrf_field() ?>
        <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
        <input type="hidden" name="variant_id" id="booking-variant-id" value="<?= (int)$selectedVariant['id'] ?>" />
        <div class="flex items-baseline justify-between border-b border-slate-100 pb-4">
          <div>
            <span class="text-2xl font-extrabold text-emerald-600"><?= e(format_display_currency((int)$car['price_per_day'])) ?></span>
            <span class="text-slate-500 text-xs"><?= e(t('/ ngày')) ?></span>
          </div>
          <?= status_badge($car['status'] ?? 'available', true) ?>
        </div>

        <?php if ($customer): ?>
          <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-3.5 py-2.5 rounded-xl text-xs flex items-center justify-between gap-2">
            <span><i class="fa-solid fa-circle-check mr-1"></i> <?= e(t('Đã tự động điền từ hồ sơ')) ?> <strong><?= e($customer['full_name']) ?></strong></span>
            <a href="<?= base_url('/profile') ?>" class="font-bold underline shrink-0"><?= e(t('Sửa hồ sơ')) ?></a>
          </div>
        <?php else: ?>
          <div class="bg-slate-50 border border-slate-200 text-slate-600 px-3.5 py-2.5 rounded-xl text-xs flex items-center justify-between gap-2">
            <span><?= e(t('Đã có tài khoản VietCar?')) ?></span>
            <a href="<?= base_url('/login?redirect=' . urlencode('/car/detail?id=' . (int)$car['id'])) ?>" class="font-bold text-emerald-600 hover:underline shrink-0"><?= e(t('Đăng nhập để điền nhanh')) ?></a>
          </div>
        <?php endif; ?>

        <div>
          <label class="block text-xs font-bold text-slate-600 mb-2"><?= e(t('Chọn màu xe và biển số *')) ?></label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" id="car-variant-options">
            <?php foreach ($activeVariants as $index => $variant): ?>
              <?php $variantHex = ($colorHexMap ?? [])[$variant['color']] ?? '#cbd5e1'; ?>
              <button type="button" data-car-variant data-index="<?= (int)$index ?>"
                      class="text-left p-3 rounded-xl border <?= $index === 0 ? 'border-emerald-600 bg-emerald-50' : 'border-slate-200 bg-white' ?>">
                <span class="flex items-center gap-2 text-sm font-bold text-slate-800">
                  <span class="w-3.5 h-3.5 rounded-full border border-slate-300" style="background-color: <?= e($variantHex) ?>"></span>
                  <?= e(t($variant['color'])) ?>
                </span>
                <span class="block mt-1 text-xs font-mono text-slate-500"><?= e(t($variant['plate_number'] ?: 'Biển số đang cập nhật')) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
          <?php if (count($activeVariants) > 1): ?>
            <div class="flex justify-center gap-2 mt-3" aria-label="Chọn ảnh phiên bản">
              <?php foreach ($activeVariants as $index => $variant): ?>
                <button type="button" data-variant-dot="<?= (int)$index ?>" aria-label="<?= e(t('Xem phiên bản')) ?> <?= (int)$index + 1 ?>"
                        class="w-2.5 h-2.5 rounded-full <?= $index === 0 ? 'bg-emerald-700' : 'bg-slate-300' ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
=======
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-600 mb-6">
    <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách xe
  </a>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Car Info -->
    <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200">
      <img src="<?= e($car['image']) ?>" alt="<?= e($car['name']) ?>" class="w-full h-72 object-cover rounded-xl mb-5" />
      <div class="flex items-center justify-between mb-2">
        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold"><?= e($car['brand']) ?> • <?= e($car['category']) ?></span>
        <span class="text-amber-500 font-bold text-sm"><i class="fa-solid fa-star"></i> <?= e($car['rating']) ?> (<?= (int)$car['trips'] ?> chuyến)</span>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900 mb-2"><?= e($car['name']) ?></h1>
      <p class="text-sm text-slate-500 mb-4"><i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i><?= e($car['district']) ?> • Chủ xe: <strong><?= e($car['host_name']) ?></strong></p>
      <p class="text-sm text-slate-700 leading-relaxed mb-6"><?= e($car['description']) ?></p>

      <h3 class="font-bold text-sm uppercase text-slate-500 mb-3">Thông số kỹ thuật</h3>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs mb-6">
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100"><span class="block text-slate-400">Số ghế</span><strong class="text-sm"><?= (int)$car['seats'] ?> chỗ</strong></div>
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100"><span class="block text-slate-400">Hộp số</span><strong class="text-sm"><?= e($car['transmission']) ?></strong></div>
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100"><span class="block text-slate-400">Nhiên liệu</span><strong class="text-sm"><?= e($car['fuel']) ?></strong></div>
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100"><span class="block text-slate-400">Tiêu hao</span><strong class="text-sm"><?= e($car['consumption']) ?></strong></div>
      </div>

      <h3 class="font-bold text-sm uppercase text-slate-500 mb-3">Tính năng tiện nghi</h3>
      <div class="flex flex-wrap gap-2">
        <?php foreach (explode(',', $car['features']) as $feat): ?>
          <?php if (trim($feat)): ?>
            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold"><i class="fa-solid fa-check mr-1"></i><?= e(trim($feat)) ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Booking Form -->
    <div class="lg:col-span-5">
      <?php if (current_user() === null): ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-lg text-center">
          <h2 class="text-lg font-extrabold text-slate-900">Đăng nhập để đặt xe</h2>
          <p class="text-sm text-slate-500 mt-2 mb-5">Đơn đặt xe sẽ được lưu vào tài khoản của bạn.</p>
          <a href="<?= base_url('/login') ?>" class="inline-block px-5 py-3 bg-emerald-600 text-white font-bold rounded-xl">Đăng nhập</a>
          <a href="<?= base_url('/register') ?>" class="inline-block ml-2 px-5 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Đăng ký</a>
        </div>
      <?php else: ?>
      <form method="POST" action="<?= base_url('/booking/store') ?>" id="booking-form" data-price="<?= (int)$car['price_per_day'] ?>" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-lg space-y-4 text-sm">
        <?= csrf_field() ?>
        <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
        <div class="flex items-baseline justify-between border-b border-slate-100 pb-4">
          <div>
            <span class="text-2xl font-extrabold text-emerald-600"><?= format_vnd((int)$car['price_per_day']) ?></span>
            <span class="text-slate-500 text-xs">/ ngày</span>
          </div>
          <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">Sẵn sàng giao xe</span>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
<<<<<<< HEAD
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Nhận xe *')) ?></label>
            <input type="datetime-local" name="pickup_date" id="pickup_date" required value="<?= date('Y-m-d\TH:00', strtotime('+1 day')) ?>" class="w-full h-10 px-2.5 rounded-xl border border-slate-200 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Trả xe *')) ?></label>
=======
            <label class="block text-xs font-bold text-slate-600 mb-1">Nhận xe *</label>
            <input type="datetime-local" name="pickup_date" id="pickup_date" required value="<?= date('Y-m-d\TH:00', strtotime('+1 day')) ?>" class="w-full h-10 px-2.5 rounded-xl border border-slate-200 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Trả xe *</label>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
            <input type="datetime-local" name="return_date" id="return_date" required value="<?= date('Y-m-d\TH:00', strtotime('+3 days')) ?>" class="w-full h-10 px-2.5 rounded-xl border border-slate-200 text-xs" />
          </div>
        </div>

<<<<<<< HEAD
        <fieldset class="rounded-xl border border-slate-200 p-4 space-y-3">
          <legend class="px-1 text-xs font-extrabold text-slate-700"><?= e(t('Phương thức thanh toán')) ?></legend>
          <label class="flex items-start gap-2 text-xs leading-relaxed text-slate-700">
            <input type="radio" name="payment_choice" value="online_deposit" required checked class="mt-0.5 border-slate-300 text-pink-600 focus:ring-pink-500" />
            <span><strong><?= e(t('SePay — cọc trước 20%')) ?></strong><br /><?= e(t('Phần còn lại thanh toán tiền mặt khi nhận xe.')) ?></span>
          </label>
          <label class="flex items-start gap-2 text-xs leading-relaxed text-slate-700">
            <input type="radio" name="payment_choice" value="online_full" class="mt-0.5 border-slate-300 text-pink-600 focus:ring-pink-500" />
            <span><strong><?= e(t('SePay — thanh toán toàn bộ')) ?></strong><br /><?= e(t('Chuyển khoản 100% tổng tiền qua mã QR.')) ?></span>
          </label>
          <label class="flex items-start gap-2 text-xs leading-relaxed text-slate-700">
            <input type="radio" name="payment_choice" value="cash_deposit" class="mt-0.5 border-slate-300 text-emerald-600 focus:ring-emerald-500" />
            <span><strong><?= e(t('Tiền mặt — cọc 20% qua SePay')) ?></strong><br /><?= e(t('Cọc chuyển khoản; 80% còn lại trả tiền mặt khi nhận xe.')) ?></span>
          </label>
        </fieldset>

        <section data-face-verification
                 data-reference-url="<?= e($faceReferenceUrl ?? '') ?>"
                 data-model-url="<?= e(base_url('/models/face-verification')) ?>"
                 data-library-url="<?= e(base_url('/vendor/face-api.js')) ?>"
                 class="rounded-xl border border-indigo-200 bg-indigo-50/60 p-4 space-y-3">
          <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
              <i class="fa-solid fa-user-check"></i>
            </span>
            <div>
              <h3 class="text-sm font-extrabold text-slate-900"><?= e(t('Xác minh khuôn mặt (có thể bỏ qua)')) ?></h3>
              <p class="mt-1 text-xs leading-relaxed text-slate-600">
                <?= e(t('Khuôn mặt từ camera sẽ được so khớp ngay trên thiết bị với ảnh CCCD mặt trước trong hồ sơ. Ảnh camera và mẫu khuôn mặt không được gửi lên hoặc lưu lại.')) ?>
                <?= e(t('Đây là bước tùy chọn; nếu bỏ qua thì đơn không bị chặn bởi xác minh khuôn mặt và nhân viên không cần duyệt bước này.')) ?>
              </p>
            </div>
          </div>

          <input type="hidden" name="face_verified" value="0" data-face-verified />
          <label class="flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-900">
            <input type="checkbox" name="face_skip" value="1" class="mt-0.5 rounded border-amber-300 text-amber-600 focus:ring-amber-500" />
            <span><strong><?= e(t('Bỏ qua bước xác minh khuôn mặt.')) ?></strong> <?= e(t('Không cần nhân viên xác minh khuôn mặt; đơn tiếp tục theo quy trình đặt xe bình thường.')) ?></span>
          </label>
          <?php if (!empty($faceReferenceUrl)): ?>
            <label class="flex items-start gap-2 text-xs leading-relaxed text-slate-700">
              <input type="checkbox" name="face_consent" value="1" data-face-consent class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
              <?= e(t('Tôi đồng ý bật camera và so khớp khuôn mặt với ảnh CCCD của mình trên trình duyệt này.')) ?>
            </label>
            <div class="flex flex-wrap gap-2">
              <button type="button" data-face-start class="rounded-lg bg-indigo-700 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-800">
                <i class="fa-solid fa-camera mr-1"></i> <?= e(t('Mở camera')) ?>
              </button>
              <button type="button" data-face-scan class="hidden rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                <i class="fa-solid fa-face-viewfinder mr-1"></i> <?= e(t('Quét và so khớp')) ?>
              </button>
            </div>
            <video data-face-video autoplay muted playsinline class="hidden w-full max-h-64 rounded-xl bg-slate-900 object-cover"></video>
            <p data-face-status role="status" aria-live="polite" class="text-xs text-slate-600">
              <?= e(t('Cần ảnh CCCD mặt trước thật, rõ nét trong hồ sơ để đối chiếu.')) ?>
            </p>
          <?php elseif ($customer): ?>
            <p class="text-xs text-amber-800">
              <?= e(t('Chưa có ảnh CCCD mặt trước trong hồ sơ nên không thể so khớp khuôn mặt.')) ?>
              <?= e(t('Bạn có thể chọn bỏ qua bước này để tiếp tục đặt xe.')) ?>
            </p>
            <p data-face-status role="status" aria-live="polite" class="hidden text-xs"></p>
          <?php else: ?>
            <p class="text-xs text-slate-600">
              <?= e(t('Vui lòng')) ?> <a href="<?= base_url('/login?redirect=' . urlencode('/car/detail?id=' . (int)$car['id'])) ?>" class="font-bold text-emerald-700 underline"><?= e(t('đăng nhập')) ?></a>.
              <?= e(t('Nếu không muốn hoặc không thể xác minh khuôn mặt, hãy chọn bỏ qua ở trên.')) ?>
            </p>
            <p data-face-status role="status" aria-live="polite" class="hidden text-xs"></p>
          <?php endif; ?>
        </section>

        <script>
          window.vietCarVariants = <?= json_encode(array_map(static function (array $variant) use ($car, $colorHexMap): array {
              return [
                  'id' => (int)$variant['id'],
                  'color' => t((string)$variant['color']),
                  'plate' => (string)($variant['plate_number'] ?? ''),
                  'plateType' => (string)$variant['plate_type'],
                  'image' => media_url($variant['image'] ?: $car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar'),
                  'hex' => (string)(($colorHexMap ?? [])[$variant['color']] ?? '#cbd5e1'),
              ];
          }, $activeVariants), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        </script>

        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Họ và tên khách thuê *')) ?></label>
          <input type="text" name="customer_name" required value="<?= e($prefillName) ?>" placeholder="<?= e(t('Nguyễn Văn A')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
=======
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1">Họ và tên khách thuê *</label>
          <input type="text" name="customer_name" required value="<?= e(current_user()['name']) ?>" placeholder="Nguyễn Văn A" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
<<<<<<< HEAD
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Số điện thoại liên lạc *')) ?></label>
            <input type="tel" name="customer_phone" required value="<?= e($prefillPhone) ?>" placeholder="<?= e(t('Số điện thoại có mã quốc gia')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Email')) ?></label>
            <input type="email" name="customer_email" value="<?= e($prefillEmail) ?>" placeholder="email@example.com" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
          <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Số CCCD')) ?></label>
          <input type="text" name="identity_number" value="<?= e($prefillIdentity) ?>" placeholder="<?= e(t('Passport or national ID number')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 font-mono" />
          </div>
          <div>
          <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Số bằng lái (GPLX) *')) ?></label>
            <input type="text" name="driver_license" required value="<?= e($prefillLicense) ?>" placeholder="790123456789" class="w-full h-10 px-3 rounded-xl border border-slate-200 font-mono" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Hạng GPLX')) ?></label>
            <select name="license_class" class="w-full h-10 px-3 rounded-xl border border-slate-200">
              <?php foreach (['' => 'Chọn hạng', 'B1' => 'B1', 'B2' => 'B2', 'C1' => 'C1', 'C2' => 'C2', 'D' => 'D', 'E' => 'E', 'IDP' => 'International Driving Permit'] as $k => $lbl): ?>
                <option value="<?= e($k) ?>" <?= $prefillLicenseClass === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Địa chỉ liên hệ')) ?></label>
            <input type="text" name="customer_address" value="<?= e($prefillAddress) ?>" placeholder="Quận/Huyện, TP" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
=======
            <label class="block text-xs font-bold text-slate-600 mb-1">Số điện thoại *</label>
            <input type="tel" name="customer_phone" required placeholder="0912345678" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Số GPLX *</label>
            <input type="text" name="driver_license" required placeholder="790123456789" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
          </div>
        </div>

        <div>
<<<<<<< HEAD
          <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Hình thức nhận xe')) ?></label>
          <select name="delivery_type" id="delivery_type" class="w-full h-10 px-3 rounded-xl border border-slate-200">
            <option value="pickup"><?= e(t('Nhận tại vị trí xe (Miễn phí)')) ?></option>
            <option value="delivery"><?= e(t('Giao xe tận nơi nội thành (+100.000đ)')) ?></option>
=======
          <label class="block text-xs font-bold text-slate-600 mb-1">Hình thức nhận xe</label>
          <select name="delivery_type" id="delivery_type" class="w-full h-10 px-3 rounded-xl border border-slate-200">
            <option value="pickup">Nhận tại vị trí xe (Miễn phí)</option>
            <option value="delivery">Giao xe tận nơi nội thành (+100.000đ)</option>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
          </select>
        </div>

        <div>
<<<<<<< HEAD
          <label class="block text-xs font-bold text-slate-600 mb-1"><?= e(t('Mã khuyến mãi (nếu có)')) ?></label>
          <input type="text" name="promo_code" id="promo_code" placeholder="<?= e(t('Nhập mã giảm giá nếu có')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 uppercase" />
        </div>

        <div id="live-summary" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1.5 text-xs">
          <div class="flex justify-between"><span><?= e(t('Thời gian thuê:')) ?></span><strong id="sum-days"><?= $language === 'en' ? '2 days' : '2 ngày' ?></strong></div>
          <div class="flex justify-between"><span><?= e(t('Tiền thuê xe:')) ?></span><strong id="sum-base"><?= e(format_display_currency((int)$car['price_per_day'] * 2)) ?></strong></div>
          <div class="flex justify-between"><span><?= e(t('Bảo hiểm chuyến đi (95k/ngày):')) ?></span><strong id="sum-ins"><?= e(format_display_currency(190000)) ?></strong></div>
          <div class="flex justify-between"><span><?= e(t('Phí giao nhận:')) ?></span><strong id="sum-del"><?= e(format_display_currency(0)) ?></strong></div>
          <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
            <span><?= e(t('Tổng thanh toán dự kiến:')) ?></span>
            <span id="sum-total" class="text-emerald-600"><?= e(format_display_currency((int)$car['price_per_day'] * 2 + 190000)) ?></span>
          </div>
        </div>

        <?php if (($car['status'] ?? 'available') === 'maintenance'): ?>
          <button type="button" disabled class="w-full h-12 bg-slate-300 text-slate-600 font-extrabold rounded-xl cursor-not-allowed">
            <?= e(t('Xe đang bảo dưỡng - Tạm ngừng nhận đặt')) ?>
          </button>
        <?php else: ?>
          <button type="submit" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-md transition">
            <?= e(t('Xác nhận đặt xe ngay')) ?>
          </button>
        <?php endif; ?>
      </form>
        <?php endif; ?>
    </div>
    <script src="<?= base_url('/js/face-verification.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/face-verification.js') ?>" defer></script>
  </div>

  <!-- Xe tương tự -->
  <?php if (!empty($relatedCars)): ?>
    <section class="mt-12">
      <h2 class="text-xl font-extrabold text-slate-900 mb-5"><?= e(t('Các xe khác bạn có thể quan tâm')) ?></h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($relatedCars as $item): ?>
          <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
            <a href="<?= base_url('/car/detail?id=' . (int)$item['id']) ?>" class="h-40 bg-slate-100 block">
              <img src="<?= e(media_url($item['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($item['name']) ?>" class="w-full h-full object-cover" />
            </a>
            <div class="p-4 flex-1 flex flex-col justify-between">
              <div>
                <p class="text-xs text-slate-500 mb-1"><i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i><?= e($item['district']) ?></p>
                <h3 class="font-bold text-slate-900 mb-2"><?= e($item['name']) ?></h3>
              </div>
              <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="font-extrabold text-emerald-600"><?= e(format_display_currency((int)$item['price_per_day'])) ?><span class="text-xs font-normal text-slate-500"><?= e(t('/ngày')) ?></span></span>
                <a href="<?= base_url('/car/detail?id=' . (int)$item['id']) ?>" class="text-xs font-bold text-emerald-600 hover:underline"><?= e(t('Xem chi tiết')) ?> <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
=======
          <label class="block text-xs font-bold text-slate-600 mb-1">Mã khuyến mãi (CHAO2026 / GIAM10)</label>
          <input type="text" name="promo_code" id="promo_code" placeholder="Nhập mã giảm giá nếu có" class="w-full h-10 px-3 rounded-xl border border-slate-200 uppercase" />
        </div>

        <div id="live-summary" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1.5 text-xs">
          <div class="flex justify-between"><span>Thời gian thuê:</span><strong id="sum-days">2 ngày</strong></div>
          <div class="flex justify-between"><span>Tiền thuê xe:</span><strong id="sum-base"><?= format_vnd($car['price_per_day'] * 2) ?></strong></div>
          <div class="flex justify-between"><span>Bảo hiểm chuyến đi (95k/ngày):</span><strong id="sum-ins">190.000đ</strong></div>
          <div class="flex justify-between"><span>Phí giao nhận:</span><strong id="sum-del">0đ</strong></div>
          <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
            <span>Tổng thanh toán dự kiến:</span>
            <span id="sum-total" class="text-emerald-600"><?= format_vnd($car['price_per_day'] * 2 + 190000) ?></span>
          </div>
        </div>

        <button type="submit" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-md transition">
          Xác nhận đặt xe ngay
        </button>
      </form>
      <?php endif; ?>
    </div>
  </div>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
</div>
