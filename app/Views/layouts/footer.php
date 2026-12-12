<<<<<<< HEAD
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
=======
<?php
$isLoggedIn = current_user() !== null;
?>

  </main>
  <footer class="bg-[#17231D] text-white border-t border-[#008F55]/30 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-10">

        <!-- Cột 1 – Thương hiệu -->
        <div>
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-[#008F55] text-white flex items-center justify-center font-bold">
              <i class="fa-solid fa-car-side text-xs"></i>
            </div>
            <span class="text-lg font-extrabold tracking-tight">Auto<span class="text-[#008F55]">Car</span></span>
          </div>
          <p class="text-[#E9F5EF] text-sm leading-relaxed max-w-xs">
            Nền tảng thuê xe tự lái tiện lợi, minh bạch và linh hoạt cho mọi hành trình của bạn.
          </p>
        </div>

        <!-- Cột 2 – Khám phá -->
        <div>
          <h3 class="text-[#008F55] font-bold text-sm uppercase tracking-wider mb-4">Khám phá</h3>
          <ul class="space-y-2.5 text-sm text-[#E9F5EF]">
            <li><a href="<?= base_url('/') ?>" class="hover:text-white transition-colors duration-200">Trang chủ</a></li>
            <li><a href="<?= base_url('/xe') ?>" class="hover:text-white transition-colors duration-200">Thuê xe</a></li>
            <li><a href="<?= base_url('/support') ?>" class="hover:text-white transition-colors duration-200">Hỗ trợ</a></li>
            <?php if ($isLoggedIn): ?>
              <li><a href="<?= base_url('/bookings') ?>" class="hover:text-white transition-colors duration-200">Chuyến của tôi</a></li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Cột 3 – Dịch vụ -->
        <div>
          <h3 class="text-[#008F55] font-bold text-sm uppercase tracking-wider mb-4">Dịch vụ</h3>
          <ul class="space-y-2.5 text-sm text-[#E9F5EF]">
            <li><span class="hover:text-white transition-colors duration-200 cursor-default">Thuê xe tự lái</span></li>
            <li><a href="<?= base_url('/xe') ?>" class="hover:text-white transition-colors duration-200">Tìm kiếm xe</a></li>
            <!-- Hướng dẫn thuê xe: không có route tồn tại trong hệ thống, không tạo liên kết giả -->
          </ul>
        </div>

        <!-- Cột 4 – Liên hệ -->
        <div>
          <h3 class="text-[#008F55] font-bold text-sm uppercase tracking-wider mb-4">Liên hệ</h3>
          <ul class="space-y-2.5 text-sm text-[#E9F5EF]">
            <li class="flex items-start gap-2">
              <i class="fa-solid fa-circle-info mt-0.5 text-[#008F55]"></i>
              <span>Chưa có thông tin liên hệ trực tiếp. Vui lòng liên hệ qua trang</span>
              <a href="<?= base_url('/support') ?>" class="text-[#008F55] hover:text-white transition-colors duration-200">Hỗ trợ</a>
            </li>
          </ul>
        </div>

      </div>

      <!-- Phần cuối footer -->
      <div class="border-t border-[#008F55]/20 pt-8 lg:pt-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-xs text-[#E9F5EF]/80">
        <div class="font-semibold text-white">
          AutoCar &copy; <?= date('Y') ?>
        </div>
        <div class="text-center md:text-left">
          Nền tảng thuê xe tự lái • Chỉ cung cấp dịch vụ cho thuê ô tô tự lái
        </div>
      </div>
    </div>
  </footer>
  <script src="<?= base_url('js/main.js') ?>"></script>
</body>
</html>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
