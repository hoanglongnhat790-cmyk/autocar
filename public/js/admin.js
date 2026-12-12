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
});
