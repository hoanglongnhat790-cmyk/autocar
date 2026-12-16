<div class="page-transition-surface max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl mx-auto mb-3 shadow-sm">
        <i class="fa-solid fa-key"></i>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Quên mật khẩu')) ?></h1>
      <p class="text-sm text-slate-500 mt-1"><?= e(t('Nhập email, số điện thoại hoặc tên đăng nhập đã đăng ký.')) ?></p>
    </div>

    <?php if (!empty($demoResetUrl)): ?>
      <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs leading-relaxed text-emerald-900">
        <p class="font-bold mb-2"><i class="fa-solid fa-link mr-1"></i> <?= e(t('Liên kết đặt lại mật khẩu (Chế độ dev/thuyết trình):')) ?></p>
        <a href="<?= e($demoResetUrl) ?>" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> <?= e(t('Đặt lại mật khẩu ngay')) ?>
        </a>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('/forgot-password') ?>" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email, số điện thoại hoặc tên đăng nhập')) ?></label>
        <input type="text" name="identifier" required maxlength="120" autocomplete="username"
               placeholder="<?= e(t('minh.nguyen hoặc 0912345678')) ?>"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md transition">
        <?= e(t('Tạo liên kết đặt lại mật khẩu')) ?>
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
      <a href="<?= base_url('/login') ?>" class="font-bold text-emerald-600 hover:underline"><?= e(t('Quay lại đăng nhập')) ?></a>
    </div>
  </div>
</div>
