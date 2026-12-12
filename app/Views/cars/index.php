<<<<<<< HEAD
<?php
$bannerImages = [
  'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1600&h=550&q=85',
  'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=85',
  'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=85',
];
?>
<!-- Hero & Thanh tìm kiếm cơ bản -->
<section class="home-hero" data-home-banner role="region" aria-roledescription="carousel" aria-label="Các mẫu xe VietCar">
  <div class="home-hero__slides">
    <?php foreach ($bannerImages as $index => $bannerImage): ?>
      <div
        class="home-hero__slide<?= $index === 0 ? ' is-active' : '' ?>"
        data-banner-slide
        aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"
      >
        <img
          src="<?= e($bannerImage) ?>"
          alt=""
          aria-hidden="true"
          <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
        />
      </div>
    <?php endforeach; ?>
    <div class="home-hero__shade" aria-hidden="true"></div>
  </div>

  <div class="home-hero__content">
    <div class="home-hero__copy">
      <p class="home-hero__eyebrow"><span></span> VietCar · <?= e(t('Thuê xe tự lái')) ?></p>
      <h1><?= e(t('Chọn xe ưng ý.')) ?><br /><span><?= e(t('Tự do mọi hành trình.')) ?></span></h1>
      <p class="home-hero__description"><?= e(t('Khám phá các mẫu xe đang sẵn sàng, xem thông tin rõ ràng và đặt lịch thuận tiện.')) ?></p>
      <form method="GET" action="<?= base_url('/') ?>" class="home-hero__search" role="search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="<?= e(t('Tìm tên xe, hãng hoặc khu vực')) ?>" aria-label="<?= e(t('Tìm kiếm xe')) ?>" />
        <button type="submit"><?= e(t('Tìm xe')) ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
      </form>
    </div>

    <?php if (count($bannerImages) > 1): ?>
      <div class="home-hero__controls" aria-label="<?= e(t('Điều khiển banner')) ?>">
        <button type="button" data-banner-prev aria-label="<?= e(t('Ảnh xe trước')) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
        <div class="home-hero__dots">
          <?php foreach ($bannerImages as $index => $bannerImage): ?>
            <button type="button" data-banner-dot="<?= $index ?>" aria-label="<?= e(t('Xem ảnh xe')) ?> <?= $index + 1 ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
          <?php endforeach; ?>
        </div>
        <button type="button" data-banner-next aria-label="<?= e(t('Ảnh xe tiếp theo')) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        <button type="button" data-banner-toggle aria-pressed="false" aria-label="<?= e(t('Tạm dừng tự chuyển banner')) ?>" title="<?= e(t('Tạm dừng tự chuyển banner')) ?>">
          <i class="fa-solid fa-pause" aria-hidden="true"></i>
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="home-benefits" aria-labelledby="home-benefits-title">
  <div class="home-benefits__inner">
    <div class="home-benefits__heading">
      <p class="home-benefits__eyebrow"><?= e(t('VietCar đồng hành cùng bạn')) ?></p>
      <h2 id="home-benefits-title"><?= e(t('Thuê xe dễ dàng, an tâm trên mọi hành trình')) ?></h2>
    </div>
    <div class="home-benefits__grid">
      <article class="home-benefit">
        <span class="home-benefit__icon"><i class="fa-solid fa-car-side" aria-hidden="true"></i></span>
        <h3><?= e(t('Nhiều lựa chọn phù hợp')) ?></h3>
        <p><?= e(t('Dễ dàng tìm xe theo hãng, mức giá và nhu cầu của bạn.')) ?></p>
      </article>
      <article class="home-benefit">
        <span class="home-benefit__icon"><i class="fa-solid fa-file-circle-check" aria-hidden="true"></i></span>
        <h3><?= e(t('Thông tin rõ ràng')) ?></h3>
        <p><?= e(t('Xem trước giá thuê, tiện nghi và thông tin từng xe.')) ?></p>
      </article>
      <article class="home-benefit">
        <span class="home-benefit__icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
        <h3><?= e(t('Đặt xe thuận tiện')) ?></h3>
        <p><?= e(t('Chọn lịch trình phù hợp và theo dõi yêu cầu thuê xe dễ dàng.')) ?></p>
      </article>
    </div>
    <a class="home-benefits__link" href="#filter-form">
      <?= e(t('Tìm chiếc xe dành cho bạn')) ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
    </a>
