<?php
$personal = [
    ['Họ và tên', $customer['full_name'], 'fa-user'],
    ['Số điện thoại', $customer['phone'], 'fa-phone'],
    ['Email', $customer['email'] ?: '—', 'fa-envelope'],
    ['Ngày sinh', format_date($customer['birthday'], 'd/m/Y'), 'fa-calendar'],
    ['Giới tính', ucfirst($customer['gender']), 'fa-venus-mars'],
    ['Địa chỉ', $customer['address'] ?: '—', 'fa-location-dot'],
];
$identityDocs = [
    ['Số CCCD', $customer['identity_number'] ?: '—'],
    ['Ngày sinh (trên CCCD)', format_date($customer['birthday'], 'd/m/Y')],
];
$licenseDocs = [
    ['Số bằng lái', $customer['driver_license'] ?: '—'],
    ['Hạng bằng', $customer['license_class'] ?: '—'],
    ['Hạn sử dụng', format_date($customer['license_expiry'], 'd/m/Y')],
];
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div class="flex items-center gap-3">
    <a href="<?= base_url('/admin/customers') ?>" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></a>
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900">Hồ sơ khách hàng #<?= (int)$customer['id'] ?></h2>
      <p class="text-sm text-slate-500 mt-0.5">Thông tin cá nhân, giấy tờ và lịch sử thuê xe.</p>
    </div>
  </div>
  <a href="<?= base_url('/admin/customers/edit?id=' . (int)$customer['id']) ?>" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-emerald-600">
    <i class="fa-solid fa-pen mr-1"></i> Sửa hồ sơ
  </a>
</div>

