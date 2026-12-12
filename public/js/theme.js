(() => {
  const storageKey = "vietcar-theme";
  const initialTheme = localStorage.getItem(storageKey) === "dark" ? "dark" : "light";
  const root = document.documentElement;
  root.dataset.theme = initialTheme;

  document.addEventListener("DOMContentLoaded", () => {
    const themeButtons = Array.from(document.querySelectorAll("[data-theme-toggle]"));
    const flashlightButtons = Array.from(document.querySelectorAll("[data-login-flashlight]"));
    let overlay = null;
    let flashlightOn = false;
    if (flashlightButtons.length) {
      overlay = document.createElement("div");
      overlay.id = "theme-flashlight-overlay";
      overlay.setAttribute("aria-hidden", "true");
      document.body.appendChild(overlay);
    }

    const updateButtons = () => {
      const isDark = root.dataset.theme === "dark";
      themeButtons.forEach((button) => {
        button.innerHTML = isDark
          ? '<i class="fa-solid fa-sun" aria-hidden="true"></i>'
          : '<i class="fa-solid fa-moon" aria-hidden="true"></i>';
        button.setAttribute("aria-label", isDark ? "Chuyển sang chế độ sáng" : "Chuyển sang chế độ tối");
        button.setAttribute("aria-pressed", isDark ? "true" : "false");
      });
    };

    const setFlashlightOrigin = (button) => {
      const rect = button.getBoundingClientRect();
      const x = rect.left + rect.width / 2;
      const y = rect.top + rect.height / 2;
      overlay.style.setProperty("--flashlight-x", `${Math.round(x)}px`);
      overlay.style.setProperty("--flashlight-y", `${Math.round(y)}px`);
    };

    const applyTheme = (theme) => {
      root.dataset.theme = theme;
      localStorage.setItem(storageKey, theme);
      if (theme === "light" && overlay) {
        flashlightOn = false;
        overlay.classList.remove("is-active");
        flashlightButtons.forEach((button) => button.setAttribute("aria-pressed", "false"));
      }
      updateButtons();
    };

    updateButtons();

    themeButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const nextTheme = root.dataset.theme === "dark" ? "light" : "dark";
        applyTheme(nextTheme);
      });
    });

    flashlightButtons.forEach((button) => {
      button.setAttribute("aria-pressed", "false");
      button.addEventListener("click", () => {
        if (root.dataset.theme !== "dark") {
          applyTheme("dark");
        }
        flashlightOn = !flashlightOn;
        setFlashlightOrigin(button);
        overlay.classList.toggle("is-active", flashlightOn);
        flashlightButtons.forEach((item) => item.setAttribute("aria-pressed", flashlightOn ? "true" : "false"));
      });
    });

    document.querySelectorAll("[data-login-form]").forEach((form) => {
      form.addEventListener("submit", (event) => {
        if (form.dataset.loginSubmitting === "true") {
          event.preventDefault();
          return;
        }

        const button = form.querySelector("[data-login-submit]");
        if (!button) return;

        form.dataset.loginSubmitting = "true";
        button.disabled = true;
        button.setAttribute("aria-busy", "true");
        button.classList.add("login-submit-loading");
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i> Đang đăng nhập...';
      });
    });
  });
})();
