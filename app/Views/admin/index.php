<?php
$cards = [
    [
        'label' => 'Tổng số xe',
        'value' => $stats['cars_total'],
        'unit' => 'xe',
        'sub' => $stats['cars_available'] . ' sẵn sàng • ' . $stats['cars_rented'] . ' đang thuê',
        'icon' => 'fa-car-side',
        'accent' => 'graphite',
        'iconBg' => 'bg-zinc-100 text-zinc-700',
        'valueClass' => 'text-zinc-900',
        'href' => base_url('/admin/cars'),
    ],
    [
        'label' => 'Khách hàng',
        'value' => $stats['customers_total'],
        'unit' => 'người',
        'sub' => $stats['customers_active'] . ' tài khoản đang hoạt động',
        'icon' => 'fa-users',
        'accent' => 'steel',
        'iconBg' => 'bg-zinc-100 text-zinc-700',
        'valueClass' => 'text-zinc-900',
        'href' => base_url('/admin/customers'),
    ],
    [
        'label' => 'Đơn thuê',
        'value' => $stats['bookings_total'],
        'unit' => 'đơn',
        'sub' => $stats['bookings_pending'] . ' chờ xác nhận • ' . $stats['bookings_confirmed'] . ' đã xác nhận',
        'icon' => 'fa-file-invoice',
        'accent' => 'ash',
        'iconBg' => 'bg-zinc-100 text-zinc-700',
        'valueClass' => 'text-zinc-900',
        'href' => base_url('/admin/bookings'),
    ],
    [
        'label' => 'Doanh thu',
        'value' => format_vnd($stats['revenue']),
        'unit' => '',
        'sub' => 'Chỉ gồm đơn đã hoàn thành',
        'icon' => 'fa-wallet',
        'accent' => 'titanium',
        'iconBg' => 'bg-zinc-200/80 text-zinc-800',
        'valueClass' => 'text-zinc-900',
        'href' => '#revenue-panel',
    ],
    [
        'label' => 'Doanh thu hôm nay',
        'value' => format_vnd($stats['today_revenue'] ?? 0),
        'unit' => '',
        'sub' => 'Đơn hoàn thành trong ngày',
        'icon' => 'fa-calendar-day',
        'accent' => 'titanium',
        'iconBg' => 'bg-emerald-100 text-emerald-700',
        'valueClass' => 'text-emerald-700',
        'href' => base_url('/admin/bookings'),
    ],
];
$maxRevenue = 1;
foreach ($revenueMonths as $row) {
    $maxRevenue = max($maxRevenue, (int)$row['amount']);
}
?>