=======
<!-- Hero & Thanh tìm kiếm cơ bản -->
<section class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mb-6">
      <h1 class="text-3xl font-extrabold mb-2">Thuê xe tự lái chuyên nghiệp trên toàn quốc</h1>
      <p class="text-emerald-100 text-sm">Hơn 500+ xe đời mới sẵn sàng giao tận nơi.</p>
    </div>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  </div>
</section>

<!-- Main Content Layout (Sidebar Bộ lọc + Danh sách xe) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
<<<<<<< HEAD
  <form method="GET" action="<?= base_url('/') ?>" id="filter-form" class="flex flex-col lg:flex-row gap-8">
=======
  <form method="GET" action="<?= base_url('/xe') ?>" id="filter-form" class="flex flex-col lg:flex-row gap-8">
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    
    <!-- SIDEBAR BỘ LỌC NÂNG CAO -->
    <aside class="w-full lg:w-80 shrink-0 bg-white p-6 rounded-2xl border border-slate-200 h-fit space-y-6 shadow-sm">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h2 class="font-bold text-base text-slate-900 flex items-center gap-2">
<<<<<<< HEAD
          <i class="fa-solid fa-sliders text-emerald-600"></i> <?= e(t('Bộ lọc nâng cao')) ?>
        </h2>
        <a href="<?= base_url('/') ?>" class="text-xs font-semibold text-emerald-600 hover:underline"><?= e(t('Đặt lại')) ?></a>
=======
          <i class="fa-solid fa-sliders text-emerald-600"></i> Bộ lọc nâng cao
        </h2>
        <a href="<?= base_url('/') ?>" class="text-xs font-semibold text-emerald-600 hover:underline">Đặt lại</a>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
      </div>

      <!-- Địa điểm ẩn giữ trạng thái -->
      <input type="hidden" name="city" value="<?= e($filters['city']) ?>">
      <input type="hidden" name="category" value="<?= e($filters['category']) ?>">

      <!-- HÃNG XE (Checkbox dạng lưới 2 cột) -->
      <div>
<<<<<<< HEAD
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3"><?= e(t('Hãng xe')) ?></label>
=======
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3">Hãng xe</label>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        <div class="grid grid-cols-2 gap-2.5 text-sm">
          <?php 
          $brandList = ['VinFast', 'Mazda', 'Toyota', 'Hyundai', 'Mercedes', 'Ford', 'Kia'];
          foreach ($brandList as $b): 
            $isChecked = in_array($b, $filters['brands'] ?? []) ? 'checked' : '';
          ?>
            <label class="flex items-center gap-2.5 cursor-pointer text-slate-700">
              <input type="checkbox" name="brands[]" value="<?= $b ?>" <?= $isChecked ?> onchange="this.form.submit()" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
<<<<<<< HEAD
              <?= e(t($b)) ?>
=======
              <?= $b ?>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- GIÁ TỐI ĐA / NGÀY -->
<div class="pt-4 border-t border-slate-100">
  <div class="flex justify-between items-center text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2">
<<<<<<< HEAD
    <span><?= e(t('Giá tối đa / ngày')) ?></span>
    <span id="price-label" class="text-emerald-600 font-bold text-sm"><?= e(format_display_currency((int)$filters['max_price'])) ?></span>
  </div>
  <input type="range" name="max_price" min="500000" max="3000000" step="100000" value="<?= $filters['max_price'] ?>" 
         oninput="document.getElementById('price-label').textContent = window.vietCarCurrency && window.vietCarCurrency.language === 'en' && window.vietCarCurrency.rate ? new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Number(this.value) / window.vietCarCurrency.rate) : Number(this.value).toLocaleString('vi-VN') + 'đ'"
