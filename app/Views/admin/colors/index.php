<?php
$isEdit = !empty($editingColor);
$formAction = $isEdit ? base_url('/admin/colors/update') : base_url('/admin/colors/store');

$raw = function (string $key, string $default = '') use ($editingColor): string {
    return (string)($_SESSION['old_input'][$key] ?? ($editingColor[$key] ?? $default));
};
$val = fn(string $key, string $default = '') => e($raw($key, $default));

$rawHex = $raw('hex_code', '#ffffff');
$pickerHex = $rawHex;
if (preg_match('/^#([0-9a-fA-F])([0-9a-fA-F])([0-9a-fA-F])$/', $pickerHex, $m)) {
    $pickerHex = '#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3];
} elseif (!preg_match('/^#[0-9a-fA-F]{6}$/', $pickerHex)) {
    $pickerHex = '#ffffff';
}

$presetSwatches = [
    ['Trắng', '#ffffff'],
    ['Đen', '#0f172a'],
    ['Bạc', '#cbd5e1'],
    ['Xám', '#64748b'],
    ['Xanh đêm', '#1e3a8a'],
    ['Xanh dương', '#2563eb'],
    ['Đỏ', '#dc2626'],
    ['Cam', '#ea580c'],
    ['Vàng', '#eab308'],
    ['Xanh lá', '#16a34a'],
    ['Nâu', '#78350f'],
];
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý màu xe</h2>
    <p class="text-sm text-slate-500 mt-1">Thêm, chỉnh sửa, ẩn/hiện danh mục màu xe dùng cho form quản trị và bộ lọc khách hàng.</p>
  </div>
  <a href="<?= base_url('/admin/cars') ?>" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">
    <i class="fa-solid fa-car-side mr-2 text-emerald-600"></i> Quay lại quản lý xe
  </a>
</div>