<!-- Profile header -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6 flex flex-col sm:flex-row items-center sm:items-start gap-5">
  <img src="<?= e(media_url($customer['avatar'], 'https://placehold.co/200x200/10b981/ffffff?text=KH')) ?>" alt="<?= e($customer['full_name']) ?>" class="w-24 h-24 rounded-2xl object-cover bg-slate-100 shadow" />
  <div class="flex-1 text-center sm:text-left">
    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1">
      <h1 class="text-2xl font-extrabold text-slate-900"><?= e($customer['full_name']) ?></h1>
      <?= status_badge($customer['status']) ?>
    </div>
    <p class="text-sm text-slate-500"><i class="fa-solid fa-phone mr-1"></i><?= e($customer['phone']) ?> • <i class="fa-solid fa-envelope mr-1"></i><?= e($customer['email'] ?: 'Chưa cập nhật') ?></p>
    <p class="text-sm text-slate-500 mt-1"><i class="fa-solid fa-location-dot mr-1"></i><?= e($customer['address'] ?: 'Chưa cập nhật địa chỉ') ?></p>
    <?php if (!empty($customer['notes'])): ?>
      <p class="mt-3 p-3 rounded-xl bg-amber-50 text-amber-800 text-xs font-semibold"><i class="fa-solid fa-note-sticky mr-1"></i><?= e($customer['notes']) ?></p>
    <?php endif; ?>
  </div>
  <div class="text-center sm:text-right">
    <p class="text-[11px] uppercase font-bold text-slate-400">Ngày tạo hồ sơ</p>
    <p class="font-bold text-slate-800 text-sm mt-1"><?= format_date($customer['created_at']) ?></p>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
  <div class="xl:col-span-2 space-y-6">
    <!-- Thông tin cá nhân -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-5"><i class="fa-solid fa-user text-emerald-600 mr-2"></i> Thông tin cá nhân</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($personal as [$label, $value, $icon]): ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
            <p class="text-[11px] font-bold uppercase text-slate-400"><i class="fa-solid <?= e($icon) ?> mr-1"></i><?= e($label) ?></p>
            <p class="font-bold text-slate-900 text-sm mt-1"><?= e($value) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- CCCD -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-id-card text-sky-600 mr-2"></i> Căn cước công dân</h3>
      <p class="text-xs text-slate-500 mb-5">Số CCCD hiển thị đầy đủ cho nhân viên có quyền quản trị.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
        <?php foreach ($identityDocs as [$label, $value]): ?>
          <div class="p-3 rounded-xl border border-slate-200">
            <p class="text-[11px] font-bold uppercase text-slate-400"><?= e($label) ?></p>
            <p class="font-mono font-bold text-slate-900 text-sm mt-1"><?= e($value) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Mặt trước</p>
          <?php if (!empty($customer['identity_front'])): ?>
            <a href="<?= e(customer_document_url($customer['identity_front'], (int)$customer['id'])) ?>" target="_blank" rel="noopener">
              <img src="<?= e(customer_document_url($customer['identity_front'], (int)$customer['id'])) ?>" class="doc-thumb hover:opacity-80" alt="CCCD mặt trước" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="CCCD mặt trước" />
          <?php endif; ?>
        </div>
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Mặt sau</p>
          <?php if (!empty($customer['identity_back'])): ?>
            <a href="<?= e(customer_document_url($customer['identity_back'], (int)$customer['id'])) ?>" target="_blank" rel="noopener">
              <img src="<?= e(customer_document_url($customer['identity_back'], (int)$customer['id'])) ?>" class="doc-thumb hover:opacity-80" alt="CCCD mặt sau" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="CCCD mặt sau" />
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Bằng lái -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-1"><i class="fa-solid fa-address-card text-violet-600 mr-2"></i> Bằng lái xe</h3>
      <p class="text-xs text-slate-500 mb-5">Đối chiếu hạng bằng với loại xe trước khi giao xe.</p>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
        <?php foreach ($licenseDocs as [$label, $value]): ?>
          <div class="p-3 rounded-xl border border-slate-200">
            <p class="text-[11px] font-bold uppercase text-slate-400"><?= e($label) ?></p>
            <p class="font-mono font-bold text-slate-900 text-sm mt-1"><?= e($value) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Mặt trước</p>
          <?php if (!empty($customer['license_front'])): ?>
            <a href="<?= e(customer_document_url($customer['license_front'], (int)$customer['id'])) ?>" target="_blank" rel="noopener">
              <img src="<?= e(customer_document_url($customer['license_front'], (int)$customer['id'])) ?>" class="doc-thumb hover:opacity-80" alt="Bằng lái mặt trước" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="Bằng lái mặt trước" />
          <?php endif; ?>
        </div>
        <div>
          <p class="text-xs font-bold text-slate-600 mb-2">Mặt sau</p>
          <?php if (!empty($customer['license_back'])): ?>
            <a href="<?= e(customer_document_url($customer['license_back'], (int)$customer['id'])) ?>" target="_blank" rel="noopener">
              <img src="<?= e(customer_document_url($customer['license_back'], (int)$customer['id'])) ?>" class="doc-thumb hover:opacity-80" alt="Bằng lái mặt sau" />
            </a>
          <?php else: ?>
            <img src="https://placehold.co/600x380/e2e8f0/334155?text=Chua+co+anh" class="doc-thumb" alt="Bằng lái mặt sau" />
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Lịch sử thuê -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-6 py-5 border-b border-slate-100">
        <h3 class="font-extrabold text-slate-900">Lịch sử thuê xe <span class="text-slate-400 font-normal text-sm">(<?= count($bookings) ?>)</span></h3>
      </div>
      <div class="overflow-x-auto">
        <table class="data-table w-full text-left text-sm min-w-[600px]">
          <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
            <tr>
              <th class="px-6 py-3 font-bold">Mã đơn</th>
              <th class="px-4 py-3 font-bold">Xe</th>
              <th class="px-4 py-3 font-bold">Biển số</th>
              <th class="px-4 py-3 font-bold">Trạng thái</th>
              <th class="px-6 py-3 font-bold text-right">Tổng</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (!$bookings): ?>
              <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Khách hàng này chưa có đơn thuê nào.</td></tr>
            <?php else: ?>
              <?php foreach ($bookings as $booking): ?>
                <tr>
                  <td class="px-6 py-3"><a href="<?= base_url('/admin/bookings/detail?id=' . (int)$booking['id']) ?>" class="font-bold text-emerald-600 hover:underline">#<?= e($booking['booking_code']) ?></a></td>
                  <td class="px-4 py-3 font-semibold text-slate-800"><?= e($booking['car_name']) ?></td>
                  <td class="px-4 py-3 font-mono text-xs"><?= e($booking['plate_number'] ?: '—') ?></td>
                  <td class="px-4 py-3"><?= status_badge($booking['status']) ?></td>
                  <td class="px-6 py-3 text-right font-bold"><?= format_vnd((int)$booking['total_amount']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Account card -->
  <div class="space-y-6">
    <section class="bg-slate-900 rounded-2xl p-6 text-white shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-extrabold"><i class="fa-solid fa-user-shield text-emerald-400 mr-2"></i> Tài khoản đăng nhập</h3>
        <?php if (!empty($customer['username'])): ?>
          <?= status_badge($customer['account_status']) ?>
        <?php else: ?>
          <span class="px-2.5 py-1 rounded-full bg-slate-700 text-slate-300 text-[11px] font-bold">Chưa có</span>
        <?php endif; ?>
      </div>
      <?php if (!empty($customer['username'])): ?>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between"><span class="text-slate-400">Tên đăng nhập</span><strong><?= e($customer['username']) ?></strong></div>
          <div class="flex justify-between"><span class="text-slate-400">Vai trò</span><strong><?= e($customer['account_role']) ?></strong></div>
          <div class="flex justify-between"><span class="text-slate-400">Đăng nhập gần nhất</span><strong class="text-xs"><?= format_date($customer['last_login_at']) ?></strong></div>
        </div>
        <a href="<?= base_url('/admin/accounts') ?>" class="mt-5 block text-center px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold">Quản lý tài khoản</a>
      <?php else: ?>
        <p class="text-sm text-slate-400">Khách hàng này chưa có tài khoản đăng nhập.</p>
        <a href="<?= base_url('/admin/customers/edit?id=' . (int)$customer['id']) ?>" class="mt-5 block text-center px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-xs font-bold">Tạo tài khoản</a>
      <?php endif; ?>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
      <h3 class="font-extrabold text-slate-900 mb-4"><i class="fa-solid fa-chart-simple text-emerald-600 mr-2"></i> Thống kê nhanh</h3>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Tổng đơn thuê</span><strong><?= count($bookings) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Tổng chi tiêu</span><strong class="text-emerald-600"><?= format_vnd(array_sum(array_map(fn($b) => (int)$b['total_amount'], $bookings))) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Hồ sơ từ</span><strong class="text-xs"><?= format_date($customer['created_at'], 'd/m/Y') ?></strong></div>
      </div>
    </section>
  </div>
</div>