=======
    <span>Giá tối đa / ngày</span>
    <span id="price-label" class="text-emerald-600 font-bold text-sm"><?= number_format($filters['max_price'], 0, ',', '.') ?>đ</span>
  </div>
  <input type="range" name="max_price" min="500000" max="3000000" step="100000" value="<?= $filters['max_price'] ?>" 
         oninput="document.getElementById('price-label').textContent = Number(this.value).toLocaleString('vi-VN') + 'đ'"
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
         class="w-full accent-emerald-600 cursor-pointer mb-2" />
  
  <!-- Thêm nút bấm áp dụng lọc giá để chắc chắn form được submit -->
  <button type="submit" class="w-full py-1.5 bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 text-xs font-bold rounded-lg transition">
<<<<<<< HEAD
    <?= e(t('Lọc theo mức giá này')) ?>
=======
    Lọc theo mức giá này
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  </button>
  
  <div class="flex justify-between text-[11px] text-slate-400 mt-1">
    <span>500k</span>
    <span>1tr</span>
    <span>1.5tr</span>
    <span>2tr</span>
    <span>2.5tr</span>
    <span>3tr+</span>
  </div>
</div>
<<<<<<< HEAD

      <!-- NHIÊN LIỆU (Dạng Pill Button) -->
      <div class="pt-4 border-t border-slate-100">
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3"><?= e(t('Nhiên liệu')) ?></label>
=======
      </div>

      <!-- NHIÊN LIỆU (Dạng Pill Button) -->
      <div class="pt-4 border-t border-slate-100">
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3">Nhiên liệu</label>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        <div class="flex flex-wrap gap-2">
          <?php 
          $fuels = ['all' => 'Tất cả', 'Xăng' => 'Xăng', 'Điện' => 'Điện', 'Dầu' => 'Dầu'];
          foreach ($fuels as $val => $label): 
            $isActive = ($filters['fuel'] === $val) ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200';
          ?>
            <label class="px-3.5 py-1.5 rounded-full text-xs cursor-pointer transition <?= $isActive ?>">
              <input type="radio" name="fuel" value="<?= $val ?>" <?= ($filters['fuel'] === $val) ? 'checked' : '' ?> onchange="this.form.submit()" class="hidden">
<<<<<<< HEAD
              <?= e(t($label)) ?>
=======
              <?= $label ?>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
            </label>
          <?php endforeach; ?>
        </div>
      </div>

<<<<<<< HEAD
      <!-- MÀU XE -->
      <?php if (!empty($colorOptions)): ?>
      <div class="pt-4 border-t border-slate-100">
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3"><?= e(t('Màu xe')) ?></label>
        <div class="flex flex-wrap gap-2">
          <?php $selectedColor = $filters['color'] ?? 'all'; ?>
          <label class="px-3 py-1.5 rounded-full text-xs cursor-pointer transition inline-flex items-center gap-1.5 <?= $selectedColor === 'all' ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
            <input type="radio" name="color" value="all" <?= $selectedColor === 'all' ? 'checked' : '' ?> onchange="this.form.submit()" class="hidden">
            <?= e(t('Tất cả')) ?>
          </label>
          <?php foreach ($colorOptions as $colorOpt): ?>
            <?php $isColorActive = $selectedColor === $colorOpt['name']; ?>
            <label class="px-3 py-1.5 rounded-full text-xs cursor-pointer transition inline-flex items-center gap-1.5 <?= $isColorActive ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
              <input type="radio" name="color" value="<?= e($colorOpt['name']) ?>" <?= $isColorActive ? 'checked' : '' ?> onchange="this.form.submit()" class="hidden">
              <span class="w-3 h-3 rounded-full border border-slate-300 shrink-0" style="background-color: <?= e($colorOpt['hex_code']) ?>"></span>
              <?= e($colorOpt['name']) ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- TÍNH NĂNG NỔI BẬT -->
      <div class="pt-4 border-t border-slate-100">
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3"><?= e(t('Tính năng nổi bật')) ?></label>
=======
      <!-- TÍNH NĂNG NỔI BẬT -->
      <div class="pt-4 border-t border-slate-100">
        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-3">Tính năng nổi bật</label>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        <div class="space-y-2.5 text-sm">
          <?php 
          $featureList = ['Cửa sổ trời', 'Camera 360', 'Cảm biến lùi', 'Bản đồ GPS'];
          foreach ($featureList as $feat): 
            $isCheckedFeat = in_array($feat, $filters['features'] ?? []) ? 'checked' : '';
          ?>
            <label class="flex items-center gap-2.5 cursor-pointer text-slate-700">
              <input type="checkbox" name="features[]" value="<?= $feat ?>" <?= $isCheckedFeat ?> onchange="this.form.submit()" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
              <?= $feat ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>

    <!-- DANH SÁCH XE BÊN PHẢI -->
    <div class="flex-1">
