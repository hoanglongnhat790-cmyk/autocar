<?php
$featured = $featured ?? [];

$benefits = [
    [
        'icon' => '<i class="fa-solid fa-car-side"></i>',
        'title' => 'ĐA DẠNG DÒNG XE',
        'desc'  => 'Nhiều lựa chọn ô tô phù hợp với nhu cầu và ngân sách của bạn.',
    ],
    [
        'icon' => '<i class="fa-solid fa-tag"></i>',
        'title' => 'GIÁ CẢ MINH BẠCH',
        'desc'  => 'Thông tin giá thuê rõ ràng, giúp khách hàng chủ động chi phí mỗi ngày.',
    ],
    [
        'icon' => '<i class="fa-solid fa-clock"></i>',
        'title' => 'THUÊ XE LINH HOẠT',
        'desc'  => 'Chủ động lựa chọn thời gian và hành trình phù hợp với kế hoạch của bạn.',
    ],
    [
        'icon' => '<i class="fa-solid fa-headset"></i>',
        'title' => 'HỖ TRỢ KHÁCH HÀNG',
        'desc'  => 'Hỗ trợ khách hàng trong quá trình tìm kiếm và thuê xe.',
    ],
];

$steps = [
    [
        'num'  => 1,
        'icon' => '<i class="fa-solid fa-magnifying-glass"></i>',
        'title' => 'CHỌN XE',
        'desc'  => 'Khám phá và lựa chọn chiếc xe phù hợp với nhu cầu của bạn.',
    ],
    [
        'num'  => 2,
        'icon' => '<i class="fa-solid fa-calendar-days"></i>',
        'title' => 'CHỌN THỜI GIAN VÀ ĐỊA ĐIỂM',
        'desc'  => 'Lựa chọn thời gian nhận xe, trả xe và địa điểm phù hợp.',
    ],
    [
        'num'  => 3,
        'icon' => '<i class="fa-solid fa-file-contract"></i>',
        'title' => 'XÁC NHẬN ĐẶT XE',
        'desc'  => 'Khách hàng kiểm tra thông tin và xác nhận yêu cầu thuê xe.',
    ],
    [
        'num'  => 4,
        'icon' => '<i class="fa-solid fa-car"></i>',
        'title' => 'NHẬN XE VÀ BẮT ĐẦU HÀNH TRÌNH',
        'desc'  => 'Khách hàng hoàn tất thủ tục nhận xe theo quy trình hệ thống.',
    ],
];
?>

<!-- ================================================================
     SECTION 01 – HERO BANNER
     ================================================================ -->
<section class="relative bg-[#17231D] min-h-[560px] lg:min-h-[700px] overflow-hidden" aria-label="Banner giới thiệu">
  <div class="absolute inset-0 -z-10">
    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cba5?auto=format&fit=crop&w=1600&q=80"
         alt="Hành trình cùng AutoCar"
         class="w-full h-full object-cover object-center opacity-75" />
    <div class="absolute inset-0 bg-gradient-to-r from-[#008F55]/85 via-[#008F55]/55 to-[#006B40]/95"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col items-center justify-center text-center h-full py-20 lg:py-32">
    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs font-semibold tracking-wider uppercase mb-6">
      <i class="fa-solid fa-bolt text-[#E9F5EF]"></i> Thuê xe tự lái cao cấp
    </span>
    <h1 class="text-4xl lg:text-6xl font-extrabold text-white leading-tight mb-6 tracking-tight">
      CHỦ ĐỘNG MỌI HÀNH TRÌNH CÙNG AUTOCAR
    </h1>
    <p class="text-lg lg:text-xl text-white/90 leading-relaxed mb-10 max-w-2xl mx-auto">
      Khám phá và lựa chọn chiếc xe phù hợp với nhu cầu của bạn. Trải nghiệm dịch vụ thuê ô tô tự lái tiện lợi, linh hoạt và minh bạch.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="<?= base_url('/xe') ?>" class="px-9 py-4.5 bg-[#E9F5EF] text-[#006B40] font-bold rounded-xl text-lg tracking-wide hover:bg-white transition col-sm-start">
        Khám phá xe
      </a>
      <a href="#tim-kiem" class="px-9 py-4.5 border border-white/20 text-white font-bold rounded-xl text-lg tracking-wide hover:bg-white/10 transition">
        Tìm xe ngay
      </a>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 02 – BOOKING SEARCH
     ================================================================ -->
