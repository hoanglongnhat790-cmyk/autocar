(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('booking-form');
    const deliverySelect = document.getElementById('delivery_type');
    const panel = document.getElementById('delivery-map-panel');
    if (!form || !deliverySelect || !panel) return;

    const latInput = document.getElementById('delivery_lat');
    const lngInput = document.getElementById('delivery_lng');
    const addrInput = document.getElementById('delivery_address');
    const confirmedInput = document.getElementById('delivery_confirmed');
    const statusBox = document.getElementById('delivery-map-status');
    const coordsLabel = document.getElementById('delivery-coords-label');
    const addrLabel = document.getElementById('delivery-address-label');
    const geoBtn = document.getElementById('btn-geolocate-delivery');
    const confirmBtn = document.getElementById('btn-confirm-delivery-location');
    const mapContainer = document.getElementById('delivery-google-map');

    const HANOI_CENTER = [21.0285, 105.8342];
    const isHanoi = (lat, lng) => lat >= 20.53 && lat <= 21.39 && lng >= 105.28 && lng <= 106.03;

    let map = null;
    let marker = null;
    let geocodeTimer = null;

    function setStatus(type, text) {
      statusBox.textContent = text;
      statusBox.className = 'text-xs rounded-lg px-3 py-2 font-semibold ';
      if (type === 'ok') {
        statusBox.className += 'bg-emerald-50 text-emerald-800 border border-emerald-200';
      } else if (type === 'error') {
        statusBox.className += 'bg-rose-50 text-rose-700 border border-rose-200';
      } else {
        statusBox.className += 'bg-amber-50 text-amber-800 border border-amber-200';
      }
    }

    function resetConfirmation() {
      confirmedInput.value = '0';
      confirmBtn.classList.remove('bg-emerald-600', 'text-white');
      confirmBtn.classList.add('bg-slate-900', 'text-white');
      confirmBtn.innerHTML = '<i class="fa-solid fa-check-circle mr-1.5"></i>Xác nhận vị trí giao xe';
    }

    function updatePosition(lat, lng, shouldCenter = false) {
      const fixedLat = Number(lat.toFixed(6));
      const fixedLng = Number(lng.toFixed(6));
      latInput.value = String(fixedLat);
      lngInput.value = String(fixedLng);
      coordsLabel.textContent = `${fixedLat}, ${fixedLng}`;
      resetConfirmation();

      if (marker) {
        marker.setLatLng([fixedLat, fixedLng]);
      } else if (map) {
        marker = L.marker([fixedLat, fixedLng], { draggable: true }).addTo(map);
        marker.on('dragend', () => {
          const pos = marker.getLatLng();
          updatePosition(pos.lat, pos.lng, false);
        });
      }

      if (shouldCenter && map) {
        map.setView([fixedLat, fixedLng], Math.max(map.getZoom(), 15));
      }

      if (!isHanoi(fixedLat, fixedLng)) {
        confirmBtn.disabled = true;
        confirmBtn.classList.add('opacity-50', 'cursor-not-allowed');
        addrInput.value = '';
        addrLabel.textContent = 'Ngoài khu vực Hà Nội';
        setStatus('error', 'Vị trí đã chọn nằm ngoài Hà Nội. VietCar chỉ hỗ trợ giao xe trong khu vực Hà Nội.');
        return;
      }

      confirmBtn.disabled = false;
      confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      setStatus('warn', 'Đã ghim vị trí tại Hà Nội. Vui lòng bấm "Xác nhận vị trí giao xe" để tiếp tục.');

      clearTimeout(geocodeTimer);
      geocodeTimer = setTimeout(async () => {
        try {
          const res = await fetch(
            `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${fixedLat}&lon=${fixedLng}&accept-language=vi`,
            { headers: { Accept: 'application/json' } }
          );
          if (!res.ok) return;
          const data = await res.json();
          const display = data.display_name || '';
          if (display) {
            addrInput.value = display.slice(0, 255);
            addrLabel.textContent = display;
          } else {
            addrLabel.textContent = 'Đã lưu tọa độ (Hà Nội)';
          }
        } catch {
          addrLabel.textContent = 'Đã lưu tọa độ (Hà Nội)';
        }
      }, 280);
    }

    function initMap() {
      if (map || typeof L === 'undefined') return;
      map = L.map(mapContainer, {
        center: HANOI_CENTER,
        zoom: 13,
      });

      L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        subdomains: ['0', '1', '2', '3'],
        maxZoom: 20,
        attribution: '&copy; Google Maps',
      }).addTo(map);

      // Vẽ khung giới hạn tham khảo khu vực Hà Nội
      L.rectangle(
        [[20.53, 105.28], [21.39, 106.03]],
        { color: '#059669', weight: 1.5, fillOpacity: 0.03, dashArray: '6 4' }
      ).addTo(map);

      map.on('click', (e) => {
        updatePosition(e.latlng.lat, e.latlng.lng, false);
      });

      const carLat = parseFloat(panel.dataset.carLat || '');
      const carLng = parseFloat(panel.dataset.carLng || '');
      if (Number.isFinite(carLat) && Number.isFinite(carLng) && isHanoi(carLat, carLng)) {
        updatePosition(carLat, carLng, true);
      } else {
        updatePosition(HANOI_CENTER[0], HANOI_CENTER[1], true);
      }
    }

    function togglePanel() {
      const isDelivery = deliverySelect.value === 'delivery';
      panel.classList.toggle('hidden', !isDelivery);
      if (isDelivery) {
        initMap();
        setTimeout(() => map && map.invalidateSize(), 120);
      }
    }

    geoBtn?.addEventListener('click', () => {
      if (!navigator.geolocation) {
        setStatus('error', 'Trình duyệt không hỗ trợ định vị GPS. Vui lòng bấm hoặc kéo ghim trên bản đồ.');
        return;
      }
      setStatus('warn', 'Đang lấy vị trí hiện tại của bạn...');
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          updatePosition(pos.coords.latitude, pos.coords.longitude, true);
        },
        () => {
          setStatus('error', 'Không thể truy cập vị trí hiện tại. Vui lòng bấm trực tiếp lên bản đồ để chọn điểm giao xe.');
        },
        { enableHighAccuracy: true, timeout: 10000 }
      );
    });

    confirmBtn?.addEventListener('click', () => {
      const lat = parseFloat(latInput.value || '');
      const lng = parseFloat(lngInput.value || '');
      if (!Number.isFinite(lat) || !Number.isFinite(lng) || !isHanoi(lat, lng)) {
        setStatus('error', 'Vui lòng chọn một vị trí hợp lệ thuộc Hà Nội trên bản đồ.');
        return;
      }
      confirmedInput.value = '1';
      confirmBtn.classList.remove('bg-slate-900');
      confirmBtn.classList.add('bg-emerald-600');
      confirmBtn.innerHTML = '<i class="fa-solid fa-circle-check mr-1.5"></i>Đã xác nhận vị trí';
      setStatus('ok', `Đã xác nhận vị trí giao xe tại Hà Nội (${lat}, ${lng}).`);
    });

    form.addEventListener('submit', (e) => {
      if (deliverySelect.value !== 'delivery') return;
      const lat = parseFloat(latInput.value || '');
      const lng = parseFloat(lngInput.value || '');
      if (!Number.isFinite(lat) || !Number.isFinite(lng) || !isHanoi(lat, lng) || confirmedInput.value !== '1') {
        e.preventDefault();
        panel.classList.remove('hidden');
        panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setStatus('error', 'Bạn bắt buộc phải chọn vị trí thuộc Hà Nội và bấm "Xác nhận vị trí giao xe" trước khi đặt xe.');
      }
    });

    deliverySelect.addEventListener('change', togglePanel);
    togglePanel();
  });
})();
