<<<<<<< HEAD
<div class="page-transition-surface max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl mx-auto mb-3 shadow-sm">
        <i class="fa-solid fa-user-plus"></i>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Tạo tài khoản VietCar')) ?></h1>
      <p class="text-sm text-slate-500 mt-1"><?= e(t('Dùng email hoặc số điện thoại để đăng nhập. Bạn có thể bổ sung hồ sơ sau.')) ?></p>
    </div>

    <form method="POST" action="<?= base_url('/register') ?>" class="space-y-4 text-sm">
      <?= csrf_field() ?>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email hoặc số điện thoại')) ?> <span class="text-rose-500">*</span></label>
        <input type="text" name="identifier" required maxlength="120" value="<?= old('identifier') ?>"
               autocomplete="email" placeholder="<?= e(t('ban@example.com hoặc 0912345678')) ?>"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
        <p class="text-[11px] text-slate-400 mt-1"><?= e(t('Dùng email hợp lệ hoặc số di động Việt Nam; thông tin này dùng để đăng nhập.')) ?></p>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mật khẩu')) ?> <span class="text-rose-500">*</span></label>
        <input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="<?= e(t('Tối thiểu 6 ký tự')) ?>"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Xác nhận mật khẩu')) ?> <span class="text-rose-500">*</span></label>
        <input type="password" name="password_confirm" required minlength="6" autocomplete="new-password" placeholder="<?= e(t('Nhập lại mật khẩu')) ?>"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>

      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md transition">
        <i class="fa-solid fa-check-circle mr-2"></i> <?= e(t('Tạo tài khoản')) ?>
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
      <?= e(t('Đã có tài khoản?')) ?>
      <a href="<?= base_url('/login') ?>" class="font-bold text-emerald-600 hover:underline ml-1"><?= e(t('Đăng nhập')) ?></a>
    </div>
=======
<div class="max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
    <h1 class="text-2xl font-extrabold text-slate-900">Tạo tài khoản</h1>
    <p class="text-sm text-slate-500 mt-1 mb-6">Đăng ký tài khoản khách hàng VietCar.</p>
    <form method="POST" action="<?= base_url('/register') ?>" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-semibold mb-1">Họ tên</label>
        <input name="name" required maxlength="100" autocomplete="name" class="w-full h-11 px-3 rounded-xl border border-slate-300">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Email</label>
        <input type="email" name="email" required maxlength="190" autocomplete="email" class="w-full h-11 px-3 rounded-xl border border-slate-300">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Mật khẩu</label>
        <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full h-11 px-3 rounded-xl border border-slate-300">
        <p class="text-xs text-slate-500 mt-1">Tối thiểu 8 ký tự.</p>
      </div>
      <button class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Đăng ký</button>
    </form>
    <p class="text-sm text-center text-slate-600 mt-5">Đã có tài khoản? <a class="text-emerald-700 font-bold" href="<?= base_url('/login') ?>">Đăng nhập</a></p>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  </div>
</div>
