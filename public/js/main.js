document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("booking-form");
  if (!form) return;

  const pricePerDay = Number(form.dataset.price || 0);
  const pickupEl = document.getElementById("pickup_date");
  const returnEl = document.getElementById("return_date");
  const deliveryEl = document.getElementById("delivery_type");

  function updateSummary() {
    const p = new Date(pickupEl.value);
    const r = new Date(returnEl.value);
    let days = Math.ceil((r - p) / (1000 * 3600 * 24));
    if (isNaN(days) || days < 1) days = 1;

    const base = pricePerDay * days;
    const ins = 95000 * days;
    const del = deliveryEl.value === "delivery" ? 100000 : 0;
    const total = base + ins + del;

    document.getElementById("sum-days").textContent = days + " ngày";
    document.getElementById("sum-base").textContent = base.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-ins").textContent = ins.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-del").textContent = del.toLocaleString("vi-VN") + "đ";
    document.getElementById("sum-total").textContent = total.toLocaleString("vi-VN") + "đ";
  }

  pickupEl.addEventListener("change", updateSummary);
  returnEl.addEventListener("change", updateSummary);
  deliveryEl.addEventListener("change", updateSummary);
});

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
