<?php
$raw = function (string $key, string $default = '') use ($customer): string {
    return (string)($_SESSION['old_input'][$key] ?? ($customer[$key] ?? $default));
};
$val = fn(string $key, string $default = '') => e($raw($key, $default));
$avatarUrl = media_url($customer['avatar'] ?? '', 'https://placehold.co/200x200/10b981/ffffff?text=KH');
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <!-- Header hồ sơ -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6 flex flex-col sm:flex-row items-center justify-between gap-5">
    <div class="flex items-center gap-4">
      <img src="<?= e($avatarUrl) ?>" alt="Avatar" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 bg-slate-100" />
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900"><?= e($customer['full_name'] ?? $account['username']) ?></h1>
          <?= status_badge($account['role'] ?? 'customer', true) ?>
        </div>
        <p class="text-xs text-slate-500 mt-1">
          <?= e(t('Tài khoản:')) ?> <strong><?= e($account['username']) ?></strong>
          <?php if (!empty($customer['phone'])): ?> • <?= e(t('SĐT:')) ?> <strong><?= e($customer['phone']) ?></strong><?php endif; ?>
        </p>
      </div>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="<?= base_url('/') ?>" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
        <i class="fa-solid fa-car mr-1"></i> <?= e(t('Thuê xe ngay')) ?>
      </a>
      <a href="<?= base_url('/bookings') ?>" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold">
        <i class="fa-solid fa-clock-rotate-left mr-1"></i> <?= e(t('Chuyến của tôi (')) ?><?= count($bookings) ?>)
      </a>
      <form method="POST" action="<?= base_url('/logout') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="px-4 py-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold">
          <i class="fa-solid fa-right-from-bracket mr-1"></i> <?= e(t('Đăng xuất')) ?>
        </button>
      </form>
    </div>
  </div>

  <!-- Form cập nhật hồ sơ -->
  <?php if (!$customer): ?>
    <div class="mb-6 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm text-sky-800">
      <?= e(t('Tài khoản của bạn đã sẵn sàng. Hãy bổ sung thông tin cá nhân và giấy tờ bên dưới khi thuận tiện.')) ?>
    </div>
  <?php endif; ?>
  <form method="POST" action="<?= base_url('/profile') ?>" enctype="multipart/form-data" class="space-y-6 text-sm">
    <?= csrf_field() ?>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h2 class="font-extrabold text-base text-slate-900 mb-4 flex items-center gap-2">
        <span class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs"><i class="fa-solid fa-user"></i></span>
        <?= e(t('Tên khách hàng & Thông tin liên lạc')) ?>
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Họ và tên khách hàng *')) ?></label>
          <input type="text" name="full_name" required value="<?= $val('full_name') ?>" placeholder="<?= e(t('Nguyễn Văn A')) ?>"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Số điện thoại liên lạc *')) ?></label>
          <input type="tel" name="phone" required value="<?= $val('phone') ?>" placeholder="<?= e(t('Số điện thoại có mã quốc gia')) ?>"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email')) ?></label>
          <input type="email" name="email" value="<?= $val('email', $account['email'] ?? '') ?>" placeholder="name@example.com"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ngày sinh')) ?></label>
          <input type="date" name="birthday" value="<?= $val('birthday') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Giới tính')) ?></label>
          <select name="gender" class="w-full h-10 px-3 rounded-xl border border-slate-200">
            <?php $g = $raw('gender', 'nam'); ?>
            <option value="nam" <?= $g === 'nam' ? 'selected' : '' ?>><?= e(t('Nam')) ?></option>
            <option value="nữ" <?= $g === 'nữ' ? 'selected' : '' ?>><?= e(t('Nữ')) ?></option>
            <option value="khác" <?= $g === 'khác' ? 'selected' : '' ?>><?= e(t('Khác')) ?></option>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Địa chỉ liên hệ')) ?></label>
          <input type="text" name="address" value="<?= $val('address') ?>" placeholder="<?= e(t('Số nhà, đường, quận/huyện, thành phố')) ?>"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h2 class="font-extrabold text-base text-slate-900 mb-4 flex items-center gap-2">
        <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs"><i class="fa-solid fa-id-card"></i></span>
        <?= e(t('Căn cước công dân (CCCD)')) ?>
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Số CCCD')) ?> <span class="text-rose-500">*</span></label>
          <input type="text" name="identity_number" required maxlength="30" value="<?= $val('identity_number') ?>" placeholder="<?= e(t('Passport or national ID number')) ?>"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 font-mono" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ảnh CCCD mặt trước')) ?></label>
          <input type="file" name="identity_front_file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold mb-2" />
          <p class="text-xs text-slate-500 mb-2"><?= e(t('Tải ảnh lên để lưu riêng tư trong hồ sơ của bạn.')) ?></p>
          <?php if (!empty($customer['identity_front'])): ?>
            <img src="<?= e(customer_document_url($customer['identity_front'], (int)$customer['id'])) ?>" alt="<?= e(t('Ảnh CCCD mặt trước')) ?>" class="w-full h-36 object-cover rounded-xl border border-slate-200" />
          <?php endif; ?>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ảnh CCCD mặt sau')) ?></label>
          <input type="file" name="identity_back_file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold mb-2" />
          <p class="text-xs text-slate-500 mb-2"><?= e(t('Tải ảnh lên để lưu riêng tư trong hồ sơ của bạn.')) ?></p>
          <?php if (!empty($customer['identity_back'])): ?>
            <img src="<?= e(customer_document_url($customer['identity_back'], (int)$customer['id'])) ?>" alt="<?= e(t('Ảnh CCCD mặt sau')) ?>" class="w-full h-36 object-cover rounded-xl border border-slate-200" />
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h2 class="font-extrabold text-base text-slate-900 mb-4 flex items-center gap-2">
        <span class="w-7 h-7 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center text-xs"><i class="fa-solid fa-address-card"></i></span>
        <?= e(t('Bằng lái xe (GPLX)')) ?>
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Số bằng lái *')) ?></label>
          <input type="text" name="driver_license" required maxlength="50" value="<?= $val('driver_license') ?>" placeholder="790123456789"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 font-mono" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Hạng bằng')) ?></label>
          <select name="license_class" class="w-full h-10 px-3 rounded-xl border border-slate-200">
            <?php $lc = $raw('license_class', ''); ?>
            <?php foreach (['' => 'Chưa cập nhật', 'B' => 'Hạng B (Ô tô đến 8 chỗ)', 'B1' => 'Hạng B1 (Số tự động)', 'B2' => 'Hạng B2 (Số sàn & tự động)', 'C1' => 'Hạng C1', 'C' => 'Hạng C', 'D1' => 'Hạng D1', 'D2' => 'Hạng D2', 'D' => 'Hạng D', 'IDP' => 'Bằng lái quốc tế (IDP)'] as $k => $lbl): ?>
              <option value="<?= e($k) ?>" <?= $lc === $k ? 'selected' : '' ?>><?= e(t($lbl)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ngày hết hạn')) ?></label>
          <input type="date" name="license_expiry" value="<?= $val('license_expiry') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ảnh bằng lái mặt trước')) ?></label>
          <input type="file" name="license_front_file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold mb-2" />
          <p class="text-xs text-slate-500 mb-2"><?= e(t('Tải ảnh lên để lưu riêng tư trong hồ sơ của bạn.')) ?></p>
          <?php if (!empty($customer['license_front'])): ?>
            <img src="<?= e(customer_document_url($customer['license_front'], (int)$customer['id'])) ?>" alt="<?= e(t('Ảnh bằng lái mặt trước')) ?>" class="w-full h-36 object-cover rounded-xl border border-slate-200" />
          <?php endif; ?>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Ảnh bằng lái mặt sau')) ?></label>
          <input type="file" name="license_back_file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold mb-2" />
          <p class="text-xs text-slate-500 mb-2"><?= e(t('Tải ảnh lên để lưu riêng tư trong hồ sơ của bạn.')) ?></p>
          <?php if (!empty($customer['license_back'])): ?>
            <img src="<?= e(customer_document_url($customer['license_back'], (int)$customer['id'])) ?>" alt="<?= e(t('Ảnh bằng lái mặt sau')) ?>" class="w-full h-36 object-cover rounded-xl border border-slate-200" />
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h2 class="font-extrabold text-base text-slate-900 mb-4 flex items-center gap-2">
        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs"><i class="fa-solid fa-key"></i></span>
        <?= e(t('Đổi mật khẩu (tùy chọn)')) ?>
      </h2>
      <div class="max-w-sm">
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mật khẩu hiện tại')) ?></label>
        <input type="password" name="current_password" autocomplete="current-password" placeholder="<?= e(t('Nhập mật khẩu hiện tại')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 mb-3" />
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mật khẩu mới (để trống nếu giữ nguyên)')) ?></label>
        <input type="password" name="new_password" minlength="6" autocomplete="new-password" placeholder="••••••••" class="w-full h-10 px-3 rounded-xl border border-slate-200 mb-3" />
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Xác nhận mật khẩu mới')) ?></label>
        <input type="password" name="new_password_confirm" minlength="6" autocomplete="new-password" placeholder="<?= e(t('Nhập lại mật khẩu mới')) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
      </div>
    </section>

    <div class="flex justify-end">
      <button type="submit" class="px-8 h-12 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold shadow-lg transition">
        <i class="fa-solid fa-floppy-disk mr-2"></i> <?= e(t('Lưu thông tin vào hệ thống')) ?>
      </button>
    </div>
  </form>
</div>