<<<<<<< HEAD
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
        <div>
          <h2 class="text-xl font-extrabold text-slate-900"><?= e(t('Xe sẵn sàng')) ?></h2>
          <p class="text-sm text-slate-500 mt-1"><?= (int)$pagination['total'] ?> <?= e(t('xe phù hợp')) ?></p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
          <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="<?= e(t('Tìm tên xe, hãng hoặc khu vực')) ?>"
                 class="h-10 min-w-0 sm:w-64 px-3 rounded-lg border border-slate-200 text-sm" />
          <select name="sort" class="h-10 px-3 rounded-lg border border-slate-200 text-sm">
            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>><?= e(t('Mới cập nhật')) ?></option>
            <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>><?= e(t('Giá thấp đến cao')) ?></option>
            <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>><?= e(t('Giá cao đến thấp')) ?></option>
          </select>
          <button type="submit" class="h-10 px-4 rounded-lg bg-emerald-700 text-white text-sm font-bold"><?= e(t('Tìm xe')) ?></button>
        </div>
=======
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">Danh sách xe sẵn sàng (<?= count($cars) ?> xe)</h2>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
      </div>

      <?php if (empty($cars)): ?>
        <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center text-slate-500 shadow-sm">
<<<<<<< HEAD
          <?= e(t('Không tìm thấy xe phù hợp với bộ lọc nâng cao.')) ?> <br>
          <a href="<?= base_url('/') ?>" class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl"><?= e(t('Xóa bộ lọc')) ?></a>
=======
          Không tìm thấy xe phù hợp với bộ lọc nâng cao. <br>
          <a href="<?= base_url('/') ?>" class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl">Xóa bộ lọc</a>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
          <?php foreach ($cars as $car): ?>
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col">
<<<<<<< HEAD
              <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>" class="relative h-48 bg-slate-200 block group">
                <img src="<?= e(media_url($car['image'], 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar')) ?>" alt="<?= e($car['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                <span class="absolute top-3 right-3"><?= status_badge($car['status'] ?? 'available', true) ?></span>
                <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-xs font-semibold backdrop-blur">
                  <?= e(t((string)$car['transmission'])) ?> • <?= e(t((string)$car['fuel'])) ?>
                </span>
              </a>
=======
              <div class="relative h-48 bg-slate-200">
                <img src="<?= e($car['image']) ?>" alt="<?= e($car['name']) ?>" class="w-full h-full object-cover" />
                <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-xs font-semibold backdrop-blur">
                  <?= e($car['transmission']) ?> • <?= e($car['fuel']) ?>
                </span>
              </div>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
              <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span><i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i><?= e($car['district']) ?></span>
                    <span class="font-bold text-amber-500"><i class="fa-solid fa-star"></i> <?= e($car['rating']) ?> (<?= (int)$car['trips'] ?> chuyến)</span>
                  </div>
