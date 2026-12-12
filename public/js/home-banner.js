document.addEventListener("DOMContentLoaded", () => {
  const banner = document.querySelector("[data-home-banner]");
  if (!banner) return;

  const slides = Array.from(banner.querySelectorAll("[data-banner-slide]"));
  const dots = Array.from(banner.querySelectorAll("[data-banner-dot]"));
  const previous = banner.querySelector("[data-banner-prev]");
  const next = banner.querySelector("[data-banner-next]");
  const toggle = banner.querySelector("[data-banner-toggle]");
  if (slides.length < 2) return;

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let activeIndex = 0;
  let timer = null;
  let paused = reducedMotion.matches;

  function showSlide(index) {
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, position) => {
      const active = position === activeIndex;
      slide.classList.toggle("is-active", active);
      slide.setAttribute("aria-hidden", active ? "false" : "true");
    });
    dots.forEach((dot, position) => {
      dot.setAttribute("aria-current", position === activeIndex ? "true" : "false");
    });

  }

  function stopTimer() {
    window.clearInterval(timer);
    timer = null;
  }

  function startTimer() {
    stopTimer();
    if (!paused && !document.hidden) {
      timer = window.setInterval(() => showSlide(activeIndex + 1), 4500);
    }
  }

  function updateToggle() {
    if (!toggle) return;
    const icon = toggle.querySelector("i");
    toggle.setAttribute("aria-pressed", paused ? "true" : "false");
    toggle.setAttribute("aria-label", paused ? "Tiếp tục tự chuyển banner" : "Tạm dừng tự chuyển banner");
    toggle.title = paused ? "Tiếp tục tự chuyển banner" : "Tạm dừng tự chuyển banner";
    if (icon) {
      icon.classList.toggle("fa-play", paused);
      icon.classList.toggle("fa-pause", !paused);
    }
  }

  previous?.addEventListener("click", () => {
    showSlide(activeIndex - 1);
    startTimer();
  });
  next?.addEventListener("click", () => {
    showSlide(activeIndex + 1);
    startTimer();
  });
  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      showSlide(Number(dot.dataset.bannerDot));
      startTimer();
    });
  });
  toggle?.addEventListener("click", () => {
    paused = !paused;
    updateToggle();
    startTimer();
  });

  document.addEventListener("visibilitychange", startTimer);
  reducedMotion.addEventListener?.("change", (event) => {
    if (event.matches) {
      paused = true;
      updateToggle();
      stopTimer();
    }
  });

  updateToggle();
  startTimer();
});
