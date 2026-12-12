  </main>
  <footer class="bg-white border-t border-slate-200 mt-16 py-7">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
      <div class="font-bold text-slate-800 text-sm">VietCar <span class="font-normal text-slate-400">© <?= date('Y') ?></span></div>
      <div><?= e(t('Thuê xe tự lái đơn giản, minh bạch và thuận tiện.')) ?></div>
    </div>
  </footer>
  <script src="<?= base_url('js/main.js') ?>"></script>
  <script src="<?= base_url('js/home-banner.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/home-banner.js') ?>"></script>
</body>
</html>