<!-- Chào mừng -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Tổng quan hệ thống</h2>
    <p class="text-sm text-zinc-500 mt-1">Chào <?= e(strtoupper($adminName ?? 'ADMIN')) ?>, đây là tình hình hoạt động của VietCar hôm nay.</p>
  </div>
  <div class="flex flex-wrap gap-2.5">
    <?php if (!empty($openSupportTickets)): ?>
      <a href="<?= base_url('/admin/support?status=open') ?>" data-ripple class="admin-btn px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-bold inline-flex items-center gap-1.5">
        <i class="fa-solid fa-headset"></i> <?= (int)$openSupportTickets ?> yêu cầu hỗ trợ mới
      </a>
    <?php endif; ?>
    <a href="<?= base_url('/admin/cars/create') ?>" data-ripple class="admin-btn admin-btn-primary px-4 py-2.5 rounded-xl text-white text-xs font-bold inline-flex items-center gap-1.5">
      <i class="fa-solid fa-plus"></i> Thêm xe
    </a>
    <a href="<?= base_url('/admin/customers/create') ?>" data-ripple class="admin-btn px-4 py-2.5 rounded-xl bg-white hover:bg-zinc-100 border border-zinc-200 hover:border-zinc-300 text-zinc-700 hover:text-zinc-900 text-xs font-bold inline-flex items-center gap-1.5">
      <i class="fa-solid fa-user-plus"></i> Thêm khách hàng
    </a>
  </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  <?php foreach ($cards as $card): ?>
    <a href="<?= e($card['href']) ?>" data-ripple data-accent="<?= e($card['accent']) ?>" class="admin-kpi-card block bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wide text-zinc-400"><?= e($card['label']) ?></p>
          <p class="mt-2 text-2xl font-extrabold <?= e($card['valueClass']) ?>"><?= e($card['value']) ?> <span class="text-sm font-bold text-zinc-400"><?= e($card['unit']) ?></span></p>
        </div>
        <div class="admin-kpi-icon w-11 h-11 rounded-xl flex items-center justify-center text-sm <?= e($card['iconBg']) ?>">
          <i class="fa-solid <?= e($card['icon']) ?>"></i>
        </div>
      </div>
      <div class="mt-3 flex items-center justify-between gap-2">
        <p class="text-[11px] text-zinc-500"><?= e($card['sub']) ?></p>
        <i class="fa-solid fa-arrow-right text-[10px] text-zinc-300"></i>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
  <!-- Doanh thu -->
  <div id="revenue-panel" class="admin-panel xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
      <div>
        <h3 class="font-extrabold text-zinc-900">Doanh thu 6 tháng gần đây</h3>
        <p class="text-xs text-zinc-500 mt-0.5">Nhấn vào từng cột để xem chi tiết doanh thu theo tháng</p>
      </div>
      <span id="revenue-selected-badge" class="px-3 py-1.5 rounded-lg bg-zinc-100 text-zinc-700 border border-zinc-200 text-xs font-bold transition">Đơn đã hoàn thành</span>
    </div>
    <?php if (!$revenueMonths): ?>
      <div class="h-44 flex items-center justify-center text-sm text-zinc-400 border border-dashed border-zinc-200 rounded-xl">Chưa có dữ liệu doanh thu.</div>
    <?php else: ?>
      <div class="h-52 flex items-end gap-3 border-b border-zinc-200 pb-2">
        <?php foreach ($revenueMonths as $i => $row): ?>
          <?php
            $amount = (int)$row['amount'];
            $height = max(10, (int)round(($amount / $maxRevenue) * 100));
          ?>
          <button type="button"
                  data-revenue-bar
                  data-ripple
                  data-month-label="<?= e($row['label']) ?>"
                  data-month-amount="<?= e(format_vnd($amount)) ?>"
                  class="revenue-bar-wrap flex-1 h-full flex flex-col items-center justify-end gap-2 group focus:outline-none">
            <span class="revenue-amount-tag text-[10px] font-bold text-zinc-500 opacity-0 group-hover:opacity-100 transition duration-200 whitespace-nowrap"><?= format_vnd($amount) ?></span>
            <div class="w-full h-36 flex items-end justify-center">
              <div class="revenue-bar w-full max-w-14 rounded-t-xl" style="height: <?= $height ?>%; animation-delay: <?= $i * 70 ?>ms;"></div>
            </div>
            <span class="text-[11px] text-zinc-500 font-semibold group-hover:text-zinc-900 transition"><?= e($row['label']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Trạng thái đơn -->
  <div class="admin-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-extrabold text-zinc-900 mb-1">Tình trạng đơn thuê</h3>
    <p class="text-xs text-zinc-500 mb-5">Tổng <?= (int)$stats['bookings_total'] ?> đơn trên hệ thống</p>
    <div class="space-y-1.5">
      <?php
      $statusRows = [
          ['Chờ xác nhận', $stats['bookings_pending'], 'bg-zinc-400', 'pending'],
          ['Đã xác nhận', $stats['bookings_confirmed'], 'bg-zinc-600', 'confirmed'],
          ['Đang thuê', $stats['bookings_in_rental'], 'bg-zinc-700', 'in_rental'],
          ['Hoàn thành', $stats['bookings_completed'], 'bg-zinc-900', 'completed'],
          ['Đã hủy', $stats['bookings_cancelled'], 'bg-zinc-300', 'cancelled'],
      ];
      foreach ($statusRows as $idx => [$label, $value, $barClass, $statusKey]):
          $percent = $stats['bookings_total'] > 0 ? (int)round($value / $stats['bookings_total'] * 100) : 0;
      ?>
        <a href="<?= base_url('/admin/bookings?status=' . urlencode($statusKey)) ?>" data-ripple class="status-row-link">
          <div class="flex justify-between text-xs font-bold mb-1.5">
            <span class="text-zinc-600"><?= e($label) ?></span>
            <span class="text-zinc-900"><?= (int)$value ?> (<?= $percent ?>%)</span>
          </div>
          <div class="h-2 rounded-full bg-zinc-100 overflow-hidden">
            <div class="status-progress-fill h-full rounded-full <?= e($barClass) ?>" style="width: <?= $percent ?>%; animation-delay: <?= $idx * 80 ?>ms;"></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <a href="<?= base_url('/admin/bookings') ?>" data-ripple class="admin-btn mt-5 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold text-zinc-700 hover:text-zinc-900 hover:bg-zinc-100">
      Xem tất cả đơn <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
  <!-- Đơn gần đây -->
  <div class="admin-panel xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-zinc-100 flex items-center justify-between">
      <h3 class="font-extrabold text-zinc-900">Đơn thuê gần đây</h3>
      <a href="<?= base_url('/admin/bookings') ?>" class="text-xs font-bold text-zinc-700 hover:text-zinc-900 hover:underline">Xem tất cả</a>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm">
        <thead class="bg-zinc-50 text-[11px] uppercase tracking-wide text-zinc-500">
          <tr>
            <th class="px-6 py-3 font-bold">Mã đơn</th>
            <th class="px-4 py-3 font-bold">Khách / Xe</th>
            <th class="px-4 py-3 font-bold">Thời gian</th>
            <th class="px-4 py-3 font-bold">Trạng thái</th>
            <th class="px-6 py-3 font-bold text-right">Tổng</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
          <?php if (!$recentBookings): ?>
            <tr><td colspan="5" class="px-6 py-10 text-center text-zinc-400 text-sm">Chưa có đơn thuê nào.</td></tr>
          <?php else: ?>
            <?php foreach ($recentBookings as $b): ?>
              <tr data-row-href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" class="booking-row-interactive">
                <td class="px-6 py-3.5">
                  <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" class="font-bold text-zinc-800 hover:text-zinc-950 hover:underline">#<?= e($b['booking_code']) ?></a>
                </td>
                <td class="px-4 py-3.5">
                  <p class="font-semibold text-zinc-800"><?= e($b['customer_name']) ?></p>
                  <p class="text-xs text-zinc-500"><?= e($b['car_name']) ?></p>
                </td>
                <td class="px-4 py-3.5 text-xs text-zinc-500"><?= format_date($b['pickup_date'], 'd/m/Y') ?> → <?= format_date($b['return_date'], 'd/m/Y') ?></td>
                <td class="px-4 py-3.5"><?= status_badge($b['status']) ?></td>
                <td class="px-6 py-3.5 text-right font-extrabold text-zinc-900"><?= format_vnd((int)$b['total_amount']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Xe thuê nhiều -->
  <div class="admin-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-extrabold text-zinc-900 mb-4">Xe được thuê nhiều nhất</h3>
    <div class="space-y-2.5">
      <?php if (!$topCars): ?>
        <p class="text-sm text-zinc-400">Chưa có dữ liệu.</p>
      <?php else: ?>
        <?php foreach ($topCars as $index => $car): ?>
          <?php
            $rankColors = [
                0 => 'bg-zinc-900 text-white shadow-sm',
                1 => 'bg-zinc-600 text-white',
                2 => 'bg-zinc-300 text-zinc-800',
            ];
            $rankBadge = $rankColors[$index] ?? 'bg-zinc-200 text-zinc-700';
          ?>
          <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" data-ripple class="top-car-item flex items-center gap-3 p-2.5 rounded-xl">
            <span class="w-7 h-7 rounded-lg <?= e($rankBadge) ?> text-[11px] font-extrabold flex items-center justify-center shrink-0"><?= $index + 1 ?></span>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-bold text-zinc-800 truncate"><?= e($car['name']) ?></p>
              <p class="text-[11px] text-zinc-500"><?= (int)$car['booking_count'] ?> đơn • <?= format_vnd((int)$car['revenue']) ?></p>
            </div>
            <i class="top-car-chevron fa-solid fa-chevron-right text-zinc-300 text-xs"></i>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Cảnh báo giấy tờ sắp hết hạn -->
<?php
$expiringCars = $expiringDocs['cars'] ?? [];
$expiringCustomers = $expiringDocs['customers'] ?? [];
?>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
  <div class="admin-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="font-extrabold text-zinc-900 flex items-center gap-2">
          <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> Giấy tờ xe sắp hết hạn (30 ngày)
        </h3>
        <p class="text-xs text-zinc-500 mt-0.5">Đăng kiểm & bảo hiểm cần gia hạn sớm</p>
      </div>
      <a href="<?= base_url('/admin/cars') ?>" class="text-xs font-bold text-zinc-700 hover:underline">Quản lý xe</a>
    </div>
    <?php if (!$expiringCars): ?>
      <p class="text-xs text-zinc-500 bg-zinc-50 border border-zinc-100 rounded-xl p-4">Tất cả xe đều còn hạn đăng kiểm và bảo hiểm trên 30 ngày.</p>
    <?php else: ?>
      <div class="space-y-2.5">
        <?php foreach ($expiringCars as $ec): ?>
          <a href="<?= base_url('/admin/cars/detail?id=' . (int)$ec['id']) ?>" data-ripple class="top-car-item flex items-center justify-between gap-3 p-3 rounded-xl bg-zinc-50/70">
            <div class="min-w-0">
              <p class="text-sm font-bold text-zinc-900 truncate"><?= e($ec['name']) ?> <span class="font-mono text-xs text-zinc-500">(<?= e($ec['plate_number'] ?: '—') ?>)</span></p>
              <p class="text-[11px] text-zinc-500 mt-0.5">
                Đăng kiểm: <strong><?= !empty($ec['registration_expiry']) ? format_date($ec['registration_expiry'], 'd/m/Y') : '—' ?></strong>
                • Bảo hiểm: <strong><?= !empty($ec['insurance_expiry']) ? format_date($ec['insurance_expiry'], 'd/m/Y') : '—' ?></strong>
              </p>
            </div>
            <i class="top-car-chevron fa-solid fa-chevron-right text-zinc-300 text-xs"></i>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="admin-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="font-extrabold text-zinc-900 flex items-center gap-2">
          <i class="fa-solid fa-id-card text-zinc-700"></i> Bằng lái khách hàng sắp hết hạn
        </h3>
        <p class="text-xs text-zinc-500 mt-0.5">Khách hàng hoạt động có GPLX hết hạn trong 30 ngày</p>
      </div>
      <a href="<?= base_url('/admin/customers') ?>" class="text-xs font-bold text-zinc-700 hover:underline">Khách hàng</a>
    </div>
    <?php if (!$expiringCustomers): ?>
      <p class="text-xs text-zinc-500 bg-zinc-50 border border-zinc-100 rounded-xl p-4">Không có khách hàng nào có bằng lái sắp hết hạn trong 30 ngày tới.</p>
    <?php else: ?>
      <div class="space-y-2.5">
        <?php foreach ($expiringCustomers as $ecu): ?>
          <a href="<?= base_url('/admin/customers/detail?id=' . (int)$ecu['id']) ?>" data-ripple class="top-car-item flex items-center justify-between gap-3 p-3 rounded-xl bg-zinc-50/70">
            <div class="min-w-0">
              <p class="text-sm font-bold text-zinc-900 truncate"><?= e($ecu['full_name']) ?> <span class="text-xs font-normal text-zinc-500">• <?= e($ecu['phone']) ?></span></p>
              <p class="text-[11px] text-amber-700 font-semibold mt-0.5">
                GPLX <?= e($ecu['driver_license'] ?: '—') ?> • Hết hạn: <?= format_date($ecu['license_expiry'], 'd/m/Y') ?>
              </p>
            </div>
            <i class="top-car-chevron fa-solid fa-chevron-right text-zinc-300 text-xs"></i>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Bản đồ đội xe -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<div class="admin-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
    <div>
      <h3 class="font-extrabold text-zinc-900 flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-zinc-600"></span>
        Vị trí đội xe (dữ liệu mẫu)
      </h3>
      <p class="text-xs text-zinc-500 mt-1">Vị trí đội xe tại Hà Nội; nhấn khu vực để di chuyển mượt tới từng quận.</p>
    </div>
    <div class="flex flex-wrap gap-2" data-city-tabs>
      <button type="button" data-city-btn data-ripple onclick="focusCity(21.0285, 105.8342, 12, this)" class="map-city-btn is-active px-3 py-1.5 rounded-lg bg-zinc-100 text-xs font-bold">Toàn Hà Nội</button>
      <button type="button" data-city-btn data-ripple onclick="focusCity(21.0285, 105.8048, 14, this)" class="map-city-btn px-3 py-1.5 rounded-lg bg-zinc-100 text-zinc-700 text-xs font-bold">Cầu Giấy</button>
      <button type="button" data-city-btn data-ripple onclick="focusCity(21.0289, 105.8525, 14, this)" class="map-city-btn px-3 py-1.5 rounded-lg bg-zinc-100 text-zinc-700 text-xs font-bold">Hoàn Kiếm</button>
      <button type="button" data-city-btn data-ripple onclick="focusCity(21.0338, 105.8691, 14, this)" class="map-city-btn px-3 py-1.5 rounded-lg bg-zinc-100 text-zinc-700 text-xs font-bold">Long Biên</button>
    </div>
  </div>
  <div id="fleet-map" class="w-full h-80 rounded-xl border border-zinc-200"></div>
</div>

<script>
  const map = L.map('fleet-map').setView([21.0285, 105.8342], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);

  const carIcon = L.divIcon({
    html: '<div style="width:34px;height:34px;border-radius:9999px;background:linear-gradient(135deg,#3f3f46,#18181b);color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(24,24,27,.38);border:2px solid #fff;font-size:13px">🚗</div>',
    className: '', iconSize: [34, 34], iconAnchor: [17, 17]
  });

  const markers = {};

  function focusCity(lat, lng, zoom, btn) {
    if (btn) {
      document.querySelectorAll('[data-city-btn]').forEach((el) => el.classList.remove('is-active'));
      btn.classList.add('is-active');
    }
    map.flyTo([lat, lng], zoom, { duration: 0.85, easeLinearity: 0.25 });
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = String(text ?? '');
    return div.innerHTML;
  }

  async function fetchCarLocations() {
    try {
      const res = await fetch('<?= base_url('/api/cars/locations') ?>');
      if (!res.ok) return;
      const cars = await res.json();
      cars.forEach((car) => {
        const lat = parseFloat(car.lat), lng = parseFloat(car.lng);
        if (!lat || !lng) return;
        const html = '<div style="font-size:12px"><strong style="font-size:13px;color:#18181b">' + escapeHtml(car.name) + '</strong><br/>'
          + escapeHtml(car.district) + '</div>';
        if (markers[car.id]) {
          markers[car.id].setLatLng([lat, lng]).setPopupContent(html);
        } else {
          markers[car.id] = L.marker([lat, lng], { icon: carIcon }).addTo(map).bindPopup(html);
        }
      });
    } catch (e) { console.warn('Không tải được vị trí xe', e); }
  }

  fetchCarLocations();
  setInterval(fetchCarLocations, 30000);
</script>
