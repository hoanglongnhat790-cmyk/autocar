<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý khách hàng</h2>
    <p class="text-sm text-slate-500 mt-1">Hồ sơ cá nhân, căn cước công dân và bằng lái xe.</p>
  </div>
  <a href="<?= base_url('/admin/customers/create') ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm">
    <i class="fa-solid fa-user-plus mr-2"></i> Thêm khách hàng
  </a>
</div>

<!-- Search -->
<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-sm">
  <form method="GET" action="<?= base_url('/admin/customers') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <div class="sm:col-span-2">
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Tìm kiếm</label>
      <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên, SĐT, CCCD, bằng lái..."
               class="w-full h-10 pl-9 pr-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Trạng thái</label>
      <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
        <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Tất cả</option>
        <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
        <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Tạm khóa</option>
      </select>
    </div>
    <div class="flex gap-2">
      <a href="<?= base_url('/admin/customers') ?>" class="inline-flex items-center justify-center px-4 h-10 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50">Đặt lại</a>
      <button type="submit" class="flex-1 h-10 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600"><i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm</button>
    </div>
  </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <h3 class="font-extrabold text-slate-900">Danh sách khách hàng <span class="text-slate-400 font-normal text-sm">(<?= count($customers) ?>)</span></h3>
    <div class="relative">
      <i class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
      <input type="text" data-table-filter="#customerTable" placeholder="Lọc nhanh trong bảng..."
             class="h-9 pl-9 pr-3 rounded-xl border border-slate-200 text-xs w-56 outline-none focus:border-emerald-500" />
    </div>
  </div>
  <div class="overflow-x-auto">
    <table id="customerTable" class="data-table w-full text-left text-sm min-w-[980px]">
      <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
        <tr>
          <th class="px-6 py-3 font-bold">Khách hàng</th>
          <th class="px-4 py-3 font-bold">Liên lạc</th>
          <th class="px-4 py-3 font-bold">CCCD</th>
          <th class="px-4 py-3 font-bold">Bằng lái</th>
          <th class="px-4 py-3 font-bold">Tài khoản</th>
          <th class="px-4 py-3 font-bold">Trạng thái</th>
          <th class="px-6 py-3 font-bold text-right">Thao tác</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (!$customers): ?>
          <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">Chưa có khách hàng nào.</td></tr>
        <?php else: ?>
          <?php foreach ($customers as $customer): ?>
            <tr>
              <td class="px-6 py-3">
                <div class="flex items-center gap-3">
                  <img src="<?= e(media_url($customer['avatar'], 'https://placehold.co/200x200/10b981/ffffff?text=KH')) ?>" alt="" class="w-10 h-10 rounded-full object-cover bg-slate-100" />
                  <div>
                    <a href="<?= base_url('/admin/customers/detail?id=' . (int)$customer['id']) ?>" class="font-bold text-slate-900 hover:text-emerald-600"><?= e($customer['full_name']) ?></a>
                    <p class="text-[11px] text-slate-500"><?= format_date($customer['birthday'], 'd/m/Y') ?> • <?= e($customer['gender']) ?></p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3">
                <p class="text-xs font-semibold text-slate-700"><?= e($customer['phone']) ?></p>
                <p class="text-[11px] text-slate-500"><?= e($customer['email'] ?: '—') ?></p>
              </td>
              <td class="px-4 py-3">
                <p class="font-mono text-xs text-slate-700"><?= mask_text($customer['identity_number']) ?></p>
              </td>
              <td class="px-4 py-3">
                <p class="font-mono text-xs text-slate-700"><?= mask_text($customer['driver_license']) ?></p>
                <p class="text-[11px] text-slate-500">Hạng <?= e($customer['license_class'] ?: '—') ?> • <?= format_date($customer['license_expiry'], 'd/m/Y') ?></p>
              </td>
              <td class="px-4 py-3 text-xs">
                <?php if (!empty($customer['username'])): ?>
                  <span class="font-bold text-slate-700"><?= e($customer['username']) ?></span>
                  <p class="text-[11px] text-slate-500"><?= e($customer['account_role']) ?></p>
                <?php else: ?>
                  <span class="text-slate-400">Chưa có</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3"><?= status_badge($customer['status']) ?></td>
              <td class="px-6 py-3">
                <div class="flex items-center justify-end gap-1.5">
                  <a href="<?= base_url('/admin/customers/detail?id=' . (int)$customer['id']) ?>" title="Xem hồ sơ" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white flex items-center justify-center text-xs"><i class="fa-solid fa-eye"></i></a>
                  <a href="<?= base_url('/admin/customers/edit?id=' . (int)$customer['id']) ?>" title="Sửa" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white flex items-center justify-center text-xs"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="<?= base_url('/admin/customers/delete') ?>" data-confirm="Xóa khách hàng &quot;<?= e($customer['full_name']) ?>&quot; và tài khoản liên quan?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$customer['id'] ?>" />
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