<!-- Mini stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-palette mr-1"></i> Tổng số màu</p>
    <p class="text-2xl font-extrabold text-slate-900 mt-1.5"><?= (int)$stats['total'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i> Đang hiển thị</p>
    <p class="text-2xl font-extrabold text-emerald-600 mt-1.5"><?= (int)$stats['active'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-eye-slash mr-1 text-slate-500"></i> Đang ẩn</p>
    <p class="text-2xl font-extrabold text-slate-500 mt-1.5"><?= (int)$stats['inactive'] ?></p>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <!-- Form thêm / sửa màu -->
  <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-extrabold text-slate-900">
        <i class="fa-solid <?= $isEdit ? 'fa-pen-to-square text-sky-600' : 'fa-plus-circle text-emerald-600' ?> mr-2"></i>
        <?= $isEdit ? 'Chỉnh sửa màu xe' : 'Thêm màu xe mới' ?>
      </h3>
      <?php if ($isEdit): ?>
        <a href="<?= base_url('/admin/colors') ?>" class="text-xs font-bold text-slate-500 hover:text-slate-900">Hủy sửa</a>
      <?php endif; ?>
    </div>

    <form method="POST" action="<?= e($formAction) ?>" class="space-y-4">
      <?= csrf_field() ?>
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$editingColor['id'] ?>" />
      <?php endif; ?>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Tên màu xe <span class="text-rose-500">*</span></label>
        <input type="text" name="name" id="colorNameInput" required maxlength="50" value="<?= $val('name') ?>" placeholder="VD: Đỏ Ruby, Xanh ngọc..."
               class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none" />
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Mã màu hiển thị</label>
        <div class="flex items-center gap-2">
          <input type="color" id="colorPickerInput" value="<?= e($pickerHex) ?>"
                 class="w-11 h-10 p-1 rounded-xl border border-slate-200 bg-white cursor-pointer shrink-0" />
          <input type="text" name="hex_code" id="colorHexInput" value="<?= e($rawHex) ?>" maxlength="7" placeholder="#ffffff"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-mono uppercase focus:border-emerald-500 outline-none" />
        </div>
        <div class="flex flex-wrap gap-1.5 mt-2.5">
          <?php foreach ($presetSwatches as [$presetName, $presetHex]): ?>
            <button type="button"
                    data-color-preset
                    data-preset-hex="<?= e($presetHex) ?>"
                    data-preset-name="<?= e($presetName) ?>"
                    title="<?= e($presetName . ' (' . $presetHex . ')') ?>"
                    class="w-6 h-6 rounded-full border border-slate-300 shadow-sm hover:scale-110 transition"
                    style="background-color: <?= e($presetHex) ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái</label>
        <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="active" <?= $raw('status', 'active') === 'active' ? 'selected' : '' ?>>Hiển thị (Đang dùng)</option>
          <option value="inactive" <?= $raw('status', 'active') === 'inactive' ? 'selected' : '' ?>>Ẩn khỏi lựa chọn</option>
        </select>
      </div>

      <?php if ($isEdit): ?>
        <p class="text-[11px] text-slate-400">Nếu đổi tên màu, tất cả xe đang dùng tên màu cũ sẽ tự động được đồng bộ sang tên mới.</p>
      <?php endif; ?>

      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm">
        <i class="fa-solid fa-floppy-disk mr-1.5"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm màu xe' ?>
      </button>
    </form>
  </section>

  <!-- Danh sách màu -->
  <section class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-100">
      <form method="GET" action="<?= base_url('/admin/colors') ?>" class="flex flex-col sm:flex-row gap-2.5">
        <div class="relative flex-1">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo tên màu hoặc mã hex..."
                 class="w-full h-10 pl-9 pr-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 outline-none" />
        </div>
        <select name="status" class="h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
          <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Đang hiển thị</option>
          <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Đang ẩn</option>
        </select>
        <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-sm font-bold">Lọc</button>
        <?php if ($filters['q'] !== '' || $filters['status'] !== 'all'): ?>
          <a href="<?= base_url('/admin/colors') ?>" class="h-10 px-3 inline-flex items-center rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Đặt lại</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm min-w-[620px]">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Màu xe</th>
            <th class="px-4 py-3 font-bold">Mã hex</th>
            <th class="px-4 py-3 font-bold">Số xe sử dụng</th>
            <th class="px-4 py-3 font-bold">Trạng thái</th>
            <th class="px-6 py-3 font-bold text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$colors): ?>
            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">Chưa có màu xe nào phù hợp.</td></tr>
          <?php else: ?>
            <?php foreach ($colors as $color): ?>
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-full border border-slate-300 shadow-sm shrink-0" style="background-color: <?= e($color['hex_code']) ?>"></span>
                    <span class="font-bold text-slate-900"><?= e($color['name']) ?></span>
                  </div>
                </td>
                <td class="px-4 py-3 font-mono text-xs text-slate-500 uppercase"><?= e($color['hex_code']) ?></td>
                <td class="px-4 py-3">
                  <?php if ((int)$color['car_count'] > 0): ?>
                    <a href="<?= base_url('/admin/cars?color=' . urlencode($color['name'])) ?>" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold hover:bg-emerald-100">
                      <?= (int)$color['car_count'] ?> xe <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-xs text-slate-400">0 xe</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3"><?= status_badge($color['status']) ?></td>
                <td class="px-6 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <a href="<?= base_url('/admin/colors?edit=' . (int)$color['id']) ?>" title="Chỉnh sửa"
                       class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-sky-600 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-pen"></i>
                    </a>
                    <form method="POST" action="<?= base_url('/admin/colors/toggle') ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$color['id'] ?>" />
                      <button type="submit" title="<?= $color['status'] === 'active' ? 'Ẩn màu' : 'Hiện màu' ?>"
                              class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-amber-500 hover:text-white flex items-center justify-center text-xs">
                        <i class="fa-solid <?= $color['status'] === 'active' ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                      </button>
                    </form>
                    <form method="POST" action="<?= base_url('/admin/colors/delete') ?>" data-confirm="Xóa màu xe &quot;<?= e($color['name']) ?>&quot;?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$color['id'] ?>" />
                      <button type="submit" title="Xóa"
                              class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<script>
  (() => {
    const picker = document.getElementById('colorPickerInput');
    const hexInput = document.getElementById('colorHexInput');
    const nameInput = document.getElementById('colorNameInput');
    if (!picker || !hexInput) return;

    picker.addEventListener('input', () => {
      hexInput.value = picker.value;
    });
    hexInput.addEventListener('input', () => {
      if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value.trim())) {
        picker.value = hexInput.value.trim();
      }
    });
    document.querySelectorAll('[data-color-preset]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const hex = btn.dataset.presetHex || '#ffffff';
        const name = btn.dataset.presetName || '';
        picker.value = hex;
        hexInput.value = hex;
        if (nameInput && nameInput.value.trim() === '') {
          nameInput.value = name;
        }
      });
    });
  })();
</script>