<<<<<<< HEAD
                  <h3 class="font-extrabold text-base text-slate-900 mb-2">
                    <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>" class="hover:text-emerald-600 transition"><?= e($car['name']) ?></a>
                  </h3>
                  <div class="flex flex-wrap gap-1.5 mb-4">
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs"><?= (int)$car['seats'] ?> chỗ</span>
                    <?php if (!empty($car['model_year'])): ?>
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs"><?= e(t('Đời ')) ?><?= (int)$car['model_year'] ?></span>
                    <?php endif; ?>
                    <?php if (!empty($car['color'])): ?>
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs inline-flex items-center gap-1">
                        <span class="w-2.5 h-2.5 rounded-full border border-slate-300 inline-block" style="background-color: <?= e(($colorHexMap ?? [])[$car['color']] ?? '#cbd5e1') ?>"></span>
                        <?= e(t((string)$car['color'])) ?>
                      </span>
                    <?php endif; ?>
                    <?php foreach (array_slice(explode(',', $car['features']), 0, 2) as $feat): ?>
                      <?php if (trim($feat)): ?>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-xs">                        <?= e(t(trim($feat))) ?></span>
=======
                  <h3 class="font-extrabold text-base text-slate-900 mb-2"><?= e($car['name']) ?></h3>
                  <div class="flex flex-wrap gap-1.5 mb-4">
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs"><?= (int)$car['seats'] ?> chỗ</span>
                    <?php foreach (array_slice(explode(',', $car['features']), 0, 2) as $feat): ?>
                      <?php if (trim($feat)): ?>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-xs"><?= e(trim($feat)) ?></span>
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                  <div>
<<<<<<< HEAD
                    <span class="text-lg font-extrabold text-emerald-600"><?= e(format_display_currency((int)$car['price_per_day'])) ?></span>
                    <span class="text-xs text-slate-500"><?= e(t('/ngày')) ?></span>
                  </div>
                  <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    <i class="fa-solid fa-circle-info mr-1"></i> <?= e(t('Xem chi tiết')) ?>
=======
                    <span class="text-lg font-extrabold text-emerald-600"><?= format_vnd((int)$car['price_per_day']) ?></span>
                    <span class="text-xs text-slate-500">/ngày</span>
                  </div>
                  <a href="<?= base_url('/car/detail?id=' . $car['id']) ?>" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    Chọn xe này
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
<<<<<<< HEAD
        <?php if ($pagination['pages'] > 1): ?>
          <?php
            $pageQuery = $_GET;
            $previousPage = max(1, (int)$pagination['page'] - 1);
            $nextPage = min((int)$pagination['pages'], (int)$pagination['page'] + 1);
            $pageQuery['page'] = $previousPage;
            $previousUrl = base_url('/') . '?' . http_build_query($pageQuery);
            $pageQuery['page'] = $nextPage;
            $nextUrl = base_url('/') . '?' . http_build_query($pageQuery);
          ?>
          <nav class="mt-8 flex items-center justify-center gap-4" aria-label="Phân trang danh sách xe">
            <?php if ($pagination['page'] > 1): ?>
              <a href="<?= e($previousUrl) ?>" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-sm font-semibold"><?= e(t('Trước')) ?></a>
            <?php endif; ?>
            <span class="text-sm text-slate-600"><?= e(t('Trang')) ?> <?= (int)$pagination['page'] ?> / <?= (int)$pagination['pages'] ?></span>
            <?php if ($pagination['page'] < $pagination['pages']): ?>
              <a href="<?= e($nextUrl) ?>" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-sm font-semibold"><?= e(t('Tiếp')) ?></a>
            <?php endif; ?>
          </nav>
        <?php endif; ?>
=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
      <?php endif; ?>
    </div>
  </form>
</section>