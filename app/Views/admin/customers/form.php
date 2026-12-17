<?php
$isEdit = !empty($customer);
$raw = function (string $key, string $default = '') use ($customer): string {
    return (string)($_SESSION['old_input'][$key] ?? ($customer[$key] ?? $default));
};
$val = fn(string $key, string $default = '') => e($raw($key, $default));
$hasAccount = isset($_SESSION['old_input']) ? !empty($_SESSION['old_input']['create_account']) : !empty($account);
$accountUsername = e($_SESSION['old_input']['account_username'] ?? ($account['username'] ?? ''));
$accountRole = $_SESSION['old_input']['account_role'] ?? ($account['role'] ?? 'customer');
$accountStatus = $_SESSION['old_input']['account_status'] ?? ($account['status'] ?? 'active');
?>

<div class="flex items-center gap-3 mb-6">
  <a href="<?= base_url('/admin/customers') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></a>
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900"><?= $isEdit ? 'Sửa hồ sơ khách hàng' : 'Thêm khách hàng mới' ?></h2>
    <p class="text-sm text-slate-500 mt-0.5"><?= $isEdit ? 'Cập nhật thông tin cá nhân và giấy tờ.' : 'Lưu thông tin cá nhân, CCCD, bằng lái và tài khoản đăng nhập.' ?></p>
  </div>
</div>

