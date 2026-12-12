document.addEventListener("DOMContentLoaded", () => {
<<<<<<< HEAD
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

=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  const form = document.getElementById("booking-form");
  if (!form) return;

  const pricePerDay = Number(form.dataset.price || 0);
<<<<<<< HEAD
  const currency = window.vietCarCurrency || {};
=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  const pickupEl = document.getElementById("pickup_date");
  const returnEl = document.getElementById("return_date");
  const deliveryEl = document.getElementById("delivery_type");

<<<<<<< HEAD
  function formatPrice(amount) {
    const rate = Number(currency.rate || 0);
    if (currency.language === "en" && rate > 0) {
      return new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" }).format(amount / rate);
    }
    return amount.toLocaleString("vi-VN") + "đ";
  }

=======
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  function updateSummary() {
    const p = new Date(pickupEl.value);
    const r = new Date(returnEl.value);
    let days = Math.ceil((r - p) / (1000 * 3600 * 24));
    if (isNaN(days) || days < 1) days = 1;

    const base = pricePerDay * days;
    const ins = 95000 * days;
    const del = deliveryEl.value === "delivery" ? 100000 : 0;
    const total = base + ins + del;

<<<<<<< HEAD
    document.getElementById("sum-days").textContent = days + (currency.language === "en" ? " days" : " ngày");
    document.getElementById("sum-base").textContent = formatPrice(base);
    document.getElementById("sum-ins").textContent = formatPrice(ins);
    document.getElementById("sum-del").textContent = formatPrice(del);
    document.getElementById("sum-total").textContent = formatPrice(total);
=======
    document.getElementById("sum-days").textContent = days + " ngày";
    document.getElementById("sum-base").textContent = base.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-ins").textContent = ins.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-del").textContent = del.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-total").textContent = total.toLocaleString("vi-VN") + "đ";
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
  }

  pickupEl.addEventListener("change", updateSummary);
  returnEl.addEventListener("change", updateSummary);
  deliveryEl.addEventListener("change", updateSummary);
});

<<<<<<< HEAD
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
=======
/* ================================================================
   TRANG CHỦ – KIỂM TRA FORM TÌM XE (UI chỉ, chưa kết nối Backend API)
   ================================================================ */
(function () {
  const form = document.getElementById("home-search-form");
  const notice = document.getElementById("home-search-notice");
  if (!form || !notice) return;

  const cityEl = document.getElementById("home-city");
  const pickupEl = document.getElementById("home-pickup");
  const returnEl = document.getElementById("home-return");

  function showNotice(message, type = "info") {
    notice.textContent = message;
    notice.className =
      "mt-8 text-center text-sm px-4 py-3 rounded-xl" +
      (type === "error"
        ? " bg-red-50 border border-red-200 text-red-800"
        : " bg-[#E9F5EF] border border-[#008F55]/30 text-[#006B40]");
    notice.classList.remove("hidden");
  }

  function hideNotice() {
    notice.classList.add("hidden");
  }

  const today = new Date();
  today.setHours(0, 0, 0, 0);
  if (pickupEl) pickupEl.min = today.toISOString().split("T")[0];

  [cityEl, pickupEl, returnEl].forEach(function (el) {
    if (!el) return;
    el.addEventListener("change", hideNotice);
    el.addEventListener("input", hideNotice);
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    hideNotice();

    const city = (cityEl && cityEl.value.trim()) || "";
    const pickup = pickupEl ? pickupEl.value : "";
    const ret = returnEl ? returnEl.value : "";

    // 1. Kiểm tra trường bắt buộc
    if (!city || !pickup || !ret) {
      showNotice("Vui lòng nhập đầy đủ địa điểm, ngày nhận và ngày trả xe.", "error");
      return;
    }

    // 2. Ngày nhận không được nhỏ hơn ngày hiện tại
    if (new Date(pickup) < today) {
      showNotice("Ngày nhận xe không được nhỏ hơn ngày hiện tại.", "error");
      return;
    }

    // 3. Ngày trả phải sau ngày nhận
    if (new Date(ret) <= new Date(pickup)) {
      showNotice("Ngày trả xe phải sau ngày nhận xe.", "error");
      return;
    }

    // Dữ liệu hợp lệ – chờ Backend cung cấp API tìm kiếm theo thời gian và địa điểm
    showNotice(
      "Dữ liệu tìm kiếm hợp lệ. Hệ thống đang trong quá trình phối hợp kết nối API tìm kiếm với Backend, vui lòng chọn xe từ danh sách dưới đây hoặc quay lại sau."
    );
  });
})();
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