<section id="tim-kiem" class="bg-[#F5F8F6] py-16" aria-label="Tìm kiếm xe thuê">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl lg:text-4xl font-extrabold text-[#17231D] mb-3 tracking-tight">TÌM CHIẾC XE PHÙ HỢP VỚI BẠN</h2>
      <p class="text-lg text-[#69756E] max-w-xl mx-auto">
        Nhập địa điểm nhận xe và thời gian thuê để tìm các lựa chọn phù hợp nhất cho hành trình của bạn.
      </p>
    </div>

    <form id="home-search-form" class="max-w-5xl mx-auto bg-white p-6 sm:p-8 lg:p-10 rounded-2xl border border-[#E9F5EF] shadow-xl" aria-label="Form tìm kiếm xe">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 items-end">

        <!-- Địa điểm nhận xe -->
        <div class="flex flex-col gap-2">
          <label for="home-city" class="text-sm font-bold text-[#17231D] flex items-center gap-2">
            <i class="fa-solid fa-location-dot text-[#008F55]"></i> Địa điểm nhận xe
          </label>
          <div class="relative">
            <i class="fa-solid fa-location-dot absolute left-3 top-1/2 -translate-y-1/2 text-[#69756E]"></i>
            <input type="text" id="home-city" name="city" placeholder="Nhập thành phố, quận"
                   class="w-full pl-10 pr-4 py-3.5 rounded-xl border border-[#E9F5EF] bg-white text-[#17231D] text-base focus:border-[#008F55] focus:ring-2 focus:ring-[#008F55]/25 outline-none transition"
                   required />
          </div>
          <p class="text-xs text-[#69756E]">Ví dụ: Hà Nội, TP.HCM, Đà Nẵng, Phú Quốc</p>
        </div>

        <!-- Ngày nhận xe -->
        <div class="flex flex-col gap-2">
          <label for="home-pickup" class="text-sm font-bold text-[#17231D] flex items-center gap-2">
            <i class="fa-solid fa-calendar-day text-[#008F55]"></i> Ngày nhận xe
          </label>
          <input type="date" id="home-pickup" name="pickup_date"
                 min="<?= date('Y-m-d') ?>"
                 class="w-full pl-4 pr-10 py-3.5 rounded-xl border border-[#E9F5EF] bg-white text-[#17231D] text-base focus:border-[#008F55] focus:ring-2 focus:ring-[#008F55]/25 outline-none transition"
                 required />
        </div>

        <!-- Ngày trả xe -->
        <div class="flex flex-col gap-2">
          <label for="home-return" class="text-sm font-bold text-[#17231D] flex items-center gap-2">
            <i class="fa-solid fa-calendar-check text-[#008F55]"></i> Ngày trả xe
          </label>
          <input type="date" id="home-return" name="return_date"
                 class="w-full pl-4 pr-10 py-3.5 rounded-xl border border-[#E9F5EF] bg-white text-[#17231D] text-base focus:border-[#008F55] focus:ring-2 focus:ring-[#008F55]/25 outline-none transition"
                 required />
        </div>

        <!-- Nút tìm kiếm -->
        <div class="flex flex-col gap-2">
          <button type="submit" class="w-full h-[58px] bg-[#008F55] text-white font-bold rounded-xl text-lg tracking-wide hover:bg-[#006B40] active:bg-[#006B40] transition shadow-lg hover:shadow-[0_0_20px_rgba(0,143,85,0.35)] flex items-center justify-center gap-2">
            TÌM XE NGAY <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

      </div>
    </form>

    <p id="home-search-notice" class="hidden mt-8 text-center text-sm px-4 py-3 rounded-xl"></p>
  </div>
</section>

<!-- ================================================================
     SECTION 03 – FEATURED CARS
     ================================================================ -->
<section class="bg-[#FFFFFF] py-16" aria-label="Xe nổi bật">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-12">
      <div>
        <h2 class="text-3xl lg:text-4xl font-extrabold text-[#17231D] mb-3 tracking-tight">KHÁM PHÁ CÁC DÒNG XE</h2>
        <p class="text-lg text-[#69756E]">Lựa chọn chiếc xe phù hợp cho hành trình của bạn.</p>
      </div>
      <a href="<?= base_url('/xe') ?>" class="text-sm font-bold text-[#008F55] hover:underline transition">
        Xem tất cả dòng xe <i class="fa-solid fa-arrow-right ml-1.5"></i>
      </a>
    </div>

    <?php if (!empty($featured)): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($featured as $car): ?>
          <article class="bg-white rounded-2xl border border-[#E9F5EF] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
            <div class="relative h-60 bg-[#F5F8F6]">
              <img src="<?= e($car['image']) ?>" alt="<?= e($car['name']) ?>"
                   class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500" />
              <?php if (!empty($car['district'])): ?>
                <span class="absolute bottom-3 left-3 z-10 flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/95 backdrop-blur text-[#17231D] text-xs font-bold shadow-sm border border-white/60">
                  <i class="fa-solid fa-location-dot text-[#008F55]"></i> <?= e($car['district']) ?>
                </span>
              <?php endif; ?>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between">
              <div>
                <div class="flex flex-wrap gap-1.5 mb-2.5">
                  <span class="px-2.5 py-0.5 rounded-lg bg-[#E9F5EF] text-[#006B40] text-xs font-bold"><?= e($car['brand']) ?></span>
                  <?php if (!empty($car['category'])): ?>
                    <span class="px-2.5 py-0.5 rounded-lg bg-[#E9F5EF] text-[#006B40] text-xs font-bold"><?= e($car['category']) ?></span>
                  <?php endif; ?>
                </div>
                <h3 class="text-base font-bold text-[#17231D] mb-3 leading-tight group-hover:text-[#008F55] transition"><?= e($car['name']) ?></h3>
                <ul class="flex flex-wrap gap-2 text-xs text-[#69756E] mb-0">
                  <li class="flex items-center gap-1"><i class="fa-solid fa-chair"></i> <?= (int)$car['seats'] ?> chỗ</li>
                  <li class="flex items-center gap-1"><i class="fa-solid fa-cog"></i> <?= e($car['transmission']) ?></li>
                </ul>
              </div>
              <div class="pt-4 border-t border-[#E9F5EF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <span class="text-xl font-extrabold text-[#008F55]"><?= format_vnd((int)$car['price_per_day']) ?></span>
                  <span class="text-xs text-[#69756E]">/ ngày</span>
                </div>
                <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>"
                   class="w-full sm:w-auto px-5 py-3 bg-[#008F55] text-white text-sm font-bold rounded-xl text-center sm:text-left hover:bg-[#006B40] transition shadow-sm hover:shadow-md flex sm:flex-row items-center justify-center gap-2">
                  Xem chi tiết <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white p-16 rounded-2xl border border-[#E9F5EF] text-center text-[#69756E] shadow-sm">
        <i class="fa-solid fa-car-side text-4xl mb-4 text-[#E9F5EF]"></i>
        <p class="text-lg">Hiện chưa có xe nào sẵn sàng cho thuê.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================================================================
     SECTION 04 – WHY CHOOSE AUTOCAR
     ================================================================ -->
<section class="bg-[#F5F8F6] py-16" aria-label="Tại sao chọn AutoCar">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14">
      <h2 class="text-3xl lg:text-4xl font-extrabold text-[#17231D] mb-3 tracking-tight">VÌ SAO NÊN CHỌN AUTOCAR?</h2>
      <p class="text-lg text-[#69756E] max-w-2xl mx-auto">
        Cam kết mang lại trải nghiệm thuê ô tô tự lái tiện lợi, minh bạch và đáng tin cậy cho mọi hành trình.
      </p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($benefits as $benefit): ?>
        <div class="bg-white p-8 sm:p-10 rounded-2xl border border-[#E9F5EF] shadow-sm hover:shadow-md transition text-center">
          <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-[#E9F5EF] text-[#008F55] flex items-center justify-center text-xl sm:text-2xl mx-auto mb-6 shadow-sm">
            <?= $benefit['icon'] ?>
          </div>
          <h3 class="text-lg font-bold text-[#17231D] mb-3"><?= e($benefit['title']) ?></h3>
          <p class="text-[#69756E] leading-relaxed text-sm sm:text-base"><?= e($benefit['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 05 – HOW IT WORKS
     ================================================================ -->
<section class="bg-[#FFFFFF] py-16" aria-label="Quy trình thuê xe tự lái">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14">
      <h2 class="text-3xl lg:text-4xl font-extrabold text-[#17231D] mb-3 tracking-tight">QUY TRÌNH THUÊ XE TỰ LÁI</h2>
      <p class="text-lg text-[#69756E] max-w-2xl mx-auto">4 bước đơn giản để bạn khởi động hành trình cùng AutoCar.</p>
    </div>
    <div class="relative grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-12 items-center">
      <!-- Đường nối giữa các bước (chỉ hiển thị trên desktop) -->
      <div class="absolute inset-y-0 left-0 right-0 h-0.5 bg-[#E9F5EF] -z-10 hidden lg:block" aria-hidden="true"></div>

      <?php foreach ($steps as $i => $step): ?>
        <div class="relative z-10 flex flex-col items-center text-center">
          <div class="w-12 h-12 rounded-full bg-[#008F55] text-white text-lg font-bold flex items-center justify-center mb-4 shadow-sm border-4 border-[#FFFFFF]">
            <?= $step['num'] ?>
          </div>
          <div class="w-10 h-10 rounded-full bg-[#E9F5EF] text-[#008F55] flex items-center justify-center text-xl mb-4 mx-auto">
            <?= $step['icon'] ?>
          </div>
          <h3 class="text-base font-bold text-[#17231D] mb-2 leading-tight"><?= e($step['title']) ?></h3>
          <p class="text-[#69756E] text-sm sm:text-base leading-relaxed max-w-xs mx-auto"><?= e($step['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 06 – CALL TO ACTION
     ================================================================ -->
<section class="relative overflow-hidden py-20 lg:py-28 min-h-[400px]" aria-label="Kêu gọi hành động">
  <div class="absolute inset-0 -z-10">
    <img src="https://images.unsplash.com/photo-1464808547612-9eecc2a6185d?auto=format&fit=crop&w=1600&q=80"
         alt="Sẵn sàng cho hành trình"
         class="w-full h-full object-cover object-center" />
    <div class="absolute inset-0 bg-[#008F55]/90"></div>
  </div>
  <div class="max-w-4xl mx-auto px-4 relative z-10 text-center h-full flex flex-col items-center justify-center">
    <h2 class="text-3xl lg:text-4xl font-extrabold text-white mb-6 tracking-tight">SẴN SÀNG CHO HÀNH TRÌNH TIẾP THEO?</h2>
    <p class="text-lg text-white/90 mb-10 max-w-xl mx-auto leading-relaxed">
      Khám phá các dòng xe và lựa chọn người bạn đồng hành phù hợp cùng AutoCar.
    </p>
    <a href="<?= base_url('/xe') ?>" class="inline-flex items-center gap-2 px-9 py-4.5 bg-[#E9F5EF] text-[#006B40] font-bold rounded-xl text-lg tracking-wide hover:bg-white transition">
      KHÁM PHÁ XE NGAY <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>