<form method="POST" action="<?= e($formAction) ?>" class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?>
    <input type="hidden" name="id" value="<?= (int)$customer['id'] ?>" />
  <?php endif; ?>

  <div class="xl:col-span-2 space-y-6">
    <!-- Thông tin cá nhân -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-5"><i class="fa-solid fa-user text-emerald-600 mr-2"></i> Thông tin cá nhân</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Họ và tên <span class="text-rose-500">*</span></label>
          <input type="text" name="full_name" required value="<?= $val('full_name') ?>" placeholder="Nguyễn Văn A"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số điện thoại <span class="text-rose-500">*</span></label>
          <input type="tel" name="phone" required value="<?= $val('phone') ?>" placeholder="0912345678" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Email</label>
          <input type="email" name="email" value="<?= $val('email') ?>" placeholder="name@example.com" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Ngày sinh</label>
          <input type="date" name="birthday" value="<?= $val('birthday') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Giới tính</label>
          <select name="gender" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['nam' => 'Nam', 'nữ' => 'Nữ', 'khác' => 'Khác'] as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $raw('gender', 'nam') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Địa chỉ</label>
          <input type="text" name="address" value="<?= $val('address') ?>" placeholder="Số nhà, đường, quận/huyện, thành phố" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
      </div>
    </section>

    <!-- CCCD -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-id-card text-sky-600 mr-2"></i> Căn cước công dân</h3>
      <p class="text-xs text-slate-500 mb-5">Nhập số CCCD và URL ảnh hai mặt để đối chiếu khi nhận xe.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số CCCD</label>
          <input type="text" name="identity_number" value="<?= $val('identity_number') ?>" maxlength="30" placeholder="12 số"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-mono" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh mặt trước</label>
          <input type="text" name="identity_front" id="identity_front" data-preview-for="identityFrontPreview" value="<?= $val('identity_front') ?>" placeholder="https://..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="identityFrontPreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc" src="<?= e(media_url($raw('identity_front'), 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+truoc')) ?>" class="doc-thumb mt-2" alt="CCCD mặt trước" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh mặt sau</label>
          <input type="text" name="identity_back" id="identity_back" data-preview-for="identityBackPreview" value="<?= $val('identity_back') ?>" placeholder="https://..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="identityBackPreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau" src="<?= e(media_url($raw('identity_back'), 'https://placehold.co/600x380/e2e8f0/334155?text=CCCD+mat+sau')) ?>" class="doc-thumb mt-2" alt="CCCD mặt sau" />
        </div>
      </div>
    </section>

    <!-- Bằng lái -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-address-card text-violet-600 mr-2"></i> Bằng lái xe</h3>
      <p class="text-xs text-slate-500 mb-5">Kiểm tra hạng bằng & ngày hết hạn trước khi xác nhận đơn thuê.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số bằng lái</label>
          <input type="text" name="driver_license" value="<?= $val('driver_license') ?>" maxlength="50" placeholder="790123456789"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-mono" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Hạng bằng</label>
          <select name="license_class" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['' => 'Chưa cập nhật', 'B' => 'Hạng B (Ô tô đến 8 chỗ)', 'B1' => 'Hạng B1 (Số tự động)', 'B2' => 'Hạng B2 (Số sàn & tự động)', 'C1' => 'Hạng C1', 'C' => 'Hạng C', 'D1' => 'Hạng D1', 'D2' => 'Hạng D2', 'D' => 'Hạng D', 'IDP' => 'Bằng lái quốc tế (IDP)'] as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $raw('license_class', '') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Ngày hết hạn</label>
          <input type="date" name="license_expiry" value="<?= $val('license_expiry') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái hồ sơ</label>
          <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <option value="active" <?= $raw('status', 'active') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="inactive" <?= $raw('status', 'active') === 'inactive' ? 'selected' : '' ?>>Tạm khóa</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh mặt trước bằng lái</label>
          <input type="text" name="license_front" id="license_front" data-preview-for="licenseFrontPreview" value="<?= $val('license_front') ?>" placeholder="https://..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="licenseFrontPreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc" src="<?= e(media_url($raw('license_front'), 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+truoc')) ?>" class="doc-thumb mt-2" alt="Bằng lái mặt trước" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh mặt sau bằng lái</label>
          <input type="text" name="license_back" id="license_back" data-preview-for="licenseBackPreview" value="<?= $val('license_back') ?>" placeholder="https://..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="licenseBackPreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau" src="<?= e(media_url($raw('license_back'), 'https://placehold.co/600x380/e2e8f0/334155?text=Bang+lai+mat+sau')) ?>" class="doc-thumb mt-2" alt="Bằng lái mặt sau" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Ghi chú nội bộ</label>
          <textarea name="notes" rows="2" placeholder="Thói quen thuê xe, cảnh báo..." class="w-full p-3 rounded-xl border border-slate-200 text-sm"><?= $val('notes') ?></textarea>
        </div>
      </div>
    </section>
  </div>

  <!-- Sidebar -->
  <div class="space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-image text-amber-600 mr-2"></i> Ảnh đại diện</h3>
      <input type="text" name="avatar" id="avatar" data-preview-for="avatarPreview" value="<?= $val('avatar') ?>" placeholder="https://..." class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
      <img id="avatarPreview" data-placeholder="https://placehold.co/200x200/10b981/ffffff?text=KH" src="<?= e(media_url($raw('avatar'), 'https://placehold.co/200x200/10b981/ffffff?text=KH')) ?>" class="w-28 h-28 rounded-full object-cover mt-3 border-4 border-white shadow" alt="Avatar" />
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-user-shield text-emerald-600 mr-2"></i> Tài khoản đăng nhập</h3>
        <label class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 cursor-pointer">
          <input type="checkbox" name="create_account" value="1" id="createAccount" class="accent-emerald-600" <?= $hasAccount ? 'checked' : '' ?> />
          Tạo/cập nhật
        </label>
      </div>
      <div id="accountFields" class="space-y-4 <?= $hasAccount ? '' : 'opacity-50' ?>">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Tên đăng nhập</label>
          <input type="text" name="account_username" value="<?= $accountUsername ?>" placeholder="nguyen.van.a" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Mật khẩu <?= $isEdit && !empty($account) ? '(để trống giữ nguyên)' : '' ?></label>
          <div class="relative">
            <input type="password" name="account_password" id="accountPassword" placeholder="••••••" class="w-full h-10 px-3 pr-10 rounded-xl border border-slate-200 text-sm" />
            <button type="button" data-toggle-password="accountPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-eye"></i></button>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Vai trò</label>
          <select name="account_role" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['customer' => 'Khách hàng', 'staff' => 'Nhân viên', 'admin' => 'Quản trị viên'] as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $accountRole === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái tài khoản</label>
          <select name="account_status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <option value="active" <?= $accountStatus === 'active' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="inactive" <?= $accountStatus === 'inactive' ? 'selected' : '' ?>>Tạm khóa</option>
          </select>
        </div>
      </div>
    </section>

    <div class="sticky top-20 space-y-3">
      <button type="submit" class="w-full h-12 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-lg shadow-emerald-200">
        <i class="fa-solid fa-floppy-disk mr-2"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm khách hàng' ?>
      </button>
      <a href="<?= base_url('/admin/customers') ?>" class="block w-full h-11 text-center leading-[2.75rem] rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-bold hover:bg-slate-50">Hủy</a>
    </div>
  </div>
</form>

<script>
  const createAccount = document.getElementById('createAccount');
  const accountFields = document.getElementById('accountFields');
  if (createAccount && accountFields) {
    createAccount.addEventListener('change', () => accountFields.classList.toggle('opacity-50', !createAccount.checked));
  }
</script>
