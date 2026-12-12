<?php
$isEdit = !empty($car);
$raw = function (string $key, string $default = '') use ($car): string {
    return (string)($_SESSION['old_input'][$key] ?? ($car[$key] ?? $default));
};
$val = fn(string $key, string $default = '') => e($raw($key, $default));

$hasOld = isset($_SESSION['old_input']);
$featuresValue = $hasOld ? ($_SESSION['old_input']['features'] ?? '') : ($car['features'] ?? '');
if (is_array($featuresValue)) {
    $featuresValue = implode(',', $featuresValue);
}
$selectedFeatures = array_map('trim', explode(',', (string)$featuresValue));
$featureOptions = ['Camera 360', 'Cửa sổ trời', 'Cảm biến lùi', 'Bản đồ GPS', 'Ghế da', 'Sạc nhanh', 'Bluetooth', 'Điều hòa tự động'];
?>

<div class="flex items-center gap-3 mb-6">
  <a href="<?= base_url('/admin/cars') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 flex items-center justify-center">
    <i class="fa-solid fa-arrow-left"></i>
  </a>
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900"><?= $isEdit ? 'Sửa thông tin xe' : 'Thêm xe mới' ?></h2>
    <p class="text-sm text-slate-500 mt-0.5"><?= $isEdit ? 'Cập nhật thông số và giấy tờ xe #' . (int)$car['id'] : 'Điền thông tin xe và giấy tờ để đưa lên hệ thống.' ?></p>
  </div>
</div>

