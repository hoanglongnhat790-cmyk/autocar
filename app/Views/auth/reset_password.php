<div class="page-transition-surface max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl mx-auto mb-3 shadow-sm">
        <i class="fa-solid fa-lock-open"></i>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Đặt lại mật khẩu')) ?></h1>
      <p class="text-sm text-slate-500 mt-1"><?= e(t('Tài khoản:')) ?> <strong><?= e($accountLabel ?? '') ?></strong></p>
    </div>

    <form method="POST" action="<?= base_url('/reset-password') ?>" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token ?? '') ?>" />
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mật khẩu mới (tối thiểu 6 ký tự)')) ?></label>
        <input type="password" name="password" required minlength="6" autocomplete="new-password"
               placeholder="••••••••"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Xác nhận mật khẩu mới')) ?></label>
        <input type="password" name="password_confirm" required minlength="6" autocomplete="new-password"
               placeholder="••••••••"
               class="w-full h-11 px-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>
      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md transition">
        <?= e(t('Lưu mật khẩu mới')) ?>
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
      <a href="<?= base_url('/login') ?>" class="font-bold text-emerald-600 hover:underline"><?= e(t('Quay lại đăng nhập')) ?></a>
    </div>
  </div>
</div>
