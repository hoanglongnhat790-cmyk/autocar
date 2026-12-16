document.addEventListener("DOMContentLoaded", () => {
  const unavailableModal = document.getElementById("booking-unavailable-modal");
  if (unavailableModal) {
    const closeButton = unavailableModal.querySelector("[data-close-booking-modal]");
    const closeModal = () => {
      unavailableModal.remove();
      document.body.classList.remove("overflow-hidden");
      document.removeEventListener("keydown", handleEscape);
    };
    const handleEscape = (event) => {
      if (event.key === "Escape") closeModal();
    };

    document.body.classList.add("overflow-hidden");
    closeButton?.focus();
    closeButton?.addEventListener("click", closeModal);
    unavailableModal.addEventListener("click", (event) => {
      if (event.target === unavailableModal) closeModal();
    });
    document.addEventListener("keydown", handleEscape);
  }

  const form = document.getElementById("booking-form");
  if (!form) return;

  const pricePerDay = Number(form.dataset.price || 0);
  const currency = window.vietCarCurrency || {};
  const pickupEl = document.getElementById("pickup_date");
  const returnEl = document.getElementById("return_date");
  const deliveryEl = document.getElementById("delivery_type");

  function formatPrice(amount) {
    const rate = Number(currency.rate || 0);
    if (currency.language === "en" && rate > 0) {
      return new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" }).format(amount / rate);
    }
    return amount.toLocaleString("vi-VN") + "đ";
  }

  function updateSummary() {
    const p = new Date(pickupEl.value);
    const r = new Date(returnEl.value);
    let days = Math.ceil((r - p) / (1000 * 3600 * 24));
    if (isNaN(days) || days < 1) days = 1;

    const base = pricePerDay * days;
    const ins = 95000 * days;
    const del = deliveryEl.value === "delivery" ? 100000 : 0;
    const total = base + ins + del;

    document.getElementById("sum-days").textContent = days + (currency.language === "en" ? " days" : " ngày");
    document.getElementById("sum-base").textContent = formatPrice(base);
    document.getElementById("sum-ins").textContent = formatPrice(ins);
    document.getElementById("sum-del").textContent = formatPrice(del);
    document.getElementById("sum-total").textContent = formatPrice(total);
  }

  pickupEl.addEventListener("change", updateSummary);
  returnEl.addEventListener("change", updateSummary);
  deliveryEl.addEventListener("change", updateSummary);
});

document.addEventListener("DOMContentLoaded", () => {
  const variants = window.vietCarVariants || [];
  const currency = window.vietCarCurrency || {};
  const image = document.getElementById("car-main-image");
  if (!variants.length || !image) return;

  const formVariant = document.getElementById("booking-variant-id");
  const colorLabel = document.getElementById("car-color-label");
  const colorSwatch = document.getElementById("car-color-swatch");
  const plateLabel = document.getElementById("car-plate-label");
  const plateType = document.getElementById("car-plate-type");
  const options = Array.from(document.querySelectorAll("[data-car-variant]"));
  const dots = Array.from(document.querySelectorAll("[data-variant-dot]"));
  const plateLabels = currency.language === "en"
    ? { white: "White plate", yellow: "Yellow plate", blue: "Blue plate", red: "Red plate" }
    : { white: "Biển trắng", yellow: "Biển vàng", blue: "Biển xanh", red: "Biển đỏ" };
  let current = 0;
  let timer;

  function showVariant(index) {
    current = (index + variants.length) % variants.length;
    const variant = variants[current];
    image.classList.add("opacity-0");
    window.setTimeout(() => {
      image.src = variant.image;
      image.classList.remove("opacity-0");
    }, 140);
    if (formVariant) formVariant.value = String(variant.id);
    if (colorLabel) colorLabel.textContent = variant.color;
    if (colorSwatch) colorSwatch.style.backgroundColor = variant.hex;
    if (plateLabel) plateLabel.textContent = variant.plate || (currency.language === "en" ? "To be updated" : "Đang cập nhật");
    if (plateType) plateType.textContent = plateLabels[variant.plateType] || (currency.language === "en" ? "White plate" : "Biển trắng");

    options.forEach((button, position) => {
      button.classList.toggle("border-emerald-600", position === current);
      button.classList.toggle("bg-emerald-50", position === current);
      button.classList.toggle("border-slate-200", position !== current);
      button.classList.toggle("bg-white", position !== current);
    });
    dots.forEach((dot, position) => {
      dot.classList.toggle("bg-emerald-700", position === current);
      dot.classList.toggle("bg-slate-300", position !== current);
    });
  }

  function resetTimer() {
    window.clearInterval(timer);
    if (variants.length > 1) {
      timer = window.setInterval(() => showVariant(current + 1), 4500);
    }
  }

  options.forEach((button) => {
    button.addEventListener("click", () => {
      showVariant(Number(button.dataset.index));
      resetTimer();
    });
  });
  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      showVariant(Number(dot.dataset.variantDot));
      resetTimer();
    });
  });
  document.querySelector("[data-variant-prev]")?.addEventListener("click", () => {
    showVariant(current - 1);
    resetTimer();
  });
  document.querySelector("[data-variant-next]")?.addEventListener("click", () => {
    showVariant(current + 1);
    resetTimer();
  });

  resetTimer();
});
