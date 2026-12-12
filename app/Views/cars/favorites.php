<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
    <div>
      <p class="text-sm font-bold uppercase tracking-wider text-emerald-700"><?= e(t('Danh sách cá nhân')) ?></p>
      <h1 class="mt-1 text-3xl font-extrabold text-slate-900"><?= e(t('Xe yêu thích')) ?></h1>
      <p class="mt-2 text-sm text-slate-600"><?= count($cars) ?> <?= e(t('xe đã lưu')) ?></p>
    </div>
    <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
      <i class="fa-solid fa-magnifying-glass"></i> <?= e(t('Tìm xe')) ?>
    </a>
  </div>

  <?php if (!$cars): ?>
    <section class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
      <i class="fa-regular fa-heart text-4xl text-slate-300"></i>
      <h2 class="mt-4 text-xl font-bold text-slate-900"><?= e(t('Chưa có xe yêu thích')) ?></h2>
      <p class="mt-2 text-sm text-slate-600"><?= e(t('Lưu những mẫu xe bạn quan tâm để xem lại sau.')) ?></p>
      <a href="<?= base_url('/') ?>" class="mt-5 inline-flex rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white"><?= e(t('Khám phá xe')) ?></a>
    </section>
  <?php else: ?>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <?php foreach ($cars as $car): ?>
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>" class="block h-48 bg-slate-100">
            <img src="<?= e(media_url($car['image'])) ?>" alt="<?= e($car['name']) ?>" class="h-full w-full object-cover" />
          </a>
          <div class="p-5">
            <p class="text-xs font-semibold text-slate-500"><?= e($car['brand']) ?> · <?= e($car['district']) ?></p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">
              <a href="<?= base_url('/car/detail?id=' . (int)$car['id']) ?>" class="hover:text-emerald-700"><?= e($car['name']) ?></a>
            </h2>
            <div class="mt-4 flex items-center justify-between gap-3">
              <p class="font-extrabold text-emerald-700"><?= e(format_display_currency((int)$car['price_per_day'])) ?><span class="text-xs font-medium text-slate-500"> <?= e(t('/ ngày')) ?></span></p>
              <form method="POST" action="<?= base_url('/favorites/update') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>" />
                <input type="hidden" name="action" value="remove" />
                <input type="hidden" name="return_to" value="/favorites" />
                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-50">
                  <i class="fa-solid fa-heart mr-1"></i> <?= e(t('Bỏ lưu')) ?>
                </button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
