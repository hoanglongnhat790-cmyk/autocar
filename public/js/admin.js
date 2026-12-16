document.addEventListener('DOMContentLoaded', () => {
  /* ---------- Sidebar mobile ---------- */
  const sidebar = document.getElementById('adminSidebar');
  const overlay = document.getElementById('sidebarOverlay');

  function setSidebar(open) {
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('translate-x-0', open);
    sidebar.classList.toggle('-translate-x-full', !open);
    overlay.classList.toggle('hidden', !open);
  }

  document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => setSidebar(true));
  });
  document.querySelectorAll('[data-sidebar-close]').forEach((btn) => {
    btn.addEventListener('click', () => setSidebar(false));
  });
  if (overlay) overlay.addEventListener('click', () => setSidebar(false));

  /* ---------- Đóng thông báo flash ---------- */
  document.querySelectorAll('[data-dismiss-flash]').forEach((btn) => {
    btn.addEventListener('click', () => btn.closest('div.mb-5')?.remove());
  });

  /* ---------- Thông báo đơn thuê mới ---------- */
  const notificationRoot = document.querySelector('[data-admin-notifications]');
  if (notificationRoot) {
    const toggle = notificationRoot.querySelector('[data-notification-toggle]');
    const panel = notificationRoot.querySelector('[data-notification-panel]');
    const badge = notificationRoot.querySelector('[data-notification-count]');
    const summary = notificationRoot.querySelector('[data-notification-summary]');
    const items = notificationRoot.querySelector('[data-notification-items]');
    const endpoint = notificationRoot.dataset.notificationEndpoint;
    const detailUrl = notificationRoot.dataset.bookingDetailUrl;

    function setNotificationsOpen(open) {
      if (!panel || !toggle) return;
      panel.hidden = !open;
      panel.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    }

    function renderNotifications(notifications) {
      if (!items) return;
      items.replaceChildren();

      if (!notifications.length) {
        const empty = document.createElement('p');
        empty.className = 'px-4 py-5 text-center text-xs text-slate-500';
        empty.textContent = 'Chưa có đơn thuê mới đang chờ xác nhận.';
        items.append(empty);
        return;
      }

      notifications.forEach((notification) => {
        const link = document.createElement('a');
        link.className = 'block border-b border-slate-100 px-4 py-3 transition';
        link.href = `${detailUrl}?id=${encodeURIComponent(notification.id)}`;

        const heading = document.createElement('p');
        heading.className = 'text-xs font-extrabold text-slate-800';
        heading.textContent = `#${notification.booking_code} · ${notification.customer_name}`;

        const car = document.createElement('p');
        car.className = 'mt-1 text-xs text-slate-600';
        car.textContent = notification.car_name;

        const date = document.createElement('p');
        date.className = 'mt-1 text-[10px] text-slate-400';
        date.textContent = notification.created_at;

        link.append(heading, car, date);
        items.append(link);
      });
    }

    async function refreshNotifications() {
      if (!endpoint || !toggle || !badge || !summary || !items) return;
      try {
        const response = await fetch(endpoint, {
          headers: { Accept: 'application/json' },
          cache: 'no-store'
        });
        if (!response.ok) throw new Error(`Notification request failed (${response.status}).`);

        const data = await response.json();
        const count = Math.max(0, Number(data.count) || 0);
        const notificationItems = Array.isArray(data.items) ? data.items : [];
        badge.textContent = count > 99 ? '99+' : String(count);
        badge.hidden = count === 0;
        toggle.setAttribute('aria-label', `Thông báo đơn thuê, ${count} đơn chờ xác nhận`);
        summary.textContent = `${count} đơn đang chờ xác nhận`;
        renderNotifications(notificationItems);
      } catch (error) {
        console.error('Không thể tải thông báo đơn thuê:', error);
        if (summary.textContent === 'Đang kiểm tra...') {
          summary.textContent = 'Không thể tải thông báo';
          items.textContent = 'Vui lòng thử lại sau.';
        }
      }
    }

    toggle?.addEventListener('click', () => {
      const open = panel?.hidden ?? true;
      setNotificationsOpen(open);
      if (open) refreshNotifications();
    });
    document.addEventListener('click', (event) => {
      if (!notificationRoot.contains(event.target)) setNotificationsOpen(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') setNotificationsOpen(false);
    });
    refreshNotifications();
    window.setInterval(refreshNotifications, 30000);
  }

  /* ---------- Xác nhận trước khi xóa/gửi form ---------- */
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm || 'Bạn có chắc chắn muốn tiếp tục?')) {
        event.preventDefault();
      }
    });
  });

  /* ---------- Auto-submit khi đổi trạng thái ---------- */
  document.querySelectorAll('[data-auto-submit]').forEach((select) => {
    select.addEventListener('change', () => select.form?.submit());
  });

  /* ---------- Preview ảnh (xe / CCCD / bằng lái) ---------- */
  document.querySelectorAll('[data-preview-for]').forEach((input) => {
    const target = document.getElementById(input.dataset.previewFor);
    if (!target) return;
    let objectUrl = null;
    const update = () => {
      if (input.type === 'file') {
        if (objectUrl) {
          URL.revokeObjectURL(objectUrl);
          objectUrl = null;
        }
        const file = input.files?.[0];
        if (file) {
          objectUrl = URL.createObjectURL(file);
          target.src = objectUrl;
        } else {
          target.src = target.dataset.current || target.dataset.placeholder || '';
        }
        return;
      }
      target.src = input.value.trim() || target.dataset.placeholder || '';
    };
    if (input.type !== 'file') {
      input.addEventListener('input', update);
    }
    input.addEventListener('change', update);
  });

  /* ---------- Lọc nhanh trong bảng ---------- */
  document.querySelectorAll('[data-table-filter]').forEach((input) => {
    input.addEventListener('input', () => {
      const keyword = input.value.trim().toLocaleLowerCase('vi');
      const table = document.querySelector(input.dataset.tableFilter);
      if (!table) return;
      let visible = 0;
      table.querySelectorAll('tbody tr').forEach((row) => {
        const match = row.textContent.toLocaleLowerCase('vi').includes(keyword);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      const counter = document.querySelector('[data-visible-count]');
      if (counter) counter.textContent = visible;
    });
  });

  /* ---------- Hiện/ẩn mật khẩu ---------- */
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = show ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
    });
  });

  /* ---------- Điền tài khoản demo admin ---------- */
  const demoAdminButton = document.getElementById('fill-demo-admin');
  if (demoAdminButton) {
    demoAdminButton.addEventListener('click', () => {
      const username = document.querySelector('input[name="username"], input[name="login"]');
      const password = document.querySelector('input[name="password"]');
      if (!username || !password) return;
      username.value = demoAdminButton.dataset.demoUsername || '';
      password.value = demoAdminButton.dataset.demoPassword || '';
      password.focus();
    });
  }

  /* ---------- Chọn tất cả checkbox tính năng ---------- */
  const checkAll = document.getElementById('check-all-features');
  if (checkAll) {
    checkAll.addEventListener('change', () => {
      document.querySelectorAll('input[name="features[]"]').forEach((box) => {
        box.checked = checkAll.checked;
      });
    });
  }

  /* ---------- Hiệu ứng gợn sóng mượt khi nhấn vào từng mục ---------- */
  const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
  if (!prefersReducedMotion) {
    document.addEventListener('pointerdown', (event) => {
      if (event.button !== 0) return;
      const target = event.target.closest('[data-ripple]');
      if (!target) return;

      const rect = target.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const wave = document.createElement('span');
      wave.className = 'admin-ripple-wave';
      wave.style.width = `${size}px`;
      wave.style.height = `${size}px`;
      wave.style.left = `${event.clientX - rect.left - size / 2}px`;
      wave.style.top = `${event.clientY - rect.top - size / 2}px`;

      target.querySelectorAll('.admin-ripple-wave').forEach((oldWave) => oldWave.remove());
      target.appendChild(wave);
      wave.addEventListener('animationend', () => wave.remove(), { once: true });
    });
  }

  /* ---------- Chọn cột biểu đồ doanh thu ---------- */
  const revenueBars = document.querySelectorAll('[data-revenue-bar]');
  const revenueBadge = document.getElementById('revenue-selected-badge');
  if (revenueBars.length) {
    const defaultBadgeText = revenueBadge?.textContent || 'Đơn đã hoàn thành';
    revenueBars.forEach((barBtn) => {
      barBtn.addEventListener('click', () => {
        const wasSelected = barBtn.classList.contains('is-selected');
        revenueBars.forEach((el) => el.classList.remove('is-selected'));
        if (!wasSelected) {
          barBtn.classList.add('is-selected');
          if (revenueBadge) {
            revenueBadge.textContent = `Tháng ${barBtn.dataset.monthLabel}: ${barBtn.dataset.monthAmount}`;
          }
        } else if (revenueBadge) {
          revenueBadge.textContent = defaultBadgeText;
        }
      });
    });
  }

  /* ---------- Nhấn dòng bảng để mở chi tiết ---------- */
  document.querySelectorAll('tr[data-row-href]').forEach((row) => {
    row.addEventListener('click', (event) => {
      if (event.target.closest('a, button, input, select, textarea, label')) return;
      const href = row.dataset.rowHref;
      if (href) window.location.href = href;
    });
  });
});
