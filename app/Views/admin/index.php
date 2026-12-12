<<<<<<< HEAD
<?php
$cards = [
    ['label' => 'Tổng số xe', 'value' => $stats['cars_total'], 'unit' => 'xe',
     'sub' => $stats['cars_available'] . ' sẵn sàng • ' . $stats['cars_rented'] . ' đang thuê',
     'icon' => 'fa-car-side', 'color' => 'emerald'],
    ['label' => 'Khách hàng', 'value' => $stats['customers_total'], 'unit' => 'người',
     'sub' => $stats['customers_active'] . ' tài khoản đang hoạt động',
     'icon' => 'fa-users', 'color' => 'sky'],
    ['label' => 'Đơn thuê', 'value' => $stats['bookings_total'], 'unit' => 'đơn',
     'sub' => $stats['bookings_pending'] . ' chờ xác nhận • ' . $stats['bookings_confirmed'] . ' đã xác nhận',
     'icon' => 'fa-file-invoice', 'color' => 'violet'],
    ['label' => 'Doanh thu', 'value' => format_vnd($stats['revenue']), 'unit' => '',
     'sub' => 'Chỉ gồm đơn đã hoàn thành',
     'icon' => 'fa-wallet', 'color' => 'amber'],
];
$maxRevenue = 1;
foreach ($revenueMonths as $row) {
    $maxRevenue = max($maxRevenue, (int)$row['amount']);
}
?>

