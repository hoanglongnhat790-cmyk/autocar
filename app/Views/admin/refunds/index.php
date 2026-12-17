<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý yêu cầu hoàn tiền</h2>
    <p class="text-sm text-slate-500 mt-0.5">Xem xét, duyệt hoặc từ chối yêu cầu hoàn tiền từ khách hàng.</p>
  </div>
</div>

<!-- Thống kê nhanh -->
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
  <?php
  $cards = [
      ['Chờ duyệt', (int)($stats['pending'] ?? 0), 'amber'],
      ['Đã duyệt', (int)($stats['approved'] ?? 0), 'sky'],
      ['Đang hoàn tiền', (int)($stats['processing'] ?? 0), 'violet'],
      ['Hoàn tất', (int)($stats['completed'] ?? 0), 'emerald'],
      ['Từ chối', (int)($stats['rejected'] ?? 0), 'rose'],
  ];
  foreach ($cards as [$lbl, $cnt, $clr]): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
      <p class="text-xs font-bold text-slate-400 uppercase"><?= e($lbl) ?></p>
      <p class="text-2xl font-extrabold text-<?= e($clr) ?>-600 mt-1"><?= $cnt ?></p>
    </div>
  <?php endforeach; ?>
</div>

<!-- Bộ lọc -->
<form method="GET" action="<?= base_url('/admin/refunds') ?>" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm flex flex-wrap gap-3 items-center">
  <input type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Tìm mã đơn, tên khách, SĐT, lý do..."
         class="h-10 px-3 rounded-xl border border-slate-200 text-sm flex-1 min-w-[220px]" />
  <select name="status" class="h-10 px-3 rounded-xl border border-slate-200 text-sm">
    <?php foreach (['all' => 'Tất cả trạng thái', 'pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'processing' => 'Đang hoàn tiền', 'completed' => 'Hoàn tất', 'rejected' => 'Từ chối'] as $stVal => $stLbl): ?>
      <option value="<?= e($stVal) ?>" <?= ($filters['status'] ?? 'all') === $stVal ? 'selected' : '' ?>><?= e($stLbl) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 text-white text-sm font-bold">Lọc</button>
</form>

<!-- Bảng danh sách -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500 font-extrabold">
        <tr>
          <th class="px-6 py-3.5">Mã YC / Đơn</th>
          <th class="px-4 py-3.5">Khách hàng</th>
          <th class="px-4 py-3.5">Đã trả / Yêu cầu hoàn</th>
          <th class="px-4 py-3.5">Lý do</th>
          <th class="px-4 py-3.5">Trạng thái</th>
          <th class="px-4 py-3.5">Xử lý</th>
          <th class="px-6 py-3.5 text-right">Thao tác</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($refunds)): ?>
          <tr><td colspan="7" class="px-6 py-10 text-center text-slate-400">Chưa có yêu cầu hoàn tiền nào.</td></tr>
        <?php else: ?>
          <?php foreach ($refunds as $r): ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-6 py-3.5">
                <span class="font-extrabold text-slate-900">#RF<?= (int)$r['id'] ?></span>
                <div class="text-xs text-slate-500">Đơn #<?= e($r['booking_code']) ?> • <?= e($r['car_name']) ?></div>
              </td>
              <td class="px-4 py-3.5">
                <div class="font-bold text-slate-900"><?= e($r['customer_name']) ?></div>
                <div class="text-xs text-slate-500"><?= e($r['customer_phone']) ?></div>
              </td>
              <td class="px-4 py-3.5">
                <div class="text-xs text-slate-500">Đã trả: <?= format_vnd((int)$r['paid_amount']) ?></div>
                <div class="font-extrabold text-emerald-700">Hoàn: <?= format_vnd((int)$r['requested_amount']) ?></div>
              </td>
              <td class="px-4 py-3.5 max-w-xs">
                <p class="text-xs text-slate-700 line-clamp-2"><?= e($r['reason']) ?></p>
              </td>
              <td class="px-4 py-3.5"><?= refund_status_badge($r['status']) ?></td>
              <td class="px-4 py-3.5 text-xs text-slate-500">
                <?= !empty($r['processed_by']) ? e($r['processed_by']) : '—' ?>
                <?php if (!empty($r['processed_at'])): ?>
                  <div><?= format_date($r['processed_at']) ?></div>
                <?php endif; ?>
              </td>
              <td class="px-6 py-3.5 text-right">
                <a href="<?= base_url('/admin/refunds/detail?id=' . (int)$r['id']) ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-xs font-bold transition">
                  <i class="fa-solid fa-eye"></i> Chi tiết
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