<form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data" class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?>
    <input type="hidden" name="id" value="<?= (int)$car['id'] ?>" />
  <?php endif; ?>

  <div class="xl:col-span-2 space-y-6">
    <!-- Thông tin chung -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-5"><i class="fa-solid fa-car text-emerald-600 mr-2"></i> Thông tin xe</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Tên mẫu xe <span class="text-rose-500">*</span></label>
          <input type="text" name="name" required value="<?= $val('name') ?>" placeholder="VD: Mazda CX-5 Premium 2025"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Hãng xe</label>
          <select name="brand" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['VinFast', 'Mazda', 'Hyundai', 'Toyota', 'Kia', 'Ford', 'Honda', 'Mercedes', 'Khác'] as $brand): ?>
              <option value="<?= e($brand) ?>" <?= $raw('brand', 'VinFast') === $brand ? 'selected' : '' ?>><?= e($brand) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Phân khúc</label>
          <select name="category" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['4 chỗ', '5 chỗ', '7 chỗ', 'Xe điện', 'Bán tải', 'SUV'] as $category): ?>
              <option value="<?= e($category) ?>" <?= $raw('category', '5 chỗ') === $category ? 'selected' : '' ?>><?= e($category) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số ghế</label>
          <input type="number" name="seats" min="2" max="16" value="<?= $val('seats', '5') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Hộp số</label>
          <select name="transmission" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['Số tự động', 'Số tay'] as $transmission): ?>
              <option value="<?= e($transmission) ?>" <?= $raw('transmission', 'Số tự động') === $transmission ? 'selected' : '' ?>><?= e($transmission) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Nhiên liệu</label>
          <select name="fuel" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['Xăng', 'Dầu', 'Điện', 'Hybrid'] as $fuel): ?>
              <option value="<?= e($fuel) ?>" <?= $raw('fuel', 'Xăng') === $fuel ? 'selected' : '' ?>><?= e($fuel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Tiêu hao / Tầm hoạt động</label>
          <input type="text" name="consumption" value="<?= $val('consumption', '6.5L/100km') ?>" placeholder="6.5L/100km"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Thành phố</label>
          <select name="city" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['Hà Nội', 'TP.HCM', 'Đà Nẵng', 'Phú Quốc'] as $city): ?>
              <option value="<?= e($city) ?>" <?= $raw('city', 'Hà Nội') === $city ? 'selected' : '' ?>><?= e($city) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Quận/Huyện giao xe <span class="text-rose-500">*</span></label>
          <input type="text" name="district" required value="<?= $val('district') ?>" placeholder="VD: Cầu Giấy, Hà Nội"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Chủ xe / Đối tác</label>
          <input type="text" name="host_name" value="<?= $val('host_name', 'VietCar Partner') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Mô tả</label>
          <textarea name="description" rows="3" placeholder="Tình trạng xe, điểm nổi bật, chính sách giao xe..."
                    class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"><?= $val('description') ?></textarea>
        </div>
      </div>
    </section>

    <!-- Giấy tờ xe -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <div class="flex items-center justify-between mb-5">
        <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-file-lines text-sky-600 mr-2"></i> Giấy tờ & thông tin đăng ký xe</h3>
        <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold">Bắt buộc đối chiếu khi giao xe</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Loại biển số</label>
          <?php
          $plateTypes = [
              'white' => 'Biển trắng - Cá nhân',
              'yellow' => 'Biển vàng - Kinh doanh vận tải',
              'blue' => 'Biển xanh - Cơ quan nhà nước',
              'red' => 'Biển đỏ - Quân đội',
          ];
          ?>
          <select name="plate_type" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach ($plateTypes as $type => $label): ?>
              <option value="<?= e($type) ?>" <?= $raw('plate_type', 'white') === $type ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Biển số xe</label>
          <input type="text" name="plate_number" value="<?= $val('plate_number') ?>" placeholder="30A-12345"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-mono" />
        </div>
        <div>
          <?php
          $selectedColor = $raw('color', 'Trắng');
          $colorList = $colorOptions ?? [];
          $colorNames = array_column($colorList, 'name');
          $currentHex = '#ffffff';
          foreach ($colorList as $opt) {
              if ($opt['name'] === $selectedColor) {
                  $currentHex = $opt['hex_code'] ?: '#ffffff';
                  break;
              }
          }
          ?>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold text-slate-600">Màu xe</label>
            <a href="<?= base_url('/admin/colors') ?>" class="text-[11px] font-bold text-emerald-600 hover:underline">Quản lý màu xe</a>
          </div>
          <div class="flex items-center gap-2">
            <span id="carColorDot" class="w-8 h-8 rounded-lg border border-slate-300 shrink-0 shadow-sm" style="background-color: <?= e($currentHex) ?>"></span>
            <select name="color" id="carColorSelect" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
              <?php foreach ($colorList as $opt): ?>
                <option value="<?= e($opt['name']) ?>" data-hex="<?= e($opt['hex_code']) ?>" <?= $selectedColor === $opt['name'] ? 'selected' : '' ?>>
                  <?= e($opt['name']) ?>
                </option>
              <?php endforeach; ?>
              <?php if ($selectedColor !== '' && !in_array($selectedColor, $colorNames, true)): ?>
                <option value="<?= e($selectedColor) ?>" data-hex="#94a3b8" selected><?= e($selectedColor) ?> (Màu hiện tại)</option>
              <?php endif; ?>
              <?php if (!$colorList && $selectedColor === ''): ?>
                <option value="Trắng" data-hex="#ffffff" selected>Trắng</option>
              <?php endif; ?>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Đời xe / Năm sản xuất</label>
          <input type="number" name="model_year" min="1990" max="<?= (int)date('Y') + 1 ?>" value="<?= $val('model_year', '2024') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số km đã đi</label>
          <input type="number" name="odometer" min="0" value="<?= $val('odometer', '0') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số VIN</label>
          <input type="text" name="vin" value="<?= $val('vin') ?>" placeholder="17 ký tự số/chữ cái"
                 maxlength="30" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-mono" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Hạn đăng kiểm</label>
          <input type="date" name="registration_expiry" value="<?= $val('registration_expiry') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Hạn bảo hiểm</label>
          <input type="date" name="insurance_expiry" value="<?= $val('insurance_expiry') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh đăng ký xe</label>
          <input type="text" name="registration_image" id="registration_image" data-preview-for="registrationPreview" value="<?= $val('registration_image') ?>" placeholder="https://..."
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="registrationPreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=Anh+dang+ky" src="<?= $val('registration_image', 'https://placehold.co/600x380/e2e8f0/334155?text=Anh+dang+ky') ?>" class="doc-thumb mt-2" alt="Xem trước đăng ký xe" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">URL ảnh bảo hiểm</label>
          <input type="text" name="insurance_image" id="insurance_image" data-preview-for="insurancePreview" value="<?= $val('insurance_image') ?>" placeholder="https://..."
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm" />
          <img id="insurancePreview" data-placeholder="https://placehold.co/600x380/e2e8f0/334155?text=Anh+bao+hiem" src="<?= $val('insurance_image', 'https://placehold.co/600x380/e2e8f0/334155?text=Anh+bao+hiem') ?>" class="doc-thumb mt-2" alt="Xem trước bảo hiểm" />
        </div>
      </div>
    </section>
  </div>

  <!-- Sidebar phải -->
  <div class="space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-sliders text-violet-600 mr-2"></i> Đăng tin & giá thuê</h3>
      <div class="space-y-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Giá thuê/ngày (VNĐ) <span class="text-rose-500">*</span></label>
          <input type="number" name="price_per_day" required min="100000" step="50000" value="<?= $val('price_per_day', '950000') ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-bold text-emerald-600" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái xe</label>
          <select name="status" id="carStatusSelect" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
            <?php foreach (['available' => 'Sẵn sàng cho thuê', 'rented' => 'Đang được thuê', 'maintenance' => 'Bảo dưỡng / Ngừng cho thuê'] as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $raw('status', 'available') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div id="maintenanceFields" class="space-y-3 p-3.5 rounded-xl bg-amber-50 border border-amber-200 <?= $raw('status', 'available') === 'maintenance' ? '' : 'hidden' ?>">
          <p class="text-[11px] font-extrabold uppercase tracking-wide text-amber-800"><i class="fa-solid fa-wrench mr-1"></i> Thông tin bảo dưỡng</p>
          <div>
            <label class="block text-[11px] font-bold text-amber-900 mb-1">Hạng mục / Lý do bảo dưỡng</label>
            <input type="text" name="maintenance_note" value="<?= $val('maintenance_note') ?>" placeholder="VD: Thay dầu định kỳ, kiểm tra phanh..."
                   class="w-full h-9 px-3 rounded-lg border border-amber-200 bg-white text-xs outline-none focus:border-amber-500" />
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="block text-[11px] font-bold text-amber-900 mb-1">Ngày bắt đầu</label>
              <input type="date" name="maintenance_start" value="<?= $val('maintenance_start') ?>"
                     class="w-full h-9 px-2 rounded-lg border border-amber-200 bg-white text-xs" />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-amber-900 mb-1">Dự kiến xong</label>
              <input type="date" name="maintenance_end" value="<?= $val('maintenance_end') ?>"
                     class="w-full h-9 px-2 rounded-lg border border-amber-200 bg-white text-xs" />
            </div>
          </div>
        </div>
        <?php
        $carImageFallback = 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar';
        $currentCarImage = media_url($car['image'] ?? '', $carImageFallback);
        ?>
        <div>
          <label for="carImage" class="block text-xs font-bold text-slate-600 mb-1.5">Ảnh minh họa xe</label>
          <input type="file" name="image" id="carImage" accept="image/jpeg,image/png,image/webp" data-preview-for="carImagePreview"
                 class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold hover:file:bg-emerald-50" />
          <p class="text-[11px] text-slate-400 mt-1.5">
            Hỗ trợ JPG, PNG, WEBP (tối đa 5MB).<?= $isEdit && !empty($car['image']) ? ' Để trống nếu giữ ảnh hiện tại.' : '' ?>
          </p>
          <img id="carImagePreview"
               data-placeholder="<?= e($carImageFallback) ?>"
               data-current="<?= e($currentCarImage) ?>"
               src="<?= e($currentCarImage) ?>"
               class="doc-thumb mt-2"
               alt="Xem trước ảnh xe" />
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-extrabold text-slate-900 text-sm">Tính năng tiện nghi</h3>
        <label class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 cursor-pointer">
          <input type="checkbox" id="check-all-features" class="accent-emerald-600" /> Chọn tất cả
        </label>
      </div>
      <div class="space-y-2">
        <?php foreach ($featureOptions as $feature): ?>
          <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">
            <input type="checkbox" name="features[]" value="<?= e($feature) ?>" class="accent-emerald-600" <?= in_array($feature, $selectedFeatures, true) ? 'checked' : '' ?> />
            <?= e($feature) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </section>

    <div class="sticky top-20 space-y-3">
      <button type="submit" class="w-full h-12 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-lg shadow-emerald-200">
        <i class="fa-solid fa-floppy-disk mr-2"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm xe vào hệ thống' ?>
      </button>
      <a href="<?= base_url('/admin/cars') ?>" class="block w-full h-11 text-center leading-[2.75rem] rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-bold hover:bg-slate-50">Hủy</a>
    </div>
  </div>
</form>

<script>
  document.getElementById('carStatusSelect')?.addEventListener('change', function () {
    const box = document.getElementById('maintenanceFields');
    if (box) box.classList.toggle('hidden', this.value !== 'maintenance');
  });
  const carColorSelect = document.getElementById('carColorSelect');
  const carColorDot = document.getElementById('carColorDot');
  if (carColorSelect && carColorDot) {
    const syncColorDot = () => {
      const opt = carColorSelect.options[carColorSelect.selectedIndex];
      carColorDot.style.backgroundColor = opt?.dataset?.hex || '#ffffff';
    };
    syncColorDot();
    carColorSelect.addEventListener('change', syncColorDot);
  }
</script>
