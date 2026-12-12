<?php
$isEdit = !empty($editingPromotion);
$formAction = $isEdit ? base_url('/admin/promotions/update') : base_url('/admin/promotions/store');
$raw = function (string $key, string $default = '') use ($editingPromotion): string {
    return (string)($_SESSION['old_input'][$key] ?? ($editingPromotion[$key] ?? $default));
};
$codeLocked = $isEdit && (int)($editingPromotion['usage_count'] ?? 0) > 0;
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-slate-900">Quản lý voucher</h2>
    <p class="text-sm text-slate-500 mt-1">Tạo mã giảm giá, bật/tắt áp dụng và theo dõi các đơn hàng đã sử dụng.</p>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-ticket mr-1"></i> Tổng voucher</p>
    <p class="text-2xl font-extrabold text-slate-900 mt-1.5"><?= (int)$stats['total'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i> Đang bật</p>
    <p class="text-2xl font-extrabold text-emerald-600 mt-1.5"><?= (int)$stats['active'] ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid fa-circle-pause mr-1 text-slate-500"></i> Đang tắt</p>
    <p class="text-2xl font-extrabold text-slate-500 mt-1.5"><?= (int)$stats['inactive'] ?></p>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-extrabold text-slate-900">
        <i class="fa-solid <?= $isEdit ? 'fa-pen-to-square text-sky-600' : 'fa-plus-circle text-emerald-600' ?> mr-2"></i>
        <?= $isEdit ? 'Chỉnh sửa voucher' : 'Thêm voucher mới' ?>
      </h3>
      <?php if ($isEdit): ?>
        <a href="<?= base_url('/admin/promotions') ?>" class="text-xs font-bold text-slate-500 hover:text-slate-900">Hủy sửa</a>
      <?php endif; ?>
    </div>

    <form method="POST" action="<?= e($formAction) ?>" class="space-y-4">
      <?= csrf_field() ?>
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$editingPromotion['id'] ?>" />
      <?php endif; ?>

      <div>
        <label for="promotionCode" class="block text-xs font-bold text-slate-600 mb-1.5">Mã voucher <span class="text-rose-500">*</span></label>
        <input id="promotionCode" type="text" name="code" required maxlength="30"
               value="<?= e($codeLocked ? (string)$editingPromotion['code'] : $raw('code')) ?>"
               <?= $codeLocked ? 'readonly' : '' ?>
               placeholder="VD: GIAM20, XE_MOI" autocomplete="off"
               class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm uppercase focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none <?= $codeLocked ? 'bg-slate-100 text-slate-500' : '' ?>" />
        <p class="text-[11px] text-slate-400 mt-1">3–30 ký tự, chỉ dùng chữ, số, dấu - hoặc _.</p>
      </div>

      <div>
        <label for="discountType" class="block text-xs font-bold text-slate-600 mb-1.5">Loại giảm giá <span class="text-rose-500">*</span></label>
        <select id="discountType" name="discount_type" required class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="fixed" <?= $raw('discount_type', 'fixed') === 'fixed' ? 'selected' : '' ?>>Giảm số tiền (VNĐ)</option>
          <option value="percent" <?= $raw('discount_type') === 'percent' ? 'selected' : '' ?>>Giảm theo phần trăm (%)</option>
        </select>
      </div>

      <div>
        <label for="discountValue" class="block text-xs font-bold text-slate-600 mb-1.5">Giá trị giảm <span class="text-rose-500">*</span></label>
        <input id="discountValue" type="number" name="discount_value" min="1" step="1" required
               value="<?= e($raw('discount_value')) ?>" placeholder="VD: 150000"
               class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 outline-none" />
        <p id="discountHint" class="text-[11px] text-slate-400 mt-1">Nhập số tiền giảm bằng VNĐ.</p>
      </div>

      <div>
        <label for="promotionStatus" class="block text-xs font-bold text-slate-600 mb-1.5">Trạng thái</label>
        <select id="promotionStatus" name="is_active" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="1" <?= $raw('is_active', '1') === '1' ? 'selected' : '' ?>>Đang bật — khách có thể áp dụng</option>
          <option value="0" <?= $raw('is_active', '1') === '0' ? 'selected' : '' ?>>Đang tắt — không áp dụng</option>
        </select>
      </div>

      <?php if ($codeLocked): ?>
        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-3">
          Voucher đã được dùng <?= (int)$editingPromotion['usage_count'] ?> lần. Mã voucher được khóa để giữ đúng lịch sử đơn hàng.
        </p>
      <?php endif; ?>

      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm">
        <i class="fa-solid fa-floppy-disk mr-1.5"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm voucher' ?>
      </button>
    </form>
  </section>

  <section class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-100">
      <form method="GET" action="<?= base_url('/admin/promotions') ?>" class="flex flex-col sm:flex-row gap-2.5">
        <div class="relative flex-1">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo mã voucher..."
                 class="w-full h-10 pl-9 pr-3 rounded-xl border border-slate-200 text-sm focus:border-emerald-500 outline-none" />
        </div>
        <select name="status" class="h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
          <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Đang bật</option>
          <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Đang tắt</option>
        </select>
        <select name="type" class="h-10 px-3 rounded-xl border border-slate-200 text-sm">
          <option value="all" <?= $filters['type'] === 'all' ? 'selected' : '' ?>>Mọi loại giảm</option>
          <option value="fixed" <?= $filters['type'] === 'fixed' ? 'selected' : '' ?>>Số tiền</option>
          <option value="percent" <?= $filters['type'] === 'percent' ? 'selected' : '' ?>>Phần trăm</option>
        </select>
        <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-sm font-bold">Lọc</button>
        <?php if ($filters['q'] !== '' || $filters['status'] !== 'all' || $filters['type'] !== 'all'): ?>
          <a href="<?= base_url('/admin/promotions') ?>" class="h-10 px-3 inline-flex items-center rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Đặt lại</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="data-table w-full text-left text-sm min-w-[760px]">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-6 py-3 font-bold">Mã voucher</th>
            <th class="px-4 py-3 font-bold">Mức giảm</th>
            <th class="px-4 py-3 font-bold">Đã dùng</th>
            <th class="px-4 py-3 font-bold">Tổng giảm</th>
            <th class="px-4 py-3 font-bold">Trạng thái</th>
            <th class="px-6 py-3 font-bold text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!$promotions): ?>
            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Chưa có voucher nào phù hợp.</td></tr>
          <?php else: ?>
            <?php foreach ($promotions as $promotion): ?>
              <?php $isActive = (int)$promotion['is_active'] === 1; ?>
              <tr>
                <td class="px-6 py-3">
                  <span class="font-extrabold tracking-wide text-slate-900"><?= e($promotion['code']) ?></span>
                  <span class="block text-[11px] text-slate-400"><?= $promotion['discount_type'] === 'percent' ? 'Theo phần trăm' : 'Số tiền cố định' ?></span>
                </td>
                <td class="px-4 py-3 font-bold text-emerald-700">
                  <?= $promotion['discount_type'] === 'percent'
                      ? (int)$promotion['discount_value'] . '%'
                      : e(format_vnd((int)$promotion['discount_value'])) ?>
                </td>
                <td class="px-4 py-3"><?= (int)$promotion['usage_count'] ?> đơn</td>
                <td class="px-4 py-3"><?= e(format_vnd((int)$promotion['total_discount'])) ?></td>
                <td class="px-4 py-3"><?= status_badge($isActive ? 'active' : 'inactive') ?></td>
                <td class="px-6 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <a href="<?= base_url('/admin/promotions?edit=' . (int)$promotion['id']) ?>" title="Chỉnh sửa"
                       class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-sky-600 hover:text-white flex items-center justify-center text-xs">
                      <i class="fa-solid fa-pen"></i>
                    </a>
                    <form method="POST" action="<?= base_url('/admin/promotions/toggle') ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$promotion['id'] ?>" />
                      <button type="submit" title="<?= $isActive ? 'Tắt voucher' : 'Bật voucher' ?>"
                              class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-amber-500 hover:text-white flex items-center justify-center text-xs">
                        <i class="fa-solid <?= $isActive ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                      </button>
                    </form>
                    <?php if ((int)$promotion['usage_count'] === 0): ?>
                      <form method="POST" action="<?= base_url('/admin/promotions/delete') ?>" data-confirm="Xóa voucher <?= e($promotion['code']) ?>?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$promotion['id'] ?>" />
                        <button type="submit" title="Xóa voucher"
                                class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center text-xs">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <span title="Voucher đã được sử dụng, không thể xóa"
                            class="w-8 h-8 rounded-lg bg-slate-50 text-slate-300 flex items-center justify-center text-xs cursor-not-allowed">
                        <i class="fa-solid fa-lock"></i>
                      </span>
                    <?php endif; ?>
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
    const typeInput = document.getElementById('discountType');
    const valueInput = document.getElementById('discountValue');
    const hint = document.getElementById('discountHint');
    if (!typeInput || !valueInput || !hint) return;

    const updateDiscountHint = () => {
      const isPercent = typeInput.value === 'percent';
      valueInput.max = isPercent ? '100' : '2147483647';
      valueInput.placeholder = isPercent ? 'VD: 10' : 'VD: 150000';
      hint.textContent = isPercent ? 'Nhập phần trăm từ 1 đến 100.' : 'Nhập số tiền giảm bằng VNĐ.';
    };
    typeInput.addEventListener('change', updateDiscountHint);
    updateDiscountHint();
  })();
</script>
