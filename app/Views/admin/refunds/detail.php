<div class="flex items-center justify-between gap-4 mb-6">
  <div class="flex items-center gap-3">
    <a href="<?= base_url('/admin/refunds') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-900 flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></a>
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900">Chi tiết yêu cầu hoàn tiền #RF<?= (int)$refund['id'] ?></h2>
      <p class="text-sm text-slate-500 mt-0.5">Đơn #<?= e($refund['booking_code']) ?> • <?= refund_status_badge($refund['status']) ?></p>
    </div>
  </div>
  <a href="<?= base_url('/admin/bookings/detail?id=' . (int)$refund['booking_id']) ?>" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50">
    Xem đơn thuê #<?= e($refund['booking_code']) ?>
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
  <div class="lg:col-span-2 space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h3 class="font-extrabold text-slate-900"><i class="fa-solid fa-file-invoice-dollar text-emerald-600 mr-2"></i>Thông tin yêu cầu</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
          <p class="text-[11px] font-bold uppercase text-slate-400">Số tiền đã thanh toán</p>
          <p class="font-extrabold text-slate-900 mt-1"><?= format_vnd((int)$refund['paid_amount']) ?></p>
        </div>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
          <p class="text-[11px] font-bold uppercase text-emerald-700">Số tiền yêu cầu hoàn</p>
          <p class="font-extrabold text-emerald-700 text-lg mt-1"><?= format_vnd((int)$refund['requested_amount']) ?></p>
        </div>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
          <p class="text-[11px] font-bold uppercase text-slate-400">Khách hàng</p>
          <p class="font-bold text-slate-900 mt-1"><?= e($refund['customer_name']) ?> (<?= e($refund['customer_phone']) ?>)</p>
        </div>
      </div>
      <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-sm">
        <p class="text-[11px] font-bold uppercase text-slate-400 mb-1">Lý do khách hàng gửi</p>
        <p class="text-slate-800 leading-relaxed"><?= e($refund['reason']) ?></p>
      </div>
      <?php if (!empty($refund['admin_note'])): ?>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm">
          <p class="text-[11px] font-bold uppercase text-amber-700 mb-1">Ghi chú xử lý</p>
          <p class="text-amber-900"><?= e($refund['admin_note']) ?></p>
        </div>
      <?php endif; ?>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-clock-rotate-left text-sky-600 mr-2"></i>Lịch sử xử lý</h3>
      <?php if (empty($logs)): ?>
        <p class="text-sm text-slate-400">Chưa có lịch sử.</p>
      <?php else: ?>
        <ol class="relative border-l-2 border-slate-100 ml-2 space-y-5">
          <?php foreach ($logs as $log): ?>
            <li class="pl-6 relative">
              <span class="absolute -left-[7px] top-1 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white shadow"></span>
              <div class="flex flex-wrap items-center gap-2">
                <?php if (!empty($log['from_status'])): ?>
                  <?= refund_status_badge($log['from_status']) ?><i class="fa-solid fa-arrow-right text-slate-300 text-[10px]"></i>
                <?php endif; ?>
                <?= refund_status_badge($log['to_status']) ?>
                <span class="text-[11px] text-slate-400">bởi <strong><?= e($log['changed_by']) ?></strong> • <?= format_date($log['changed_at']) ?></span>
              </div>
              <?php if (!empty($log['note'])): ?>
                <p class="text-xs text-slate-600 mt-1.5"><?= e($log['note']) ?></p>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </section>
  </div>

  <div class="space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-3">Xử lý yêu cầu hoàn tiền</h3>
      <?php if (empty($transitions)): ?>
        <p class="text-xs text-slate-500">Yêu cầu đã ở trạng thái cuối (<?= refund_status_badge($refund['status']) ?>) và không thể thay đổi.</p>
      <?php else: ?>
        <form method="POST" action="<?= base_url('/admin/refunds/status') ?>" class="space-y-4">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$refund['id'] ?>" />
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">Ghi chú xử lý (bắt buộc khi từ chối)</label>
            <textarea name="admin_note" rows="3" placeholder="Nhập ghi chú duyệt / mã giao dịch hoàn tiền / lý do từ chối..."
                      class="w-full p-3 rounded-xl border border-slate-200 text-sm"></textarea>
          </div>
          <div class="space-y-2">
            <?php
            $actionButtons = [
                'approved'   => ['Duyệt yêu cầu', 'bg-sky-600 hover:bg-sky-700 text-white'],
                'processing' => ['Chuyển Đang hoàn tiền', 'bg-violet-600 hover:bg-violet-700 text-white'],
                'completed'  => ['Xác nhận Hoàn tất', 'bg-emerald-600 hover:bg-emerald-700 text-white'],
                'rejected'   => ['Từ chối yêu cầu', 'bg-rose-600 hover:bg-rose-700 text-white'],
            ];
            foreach ($transitions as $nextSt):
              [$btnLabel, $btnClass] = $actionButtons[$nextSt] ?? [$nextSt, 'bg-slate-800 text-white'];
            ?>
              <button type="submit" name="status" value="<?= e($nextSt) ?>"
                      class="w-full h-10 rounded-xl font-bold text-xs transition <?= e($btnClass) ?>">
                <?= e($btnLabel) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </form>
      <?php endif; ?>
    </section>
  </div>
</div>
