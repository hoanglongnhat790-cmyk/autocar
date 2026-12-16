<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6 no-print">
    <a href="<?= base_url($returnTo ?? '/admin/bookings/detail?id=' . (int)$booking['id']) ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-zinc-900">
      <i class="fa-solid fa-arrow-left"></i> Quay lại chuyến đi
    </a>
    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50">
      <i class="fa-solid fa-print mr-1.5"></i> In biên bản bàn giao
    </button>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
      <h1 class="text-2xl font-extrabold text-slate-900">Biên bản bàn giao xe</h1>
      <p class="text-sm text-slate-500 mt-1">Đơn #<?= e($booking['booking_code']) ?> • <?= e($booking['car_name']) ?> • <?= e($booking['customer_name']) ?></p>
    </div>

    <form method="POST" action="<?= base_url('/admin/bookings/inspection/save') ?>" class="p-6 space-y-5 text-sm" <?= !empty($completeAfterSave) ? 'data-confirm="Lưu biên bản và xác nhận khách đã trả xe cho đơn #' . e($booking['booking_code']) . '?"' : '' ?>>
<?= csrf_field() ?>
      <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>" />
      <?php if (!empty($completeAfterSave)): ?>
        <input type="hidden" name="complete_after_save" value="1" />
        <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-xs font-semibold">
          Điền biên bản tình trạng xe sau khi nhận lại. Lưu biên bản sẽ đồng thời xác nhận hoàn thành đơn thuê.
        </div>
      <?php endif; ?>

      <?php if ($inspection): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
          <i class="fa-solid fa-circle-check mr-2"></i>Đã có biên bản lúc <?= format_date($inspection['created_at']) ?>. Gửi lại sẽ tạo bản ghi mới.
        </div>
      <?php endif; ?>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Tình trạng xe</label>
          <select name="car_condition" class="w-full h-10 px-3 rounded-xl border border-slate-200">
            <?php foreach (['Tốt', 'Xước nhẹ', 'Có vết móp', 'Cần kiểm tra'] as $condition): ?>
              <option value="<?= e($condition) ?>" <?= ($inspection['car_condition'] ?? '') === $condition ? 'selected' : '' ?>><?= e($condition) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Mức nhiên liệu</label>
          <input type="text" name="fuel_level" value="<?= e($inspection['fuel_level'] ?? '') ?>" placeholder="VD: 3/4 bình, 420 km..." class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Số km trên đồng hồ</label>
          <input type="number" name="odometer" min="0" value="<?= e((string)($inspection['odometer'] ?? 0)) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5">Thời gian bàn giao</label>
          <input type="datetime-local" name="handover_at" value="<?= e(str_replace(' ', 'T', substr((string)($inspection['handover_at'] ?? ''), 0, 16))) ?>" class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1.5">Ghi chú bàn giao</label>
        <textarea name="notes" rows="4" placeholder="Mô tả tình trạng xe, giấy tờ bàn giao, phụ kiện đi kèm..." class="w-full p-3 rounded-xl border border-slate-200"><?= e($inspection['notes'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
        <i class="fa-solid fa-floppy-disk mr-2"></i> <?= !empty($completeAfterSave) ? 'Lưu biên bản và xác nhận trả xe' : 'Lưu biên bản bàn giao' ?>
      </button>
    </form>
  </div>
</div>
