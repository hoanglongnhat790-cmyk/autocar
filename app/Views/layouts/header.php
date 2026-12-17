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
  <link rel="stylesheet" href="<?= base_url('css/liquid-glass.css') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/css/liquid-glass.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/page-transitions.css') ?>" />
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
<?php
$currentPath = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$isNavPath = static function (string $path) use ($currentPath): bool {
    $target = rtrim(base_url($path), '/');
    if ($path === '/') {
        return $currentPath === $target;
    }
    return $currentPath === $target || ($target !== '' && str_starts_with($currentPath, $target . '/'));
};
?>
<header class="site-header bg-white/95 backdrop-blur sticky top-0 z-40 border-b border-slate-200">
  <div class="site-header__inner max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <!-- Left: Logo -->
    <a href="<?= base_url('/') ?>" class="site-header__logo flex items-center gap-3 shrink-0">
      <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="h-10 w-32 rounded-lg object-cover object-center" />
    </a>

    <!-- Center + Right grouped cleanly -->
    <nav class="site-nav flex-1 flex items-center justify-between gap-4 text-sm font-semibold min-w-0">
      <!-- Primary Navigation Links -->
      <div class="site-nav__links flex items-center gap-1 sm:gap-1.5">
        <a href="<?= base_url('/') ?>"
           class="nav-link nav-home <?= $isNavPath('/') ? 'is-active' : '' ?>"
           aria-label="<?= e(t('Trang chủ')) ?>" title="<?= e(t('Trang chủ')) ?>">
          <i class="fa-solid fa-house" aria-hidden="true"></i>
          <span><?= e(t('Trang chủ')) ?></span>
        </a>
        <a href="<?= base_url('/support') ?>"
           class="nav-link nav-secondary <?= $isNavPath('/support') ? 'is-active' : '' ?>"
           aria-label="<?= e(t('Hỗ trợ khách hàng')) ?>">
          <i class="fa-solid fa-headset" aria-hidden="true"></i>
          <span><?= e(t('Hỗ trợ')) ?></span>
        </a>
        <?php if (!empty($_SESSION['customer_account_id'])): ?>
          <a href="<?= base_url('/bookings') ?>" class="nav-link nav-secondary <?= $isNavPath('/bookings') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
            <span><?= e(t('Đơn thuê')) ?></span>
          </a>
          <a href="<?= base_url('/favorites') ?>" class="nav-link nav-secondary <?= $isNavPath('/favorites') ? 'is-active' : '' ?>">
            <i class="fa-regular fa-heart" aria-hidden="true"></i>
            <span><?= e(t('Yêu thích')) ?></span>
          </a>
        <?php else: ?>
          <a href="<?= base_url('/bookings') ?>" class="nav-link nav-secondary <?= $isNavPath('/bookings') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span><?= e(t('Tra cứu đơn')) ?></span>
          </a>
        <?php endif; ?>
      </div>

      <!-- Utilities & Account Actions -->
      <div class="site-nav__actions flex items-center gap-2 shrink-0">
        <div class="nav-language inline-flex rounded-lg border border-slate-200 bg-slate-50/70 p-0.5 text-xs" aria-label="Language">
          <?php foreach (['vi' => 'VI', 'en' => 'EN'] as $languageCode => $languageLabel): ?>
            <form method="POST" action="<?= base_url('/language') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="language" value="<?= e($languageCode) ?>" />
              <input type="hidden" name="return_to" value="<?= e(current_local_uri()) ?>" />
              <button type="submit" aria-pressed="<?= ($language ?? 'vi') === $languageCode ? 'true' : 'false' ?>"
                      class="rounded-md px-2.5 py-1 font-bold transition <?= ($language ?? 'vi') === $languageCode ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900' ?>">
                <?= e($languageLabel) ?>
              </button>
            </form>
          <?php endforeach; ?>
        </div>

        <button type="button" data-theme-toggle
                class="theme-toggle h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                aria-label="Chuyển sang chế độ tối" title="Đổi giao diện sáng/tối">
          <i class="fa-solid fa-moon" aria-hidden="true"></i>
        </button>

        <span class="nav-divider hidden md:block h-5 w-px bg-slate-200 mx-1" aria-hidden="true"></span>

        <?php if (!empty($_SESSION['customer_account_id'])): ?>
          <a href="<?= base_url('/profile') ?>"
             class="nav-primary nav-profile <?= $isNavPath('/profile') ? 'is-active' : '' ?>">
            <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
            <span><?= e(t('Hồ sơ')) ?></span>
          </a>
          <form method="POST" action="<?= base_url('/logout') ?>" class="nav-secondary">
            <?= csrf_field() ?>
            <button type="submit" class="nav-logout" title="<?= e(t('Đăng xuất')) ?>">
              <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
              <span><?= e(t('Đăng xuất')) ?></span>
            </button>
          </form>
        <?php else: ?>
          <a href="<?= base_url('/login') ?>" class="nav-primary nav-login"><?= e(t('Đăng nhập')) ?></a>
          <a href="<?= base_url('/register') ?>" class="nav-primary px-4 py-2 bg-emerald-600 text-white"><?= e(t('Tạo tài khoản')) ?></a>
        <?php endif; ?>
      </div>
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
