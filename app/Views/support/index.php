<?php
$hotline = trim((string)env_value('VIETCAR_HOTLINE', '1900 6868'));
$supportEmail = trim((string)env_value('VIETCAR_SUPPORT_EMAIL', 'support@vietcar.vn'));
$hotlineTel = preg_replace('/[^0-9+]/', '', $hotline) ?: '';
$workingHours = trim((string)env_value('VIETCAR_SUPPORT_HOURS', '8:00 - 22:00, tất cả các ngày'));
?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10">
  <div class="mb-8 text-center">
    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
      <i class="fa-solid fa-headset text-xl"></i>
    </span>
    <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Hỗ trợ khách hàng</h1>
    <p class="mt-2 text-sm text-slate-500">VietCar luôn sẵn sàng hỗ trợ bạn trong suốt quá trình thuê và sử dụng xe.</p>
  </div>

  <section class="grid gap-4 sm:grid-cols-3" aria-label="Kênh hỗ trợ">
    <?php if ($hotlineTel !== ''): ?>
      <a href="tel:<?= e($hotlineTel) ?>" class="support-channel group">
        <span class="support-channel__icon"><i class="fa-solid fa-phone-volume"></i></span>
        <span>
          <span class="support-channel__label">Gọi hotline</span>
          <strong class="support-channel__value"><?= e($hotline) ?></strong>
        </span>
      </a>
    <?php endif; ?>
    <a href="mailto:<?= e($supportEmail) ?>" class="support-channel group">
      <span class="support-channel__icon"><i class="fa-solid fa-envelope"></i></span>
      <span>
        <span class="support-channel__label">Gửi email</span>
        <strong class="support-channel__value"><?= e($supportEmail) ?></strong>
      </span>
    </a>
    <div class="support-channel">
      <span class="support-channel__icon"><i class="fa-solid fa-clock"></i></span>
      <span>
        <span class="support-channel__label">Giờ hỗ trợ</span>
        <strong class="support-channel__value"><?= e($workingHours) ?></strong>
      </span>
    </div>
  </section>

  <section class="mt-8 grid gap-5 lg:grid-cols-[1fr_320px]" aria-label="Thông tin hỗ trợ">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
      <h2 class="text-lg font-extrabold text-slate-900">Câu hỏi thường gặp</h2>
      <div class="mt-4 divide-y divide-slate-100">
        <details class="py-4" open>
          <summary class="cursor-pointer font-bold text-slate-800">Làm thế nào để đặt xe trên VietCar?</summary>
          <p class="mt-2 text-sm leading-6 text-slate-500">Chọn xe trong danh sách, điền thời gian nhận/trả xe và thông tin liên hệ, sau đó gửi yêu cầu đặt xe. VietCar sẽ xác nhận đơn theo quy trình hệ thống.</p>
        </details>
        <details class="py-4">
          <summary class="cursor-pointer font-bold text-slate-800">Tôi cần chuẩn bị giấy tờ gì?</summary>
          <p class="mt-2 text-sm leading-6 text-slate-500">Bạn cần chuẩn bị giấy tờ tùy thân, giấy phép lái xe hợp lệ và các thông tin được yêu cầu trong hồ sơ thuê xe.</p>
        </details>
        <details class="py-4">
          <summary class="cursor-pointer font-bold text-slate-800">Tôi muốn thay đổi hoặc hủy đơn?</summary>
          <p class="mt-2 text-sm leading-6 text-slate-500">Hãy truy cập mục Đơn thuê để kiểm tra trạng thái đơn, hoặc liên hệ hotline để nhân viên hỗ trợ xử lý theo chính sách của đơn thuê.</p>
        </details>
      </div>
    </div>

    <aside class="rounded-2xl bg-slate-900 p-6 text-white">
      <i class="fa-solid fa-shield-halved text-2xl text-emerald-400"></i>
      <h2 class="mt-4 text-lg font-extrabold">Cần hỗ trợ ngay?</h2>
      <p class="mt-2 text-sm leading-6 text-slate-300">Hãy chuẩn bị mã đơn thuê (nếu có) để nhân viên VietCar tra cứu và hỗ trợ nhanh hơn.</p>
      <?php if ($hotlineTel !== ''): ?>
        <a href="tel:<?= e($hotlineTel) ?>" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-400">
          <i class="fa-solid fa-phone"></i> Gọi <?= e($hotline) ?>
        </a>
      <?php endif; ?>
    </aside>
  </section>
</div>
