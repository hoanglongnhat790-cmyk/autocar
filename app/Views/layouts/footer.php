  </main>
  <?php
    $hotline = trim((string)env_value('VIETCAR_HOTLINE', '1900 6868'));
    $supportEmail = trim((string)env_value('VIETCAR_SUPPORT_EMAIL', 'support@vietcar.vn'));
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline) ?: '';
  ?>
  <footer class="bg-white border-t border-slate-200 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid gap-6 md:grid-cols-[1fr_auto] md:items-center">
        <div>
          <div class="font-bold text-slate-800 text-base">VietCar <span class="font-normal text-slate-400">© <?= date('Y') ?></span></div>
          <p class="mt-1 text-xs text-slate-500"><?= e(t('Thuê xe tự lái đơn giản, minh bạch và thuận tiện.')) ?></p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
          <?php if ($hotlineTel !== ''): ?>
            <a href="tel:<?= e($hotlineTel) ?>" class="inline-flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 hover:bg-emerald-100">
              <i class="fa-solid fa-phone-volume"></i>
              <span><span class="block text-[10px] font-bold uppercase tracking-wider opacity-70"><?= e(t('Hotline')) ?></span><strong class="text-sm"><?= e($hotline) ?></strong></span>
            </a>
          <?php endif; ?>
          <a href="mailto:<?= e($supportEmail) ?>" class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-slate-700 hover:border-emerald-300 hover:text-emerald-700">
            <i class="fa-solid fa-envelope"></i>
            <span><span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?= e(t('Email hỗ trợ')) ?></span><strong class="text-sm"><?= e($supportEmail) ?></strong></span>
          </a>
        </div>
      </div>
    </div>
  </footer>
  <a href="<?= base_url('/support') ?>" class="support-float" aria-label="<?= e(t('Hỗ trợ khách hàng')) ?>" title="<?= e(t('Hỗ trợ khách hàng')) ?>">
    <i class="fa-solid fa-headset" aria-hidden="true"></i>
    <span><?= e(t('Hỗ trợ')) ?></span>
  </a>
  <script src="<?= base_url('js/main.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/main.js') ?>"></script>
  <script src="<?= base_url('js/vietcar-intro.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/vietcar-intro.js') ?>"></script>
  <script src="<?= base_url('js/liquid-glass.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/liquid-glass.js') ?>"></script>
</body>
</html>
