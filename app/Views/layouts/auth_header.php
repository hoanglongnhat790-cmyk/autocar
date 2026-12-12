<!DOCTYPE html>
<html lang="<?= e($language ?? current_language()) ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e(t($title ?? 'VietCar Admin')) ?></title>
  <script src="<?= base_url('js/theme.js') ?>"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'] } } } }
  </script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/theme.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/page-transitions.css') ?>" />
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 antialiased">
  <div class="fixed right-4 top-4 z-[70] flex items-center gap-2">
    <div class="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 text-xs shadow-md" aria-label="Language">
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
    <button type="button" data-theme-toggle class="theme-toggle h-11 w-11 rounded-xl border border-slate-200 bg-white text-slate-700 shadow-md hover:bg-slate-50" aria-label="Chuyển sang chế độ tối" title="Đổi giao diện sáng/tối">
      <i class="fa-solid fa-moon" aria-hidden="true"></i>
    </button>
  </div>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="fixed top-4 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4">
      <div class="bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold px-4 py-3 rounded-xl shadow-lg">
        <i class="fa-solid fa-circle-exclamation mr-2"></i><?= e(t((string)$_SESSION['flash_error'])) ?>
      </div>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>
