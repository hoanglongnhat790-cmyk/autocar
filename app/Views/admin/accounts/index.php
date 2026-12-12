<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý tài khoản</h2>
    <p class="text-sm text-slate-500 mt-1">Phân quyền truy cập: quản trị viên, nhân viên và khách hàng.</p>
  </div>
  <a href="<?= base_url('/admin/accounts/create') ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm">
    <i class="fa-solid fa-user-shield mr-2"></i> Thêm tài khoản
  </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <?php
  $roleCards = [
      ['Quản trị viên', $roleCounts['admin'], 'fa-crown', 'violet'],
      ['Nhân viên', $roleCounts['staff'], 'fa-user-tie', 'sky'],
      ['Khách hàng', $roleCounts['customer'], 'fa-user', 'slate'],
  ];
  foreach ($roleCards as [$label, $value, $icon, $color]): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-4 shadow-sm">
      <div class="w-11 h-11 rounded-xl bg-<?= $color ?>-50 text-<?= $color ?>-600 flex items-center justify-center"><i class="fa-solid <?= e($icon) ?>"></i></div>
      <div>
        <p class="text-[11px] font-bold uppercase text-slate-400"><?= e($label) ?></p>
        <p class="text-xl font-extrabold text-slate-900"><?= (int)$value ?></p>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-sm">
  <form method="GET" action="<?= base_url('/admin/accounts') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <div class="sm:col-span-2">
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Tìm kiếm</label>
      <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên đăng nhập, email, khách hàng..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Vai trò</label>
      <select name="role" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <option value="all" <?= $filters['role'] === 'all' ? 'selected' : '' ?>>Tất cả</option>
        <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
        <option value="staff" <?= $filters['role'] === 'staff' ? 'selected' : '' ?>>Nhân viên</option>
        <option value="customer" <?= $filters['role'] === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
      </select>
    </div>
    <div class="flex gap-2">
      <a href="<?= base_url('/admin/accounts') ?>" class="inline-flex items-center justify-center px-4 h-10 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50">Đặt lại</a>
      <button type="submit" class="flex-1 h-10 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600">Lọc</button>
    </div>
  </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100">
    <h3 class="font-extrabold text-slate-900">Danh sách tài khoản <span class="text-slate-400 font-normal text-sm">(<?= count($accounts) ?>)</span></h3>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table w-full text-left text-sm min-w-[820px]">
      <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
        <tr>
          <th class="px-6 py-3 font-bold">Tài khoản</th>
          <th class="px-4 py-3 font-bold">Khách hàng liên kết</th>
          <th class="px-4 py-3 font-bold">Vai trò</th>
          <th class="px-4 py-3 font-bold">Trạng thái</th>
          <th class="px-4 py-3 font-bold">Đăng nhập gần nhất</th>
          <th class="px-6 py-3 font-bold text-right">Thao tác</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (!$accounts): ?>
          <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">Không tìm thấy tài khoản nào.</td></tr>
        <?php else: ?>
          <?php foreach ($accounts as $account): ?>
            <tr>
              <td class="px-6 py-3">
                <p class="font-bold text-slate-900"><?= e($account['username']) ?></p>
                <p class="text-[11px] text-slate-500"><?= e($account['email'] ?: '—') ?></p>
              </td>
              <td class="px-4 py-3 text-xs">
                <?php if (!empty($account['customer_id'])): ?>
                  <a href="<?= base_url('/admin/customers/detail?id=' . (int)$account['customer_id']) ?>" class="font-semibold text-emerald-600 hover:underline"><?= e($account['customer_name']) ?></a>
                  <p class="text-[11px] text-slate-500"><?= e($account['customer_phone']) ?></p>
                <?php else: ?>
                  <span class="text-slate-400">—</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3"><?= status_badge($account['role']) ?></td>
              <td class="px-4 py-3"><?= status_badge($account['status']) ?></td>
              <td class="px-4 py-3 text-xs text-slate-500"><?= format_date($account['last_login_at']) ?></td>
              <td class="px-6 py-3">
                <div class="flex items-center justify-end gap-1.5">
                  <a href="<?= base_url('/admin/accounts/edit?id=' . (int)$account['id']) ?>" title="Sửa" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white flex items-center justify-center text-xs"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="<?= base_url('/admin/accounts/toggle') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$account['id'] ?>" />
                    <button type="submit" title="<?= $account['status'] === 'active' ? 'Tạm khóa' : 'Mở khóa' ?>" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid <?= $account['status'] === 'active' ? 'fa-lock' : 'fa-lock-open' ?>"></i>
                    </button>
                  </form>
                  <form method="POST" action="<?= base_url('/admin/accounts/delete') ?>" data-confirm="Xóa tài khoản &quot;<?= e($account['username']) ?>&quot;?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$account['id'] ?>" />
                    <button type="submit" title="Xóa" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center text-xs"><i class="fa-solid fa-trash"></i></button>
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
