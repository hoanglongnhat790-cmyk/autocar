<?php
$adminName = e($_SESSION['admin_name'] ?? 'Admin');
$adminRole = $_SESSION['admin_role'] ?? 'admin';
$isAdminRole = $adminRole === 'admin';
$navGroups = [
    'CHUNG' => [
        ['/admin', 'Tổng quan', 'fa-gauge-high'],
    ],
    'ĐỘI XE' => array_values(array_filter([
        ['/admin/cars', 'Quản lý xe', 'fa-car-side'],
        $isAdminRole ? ['/admin/colors', 'Màu xe', 'fa-palette'] : null,
    ])),
    'ĐƠN HÀNG & ƯU ĐÃI' => array_values(array_filter([
        ['/admin/bookings', 'Đơn thuê', 'fa-file-invoice'],
        ['/admin/refunds', 'Hoàn tiền', 'fa-rotate-left'],
        $isAdminRole ? ['/admin/promotions', 'Voucher', 'fa-ticket'] : null,
        ['/admin/support', 'Hỗ trợ', 'fa-headset'],
    ])),
    'KHÁCH HÀNG' => array_values(array_filter([
        ['/admin/customers', 'Khách hàng', 'fa-users'],
        $isAdminRole ? ['/admin/accounts', 'Tài khoản', 'fa-user-shield'] : null,
    ])),
    'KHÁC' => [
        ['/', 'Trang khách hàng', 'fa-arrow-up-right-from-square'],
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($title ?? 'VietCar Admin') ?></title>
  <script src="<?= base_url('js/theme.js') ?>"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'] } } } }
  </script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/css/admin.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/theme.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/liquid-glass.css') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/css/liquid-glass.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/page-transitions.css') ?>" />
</head>
<body class="admin-liquid-body bg-slate-100 text-slate-800 antialiased min-h-screen">

  <!-- Overlay mobile -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm z-40 hidden lg:hidden"></div>

  <div class="admin-workspace min-h-screen flex items-stretch gap-4 p-3 sm:p-4 lg:p-5 max-w-[1680px] mx-auto">
    <!-- Far-left floating vertical icon rail (Liquid Glass dock) -->
    <?php
      $railItems = [
          ['/admin', 'Tổng quan', 'fa-house'],
          ['/admin/cars', 'Quản lý xe', 'fa-car-side'],
          ['/admin/bookings', 'Đơn thuê', 'fa-file-invoice'],
          ['/admin/refunds', 'Hoàn tiền', 'fa-rotate-left'],
          ['/admin/customers', 'Khách hàng', 'fa-users'],
          ['/admin/support', 'Hỗ trợ', 'fa-headset'],
      ];
    ?>
    <aside id="adminRail" class="hidden lg:flex flex-col items-center justify-between py-4 px-2 w-[58px] shrink-0 rounded-full admin-glass-rail self-start sticky top-5 h-[calc(100vh-40px)] min-h-[480px] max-h-[680px]">
      <a href="<?= base_url('/admin') ?>" title="VietCar Admin" class="w-10 h-10 rounded-full bg-white/90 border border-white shadow-sm flex items-center justify-center overflow-hidden">
        <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="w-8 h-8 object-cover rounded-full" />
      </a>
      <div class="flex flex-col items-center gap-2.5 my-auto">
        <?php foreach ($railItems as [$rPath, $rLabel, $rIcon]): ?>
          <?php $isRailActive = str_contains(nav_active($rPath), 'bg-white/10'); ?>
          <a href="<?= base_url($rPath) ?>" title="<?= e($rLabel) ?>" data-ripple
             class="admin-rail-btn w-10 h-10 rounded-full flex items-center justify-center text-sm transition <?= $isRailActive ? 'is-active' : '' ?>">
            <i class="fa-solid <?= e($rIcon) ?>"></i>
          </a>
        <?php endforeach; ?>
      </div>
      <button type="button" data-theme-toggle data-ripple title="Đổi giao diện sáng/tối"
              class="admin-rail-btn w-10 h-10 rounded-full flex items-center justify-center text-sm transition">
        <i class="fa-solid fa-sun"></i>
      </button>
    </aside>

    <!-- Main Liquid Glass Window Shell -->
    <div class="admin-glass-shell flex-1 min-w-0 flex flex-col rounded-[28px] overflow-hidden">
      <!-- Topbar inside glass shell -->
      <header class="admin-glass-topbar sticky top-0 z-30 h-[72px] flex items-center justify-between gap-3 px-4 sm:px-6">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" data-sidebar-toggle class="lg:hidden w-9 h-9 rounded-full bg-white/80 border border-white text-slate-700 flex items-center justify-center shadow-sm">
            <i class="fa-solid fa-bars"></i>
          </button>
          <span class="hidden sm:inline-flex w-9 h-9 rounded-xl bg-white/80 border border-white text-slate-700 items-center justify-center shadow-sm">
            <i class="fa-solid fa-layer-group text-sm"></i>
          </span>
          <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate"><?= e($title ?? 'VietCar Admin') ?></h1>
          </div>
        </div>

        <!-- Centered Search Pill -->
        <form method="GET" action="<?= base_url('/admin/cars') ?>" class="hidden md:flex items-center gap-2 h-10 px-3.5 w-72 lg:w-80 rounded-full admin-glass-search">
          <i class="fa-solid fa-magnifying-glass text-xs text-slate-400"></i>
          <input type="search" id="adminQuickSearch" name="q" placeholder="Tìm nhanh xe, biển số..."
                 class="bg-transparent border-0 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-0 flex-1 min-w-0 !shadow-none !p-0" />
          <kbd class="px-1.5 py-0.5 rounded-md bg-white/80 border border-slate-200/80 text-[10px] font-bold text-slate-500">⌘K</kbd>
        </form>

        <!-- Right Controls & User Pill -->
        <div class="flex items-center gap-2.5">
          <div class="relative" data-admin-notifications
               data-notification-endpoint="<?= e(base_url('/admin/bookings/notifications')) ?>"
               data-booking-detail-url="<?= e(base_url('/admin/bookings/detail')) ?>">
            <button type="button" data-notification-toggle data-ripple aria-expanded="false" aria-label="Thông báo đơn thuê"
                    class="admin-btn relative flex h-10 w-10 items-center justify-center rounded-full bg-white/80 border border-white text-slate-600 hover:text-slate-900 shadow-sm"
                    title="Đơn thuê mới">
              <i class="fa-regular fa-bell" aria-hidden="true"></i>
              <span data-notification-count hidden class="absolute -right-0.5 -top-0.5 min-w-4 rounded-full bg-slate-900 px-1 text-center text-[10px] font-extrabold leading-4 text-white">0</span>
            </button>
            <div data-notification-panel hidden role="region" aria-label="Thông báo đặt xe mới"
                 class="absolute right-0 z-50 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-white/80 bg-white/95 backdrop-blur-xl shadow-xl">
              <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <div>
                  <p class="text-sm font-extrabold text-slate-900">Đơn thuê mới</p>
                  <p data-notification-summary class="text-xs text-slate-500">Đang kiểm tra...</p>
                </div>
                <a href="<?= e(base_url('/admin/bookings?status=pending')) ?>" class="text-xs font-bold text-slate-700 hover:text-slate-900 hover:underline">Xem tất cả</a>
              </div>
              <div data-notification-items class="max-h-80 overflow-y-auto">
                <p class="px-4 py-5 text-center text-xs text-slate-500">Đang tải thông báo...</p>
              </div>
            </div>
          </div>

          <button type="button" data-theme-toggle data-ripple class="lg:hidden theme-toggle admin-btn h-10 w-10 rounded-full bg-white/80 border border-white text-slate-600 shadow-sm" aria-label="Chuyển sang chế độ tối">
            <i class="fa-solid fa-moon" aria-hidden="true"></i>
          </button>

          <div class="hidden sm:flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full admin-glass-userpill">
            <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-extrabold uppercase">
              <?= e(mb_strtoupper(mb_substr((string)($_SESSION['admin_name'] ?? 'A'), 0, 1, 'UTF-8'), 'UTF-8')) ?>
            </div>
            <div class="leading-tight">
              <p class="text-[10px] text-slate-400 font-semibold">Welcome back</p>
              <p class="text-xs font-extrabold text-slate-900 truncate max-w-[120px]"><?= $adminName ?></p>
            </div>
            <form method="POST" action="<?= base_url('/admin/logout') ?>" class="ml-1">
              <?= csrf_field() ?>
              <button type="submit" title="Đăng xuất" class="w-7 h-7 rounded-full hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition">
                <i class="fa-solid fa-right-from-bracket text-xs"></i>
              </button>
            </form>
          </div>
        </div>
      </header>

      <!-- Shell Body: Inner Frosted Sidebar + Main Content -->
      <div class="flex-1 flex gap-4 p-3 sm:p-5 lg:p-6 min-w-0">
        <!-- Inner Sidebar -->
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 lg:static lg:sticky lg:top-24 lg:self-start lg:max-h-[calc(100vh-120px)] lg:w-60 lg:z-auto shrink-0 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300 admin-glass-sidebar rounded-none lg:rounded-[22px]">
          <div class="h-14 flex items-center justify-between px-4 border-b border-slate-200/60 lg:hidden shrink-0">
            <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="h-8 w-20 rounded-lg object-cover" />
            <button type="button" data-sidebar-close class="text-slate-500 hover:text-slate-900">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <nav class="admin-nav flex-1 overflow-y-auto py-3 px-2.5 space-y-4">
            <?php foreach ($navGroups as $groupLabel => $items): ?>
              <div class="admin-nav-group">
                <p class="admin-nav-group__title px-3 mb-1.5 text-[10px] font-bold tracking-widest text-slate-400"><?= e($groupLabel) ?></p>
                <div class="space-y-1">
                  <?php foreach ($items as [$path, $label, $icon]): ?>
                    <?php
                      $navClass = nav_active($path);
                      $isCurrentNav = str_contains($navClass, 'bg-white/10');
                    ?>
                    <a href="<?= base_url($path) ?>" data-ripple class="admin-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold <?= $isCurrentNav ? 'is-active' : '' ?>">
                      <i class="admin-nav-icon fa-solid <?= e($icon) ?> w-4 text-center"></i>
                      <span class="admin-nav-label truncate"><?= e($label) ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </nav>

          <div class="p-3 border-t border-slate-200/60 lg:hidden shrink-0">
            <form method="POST" action="<?= base_url('/admin/logout') ?>">
              <?= csrf_field() ?>
              <button type="submit" class="w-full py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Đăng xuất</button>
            </form>
          </div>
        </aside>

        <main class="page-transition-surface flex-1 min-w-0">
      <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="mb-5 flex items-start justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold">
          <span><i class="fa-solid fa-circle-check mr-2"></i><?= e($_SESSION['flash_success']) ?></span>
          <button type="button" data-dismiss-flash class="text-emerald-500 hover:text-emerald-800"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
      <?php endif; ?>
      <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="mb-5 flex items-start justify-between gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-semibold">
          <span><i class="fa-solid fa-circle-exclamation mr-2"></i><?= e($_SESSION['flash_error']) ?></span>
          <button type="button" data-dismiss-flash class="text-rose-500 hover:text-rose-800"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
      <?php endif; ?>
