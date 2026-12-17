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
  <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/theme.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/liquid-glass.css') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/css/liquid-glass.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/page-transitions.css') ?>" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

  <!-- Overlay mobile -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden"></div>

  <!-- Sidebar -->
  <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-200 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300 shadow-2xl">
    <div class="h-16 flex items-center gap-3 px-5 border-b border-white/10 shrink-0">
      <img src="<?= base_url('/images/vietcar-logo.png') ?>" alt="VietCar" class="h-10 w-24 rounded-lg object-cover object-center" />
      <div>
        <div class="text-[10px] uppercase tracking-widest text-slate-400">Admin Dashboard</div>
      </div>
      <button type="button" data-sidebar-close class="ml-auto lg:hidden text-slate-400 hover:text-white">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="admin-nav flex-1 overflow-y-auto py-4 px-3 space-y-5">
      <?php foreach ($navGroups as $groupLabel => $items): ?>
        <div class="admin-nav-group">
          <p class="admin-nav-group__title px-3 mb-2 text-[10px] font-bold tracking-widest text-slate-500"><?= e($groupLabel) ?></p>
          <div class="space-y-1">
            <?php foreach ($items as [$path, $label, $icon]): ?>
              <?php
                $navClass = nav_active($path);
                $isCurrentNav = str_contains($navClass, 'bg-white/10');
              ?>
              <a href="<?= base_url($path) ?>" data-ripple class="admin-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold <?= $isCurrentNav ? 'is-active' : '' ?> <?= $navClass ?>">
                <i class="admin-nav-icon fa-solid <?= e($icon) ?> w-5 text-center opacity-80"></i>
                <span class="admin-nav-label"><?= e($label) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </nav>

    <div class="p-4 border-t border-white/10 shrink-0">
      <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-white/5 border border-white/10">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-zinc-500 to-zinc-800 text-white flex items-center justify-center text-xs font-extrabold uppercase shadow-md shadow-black/40 border border-white/15">
          <?= e(mb_strtoupper(mb_substr((string)($_SESSION['admin_name'] ?? 'Admin'), 0, 1, 'UTF-8'), 'UTF-8')) ?>
        </div>
        <div class="min-w-0">
          <p class="text-sm font-bold text-white truncate"><?= $adminName ?></p>
          <p class="text-[11px] text-slate-400"><?= status_badge($adminRole) ?></p>
        </div>
        <form method="POST" action="<?= base_url('/admin/logout') ?>" class="ml-auto">
          <?= csrf_field() ?><button type="submit" title="Đăng xuất" class="text-slate-400 hover:text-rose-400"><i class="fa-solid fa-right-from-bracket"></i></button>
        </form>
      </div>
    </div>
  </aside>

  <div class="lg:pl-64 min-h-screen flex flex-col">
    <!-- Topbar -->
    <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 flex items-center gap-3 px-4 sm:px-6 lg:px-8">
      <button type="button" data-sidebar-toggle class="lg:hidden w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="min-w-0">
        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Admin <i class="fa-solid fa-chevron-right mx-1 text-[9px]"></i> <?= e($title ?? '') ?></p>
        <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate"><?= e($title ?? 'VietCar Admin') ?></h1>
      </div>
      <div class="ml-auto flex items-center gap-3">
        <div class="relative" data-admin-notifications
             data-notification-endpoint="<?= e(base_url('/admin/bookings/notifications')) ?>"
             data-booking-detail-url="<?= e(base_url('/admin/bookings/detail')) ?>">
          <button type="button" data-notification-toggle data-ripple aria-expanded="false" aria-label="Thông báo đơn thuê"
                  class="admin-btn relative flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-200 text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 hover:border-zinc-300"
                  title="Đơn thuê mới">
            <i class="fa-regular fa-bell" aria-hidden="true"></i>
            <span data-notification-count hidden class="absolute -right-1 -top-1 min-w-4 rounded-full bg-zinc-800 px-1 text-center text-[10px] font-extrabold leading-4 text-white">0</span>
          </button>
          <div data-notification-panel hidden role="region" aria-label="Thông báo đặt xe mới"
               class="absolute right-0 z-50 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-3">
              <div>
                <p class="text-sm font-extrabold text-zinc-900">Đơn thuê mới</p>
                <p data-notification-summary class="text-xs text-zinc-500">Đang kiểm tra...</p>
              </div>
              <a href="<?= e(base_url('/admin/bookings?status=pending')) ?>" class="text-xs font-bold text-zinc-700 hover:text-zinc-900 hover:underline">Xem tất cả</a>
            </div>
            <div data-notification-items class="max-h-80 overflow-y-auto">
              <p class="px-4 py-5 text-center text-xs text-zinc-500">Đang tải thông báo...</p>
            </div>
          </div>
        </div>
        <button type="button" data-theme-toggle data-ripple class="theme-toggle admin-btn h-9 w-9 rounded-lg border border-zinc-200 text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 hover:border-zinc-300" aria-label="Chuyển sang chế độ tối" title="Đổi giao diện sáng/tối">
          <i class="fa-solid fa-moon" aria-hidden="true"></i>
        </button>
        <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 text-xs font-bold">
          <span class="w-2 h-2 rounded-full bg-zinc-700 animate-pulse"></span> Hệ thống online
        </span>
        <form method="POST" action="<?= base_url('/admin/logout') ?>" class="sm:hidden">
          <?= csrf_field() ?><button type="submit" class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center"><i class="fa-solid fa-right-from-bracket text-xs"></i></button>
        </form>
      </div>
    </header>

    <main class="page-transition-surface flex-1 p-4 sm:p-6 lg:p-8">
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
