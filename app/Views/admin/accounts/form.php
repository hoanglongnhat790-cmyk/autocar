<?php
$isEdit = !empty($account);
$raw = function (string $key, string $default = '') use ($account): string {
    return (string)($_SESSION['old_input'][$key] ?? ($account[$key] ?? $default));
};
$val = fn(string $key, string $default = '') => e($raw($key, $default));
?>

<div class="flex items-center gap-3 mb-6">
  <a href="<?= base_url('/admin/accounts') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></a>
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900"><?= $isEdit ? 'Sửa tài khoản' : 'Thêm tài khoản mới' ?></h2>
    <p class="text-sm text-slate-500 mt-0.5">Cấp quyền truy cập hệ thống quản trị cho nhân viên hoặc khách hàng.</p>
  </div>
</div>

<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
  <form method="POST" action="<?= e($formAction) ?>" class="space-y-5">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
      <input type="hidden" name="id" value="<?= (int)$account['id'] ?>" />
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Tên đăng nhập <span class="text-rose-500">*</span></label>
        <input type="text" name="username" required value="<?= $val('username') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Email</label>
        <input type="email" name="email" value="<?= $val('email') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Mật khẩu <?= $isEdit ? '(để trống giữ nguyên)' : '*' ?></label>
        <div class="relative">
          <input type="password" name="password" id="accountPassword" <?= $isEdit ? '' : 'required' ?> placeholder="••••••" class="w-full h-10 px-3 pr-10 rounded-xl border border-slate-200 text-sm" />
          <button type="button" data-toggle-password="accountPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-eye"></i></button>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Vai trò</label>
        <select name="role" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <?php foreach (['customer' => 'Khách hàng', 'staff' => 'Nhân viên', 'admin' => 'Quản trị viên'] as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $raw('role', 'customer') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Khách hàng liên kết</label>
        <select name="customer_id" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="">Không liên kết</option>
          <?php foreach ($customers as $customerOption): ?>
            <option value="<?= (int)$customerOption['id'] ?>" <?= (string)$raw('customer_id') === (string)$customerOption['id'] ? 'selected' : '' ?>>
              <?= e($customerOption['full_name']) ?> • <?= e($customerOption['phone']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái</label>
        <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="active" <?= $raw('status', 'active') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
          <option value="inactive" <?= $raw('status', 'active') === 'inactive' ? 'selected' : '' ?>>Tạm khóa</option>
        </select>
      </div>
    </div>

    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
      <i class="fa-solid fa-triangle-exclamation mr-1"></i>
      Chỉ vai trò <strong>admin</strong> hoặc <strong>staff</strong> mới có thể đăng nhập vào trang quản trị.
    </div>

    <div class="flex gap-3 pt-2">
      <button type="submit" class="px-5 h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-200">
        <i class="fa-solid fa-floppy-disk mr-2"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo tài khoản' ?>
      </button>
      <a href="<?= base_url('/admin/accounts') ?>" class="px-5 h-11 leading-[2.75rem] rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-bold hover:bg-slate-50">Hủy</a>
    </div>
  </form>
</div>
