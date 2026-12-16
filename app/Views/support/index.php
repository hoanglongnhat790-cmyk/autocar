<?php
$hotline = trim((string)env_value('VIETCAR_HOTLINE', '1900 6868'));
$supportEmail = trim((string)env_value('VIETCAR_SUPPORT_EMAIL', 'support@vietcar.vn'));
$hotlineTel = preg_replace('/[^0-9+]/', '', $hotline) ?: '';
$workingHours = trim((string)env_value('VIETCAR_SUPPORT_HOURS', '8:00 - 22:00, tất cả các ngày'));
$oldName = (string)($_SESSION['old_input']['name'] ?? ($customer['full_name'] ?? ''));
$oldPhone = (string)($_SESSION['old_input']['phone'] ?? ($customer['phone'] ?? ''));
$oldEmail = (string)($_SESSION['old_input']['email'] ?? ($customer['email'] ?? ''));
$oldBookingCode = (string)($_SESSION['old_input']['booking_code'] ?? '');
$oldSubject = (string)($_SESSION['old_input']['subject'] ?? '');
$oldMessage = (string)($_SESSION['old_input']['message'] ?? '');
unset($_SESSION['old_input']);
$ticketStatuses = [
    'open' => ['Mới tiếp nhận', 'bg-amber-50 text-amber-700 border-amber-200'],
    'in_progress' => ['Đang xử lý', 'bg-sky-50 text-sky-700 border-sky-200'],
    'resolved' => ['Đã giải quyết', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
];
?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10">
  <div class="mb-8 text-center">
    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
      <i class="fa-solid fa-headset text-xl"></i>
    </span>
    <h1 class="mt-4 text-3xl font-extrabold text-slate-900"><?= e(t('Hỗ trợ khách hàng')) ?></h1>
    <p class="mt-2 text-sm text-slate-500"><?= e(t('VietCar luôn sẵn sàng hỗ trợ bạn trong suốt quá trình thuê và sử dụng xe.')) ?></p>
  </div>

  <section class="grid gap-4 sm:grid-cols-3" aria-label="Kênh hỗ trợ">
    <?php if ($hotlineTel !== ''): ?>
      <a href="tel:<?= e($hotlineTel) ?>" class="support-channel group">
        <span class="support-channel__icon"><i class="fa-solid fa-phone-volume"></i></span>
        <span>
          <span class="support-channel__label"><?= e(t('Gọi hotline')) ?></span>
          <strong class="support-channel__value"><?= e($hotline) ?></strong>
        </span>
      </a>
    <?php endif; ?>
    <a href="mailto:<?= e($supportEmail) ?>" class="support-channel group">
      <span class="support-channel__icon"><i class="fa-solid fa-envelope"></i></span>
      <span>
        <span class="support-channel__label"><?= e(t('Gửi email')) ?></span>
        <strong class="support-channel__value"><?= e($supportEmail) ?></strong>
      </span>
    </a>
    <div class="support-channel">
      <span class="support-channel__icon"><i class="fa-solid fa-clock"></i></span>
      <span>
        <span class="support-channel__label"><?= e(t('Giờ hỗ trợ')) ?></span>
        <strong class="support-channel__value"><?= e($workingHours) ?></strong>
      </span>
    </div>
  </section>

  <!-- Form gửi yêu cầu hỗ trợ -->
  <section class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]" aria-label="Gửi yêu cầu hỗ trợ">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-sm">
      <h2 class="text-lg font-extrabold text-slate-900"><?= e(t('Gửi yêu cầu hỗ trợ trực tuyến')) ?></h2>
      <p class="mt-1 text-xs text-slate-500"><?= e(t('Điền thông tin bên dưới, nhân viên VietCar sẽ tiếp nhận và phản hồi theo mã yêu cầu.')) ?></p>
      <form method="POST" action="<?= base_url('/support/store') ?>" class="mt-5 space-y-4 text-sm">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Họ và tên *')) ?></label>
            <input type="text" name="name" required value="<?= e($oldName) ?>" placeholder="<?= e(t('Nguyễn Văn A')) ?>"
                   class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Số điện thoại *')) ?></label>
            <input type="tel" name="phone" required value="<?= e($oldPhone) ?>" placeholder="0912345678"
                   class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Email')) ?></label>
            <input type="email" name="email" value="<?= e($oldEmail) ?>" placeholder="name@example.com"
                   class="w-full h-10 px-3 rounded-xl border border-slate-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Mã đơn thuê (nếu có)')) ?></label>
            <input type="text" name="booking_code" value="<?= e($oldBookingCode) ?>" placeholder="VC2026001"
                   class="w-full h-10 px-3 rounded-xl border border-slate-200 uppercase" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Chủ đề cần hỗ trợ *')) ?></label>
          <input type="text" name="subject" required value="<?= e($oldSubject) ?>" placeholder="<?= e(t('VD: Thay đổi giờ nhận xe, kiểm tra thanh toán...')) ?>"
                 class="w-full h-10 px-3 rounded-xl border border-slate-200" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1.5"><?= e(t('Nội dung chi tiết *')) ?></label>
          <textarea name="message" required rows="4" placeholder="<?= e(t('Mô tả vấn đề bạn đang gặp phải (tối thiểu 10 ký tự)...')) ?>"
                    class="w-full p-3 rounded-xl border border-slate-200"><?= e($oldMessage) ?></textarea>
        </div>
        <button type="submit" class="w-full sm:w-auto px-6 h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
          <i class="fa-solid fa-paper-plane mr-1.5"></i> <?= e(t('Gửi yêu cầu hỗ trợ')) ?>
        </button>
      </form>
    </div>

    <div class="space-y-5">
      <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="text-lg font-extrabold text-slate-900"><?= e(t('Câu hỏi thường gặp')) ?></h2>
        <div class="mt-4 divide-y divide-slate-100">
          <details class="py-3.5" open>
            <summary class="cursor-pointer font-bold text-slate-800 text-sm"><?= e(t('Làm thế nào để đặt xe trên VietCar?')) ?></summary>
            <p class="mt-2 text-xs leading-6 text-slate-500"><?= e(t('Chọn xe trong danh sách, điền thời gian nhận/trả xe và thông tin liên hệ, sau đó gửi yêu cầu đặt xe. VietCar sẽ xác nhận đơn theo quy trình hệ thống.')) ?></p>
          </details>
          <details class="py-3.5">
            <summary class="cursor-pointer font-bold text-slate-800 text-sm"><?= e(t('Tôi cần chuẩn bị giấy tờ gì?')) ?></summary>
            <p class="mt-2 text-xs leading-6 text-slate-500"><?= e(t('Bạn cần chuẩn bị giấy tờ tùy thân, giấy phép lái xe hợp lệ và các thông tin được yêu cầu trong hồ sơ thuê xe.')) ?></p>
          </details>
          <details class="py-3.5">
            <summary class="cursor-pointer font-bold text-slate-800 text-sm"><?= e(t('Tôi muốn thay đổi hoặc hủy đơn?')) ?></summary>
            <p class="mt-2 text-xs leading-6 text-slate-500"><?= e(t('Hãy truy cập mục Đơn thuê để kiểm tra trạng thái đơn, hoặc gửi yêu cầu hỗ trợ để nhân viên xử lý nhanh.')) ?></p>
          </details>
        </div>
      </div>

      <aside class="rounded-2xl bg-slate-900 p-6 text-white">
        <i class="fa-solid fa-shield-halved text-2xl text-emerald-400"></i>
        <h2 class="mt-4 text-lg font-extrabold"><?= e(t('Cần hỗ trợ ngay?')) ?></h2>
        <p class="mt-2 text-sm leading-6 text-slate-300"><?= e(t('Hãy chuẩn bị mã đơn thuê (nếu có) để nhân viên VietCar tra cứu và hỗ trợ nhanh hơn.')) ?></p>
        <?php if ($hotlineTel !== ''): ?>
          <a href="tel:<?= e($hotlineTel) ?>" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-400">
            <i class="fa-solid fa-phone"></i> <?= e(t('Gọi')) ?> <?= e($hotline) ?>
          </a>
        <?php endif; ?>
      </aside>
    </div>
  </section>

  <?php if (!empty($myTickets)): ?>
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-sm">
      <h2 class="text-lg font-extrabold text-slate-900 mb-4"><?= e(t('Yêu cầu hỗ trợ của bạn')) ?></h2>
      <div class="space-y-3">
        <?php foreach ($myTickets as $tk): ?>
          <?php [$stLabel, $stClass] = $ticketStatuses[$tk['status']] ?? ['Mới tiếp nhận', 'bg-slate-100 text-slate-700 border-slate-200']; ?>
          <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/70">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
              <div class="flex items-center gap-2">
                <strong class="text-sm text-slate-900"><?= e($tk['subject']) ?></strong>
                <?php if (!empty($tk['booking_code'])): ?>
                  <span class="px-2 py-0.5 rounded bg-white border border-slate-200 text-[11px] font-mono font-bold text-slate-700">#<?= e($tk['booking_code']) ?></span>
                <?php endif; ?>
              </div>
              <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-bold <?= e($stClass) ?>"><?= e(t($stLabel)) ?></span>
            </div>
            <p class="text-xs text-slate-600"><?= e($tk['message']) ?></p>
            <?php if (!empty($tk['admin_reply'])): ?>
              <div class="mt-2.5 p-3 rounded-lg bg-white border border-emerald-200 text-xs text-slate-700">
                <strong class="text-emerald-700"><i class="fa-solid fa-reply mr-1"></i> <?= e(t('Phản hồi từ VietCar:')) ?></strong>
                <?= e($tk['admin_reply']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
