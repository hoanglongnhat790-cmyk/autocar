<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý đơn thuê</h2>
    <p class="text-sm text-slate-500 mt-1">Theo dõi chuyến đi và cập nhật trạng thái đơn nhanh chóng.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="<?= base_url('/admin/bookings/export') . (!empty($_SERVER['QUERY_STRING']) ? '?' . e($_SERVER['QUERY_STRING']) : '') ?>"
       class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">
      <i class="fa-solid fa-file-csv mr-1"></i> Xuất CSV
    </a>
    <a href="<?= base_url('/') ?>" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">
      <i class="fa-solid fa-plus mr-1"></i> Tạo đơn từ trang khách
    </a>
  </div>
</div>

<!-- Mini stats -->
<div class="grid grid-cols-2 lg:grid-cols-6 gap-3 mb-6">
  <?php
  $miniStats = [
      ['Tổng đơn', $stats['total'], 'slate', 'fa-file-invoice'],
      ['Chờ xác nhận', $stats['pending'], 'amber', 'fa-hourglass-half'],
      ['Đã xác nhận', $stats['confirmed'], 'emerald', 'fa-circle-check'],
      ['Hoàn thành', $stats['completed'], 'sky', 'fa-flag-checkered'],
      ['Doanh thu', format_vnd($stats['revenue']), 'violet', 'fa-wallet'],
      ['Doanh thu hôm nay', format_vnd($stats['today_revenue'] ?? 0), 'indigo', 'fa-calendar-day'],
  ];
  foreach ($miniStats as [$label, $value, $color, $icon]): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
      <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid <?= e($icon) ?> mr-1"></i><?= e($label) ?></p>
      <p class="text-lg font-extrabold mt-1.5 text-<?= $color === 'slate' ? 'slate-900' : $color . '-600' ?>"><?= e((string)$value) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<!-- Bộ lọc -->
