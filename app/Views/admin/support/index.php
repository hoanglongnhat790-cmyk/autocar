<?php
$statusMap = [
    'open' => ['Mới tiếp nhận', 'bg-amber-50 text-amber-700 border-amber-200'],
    'in_progress' => ['Đang xử lý', 'bg-zinc-100 text-zinc-700 border-zinc-300'],
    'resolved' => ['Đã giải quyết', 'bg-zinc-900 text-white border-zinc-900'],
];
?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-zinc-900">Yêu cầu hỗ trợ khách hàng</h2>
    <p class="text-sm text-zinc-500 mt-1">Tiếp nhận, phân loại và phản hồi yêu cầu hỗ trợ từ khách thuê xe.</p>
  </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-zinc-400">Tổng yêu cầu</p>
    <p class="text-xl font-extrabold text-zinc-900 mt-1"><?= (int)$stats['total'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-zinc-400">Mới tiếp nhận</p>
    <p class="text-xl font-extrabold text-amber-600 mt-1"><?= (int)$stats['open'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-zinc-400">Đang xử lý</p>
    <p class="text-xl font-extrabold text-zinc-700 mt-1"><?= (int)$stats['in_progress'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-zinc-400">Đã giải quyết</p>
    <p class="text-xl font-extrabold text-zinc-900 mt-1"><?= (int)$stats['resolved'] ?></p>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-sm">
  <form method="GET" action="<?= base_url('/admin/support') ?>" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
    <div class="flex-1">
      <label class="block text-[11px] font-bold text-zinc-500 mb-1">Tìm kiếm</label>
      <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên khách, SĐT, mã đơn, tiêu đề..."
             class="w-full h-10 px-3 rounded-xl border border-zinc-200 text-sm" />
    </div>
    <div class="sm:w-48">
      <label class="block text-[11px] font-bold text-zinc-500 mb-1">Trạng thái</label>
      <select name="status" class="w-full h-10 px-3 rounded-xl border border-zinc-200 text-sm">
        <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Tất cả</option>
        <option value="open" <?= $filters['status'] === 'open' ? 'selected' : '' ?>>Mới tiếp nhận</option>
        <option value="in_progress" <?= $filters['status'] === 'in_progress' ? 'selected' : '' ?>>Đang xử lý</option>
        <option value="resolved" <?= $filters['status'] === 'resolved' ? 'selected' : '' ?>>Đã giải quyết</option>
      </select>
    </div>
    <button type="submit" data-ripple class="admin-btn admin-btn-primary px-5 h-10 rounded-xl text-white text-sm font-bold">
      <i class="fa-solid fa-filter mr-1"></i> Lọc
    </button>
  </form>
</div>

<div class="space-y-4">
  <?php if (!$tickets): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-zinc-400 text-sm">
      Chưa có yêu cầu hỗ trợ nào phù hợp.
    </div>
  <?php else: ?>
    <?php foreach ($tickets as $tk): ?>
      <?php [$label, $badgeClass] = $statusMap[$tk['status']] ?? ['Mới tiếp nhận', 'bg-zinc-100 text-zinc-700 border-zinc-200']; ?>
      <div class="admin-panel bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-mono text-zinc-400">#<?= (int)$tk['id'] ?></span>
              <h3 class="font-extrabold text-zinc-900"><?= e($tk['subject']) ?></h3>
              <?php if (!empty($tk['booking_code'])): ?>
                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-[11px] font-mono font-bold">#<?= e($tk['booking_code']) ?></span>
              <?php endif; ?>
            </div>
            <p class="text-xs text-zinc-500 mt-1">
              <strong><?= e($tk['name']) ?></strong> • <?= e($tk['phone']) ?>
              <?php if (!empty($tk['email'])): ?> • <?= e($tk['email']) ?><?php endif; ?>
              • <?= format_date($tk['created_at']) ?>
            </p>
          </div>
          <span class="px-2.5 py-1 rounded-full border text-[11px] font-bold <?= e($badgeClass) ?>"><?= e($label) ?></span>
        </div>

        <p class="text-sm text-zinc-700 bg-zinc-50 border border-zinc-100 rounded-xl p-3.5 mb-4"><?= e($tk['message']) ?></p>

        <form method="POST" action="<?= base_url('/admin/support/reply') ?>" class="grid grid-cols-1 lg:grid-cols-[1fr_180px_auto] gap-3 items-start">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$tk['id'] ?>" />
          <input type="text" name="admin_reply" required value="<?= e($tk['admin_reply'] ?? '') ?>"
                 placeholder="Nhập nội dung phản hồi cho khách hàng..."
                 class="w-full h-10 px-3 rounded-xl border border-zinc-200 text-sm" />
          <select name="status" class="w-full h-10 px-3 rounded-xl border border-zinc-200 text-sm">
            <option value="open" <?= $tk['status'] === 'open' ? 'selected' : '' ?>>Mới tiếp nhận</option>
            <option value="in_progress" <?= $tk['status'] === 'in_progress' ? 'selected' : '' ?>>Đang xử lý</option>
            <option value="resolved" <?= $tk['status'] === 'resolved' ? 'selected' : '' ?>>Đã giải quyết</option>
          </select>
          <button type="submit" data-ripple class="admin-btn admin-btn-primary h-10 px-4 rounded-xl text-white text-xs font-bold">
            <i class="fa-solid fa-reply mr-1"></i> Lưu phản hồi
          </button>
        </form>
        <?php if (!empty($tk['replied_at'])): ?>
          <p class="text-[11px] text-zinc-400 mt-2">Cập nhật bởi <strong><?= e($tk['replied_by'] ?: 'admin') ?></strong> lúc <?= format_date($tk['replied_at']) ?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
