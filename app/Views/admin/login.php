<div class="page-transition-surface w-full max-w-4xl grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">

  <!-- Brand panel -->
  <div class="hidden md:flex flex-col justify-between p-10 bg-slate-900 text-white relative overflow-hidden">
    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-emerald-500/20 blur-3xl"></div>
    <div class="relative">
      <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar - Rent a car, drive your way" class="h-32 w-full rounded-2xl object-cover object-center shadow-lg" />
      <p class="text-slate-400 text-sm mt-1">Hệ thống quản lý cho thuê xe tự lái</p>
    </div>
    <div class="relative space-y-4">
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-car"></i></span>
        Quản lý đội xe & hồ sơ giấy tờ
      </div>
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-users"></i></span>
        Khách hàng, CCCD & bằng lái xe
      </div>
      <div class="flex items-center gap-3 text-sm text-slate-300">
        <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-file-invoice"></i></span>
        Đơn thuê & cập nhật trạng thái
      </div>
    </div>
  </div>

  <!-- Login form -->
  <div class="p-8 sm:p-10">
    <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="mb-5 h-16 w-40 rounded-xl object-cover object-center md:hidden" />
    <div class="flex items-center gap-2">
      <h1 class="text-2xl font-extrabold text-slate-900">Đăng nhập quản trị</h1>
      <button type="button" data-login-flashlight class="login-flashlight shrink-0" aria-label="Bật đèn pin hướng lên" aria-pressed="false" title="Bật đèn pin hướng lên">
        <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="" />
      </button>
    </div>
    <p class="text-sm text-slate-500 mt-1 mb-7">Chỉ nhân viên/quản trị viên mới có thể truy cập dashboard.</p>

    <form method="POST" action="<?= base_url('/admin/login') ?>" class="space-y-4" data-login-form>
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Email quản trị</label>
        <div class="relative">
          <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="text" name="username" required autofocus autocomplete="username"
                 placeholder="admin@gmail.com" value="<?= old('username') ?>"
                 class="w-full h-11 pl-10 pr-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none text-sm" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Mật khẩu</label>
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
        <i class="fa-solid fa-right-to-bracket mr-2"></i> Đăng nhập
      </button>
    </form>

    <?php if (env_value('APP_ENV', 'development') === 'development'): ?>
      <div class="mt-7 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
        <p class="font-bold mb-2"><i class="fa-solid fa-circle-info mr-1"></i> Tài khoản demo (nhấn để điền)</p>
        <div class="grid grid-cols-2 gap-2 font-mono">
          <button type="button" id="fill-demo-admin" data-demo-username="admin@gmail.com" data-demo-password="123456"
                  class="text-left hover:underline focus:outline-none focus:underline">
            <strong>admin@gmail.com</strong> / 123456
          </button>
          <span><strong>staff</strong> / 123456</span>
        </div>
      </div>
    <?php endif; ?>

    <a href="<?= base_url('/') ?>" class="mt-6 inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-emerald-600">
      <i class="fa-solid fa-arrow-left"></i> Về trang thuê xe
    </a>
  </div>
</div>
