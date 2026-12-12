<?php
$tab = $filters['tab'] ?? 'all';
$currentQuery = http_build_query(array_filter([
    'tab'          => $tab !== 'all' ? $tab : null,
    'q'            => $filters['q'] !== '' ? $filters['q'] : null,
    'status'       => $filters['status'] !== 'all' ? $filters['status'] : null,
    'rental_state' => $filters['rental_state'] !== 'all' ? $filters['rental_state'] : null,
    'brand'        => $filters['brand'] !== 'all' ? $filters['brand'] : null,
    'city'         => $filters['city'] !== 'all' ? $filters['city'] : null,
    'color'        => ($filters['color'] ?? 'all') !== 'all' ? $filters['color'] : null,
], static fn($v) => $v !== null));
$currentRedirect = '/admin/cars' . ($currentQuery !== '' ? '?' . $currentQuery : '');
$hexMap = $colorHexMap ?? [];

$tabItems = [
    ['all', 'Tất cả xe', 'fa-car-side', $summary['total'], 'emerald'],
    ['rented', 'Xe đang thuê & Tình trạng thuê', 'fa-route', $summary['rented'], 'sky'],
    ['maintenance', 'Xe đang bảo dưỡng', 'fa-wrench', $summary['maintenance'], 'amber'],
];

$statusChips = [
    ['all', 'Tất cả', $summary['total']],
    ['available', 'Sẵn sàng', $counts['available']],
    ['rented', 'Đang thuê / Có đơn', $summary['rented']],
    ['maintenance', 'Bảo dưỡng', $summary['maintenance']],
];

$rentalStateLabels = [
    'all'         => 'Tất cả tình trạng',
    'in_trip'     => 'Đang trong chuyến',
    'overdue'     => 'Quá hạn trả xe',
    'upcoming'    => 'Sắp nhận xe',
    'pending'     => 'Chờ xác nhận',
    'manual'      => 'Đang thuê (thủ công)',
    'idle'        => 'Trống lịch',
    'maintenance' => 'Đang bảo dưỡng',
];
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý xe</h2>
    <p class="text-sm text-slate-500 mt-1">Theo dõi đội xe, xe đang cho thuê, tình trạng đơn thuê và lịch bảo dưỡng.</p>
  </div>
  <a href="<?= base_url('/admin/cars/create') ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm">
    <i class="fa-solid fa-plus mr-2"></i> Thêm xe mới
  </a>
</div>

<!-- Thống kê nhanh đội xe -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  <a href="<?= base_url('/admin/cars?tab=all') ?>" class="bg-white rounded-2xl border <?= $tab === 'all' && $filters['status'] === 'all' ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200' ?> p-4 shadow-sm hover:shadow-md transition">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Số lượng xe</p>
        <p class="mt-1.5 text-2xl font-extrabold text-slate-900"><?= (int)$summary['total'] ?> <span class="text-xs font-bold text-slate-400">xe</span></p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center"><i class="fa-solid fa-car-side"></i></div>
    </div>
    <p class="mt-2.5 text-[11px] text-slate-500"><?= (int)$counts['available'] ?> sẵn sàng nhận khách</p>
  </a>

  <a href="<?= base_url('/admin/cars?tab=all&status=available&rental_state=idle') ?>" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Sẵn sàng trống lịch</p>
        <p class="mt-1.5 text-2xl font-extrabold text-emerald-600"><?= (int)$summary['available'] ?> <span class="text-xs font-bold text-slate-400">xe</span></p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-circle-check"></i></div>
    </div>
    <p class="mt-2.5 text-[11px] text-slate-500">Không có đơn mở hoặc bảo dưỡng</p>
  </a>

  <a href="<?= base_url('/admin/cars?tab=rented') ?>" class="bg-white rounded-2xl border <?= $tab === 'rented' ? 'border-sky-400 ring-2 ring-sky-100' : 'border-slate-200' ?> p-4 shadow-sm hover:shadow-md transition">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Đang thuê &amp; Có lịch</p>
        <p class="mt-1.5 text-2xl font-extrabold text-sky-600"><?= (int)$summary['rented'] ?> <span class="text-xs font-bold text-slate-400">xe</span></p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center"><i class="fa-solid fa-route"></i></div>
    </div>
    <p class="mt-2.5 text-[11px] text-slate-500">
      <?= (int)$summary['in_trip'] ?> đang chạy
      <?php if ($summary['overdue'] > 0): ?>
        • <span class="text-rose-600 font-bold"><?= (int)$summary['overdue'] ?> quá hạn</span>
      <?php endif; ?>
      <?php if ($summary['upcoming'] + $summary['pending'] > 0): ?>
        • <?= (int)($summary['upcoming'] + $summary['pending']) ?> sắp nhận/chờ
      <?php endif; ?>
    </p>
  </a>

  <a href="<?= base_url('/admin/cars?tab=maintenance') ?>" class="bg-white rounded-2xl border <?= $tab === 'maintenance' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200' ?> p-4 shadow-sm hover:shadow-md transition">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Xe đang bảo dưỡng</p>
        <p class="mt-1.5 text-2xl font-extrabold text-amber-600"><?= (int)$summary['maintenance'] ?> <span class="text-xs font-bold text-slate-400">xe</span></p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fa-solid fa-wrench"></i></div>
    </div>
    <p class="mt-2.5 text-[11px] text-slate-500">Tạm ngừng nhận đơn trên website</p>
  </a>
