<<<<<<< HEAD
<!DOCTYPE html>
<html lang="<?= e($language ?? current_language()) ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e(t($title ?? 'VietCar - Thuê xe tự lái')) ?></title>
  <script src="<?= base_url('js/theme.js') ?>"></script>
  <script>window.vietCarCurrency = <?= json_encode([
      'language' => $language ?? current_language(),
      'rate' => isset($exchangeRate['rate']) ? (float)$exchangeRate['rate'] : null,
  ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;</script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/css/style.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/theme.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/page-transitions.css') ?>" />
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
<header class="bg-white sticky top-0 z-40 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
    <a href="<?= base_url('/') ?>" class="flex items-center gap-3 shrink-0">
      <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="h-10 w-32 rounded-lg object-cover object-center" />
    </a>
    <nav class="flex flex-wrap items-center justify-end gap-3 text-sm font-semibold">
      <button type="button" data-theme-toggle class="theme-toggle h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Chuyển sang chế độ tối" title="Đổi giao diện sáng/tối">
        <i class="fa-solid fa-moon" aria-hidden="true"></i>
      </button>
      <div class="nav-language inline-flex rounded-lg border border-slate-200 p-0.5 text-xs" aria-label="Language">
        <?php foreach (['vi' => 'VI', 'en' => 'EN'] as $languageCode => $languageLabel): ?>
          <form method="POST" action="<?= base_url('/language') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="language" value="<?= e($languageCode) ?>" />
            <input type="hidden" name="return_to" value="<?= e(current_local_uri()) ?>" />
            <button type="submit" aria-pressed="<?= ($language ?? 'vi') === $languageCode ? 'true' : 'false' ?>"
                    class="rounded-md px-2.5 py-1.5 <?= ($language ?? 'vi') === $languageCode ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>">
              <?= e($languageLabel) ?>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
      <a href="<?= base_url('/') ?>" class="nav-home" aria-label="<?= e(t('Trang chủ')) ?>" title="<?= e(t('Trang chủ')) ?>">
        <i class="fa-solid fa-house" aria-hidden="true"></i><span><?= e(t('Trang chủ')) ?></span>
      </a>
      <?php if (!empty($_SESSION['customer_account_id'])): ?>
        <a href="<?= base_url('/bookings') ?>" class="nav-secondary"><?= e(t('Đơn thuê')) ?></a>
        <a href="<?= base_url('/favorites') ?>" class="nav-secondary"><?= e(t('Yêu thích')) ?></a>
        <a href="<?= base_url('/profile') ?>" class="nav-primary"><?= e(t('Hồ sơ')) ?></a>
        <form method="POST" action="<?= base_url('/logout') ?>" class="nav-secondary"><?= csrf_field() ?><button type="submit" class="text-slate-500"><?= e(t('Đăng xuất')) ?></button></form>
      <?php else: ?>
        <a href="<?= base_url('/bookings') ?>" class="nav-secondary"><?= e(t('Tra cứu đơn')) ?></a>
        <a href="<?= base_url('/login') ?>" class="nav-primary"><?= e(t('Đăng nhập')) ?></a>
        <a href="<?= base_url('/register') ?>" class="nav-primary px-4 py-2 bg-emerald-600 text-white"><?= e(t('Tạo tài khoản')) ?></a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php if (($language ?? 'vi') === 'en'): ?>
  <div class="border-b border-emerald-100 bg-emerald-50 px-4 py-2 text-center text-xs text-emerald-900">
    <?php if (!empty($exchangeRate['rate'])): ?>
      1 USD ≈ <?= e(format_exchange_rate((float)$exchangeRate['rate'])) ?> VND
      · <?= e(t('Tỷ giá quy đổi trực tiếp từ USD sang VND.')) ?>
      · <?= e(t('Nguồn tỷ giá: ExchangeRate-API.')) ?>
      <?php if (!empty($exchangeRate['updated_at'])): ?>
        · <?= e(t('Updated')) ?> <?= e(format_date($exchangeRate['updated_at'], 'd/m/Y H:i')) ?>
      <?php endif; ?>
      <?php if (!empty($exchangeRate['is_stale'])): ?>
        · <?= e(t('Using a cached rate')) ?>
      <?php endif; ?>
    <?php else: ?>
      <?= e(t('USD pricing temporarily unavailable. Prices are shown in VND.')) ?>
    <?php endif; ?>
    <span class="ml-1"><?= e(t('Giá hiển thị bằng USD chỉ mang tính tham khảo. Thanh toán bằng VND.')) ?></span>
  </div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_success'])): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4"><div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold"><i class="fa-solid fa-circle-check mr-2"></i><?= e(t((string)$_SESSION['flash_success'])) ?></div></div>
<?php unset($_SESSION['flash_success']); endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4"><div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-semibold"><i class="fa-solid fa-circle-exclamation mr-2"></i><?= e(t((string)$_SESSION['flash_error'])) ?></div></div>
<?php unset($_SESSION['flash_error']); endif; ?>
<main class="flex-1 page-transition-surface">
=======
<?php
// Xác định URL hiện tại để đánh dấu menu active (chỉ so sánh path, không tạo route giả)
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestUri = '/' . trim($requestUri, '/');
$isActivePath = function (string $path) use ($requestUri): bool {
    return $requestUri === $path;
};
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($title ?? 'AutoCar - Thuê Xe Tự Lái') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>
<body class="bg-[#FFFFFF] text-[#17231D] antialiased flex flex-col min-h-screen">
  <header class="bg-[#FFFFFF]/95 backdrop-blur sticky top-0 z-40 border-b border-[#E9F5EF]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between">
      <!-- Logo AutoCar -->
      <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 group">
        <div class="w-10 h-10 rounded-xl bg-[#008F55] text-white flex items-center justify-center font-bold text-xl shadow-sm group-hover:bg-[#006B40] transition-colors duration-200">
          <i class="fa-solid fa-car-side"></i>
        </div>
        <span class="text-xl font-extrabold tracking-tight text-[#17231D] group-hover:text-[#008F55] transition-colors duration-200">
          Auto<span class="text-[#008F55]">Car</span>
        </span>
      </a>

      <!-- Navigation Desktop -->
      <nav class="hidden lg:flex items-center gap-6 text-sm font-medium" aria-label="Chính">
        <a href="<?= base_url('/') ?>" class="<?= $isActivePath('/') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Trang chủ</a>
        <a href="<?= base_url('/xe') ?>" class="<?= $isActivePath('/xe') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Thuê xe</a>
        <a href="<?= base_url('/support') ?>" class="<?= $isActivePath('/support') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Hỗ trợ</a>

        <?php if (current_user() !== null): ?>
          <a href="<?= base_url('/bookings') ?>" class="<?= $isActivePath('/bookings') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Chuyến của tôi</a>
          <a href="<?= base_url('/support') ?>" class="<?= $isActivePath('/support') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Hỗ trợ</a>
          <?php if (is_admin()): ?>
            <a href="<?= base_url('/customers') ?>" class="<?= $isActivePath('/customers') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Khách hàng</a>
            <a href="<?= base_url('/accounts') ?>" class="<?= $isActivePath('/accounts') ? 'text-[#008F55]' : 'text-[#69756E]' ?> hover:text-[#008F55] transition-colors duration-200 font-semibold">Tài khoản</a>
            <a href="<?= base_url('/admin') ?>" class="px-3.5 py-2 rounded-xl bg-[#008F55] text-white text-xs font-bold hover:bg-[#006B40] transition-colors duration-200">
              <i class="fa-solid fa-gauge-high mr-1"></i> Quản trị
            </a>
          <?php endif; ?>
          <span class="text-xs text-[#69756E]">Xin chào, <?= e(current_user()['name']) ?></span>
          <form method="POST" action="<?= base_url('/logout') ?>" class="inline">
            <?= csrf_field() ?>
            <button type="submit" class="text-[#69756E] hover:text-[#006B40] font-semibold transition-colors duration-200">Đăng xuất</button>
          </form>
        <?php else: ?>
          <a href="<?= base_url('/support') ?>" class="text-[#69756E] hover:text-[#008F55] transition-colors duration-200 font-semibold">Hỗ trợ</a>
          <a href="<?= base_url('/login') ?>" class="text-[#69756E] hover:text-[#008F55] transition-colors duration-200 font-semibold">Đăng nhập</a>
          <a href="<?= base_url('/register') ?>" class="px-3.5 py-2 rounded-xl bg-[#008F55] text-white text-xs font-bold hover:bg-[#006B40] transition-colors duration-200">Đăng ký</a>
        <?php endif; ?>

        <!-- Nút CTA Tìm xe -->
        <a href="<?= base_url('/xe') ?>" class="px-5 py-2.5 bg-[#008F55] text-white text-sm font-bold rounded-xl hover:bg-[#006B40] transition-colors duration-200 shadow-sm hover:shadow-md">Tìm xe</a>
      </nav>

      <!-- Toggle Menu Mobile -->
      <button id="auto-mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-[#17231D] hover:bg-[#F5F8F6] transition-colors duration-200" aria-expanded="false" aria-controls="auto-mobile-menu" aria-label="Mở menu trên thiết bị di động">
        <i class="fa-solid fa-bars text-xl"></i>
      </button>
    </div>

    <!-- Menu Mobile -->
    <div id="auto-mobile-menu" class="lg:hidden bg-[#FFFFFF] border-b border-[#E9F5EF] hidden" role="navigation" aria-label="Menu di động">
      <div class="px-4 py-4 space-y-3">
        <a href="<?= base_url('/') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Trang chủ</a>
        <a href="<?= base_url('/xe') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/xe') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Thuê xe</a>
        <a href="<?= base_url('/support') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/support') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Hỗ trợ</a>

        <?php if (current_user() !== null): ?>
          <a href="<?= base_url('/bookings') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/bookings') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Chuyến của tôi</a>
          <a href="<?= base_url('/support') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/support') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Hỗ trợ</a>
          <?php if (is_admin()): ?>
            <a href="<?= base_url('/customers') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/customers') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Khách hàng</a>
            <a href="<?= base_url('/accounts') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $isActivePath('/accounts') ? 'bg-[#E9F5EF] text-[#008F55]' : 'text-[#69756E]' ?> hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Tài khoản</a>
            <a href="<?= base_url('/admin') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium bg-[#E9F5EF] text-[#008F55] font-bold hover:bg-[#006B40] hover:text-white transition-colors duration-200">Quản trị</a>
          <?php endif; ?>
          <span class="block px-3 py-2 text-xs text-[#69756E]">Xin chào, <?= e(current_user()['name']) ?></span>
          <form method="POST" action="<?= base_url('/logout') ?>" class="mb-4">
            <?= csrf_field() ?>
            <button type="submit" class="w-full py-2.5 text-[#69756E] font-semibold hover:text-[#006B40] transition-colors duration-200">Đăng xuất</button>
          </form>
        <?php else: ?>
          <a href="<?= base_url('/support') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-[#69756E] hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Hỗ trợ</a>
          <a href="<?= base_url('/login') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-[#69756E] hover:bg-[#F5F8F6] hover:text-[#008F55] transition-colors duration-200">Đăng nhập</a>
          <a href="<?= base_url('/register') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium bg-[#008F55] text-white text-center hover:bg-[#006B40] transition-colors duration-200">Đăng ký</a>
        <?php endif; ?>

        <!-- Nút CTA Tìm xe trên mobile -->
        <a href="<?= base_url('/xe') ?>" class="block w-full px-3 py-3 rounded-xl bg-[#008F55] text-white text-sm font-bold text-center hover:bg-[#006B40] transition-colors duration-200 shadow-sm hover:shadow-md">Tìm xe</a>
      </div>
    </div>

    <!-- Flash Success -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-[#E9F5EF] border border-[#008F55]/30 text-[#006B40] px-4 py-3 rounded-xl text-sm font-semibold flex items-center justify-between">
          <span><i class="fa-solid fa-circle-check text-[#008F55] mr-2"></i><?= e($_SESSION['flash_success']) ?></span>
          <?php unset($_SESSION['flash_success']); ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Flash Error -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-[#F5F8F6] border border-[#FCA5A5]/30 text-[#B91C1C] px-4 py-3 rounded-xl text-sm font-semibold">
          <?= e($_SESSION['flash_error']) ?>
          <?php unset($_SESSION['flash_error']); ?>
        </div>
      </div>
    <?php endif; ?>

    <script>
      (function () {
        const btn = document.getElementById('auto-mobile-menu-btn');
        const menu = document.getElementById('auto-mobile-menu');
        if (!btn || !menu) return;
        btn.addEventListener('click', function () {
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          btn.setAttribute('aria-expanded', String(!expanded));
          menu.classList.toggle('hidden');
        });
      })();
    </script>

    <main class="flex-1">
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