<!-- Chào mừng -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Tổng quan hệ thống</h2>
    <p class="text-sm text-slate-500 mt-1">Chào <?= e(strtoupper($adminName ?? 'ADMIN')) ?>, đây là tình hình hoạt động của VietCar hôm nay.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="<?= base_url('/admin/cars/create') ?>" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
      <i class="fa-solid fa-plus mr-1"></i> Thêm xe
    </a>
    <a href="<?= base_url('/admin/customers/create') ?>" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold">
      <i class="fa-solid fa-user-plus mr-1"></i> Thêm khách hàng
    </a>
  </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  <?php foreach ($cards as $card): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wide text-slate-400"><?= e($card['label']) ?></p>
          <p class="mt-2 text-2xl font-extrabold text-slate-900 <?= $card['color'] === 'amber' ? 'text-amber-600' : '' ?>"><?= e($card['value']) ?> <span class="text-sm font-bold text-slate-400"><?= e($card['unit']) ?></span></p>
        </div>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm bg-<?= $card['color'] ?>-50 text-<?= $card['color'] ?>-600">
          <i class="fa-solid <?= e($card['icon']) ?>"></i>
        </div>
      </div>
      <p class="mt-3 text-[11px] text-slate-500"><?= e($card['sub']) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
  <!-- Doanh thu -->
  <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="font-extrabold text-slate-900">Doanh thu 6 tháng gần đây</h3>
        <p class="text-xs text-slate-500 mt-0.5">Tổng tiền các đơn không bị hủy</p>
      </div>
      <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">Đơn đã hoàn thành</span>
    </div>
    <?php if (!$revenueMonths): ?>
      <div class="h-44 flex items-center justify-center text-sm text-slate-400 border border-dashed border-slate-200 rounded-xl">Chưa có dữ liệu doanh thu.</div>
    <?php else: ?>
      <div class="h-48 flex items-end gap-3 border-b border-slate-200 pb-1">
        <?php foreach ($revenueMonths as $row): ?>
          <?php $height = max(8, (int)round(((int)$row['amount'] / $maxRevenue) * 100)); ?>
          <div class="flex-1 flex flex-col items-center justify-end gap-2 group">
            <span class="text-[10px] font-bold text-slate-500 opacity-0 group-hover:opacity-100 transition"><?= format_vnd((int)$row['amount']) ?></span>
            <div class="revenue-bar w-full max-w-14 rounded-t-lg bg-emerald-500" style="height: <?= $height ?>%"></div>
            <span class="text-[11px] text-slate-500 font-semibold"><?= e($row['label']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Trạng thái đơn -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-extrabold text-slate-900 mb-1">Tình trạng đơn thuê</h3>
    <p class="text-xs text-slate-500 mb-5">Tổng <?= (int)$stats['bookings_total'] ?> đơn trên hệ thống</p>
    <div class="space-y-4">
      <?php
      $statusRows = [
          ['Chờ xác nhận', $stats['bookings_pending'], 'amber'],
          ['Đã xác nhận', $stats['bookings_confirmed'], 'emerald'],
          ['Đang thuê', $stats['bookings_in_rental'], 'sky'],
          ['Hoàn thành', $stats['bookings_completed'], 'sky'],
          ['Đã hủy', $stats['bookings_cancelled'], 'rose'],
      ];
      foreach ($statusRows as [$label, $value, $color]):
          $percent = $stats['bookings_total'] > 0 ? (int)round($value / $stats['bookings_total'] * 100) : 0;
      ?>
        <div>
          <div class="flex justify-between text-xs font-bold mb-1.5">
            <span class="text-slate-600"><?= e($label) ?></span>
            <span class="text-slate-900"><?= (int)$value ?> (<?= $percent ?>%)</span>
          </div>
          <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
            <div class="h-full rounded-full bg-<?= $color ?>-500" style="width: <?= $percent ?>%"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="<?= base_url('/admin/bookings') ?>" class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-emerald-600 hover:text-emerald-700">
      Xem tất cả đơn <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
  <!-- Đơn gần đây -->
  <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
      <h3 class="font-extrabold text-slate-900">Đơn thuê gần đây</h3>
      <a href="<?= base_url('/admin/bookings') ?>" class="text-xs font-bold text-emerald-600 hover:underline">Xem tất cả</a>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Mã đơn</th>
            <th class="px-4 py-3 font-bold">Khách / Xe</th>
            <th class="px-4 py-3 font-bold">Thời gian</th>
            <th class="px-4 py-3 font-bold">Trạng thái</th>
            <th class="px-6 py-3 font-bold text-right">Tổng</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$recentBookings): ?>
            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm">Chưa có đơn thuê nào.</td></tr>
          <?php else: ?>
            <?php foreach ($recentBookings as $b): ?>
              <tr class="hover:bg-slate-50">
                <td class="px-6 py-3">
                  <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" class="font-bold text-emerald-600 hover:underline">#<?= e($b['booking_code']) ?></a>
                </td>
                <td class="px-4 py-3">
                  <p class="font-semibold text-slate-800"><?= e($b['customer_name']) ?></p>
                  <p class="text-xs text-slate-500"><?= e($b['car_name']) ?></p>
                </td>
                <td class="px-4 py-3 text-xs text-slate-500"><?= format_date($b['pickup_date'], 'd/m/Y') ?> → <?= format_date($b['return_date'], 'd/m/Y') ?></td>
                <td class="px-4 py-3"><?= status_badge($b['status']) ?></td>
                <td class="px-6 py-3 text-right font-extrabold text-slate-900"><?= format_vnd((int)$b['total_amount']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
=======
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Bảng điều khiển Quản trị & Chủ xe</h1>

  <!-- Stats -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
      <span class="text-xs font-bold uppercase text-slate-400">Tổng số xe đang quản lý</span>
      <div class="text-3xl font-extrabold text-slate-900 mt-1"><?= count($cars) ?> xe</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
      <span class="text-xs font-bold uppercase text-slate-400">Tổng đơn đặt xe</span>
      <div class="text-3xl font-extrabold text-emerald-600 mt-1"><?= count($bookings) ?> đơn</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
      <span class="text-xs font-bold uppercase text-slate-400">Doanh thu ước tính</span>
      <div class="text-3xl font-extrabold text-amber-600 mt-1"><?= format_vnd($revenue) ?></div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Add Car Form -->
    <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 h-fit">
      <h2 class="text-lg font-extrabold text-slate-900 mb-4">+ Thêm xe mới cho thuê</h2>
      <form method="POST" action="<?= base_url('/admin/car/store') ?>" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-bold mb-1">Tên mẫu xe *</label>
          <input type="text" name="name" required placeholder="VD: Mazda CX-5 Premium 2025" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold mb-1">Hãng xe</label>
            <select name="brand" class="w-full h-10 px-3 rounded-xl border border-slate-200">
              <option>VinFast</option><option>Mazda</option><option>Hyundai</option><option>Toyota</option><option>Kia</option><option>Ford</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold mb-1">Phân khúc</label>
            <select name="category" class="w-full h-10 px-3 rounded-xl border border-slate-200">
              <option>4 chỗ</option><option>5 chỗ</option><option>7 chỗ</option><option>Xe điện</option><option>Bán tải</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold mb-1">Nhiên liệu</label>
            <select name="fuel" class="w-full h-10 px-3 rounded-xl border border-slate-200">
              <option>Xăng</option><option>Dầu</option><option>Điện</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold mb-1">Giá thuê/ngày (VNĐ) *</label>
            <input type="number" name="price_per_day" required min="300000" step="50000" value="950000" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold mb-1">Thành phố</label>
            <select name="city" class="w-full h-10 px-3 rounded-xl border border-slate-200">
              <option>Hà Nội</option><option>TP.HCM</option><option>Đà Nẵng</option><option>Phú Quốc</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold mb-1">Quận/Huyện giao xe *</label>
            <input type="text" name="district" required placeholder="VD: Cầu Giấy, Hà Nội" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">Tên chủ xe *</label>
          <input type="text" name="host_name" required value="VietCar Partner" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">URL hình ảnh xe</label>
          <input type="url" name="image" placeholder="https://images.unsplash.com/..." class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">Mô tả chi tiết</label>
          <textarea name="description" rows="2" class="w-full p-3 rounded-xl border border-slate-200" placeholder="Xe đời mới, bảo dưỡng định kỳ..."></textarea>
        </div>
        <button type="submit" class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Lưu xe vào CSDL</button>
      </form>
    </div>

    <!-- Car Table -->
    <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 overflow-x-auto">
      <h2 class="text-lg font-extrabold text-slate-900 mb-4">Danh sách xe trong Database</h2>
      <a href="<?= base_url('/admin/support') ?>" class="inline-block mb-3 text-sm font-bold text-emerald-700 hover:underline">Xem lịch sử hỗ trợ khách hàng</a>
      <table class="w-full text-left text-sm border-collapse">
        <thead>
          <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
            <th class="py-3">Xe</th>
            <th class="py-3">Khu vực</th>
            <th class="py-3">Giá/ngày</th>
            <th class="py-3 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($cars as $c): ?>
            <tr>
              <td class="py-3 font-bold text-slate-900"><?= e($c['name']) ?></td>
              <td class="py-3 text-xs text-slate-600"><?= e($c['city']) ?></td>
              <td class="py-3 font-bold text-emerald-600"><?= format_vnd((int)$c['price_per_day']) ?></td>
              <td class="py-3 text-right">
                <form method="POST" action="<?= base_url('/admin/car/delete') ?>" onsubmit="return confirm('Xóa xe này khỏi CSDL?')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="car_id" value="<?= (int)$c['id'] ?>" />
                  <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Xóa</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        </tbody>
      </table>
    </div>
  </div>
<<<<<<< HEAD

  <!-- Xe thuê nhiều -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-extrabold text-slate-900 mb-4">Xe được thuê nhiều nhất</h3>
    <div class="space-y-3">
      <?php if (!$topCars): ?>
        <p class="text-sm text-slate-400">Chưa có dữ liệu.</p>
      <?php else: ?>
        <?php foreach ($topCars as $index => $car): ?>
          <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50">
            <span class="w-6 h-6 rounded-lg bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center"><?= $index + 1 ?></span>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-bold text-slate-800 truncate"><?= e($car['name']) ?></p>
              <p class="text-[11px] text-slate-500"><?= (int)$car['booking_count'] ?> đơn • <?= format_vnd((int)$car['revenue']) ?></p>
            </div>
            <i class="fa-solid fa-chevron-right text-slate-300 text-xs"></i>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Bản đồ đội xe -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
    <div>
      <h3 class="font-extrabold text-slate-900 flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
        Vị trí đội xe (dữ liệu mẫu)
      </h3>
      <p class="text-xs text-slate-500 mt-1">Vị trí minh họa từ dữ liệu mẫu trong CSDL; chưa kết nối GPS trực tuyến.</p>
    </div>
    <div class="flex flex-wrap gap-2">
      <button type="button" onclick="focusCity(21.0285,105.8048,12)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold">Hà Nội</button>
      <button type="button" onclick="focusCity(16.0544,108.2022,12)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold">Đà Nẵng</button>
      <button type="button" onclick="focusCity(10.7769,106.7009,12)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold">TP.HCM</button>
    </div>
  </div>
  <div id="fleet-map" class="w-full h-80 rounded-xl border border-slate-200"></div>
</div>

<script>
  const map = L.map('fleet-map').setView([21.0285, 105.8048], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);

  const carIcon = L.divIcon({
    html: '<div style="width:32px;height:32px;border-radius:9999px;background:#059669;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,.25);border:2px solid #fff;font-size:12px">🚗</div>',
    className: '', iconSize: [32, 32], iconAnchor: [16, 16]
  });

  const markers = {};

  function focusCity(lat, lng, zoom) { map.setView([lat, lng], zoom); }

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
        const html = '<div style="font-size:12px"><strong style="font-size:13px">' + escapeHtml(car.name) + '</strong><br/>'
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
=======
</div>

<!-- Nhúng thư viện bản đồ Leaflet miễn phí -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Khu vực Giám sát hành trình GPS -->
<div class="bg-white p-6 rounded-2xl border border-slate-200 mb-8">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
    <div>
      <h2 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
        Giám sát vị trí đội xe trực tuyến (GPS Tracking)
      </h2>
      <p class="text-xs text-slate-500">Tự động cập nhật tọa độ mỗi 3 giây • Bấm vào biểu tượng xe để xem tốc độ</p>
    </div>
    <div class="flex items-center gap-2">
      <button type="button" onclick="focusCity(21.0285, 105.8048, 12)" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200">Hà Nội</button>
      <button type="button" onclick="focusCity(16.0544, 108.2022, 12)" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200">Đà Nẵng</button>
      <button type="button" onclick="focusCity(10.7769, 106.7009, 12)" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200">TP.HCM</button>
      <button type="button" id="btn-sim" onclick="toggleSimulation()" class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
        ▶ Bật mô phỏng xe chạy
      </button>
    </div>
  </div>
  <div id="fleet-map" class="w-full h-96 rounded-xl border border-slate-200 z-10"></div>
</div>

<script>
  const map = L.map('fleet-map').setView([21.0285, 105.8048], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  const carIcon = L.divIcon({
    html: '<div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-lg border-2 border-white text-xs"><i class="fa-solid fa-car"></i></div>',
    className: '',
    iconSize: [32, 32],
    iconAnchor: [16, 16]
  });

  let markers = {};
  let simInterval = null;

  function focusCity(lat, lng, zoom) {
    map.setView([lat, lng], zoom);
  }

  async function fetchCarLocations() {
    const res = await fetch('<?= base_url('/api/cars/locations') ?>');
    const cars = await res.json();

    cars.forEach(car => {
      const lat = parseFloat(car.lat);
      const lng = parseFloat(car.lng);
      const popupHtml = `
        <div class="text-xs">
          <strong class="text-slate-900 text-sm">${car.name}</strong><br>
          <span>Khu vực: ${car.district}</span><br>
          <span>Tốc độ hiện tại: <strong class="text-emerald-600">${car.speed} km/h</strong></span>
        </div>
      `;

      if (markers[car.id]) {
        markers[car.id].setLatLng([lat, lng]);
        markers[car.id].setPopupContent(popupHtml);
      } else {
        markers[car.id] = L.marker([lat, lng], { icon: carIcon })
          .addTo(map)
          .bindPopup(popupHtml);
      }
    });
  }

  function toggleSimulation() {
    const btn = document.getElementById('btn-sim');
    if (simInterval) {
      clearInterval(simInterval);
      simInterval = null;
      btn.textContent = '▶ Bật mô phỏng xe chạy';
      btn.classList.replace('bg-rose-600', 'bg-emerald-600');
    } else {
      btn.textContent = '⏸ Đang mô phỏng (Dừng)';
      btn.classList.replace('bg-emerald-600', 'bg-rose-600');
      simInterval = setInterval(async () => {
        await fetch('<?= base_url('/api/cars/simulate') ?>', {
          method: 'POST',
          headers: { 'X-CSRF-Token': '<?= e(csrf_token()) ?>' }
        });
        await fetchCarLocations();
      }, 2500);
    }
  }

  fetchCarLocations();
</script>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
