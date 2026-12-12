<<<<<<< HEAD
<div class="page-transition-surface w-full max-w-4xl grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">
  <div class="hidden md:flex flex-col justify-between p-10 bg-slate-900 text-white relative overflow-hidden">
    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-emerald-500/20 blur-3xl"></div>
    <div class="relative">
      <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar - Rent a car, drive your way" class="h-32 w-full rounded-2xl object-cover object-center shadow-lg" />
      <p class="text-slate-400 text-sm mt-1"><?= e(t('Hệ thống quản lý cho thuê xe tự lái')) ?></p>
    </div>
    <div class="relative space-y-4">
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-car"></i></span>
        <?= e(t('Quản lý đội xe & hồ sơ giấy tờ')) ?>
      </div>
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-users"></i></span>
        <?= e(t('Khách hàng, CCCD & bằng lái xe')) ?>
      </div>
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-file-invoice"></i></span>
        <?= e(t('Đơn thuê & cập nhật trạng thái')) ?>
      </div>
    </div>
    <p class="relative text-xs text-slate-500">PHP 8 • MVC • PDO MySQL • Tailwind CSS</p>
  </div>

  <div class="p-8 sm:p-10">
    <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="mb-5 h-16 w-40 rounded-xl object-cover object-center md:hidden" />
    <div class="flex items-center gap-2">
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e(t('Đăng nhập VietCar')) ?></h1>
      <button type="button" data-login-flashlight class="login-flashlight shrink-0" aria-label="Bật đèn pin hướng lên" aria-pressed="false" title="Bật đèn pin hướng lên">
        <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="" />
      </button>
    </div>
    <p class="text-sm text-slate-500 mt-1 mb-7"><?= e(t('Khách hàng, nhân viên và quản trị viên đăng nhập tại đây.')) ?></p>

    <form method="POST" action="<?= base_url('/login') ?>" class="space-y-4" data-login-form>
      <?= csrf_field() ?>
      <?php if (!empty($redirectTo)): ?>
        <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>" />
      <?php endif; ?>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email, số điện thoại hoặc tên đăng nhập')) ?></label>
        <div class="relative">
          <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="text" name="login" required autofocus autocomplete="username"
                 placeholder="<?= e(t('ban@example.com hoặc 0912345678')) ?>" value="<?= old('login') ?>"
                 class="w-full h-11 pl-10 pr-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none text-sm" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mật khẩu')) ?></label>
        <div class="relative">
          <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="password" name="password" id="loginPassword" required autocomplete="current-password"
                 placeholder="••••••••"
                 class="w-full h-11 pl-10 pr-11 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none text-sm" />
          <button type="button" data-toggle-password="loginPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>
      <button type="submit" data-login-submit class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-200 transition">
        <i class="fa-solid fa-right-to-bracket mr-2"></i> <?= e(t('Đăng nhập')) ?>
      </button>
    </form>

    <div class="mt-3 text-right text-sm">
      <a href="<?= base_url('/forgot-password') ?>" class="font-semibold text-emerald-700 hover:underline"><?= e(t('Quên mật khẩu?')) ?></a>
    </div>

    <div class="mt-7 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
      <p class="font-bold mb-2"><i class="fa-solid fa-circle-info mr-1"></i> <?= e(t('Tài khoản quản trị demo (nhấn để điền)')) ?></p>
      <div class="grid grid-cols-2 gap-2 font-mono">
        <button type="button" id="fill-demo-admin" data-demo-username="admin@gmail.com" data-demo-password="123456"
                class="text-left hover:underline focus:outline-none focus:underline">
          <strong>admin@gmail.com</strong> / 123456
        </button>
        <span><strong>staff</strong> / 123456</span>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-between text-xs font-semibold">
      <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 text-slate-500 hover:text-emerald-600">
        <i class="fa-solid fa-arrow-left"></i> <?= e(t('Về trang thuê xe')) ?>
      </a>
      <a href="<?= base_url('/register') ?>" class="text-emerald-600 hover:underline"><?= e(t('Tạo tài khoản khách hàng')) ?></a>
    </div>
=======
<div class="max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
    <h1 class="text-2xl font-extrabold text-slate-900">Đăng nhập</h1>
    <p class="text-sm text-slate-500 mt-1 mb-6">Đăng nhập tài khoản VietCar của bạn.</p>
    <form method="POST" action="<?= base_url('/login') ?>" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-semibold mb-1">Email</label>
        <input type="email" name="email" required autocomplete="email" class="w-full h-11 px-3 rounded-xl border border-slate-300">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Mật khẩu</label>
        <input type="password" name="password" required autocomplete="current-password" class="w-full h-11 px-3 rounded-xl border border-slate-300">
      </div>
      <button class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Đăng nhập</button>
    </form>
    <p class="text-sm text-center text-slate-600 mt-5">Chưa có tài khoản? <a class="text-emerald-700 font-bold" href="<?= base_url('/register') ?>">Đăng ký</a></p>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  </div>
</div>