</div>

<!-- Tabs chuyển chế độ xem -->
<div class="flex flex-wrap gap-2 mb-5">
  <?php foreach ($tabItems as [$tabKey, $tabLabel, $tabIcon, $tabCount, $tabColor]): ?>
    <?php $isActiveTab = $tab === $tabKey; ?>
    <a href="<?= base_url('/admin/cars?tab=' . $tabKey) ?>"
       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold border transition <?= $isActiveTab ? 'bg-slate-900 border-slate-900 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300 hover:text-slate-900' ?>">
      <i class="fa-solid <?= e($tabIcon) ?> <?= $isActiveTab ? 'text-' . $tabColor . '-400' : 'text-slate-400' ?>"></i>
      <span><?= e($tabLabel) ?></span>
      <span class="px-2 py-0.5 rounded-full text-[10px] <?= $isActiveTab ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-600' ?>"><?= (int)$tabCount ?></span>
      <?php if ($tabKey === 'rented' && $summary['overdue'] > 0): ?>
        <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px]"><?= (int)$summary['overdue'] ?> quá hạn</span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Bộ lọc -->
<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-sm">
  <form method="GET" action="<?= base_url('/admin/cars') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <input type="hidden" name="tab" value="<?= e($tab) ?>" />
    <div class="lg:col-span-2">
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Tìm kiếm</label>
      <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên xe, biển số, khách thuê, mã đơn..."
               class="w-full h-10 pl-9 pr-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
    </div>

    <?php if ($tab === 'all'): ?>
      <div>
        <label class="block text-[11px] font-bold text-slate-500 mb-1">Trạng thái xe</label>
        <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <?php foreach (['all' => 'Tất cả', 'available' => 'Sẵn sàng', 'rented' => 'Đang thuê / Có đơn', 'maintenance' => 'Bảo dưỡng'] as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>

    <?php if ($tab !== 'maintenance'): ?>
      <div>
        <label class="block text-[11px] font-bold text-slate-500 mb-1">Tình trạng thuê</label>
        <select name="rental_state" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <?php
          $stateOptions = $tab === 'rented'
              ? ['all' => 'Tất cả đang thuê', 'in_trip' => 'Đang trong chuyến', 'overdue' => 'Quá hạn trả xe', 'upcoming' => 'Sắp nhận xe', 'pending' => 'Chờ xác nhận', 'manual' => 'Thuê thủ công']
              : $rentalStateLabels;
          foreach ($stateOptions as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $filters['rental_state'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>

    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Hãng xe</label>
      <select name="brand" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <?php foreach (['all' => 'Tất cả', 'VinFast', 'Mazda', 'Hyundai', 'Toyota', 'Kia', 'Ford'] as $brand): ?>
          <?php $value = $brand === 'Tất cả' ? 'all' : $brand; ?>
          <option value="<?= e($value) ?>" <?= $filters['brand'] === $value ? 'selected' : '' ?>><?= e($brand) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Thành phố</label>
      <select name="city" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <?php foreach (['all' => 'Tất cả', 'Hà Nội', 'TP.HCM', 'Đà Nẵng', 'Phú Quốc'] as $city): ?>
          <?php $value = $city === 'Tất cả' ? 'all' : $city; ?>
          <option value="<?= e($value) ?>" <?= $filters['city'] === $value ? 'selected' : '' ?>><?= e($city) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Màu xe</label>
      <select name="color" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <option value="all" <?= ($filters['color'] ?? 'all') === 'all' ? 'selected' : '' ?>>Tất cả màu</option>
        <?php foreach (($colorOptions ?? []) as $colorItem): ?>
          <option value="<?= e($colorItem['name']) ?>" <?= ($filters['color'] ?? 'all') === $colorItem['name'] ? 'selected' : '' ?>>
            <?= e($colorItem['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="lg:col-span-6 flex gap-2 justify-end">
      <a href="<?= base_url('/admin/cars?tab=' . e($tab)) ?>" class="inline-flex items-center justify-center px-4 h-10 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50">Đặt lại</a>
      <button type="submit" class="px-5 h-10 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600"><i class="fa-solid fa-filter mr-1"></i> Lọc</button>
    </div>
  </form>
</div>

<?php if ($tab === 'rented'): ?>
  <!-- Chips tình trạng thuê chi tiết -->
  <div class="flex flex-wrap gap-2 mb-5">
    <?php
    $rentedChips = [
        ['all', 'Tất cả đang thuê', $summary['rented']],
        ['in_trip', 'Đang trong chuyến', $summary['in_trip']],
        ['overdue', 'Quá hạn trả xe', $summary['overdue']],
        ['upcoming', 'Sắp nhận xe', $summary['upcoming']],
        ['pending', 'Chờ xác nhận', $summary['pending']],
        ['manual', 'Thuê thủ công', $summary['manual']],
    ];
    foreach ($rentedChips as [$stateKey, $stateLabel, $stateTotal]):
        $q = http_build_query(array_merge($_GET, ['tab' => 'rented', 'rental_state' => $stateKey]));
    ?>
      <a href="<?= base_url('/admin/cars?' . $q) ?>" class="px-3.5 py-2 rounded-xl text-xs font-bold border <?= $filters['rental_state'] === $stateKey ? 'bg-sky-600 border-sky-600 text-white' : 'bg-white border-slate-200 text-slate-600 hover:border-sky-300' ?>">
        <?= e($stateLabel) ?> <span class="ml-1 opacity-75"><?= (int)$stateTotal ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Bảng chuyên biệt: Xe đang thuê & Tình trạng thuê -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="font-extrabold text-slate-900">Xe đang thuê &amp; tình trạng thuê <span class="text-slate-400 font-normal text-sm">(<?= count($cars) ?>)</span></h3>
        <p class="text-xs text-slate-500 mt-0.5">Hiển thị các xe đang có chuyến đi, quá hạn trả xe, sắp nhận xe hoặc đang bật trạng thái thuê.</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm min-w-[980px]">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Xe / Biển số</th>
            <th class="px-4 py-3 font-bold">Khách thuê</th>
            <th class="px-4 py-3 font-bold">Đơn thuê &amp; Thời gian</th>
            <th class="px-4 py-3 font-bold">Tình trạng thuê</th>
            <th class="px-4 py-3 font-bold">Giá trị đơn</th>
            <th class="px-6 py-3 font-bold text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$cars): ?>
            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">Không có xe nào đang thuê phù hợp với bộ lọc.</td></tr>
          <?php else: ?>
            <?php foreach ($cars as $car): ?>
              <?php
              $b = $car['active_booking'];
              $state = $car['rental_state'];
              $hint = $b ? rental_time_hint($b['pickup_date'], $b['return_date'], $state) : '';
              ?>
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    <img src="<?= e(media_url($car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="" class="w-14 h-11 rounded-lg object-cover bg-slate-100" />
                    <div>
                      <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" class="font-bold text-slate-900 hover:text-emerald-600"><?= e($car['name']) ?></a>
                      <p class="text-[11px] text-slate-500 font-mono"><?= e($car['plate_number'] ?: '—') ?> <span class="font-sans">• <?= e($car['district']) ?></span></p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <?php if ($b): ?>
                    <?php $custName = $b['linked_customer_name'] ?: $b['customer_name']; ?>
                    <?php if (!empty($b['customer_id'])): ?>
                      <a href="<?= base_url('/admin/customers/detail?id=' . (int)$b['customer_id']) ?>" class="font-bold text-slate-800 hover:text-emerald-600"><?= e($custName) ?></a>
                    <?php else: ?>
                      <p class="font-bold text-slate-800"><?= e($custName) ?></p>
                    <?php endif; ?>
                    <p class="text-[11px] text-slate-500"><i class="fa-solid fa-phone mr-1 text-[10px]"></i><?= e($b['customer_phone']) ?></p>
                  <?php else: ?>
                    <span class="text-xs text-slate-400">Chưa gắn thông tin khách</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <?php if ($b): ?>
                    <div class="flex items-center gap-1.5">
                      <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" class="font-bold text-emerald-600 hover:underline">#<?= e($b['booking_code']) ?></a>
                      <?php if (($car['active_bookings_count'] ?? 0) > 1): ?>
                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold">+<?= (int)$car['active_bookings_count'] - 1 ?></span>
                      <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5"><?= format_date($b['pickup_date']) ?> → <?= format_date($b['return_date']) ?></p>
                  <?php else: ?>
                    <span class="text-xs text-slate-400">Cập nhật trạng thái thủ công</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <div><?= rental_state_badge($state) ?></div>
                  <?php if ($hint !== ''): ?>
                    <p class="text-[11px] font-bold mt-1 <?= $state === 'overdue' ? 'text-rose-600' : ($state === 'in_trip' ? 'text-sky-600' : 'text-slate-500') ?>">
                      <?= e($hint) ?>
                    </p>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <?php if ($b): ?>
                    <p class="font-extrabold text-emerald-600"><?= format_vnd((int)$b['total_amount']) ?></p>
                    <p class="text-[11px] text-slate-500"><?= (int)$b['rental_days'] ?> ngày • <?= $b['delivery_type'] === 'delivery' ? 'Giao tận nơi' : 'Nhận tại xe' ?></p>
                  <?php else: ?>
                    <p class="font-bold text-slate-700"><?= format_vnd((int)$car['price_per_day']) ?>/ngày</p>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <?php if ($b): ?>
                      <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" title="Xem chi tiết đơn" class="px-2.5 h-8 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white inline-flex items-center text-xs font-bold">
                        <i class="fa-solid fa-file-invoice mr-1"></i> Đơn
                      </a>
                      <?php if (in_array($state, ['in_trip', 'overdue'], true)): ?>
                        <form method="POST" action="<?= base_url('/admin/bookings/status') ?>" data-confirm="Xác nhận khách đã trả xe và hoàn thành đơn #<?= e($b['booking_code']) ?>?">
                          <?= csrf_field() ?>
                          <input type="hidden" name="id" value="<?= (int)$b['id'] ?>" />
                          <input type="hidden" name="status" value="completed" />
                          <input type="hidden" name="note" value="Xác nhận trả xe từ quản lý xe" />
                          <input type="hidden" name="redirect_to" value="<?= e($currentRedirect) ?>" />
                          <button type="submit" title="Hoàn thành chuyến & trả xe" class="px-2.5 h-8 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white inline-flex items-center text-xs font-bold">
                            <i class="fa-solid fa-check mr-1"></i> Trả xe
                          </button>
                        </form>
                      <?php endif; ?>
                    <?php else: ?>
                      <form method="POST" action="<?= base_url('/admin/cars/status') ?>" data-confirm="Chuyển xe &quot;<?= e($car['name']) ?>&quot; về trạng thái Sẵn sàng?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
                        <input type="hidden" name="status" value="available" />
                        <input type="hidden" name="redirect_to" value="<?= e($currentRedirect) ?>" />
                        <button type="submit" class="px-2.5 h-8 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white inline-flex items-center text-xs font-bold">
                          <i class="fa-solid fa-check mr-1"></i> Trả về sẵn sàng
                        </button>
                      </form>
                    <?php endif; ?>
                    <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" title="Chi tiết xe" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-eye"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($tab === 'maintenance'): ?>
  <!-- Bảng chuyên biệt: Xe đang bảo dưỡng -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <div>
        <h3 class="font-extrabold text-slate-900">Xe đang bảo dưỡng <span class="text-slate-400 font-normal text-sm">(<?= count($cars) ?>)</span></h3>
        <p class="text-xs text-slate-500 mt-0.5">Các xe đang tạm ngừng cho thuê để kiểm tra, sửa chữa hoặc đăng kiểm.</p>
      </div>
      <a href="<?= base_url('/admin/cars?tab=all') ?>" class="text-xs font-bold text-emerald-600 hover:underline">
        <i class="fa-solid fa-plus mr-1"></i> Chọn xe đưa vào bảo dưỡng
      </a>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm min-w-[960px]">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Xe / Biển số</th>
            <th class="px-4 py-3 font-bold">Odometer &amp; Giấy tờ</th>
            <th class="px-4 py-3 font-bold">Nội dung bảo dưỡng</th>
            <th class="px-4 py-3 font-bold">Thời gian bảo dưỡng</th>
            <th class="px-6 py-3 font-bold text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$cars): ?>
            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Hiện không có xe nào đang bảo dưỡng.</td></tr>
          <?php else: ?>
            <?php $todayStr = date('Y-m-d'); ?>
            <?php foreach ($cars as $car): ?>
              <?php
              $regExpired = !empty($car['registration_expiry']) && $car['registration_expiry'] <= date('Y-m-d', strtotime('+30 days'));
              $insExpired = !empty($car['insurance_expiry']) && $car['insurance_expiry'] <= date('Y-m-d', strtotime('+30 days'));
              $maintOverdue = !empty($car['maintenance_end']) && $car['maintenance_end'] < $todayStr;
              ?>
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    <img src="<?= e(media_url($car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="" class="w-14 h-11 rounded-lg object-cover bg-slate-100" />
                    <div>
                      <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" class="font-bold text-slate-900 hover:text-emerald-600"><?= e($car['name']) ?></a>
                      <p class="text-[11px] text-slate-500 font-mono"><?= e($car['plate_number'] ?: '—') ?> <span class="font-sans">• <?= e($car['district']) ?></span></p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3 text-xs">
                  <p class="font-bold text-slate-800"><?= number_format((int)$car['odometer']) ?> km</p>
                  <p class="text-[11px] mt-0.5 <?= $regExpired ? 'text-rose-600 font-bold' : 'text-slate-500' ?>">
                    Đăng kiểm: <?= format_date($car['registration_expiry'], 'd/m/Y') ?>
                  </p>
                  <p class="text-[11px] <?= $insExpired ? 'text-rose-600 font-bold' : 'text-slate-500' ?>">
                    Bảo hiểm: <?= format_date($car['insurance_expiry'], 'd/m/Y') ?>
                  </p>
                </td>
                <td class="px-4 py-3">
                  <div class="mb-1"><?= rental_state_badge('maintenance') ?></div>
                  <p class="text-xs text-slate-700 font-medium"><?= e(!empty($car['maintenance_note']) ? $car['maintenance_note'] : 'Chưa ghi chú hạng mục bảo dưỡng') ?></p>
                  <?php if (!empty($car['active_booking'])): ?>
                    <p class="text-[11px] text-rose-600 font-bold mt-1">
                      <i class="fa-solid fa-triangle-exclamation mr-1"></i>Đang có đơn #<?= e($car['active_booking']['booking_code']) ?> chưa đóng
                    </p>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-xs">
                  <p class="text-slate-600">Bắt đầu: <strong><?= format_date($car['maintenance_start'], 'd/m/Y') ?></strong></p>
                  <p class="mt-0.5 <?= $maintOverdue ? 'text-rose-600 font-bold' : 'text-slate-600' ?>">
                    Dự kiến xong: <strong><?= format_date($car['maintenance_end'], 'd/m/Y') ?></strong>
                    <?= $maintOverdue ? ' (Quá hạn)' : '' ?>
                  </p>
                </td>
                <td class="px-6 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <button type="button"
                            data-maintenance-modal
                            data-car-id="<?= (int)$car['id'] ?>"
                            data-car-name="<?= e($car['name']) ?>"
                            data-note="<?= e($car['maintenance_note'] ?? '') ?>"
                            data-start="<?= e($car['maintenance_start'] ?? date('Y-m-d')) ?>"
                            data-end="<?= e($car['maintenance_end'] ?? '') ?>"
                            class="px-2.5 h-8 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-500 hover:text-white inline-flex items-center text-xs font-bold">
                      <i class="fa-solid fa-pen-to-square mr-1"></i> Ghi chú
                    </button>
                    <form method="POST" action="<?= base_url('/admin/cars/status') ?>" data-confirm="Xác nhận xe &quot;<?= e($car['name']) ?>&quot; đã bảo dưỡng xong và sẵn sàng cho thuê?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
                      <input type="hidden" name="status" value="available" />
                      <input type="hidden" name="redirect_to" value="<?= e($currentRedirect) ?>" />
                      <button type="submit" class="px-2.5 h-8 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white inline-flex items-center text-xs font-bold">
                        <i class="fa-solid fa-check mr-1"></i> Hoàn tất
                      </button>
                    </form>
                    <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" title="Xem chi tiết" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-eye"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php else: ?>
  <!-- Chips trạng thái ở tab Tất cả -->
  <div class="flex flex-wrap gap-2 mb-5">
    <?php foreach ($statusChips as [$value, $label, $total]): ?>
      <?php $query = http_build_query(array_merge($_GET, ['tab' => 'all', 'status' => $value])); ?>
      <a href="<?= base_url('/admin/cars?' . $query) ?>" class="px-3.5 py-2 rounded-xl text-xs font-bold border <?= $filters['status'] === $value ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300' ?>">
        <?= e($label) ?> <span class="ml-1 opacity-70"><?= (int)$total ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Bảng tổng hợp tất cả xe -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <h3 class="font-extrabold text-slate-900">Danh sách xe <span class="text-slate-400 font-normal text-sm">(<?= count($cars) ?>)</span></h3>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm min-w-[1040px]">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Xe</th>
            <th class="px-4 py-3 font-bold">Biển số / Năm</th>
            <th class="px-4 py-3 font-bold">Khu vực / Giá</th>
            <th class="px-4 py-3 font-bold">Trạng thái xe</th>
            <th class="px-4 py-3 font-bold">Tình trạng thuê / Bảo dưỡng</th>
            <th class="px-6 py-3 font-bold text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$cars): ?>
            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">Không tìm thấy xe nào phù hợp.</td></tr>
          <?php else: ?>
            <?php foreach ($cars as $car): ?>
              <?php
              $b = $car['active_booking'];
              $state = $car['rental_state'];
              $hint = $b ? rental_time_hint($b['pickup_date'], $b['return_date'], $state) : '';
              ?>
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    <img src="<?= e(media_url($car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="" class="w-14 h-11 rounded-lg object-cover bg-slate-100" />
                    <div>
                      <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" class="font-bold text-slate-900 hover:text-emerald-600"><?= e($car['name']) ?></a>
                      <p class="text-[11px] text-slate-500 flex items-center gap-1.5 mt-0.5">
                        <span><?= e($car['brand']) ?> • <?= e($car['category']) ?> •</span>
                        <?php if (!empty($car['color'])): ?>
                          <span class="inline-flex items-center gap-1">
                            <span class="w-2.5 h-2.5 rounded-full border border-slate-300 inline-block" style="background-color: <?= e($hexMap[$car['color']] ?? '#cbd5e1') ?>"></span>
                            <?= e($car['color']) ?>
                          </span>
                        <?php else: ?>
                          <span>—</span>
                        <?php endif; ?>
                      </p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <p class="font-mono text-xs font-bold text-slate-700"><?= e($car['plate_number'] ?: '—') ?></p>
                  <p class="text-[11px] text-slate-500"><?= (int)$car['model_year'] ?> • <?= number_format((int)$car['odometer']) ?> km</p>
                </td>
                <td class="px-4 py-3">
                  <p class="text-xs text-slate-600"><?= e($car['district']) ?></p>
                  <p class="font-bold text-emerald-600 text-xs mt-0.5"><?= format_vnd((int)$car['price_per_day']) ?>/ngày</p>
                </td>
                <td class="px-4 py-3"><?= status_badge($car['status']) ?></td>
                <td class="px-4 py-3">
                  <?php if ($car['status'] === 'maintenance'): ?>
                    <div><?= rental_state_badge('maintenance') ?></div>
                    <p class="text-[11px] text-amber-800 mt-1">
                      <?= e(!empty($car['maintenance_note']) ? $car['maintenance_note'] : 'Đang bảo dưỡng') ?>
                      <?php if (!empty($car['maintenance_end'])): ?>
                        • Xong: <?= format_date($car['maintenance_end'], 'd/m/Y') ?>
                      <?php endif; ?>
                    </p>
                  <?php elseif ($b): ?>
                    <div class="flex flex-wrap items-center gap-1.5">
                      <?= rental_state_badge($state) ?>
                      <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$b['id']) ?>" class="text-[11px] font-bold text-emerald-600 hover:underline">#<?= e($b['booking_code']) ?></a>
                      <?php if (($car['active_bookings_count'] ?? 0) > 1): ?>
                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold">+<?= (int)$car['active_bookings_count'] - 1 ?></span>
                      <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-700 font-semibold mt-1">
                      <?= e($b['linked_customer_name'] ?: $b['customer_name']) ?> • <?= e($b['customer_phone']) ?>
                    </p>
                    <p class="text-[11px] <?= $state === 'overdue' ? 'text-rose-600 font-bold' : 'text-slate-500' ?>">
                      <?= format_date($b['pickup_date'], 'd/m H:i') ?> → <?= format_date($b['return_date'], 'd/m H:i') ?>
                      <?= $hint !== '' ? ' (' . e($hint) . ')' : '' ?>
                    </p>
                  <?php elseif ($car['status'] === 'rented'): ?>
                    <div><?= rental_state_badge('manual') ?></div>
                    <p class="text-[11px] text-slate-500 mt-1">Chưa gắn đơn đặt xe</p>
                  <?php else: ?>
                    <span class="text-xs text-emerald-700 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i>Trống lịch • Sẵn sàng</span>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <a href="<?= base_url('/admin/cars/detail?id=' . (int)$car['id']) ?>" title="Xem chi tiết" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/admin/cars/edit?id=' . (int)$car['id']) ?>" title="Sửa" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-pen"></i>
                    </a>
                    <?php if ($car['status'] === 'maintenance'): ?>
                      <form method="POST" action="<?= base_url('/admin/cars/status') ?>" data-confirm="Hoàn tất bảo dưỡng cho xe &quot;<?= e($car['name']) ?>&quot;?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
                        <input type="hidden" name="status" value="available" />
                        <input type="hidden" name="redirect_to" value="<?= e($currentRedirect) ?>" />
                        <button type="submit" title="Hoàn tất bảo dưỡng" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white flex items-center justify-center text-xs">
                          <i class="fa-solid fa-check"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <button type="button"
                              title="Chuyển sang bảo dưỡng"
                              data-maintenance-modal
                              data-car-id="<?= (int)$car['id'] ?>"
                              data-car-name="<?= e($car['name']) ?>"
                              data-note=""
                              data-start="<?= date('Y-m-d') ?>"
                              data-end=""
                              class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-wrench"></i>
                      </button>
                    <?php endif; ?>
                    <form method="POST" action="<?= base_url('/admin/cars/delete') ?>" data-confirm="Xóa xe &quot;<?= e($car['name']) ?>&quot; khỏi hệ thống?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
                      <button type="submit" title="Xóa" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<!-- Modal cập nhật / đưa xe vào bảo dưỡng -->
<div id="maintenanceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-wrench text-amber-500 mr-2"></i>Bảo dưỡng xe</h3>
        <p id="maintModalCarName" class="text-xs text-slate-500 mt-0.5"></p>
      </div>
      <button type="button" data-close-maint class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="<?= base_url('/admin/cars/status') ?>" class="p-6 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="maintModalCarId" value="" />
      <input type="hidden" name="status" value="maintenance" />
      <input type="hidden" name="redirect_to" value="<?= e($currentRedirect) ?>" />
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Hạng mục / Lý do bảo dưỡng</label>
        <input type="text" name="maintenance_note" id="maintModalNote" placeholder="VD: Bảo dưỡng 20.000km, thay dầu, kiểm tra phanh..."
               class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-amber-500 outline-none" />
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Ngày bắt đầu</label>
          <input type="date" name="maintenance_start" id="maintModalStart" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Dự kiến xong</label>
          <input type="date" name="maintenance_end" id="maintModalEnd" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" data-close-maint class="px-4 h-10 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50">Hủy</button>
        <button type="submit" class="px-5 h-10 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold">
          <i class="fa-solid fa-check mr-1"></i> Lưu bảo dưỡng
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('maintenanceModal');
    if (!modal) return;
    const carIdInput = document.getElementById('maintModalCarId');
    const carNameEl = document.getElementById('maintModalCarName');
    const noteInput = document.getElementById('maintModalNote');
    const startInput = document.getElementById('maintModalStart');
    const endInput = document.getElementById('maintModalEnd');

    document.querySelectorAll('[data-maintenance-modal]').forEach((btn) => {
      btn.addEventListener('click', () => {
        carIdInput.value = btn.dataset.carId || '';
        carNameEl.textContent = btn.dataset.carName || '';
        noteInput.value = btn.dataset.note || '';
        startInput.value = btn.dataset.start || '';
        endInput.value = btn.dataset.end || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      });
    });

    const closeModal = () => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    };
    document.querySelectorAll('[data-close-maint]').forEach((btn) => btn.addEventListener('click', closeModal));
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  })();
</script>
