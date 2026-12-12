<div class="page-transition-surface max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl mx-auto mb-3 shadow-sm">
        <i class="fa-solid fa-key"></i>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Quên mật khẩu')) ?></h1>
      <p class="text-sm text-slate-500 mt-1"><?= e(t('Nhập email hoặc số điện thoại đã đăng ký.')) ?></p>
    </div>

    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-900">
      <?= e(t('Chế độ demo: giao diện chưa gửi email/SMS và chưa đổi mật khẩu.')) ?>
    </div>

    <form method="POST" action="<?= base_url('/forgot-password') ?>" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email hoặc số điện thoại')) ?></label>
        <input type="text" name="identifier" required maxlength="120" autocomplete="email"
               placeholder="<?= e(t('ban@example.com hoặc 0912345678')) ?>"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md transition">
        <?= e(t('Gửi hướng dẫn khôi phục')) ?>
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
      <a href="<?= base_url('/login') ?>" class="font-bold text-emerald-600 hover:underline"><?= e(t('Quay lại đăng nhập')) ?></a>
    </div>
  </div>
</div>