<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-sm">
  <form method="GET" action="<?= base_url('/admin/bookings') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div class="lg:col-span-2">
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Tìm kiếm</label>
      <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Mã đơn, tên khách, SĐT, xe, biển số..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Trạng thái</label>
      <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Tất cả</option>
        <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
        <option value="confirmed" <?= $filters['status'] === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
        <option value="in_rental" <?= $filters['status'] === 'in_rental' ? 'selected' : '' ?>>Đang thuê</option>
        <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
        <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
        <option value="rejected" <?= $filters['status'] === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
      </select>
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Lịch sử</label>
      <select name="archive" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <option value="active" <?= $filters['archive'] === 'active' ? 'selected' : '' ?>>Đơn hiện tại</option>
        <option value="archived" <?= $filters['archive'] === 'archived' ? 'selected' : '' ?>>Đã lưu trữ</option>
      </select>
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Nhận xe từ</label>
      <input type="date" name="from" value="<?= e($filters['from']) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Trả xe đến</label>
      <input type="date" name="to" value="<?= e($filters['to']) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
    </div>
    <div class="lg:col-span-6 flex gap-2 justify-end">
      <a href="<?= base_url('/admin/bookings') ?>" class="inline-flex items-center justify-center px-4 h-10 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50">Đặt lại</a>
      <button type="submit" class="px-5 h-10 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600"><i class="fa-solid fa-filter mr-1"></i> Lọc đơn</button>
    </div>
  </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100">
    <h3 class="font-extrabold text-slate-900">Danh sách đơn thuê <span class="text-slate-400 font-normal text-sm">(<?= count($bookings) ?>)</span></h3>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table w-full text-left text-sm min-w-[1000px]">
      <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
        <tr>
          <th class="px-6 py-3 font-bold">Mã đơn</th>
          <th class="px-4 py-3 font-bold">Khách hàng</th>
          <th class="px-4 py-3 font-bold">Xe thuê</th>
          <th class="px-4 py-3 font-bold">Thời gian</th>
          <th class="px-4 py-3 font-bold">Tổng tiền</th>
          <th class="px-4 py-3 font-bold">Trạng thái</th>
          <th class="px-6 py-3 font-bold text-right">Chi tiết</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (!$bookings): ?>
          <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">Không tìm thấy đơn thuê nào.</td></tr>
        <?php else: ?>
          <?php foreach ($bookings as $booking): ?>
            <tr>
              <td class="px-6 py-3">
                <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$booking['id']) ?>" class="font-bold text-emerald-600 hover:underline">#<?= e($booking['booking_code']) ?></a>
                <p class="text-[11px] text-slate-400"><?= format_date($booking['created_at'], 'd/m/Y') ?></p>
              </td>
              <td class="px-4 py-3">
                <p class="font-semibold text-slate-800"><?= e($booking['customer_full_name'] ?: $booking['customer_name']) ?></p>
                <p class="text-[11px] text-slate-500"><?= e($booking['customer_phone'] ?: ($booking['linked_customer_phone'] ?? '')) ?></p>
              </td>
              <td class="px-4 py-3">
                <p class="font-semibold text-slate-800"><?= e($booking['car_name']) ?></p>
                <p class="font-mono text-[11px] text-slate-500"><?= e($booking['plate_number'] ?: '—') ?> • <?= (int)$booking['rental_days'] ?> ngày</p>
              </td>
              <td class="px-4 py-3 text-xs text-slate-500">
                <p><?= format_date($booking['pickup_date'], 'd/m/Y H:i') ?></p>
                <p>→ <?= format_date($booking['return_date'], 'd/m/Y H:i') ?></p>
              </td>
              <td class="px-4 py-3">
                <p class="font-extrabold text-emerald-600"><?= format_vnd((int)$booking['total_amount']) ?></p>
                <p class="mt-1 text-[11px] text-slate-500">Đã thu <?= format_vnd((int)($booking['paid_amount'] ?? 0)) ?></p>
                <div class="mt-1"><?= status_badge($booking['payment_status'] ?? 'unpaid') ?></div>
              </td>
              <td class="px-4 py-3">
                <form method="POST" action="<?= base_url('/admin/bookings/status') ?>" class="flex items-center gap-2">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>" />
                  <input type="hidden" name="redirect_to" value="/admin/bookings" />
                  <select name="status" data-auto-submit class="h-8 px-2 rounded-lg border border-slate-200 text-[11px] font-bold bg-white">
                    <?php
                      $statusLabels = [
                          'pending' => 'Chờ xác nhận',
                          'confirmed' => 'Đã xác nhận',
                          'in_rental' => 'Đang thuê',
                          'completed' => 'Hoàn thành',
                          'cancelled' => 'Đã hủy',
                          'rejected' => 'Từ chối'
                      ];
                      $availableStatuses = array_merge(
                          [$booking['status']],
                          $statusTransitions[$booking['status']] ?? []
                      );
                    ?>
                    <?php foreach (array_unique($availableStatuses) as $availableStatus): ?>
                      <option value="<?= e($availableStatus) ?>" <?= $booking['status'] === $availableStatus ? 'selected' : '' ?>>
                        <?= e($statusLabels[$availableStatus] ?? $availableStatus) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td class="px-6 py-3 text-right">
                <div class="inline-flex items-center justify-end gap-2 flex-wrap">
                  <?php if (($booking['delivery_type'] ?? 'pickup') === 'delivery'): ?>
                    <?php if (!empty($booking['delivery_lat']) && !empty($booking['delivery_lng'])): ?>
                      <a href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode((string)$booking['delivery_lat'] . ',' . (string)$booking['delivery_lng']) ?>"
                         target="_blank" rel="noopener noreferrer"
                         class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                        <i class="fa-solid fa-route"></i> Bắt đầu giao xe
                      </a>
                    <?php else: ?>
                      <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-400 text-[11px] font-semibold" title="Đơn chưa có tọa độ giao xe">
                        <i class="fa-solid fa-location-crosshairs"></i> Chưa có tọa độ
                      </span>
                    <?php endif; ?>
                  <?php endif; ?>
                  <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$booking['id']) ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-xs font-bold transition">
                    <i class="fa-solid fa-eye"></i> Xem
                  </a>
                  <?php if ($filters['archive'] === 'archived'): ?>
                    <form method="POST" action="<?= base_url('/admin/bookings/restore') ?>" data-confirm="Khôi phục đơn #<?= e($booking['booking_code']) ?> khỏi kho lưu trữ?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
                      <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                      <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold">
                        <i class="fa-solid fa-rotate-left"></i> Khôi phục
                      </button>
                    </form>
                  <?php elseif (in_array($booking['status'], ['completed', 'cancelled', 'rejected'], true)): ?>
                    <form method="POST" action="<?= base_url('/admin/bookings/archive') ?>" data-confirm="Lưu trữ đơn #<?= e($booking['booking_code']) ?>? Dữ liệu thanh toán, biên bản và nhật ký vẫn được giữ lại.">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
                      <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                      <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold">
                        <i class="fa-solid fa-box-archive"></i> Lưu trữ
                      </button>
                    </form>
                  <?php endif; ?>
                  <form method="POST" action="<?= base_url('/admin/bookings/delete') ?>" data-confirm="Xóa vĩnh viễn đơn #<?= e($booking['booking_code']) ?>? Hành động này không thể hoàn tác!">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
                    <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-600 text-white hover:bg-red-700 text-xs font-bold">
                      <i class="fa-solid fa-trash"></i> Xóa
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
