(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const hero = document.querySelector('[data-home-banner]');
    const canvas = hero?.querySelector('[data-hero-intro-canvas]');
    if (!hero || !canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const playToggle = hero.querySelector('[data-hero-play-toggle]');
    const muteToggle = hero.querySelector('[data-hero-mute-toggle]');
    const voiceSelect = hero.querySelector('[data-hero-voice-select]');
    const chapterPill = hero.querySelector('[data-hero-chapter]');
    const subtitleEl = hero.querySelector('[data-hero-subtitle]');
    const progressEl = hero.querySelector('[data-hero-progress]');
    const chapterDots = Array.from(hero.querySelectorAll('[data-hero-chapter-dot]'));
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const pageLang = (window.vietCarCurrency?.language || document.documentElement.lang || 'vi') === 'en' ? 'en' : 'vi';

    const CHAPTER_DURATION = 8000;
    const TOTAL_MS = CHAPTER_DURATION * 4;
    const CHAPTERS = [
      {
        start: 0,
        label: '01 / 04 · KHỞI NGUỒN HÀNH TRÌNH',
        vi: 'Chào mừng đến với VietCar. Nền tảng thuê xe tự lái thế hệ mới.',
        en: 'Welcome to VietCar. Your next-generation self-drive experience.',
      },
      {
        start: CHAPTER_DURATION,
        label: '02 / 04 · ĐỘI XE ĐA PHÂN KHÚC',
        vi: 'Khám phá hơn mười tám mẫu xe đời mới, từ thể thao, sedan hạng sang đến xe điện thông minh.',
        en: 'Discover eighteen plus flagship vehicles, from grand tourers and luxury sedans to smart electric SUVs.',
      },
      {
        start: CHAPTER_DURATION * 2,
        label: '03 / 04 · PHỦ SÓNG KHẮP HÀ NỘI',
        vi: 'Phủ sóng khắp các quận nội thành Hà Nội và sân bay Nội Bài. Đặt lịch nhanh trong sáu mươi giây.',
        en: 'Serving every district across Hanoi and Noi Bai Airport. Reserve online in sixty seconds.',
      },
      {
        start: CHAPTER_DURATION * 3,
        label: '04 / 04 · SẴN SÀNG LĂN BÁNH',
        vi: 'VietCar. Chọn xe ưng ý, tự do mọi hành trình.',
        en: 'VietCar. Choose your dream car, own every journey.',
      },
    ];

    const fleetSpecs = [
      {
        url: 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1600&q=85',
        badge: 'GRAND TOURER · THỂ THAO',
        title: 'Cảm giác lái bứt phá',
      },
      {
        url: 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1600&q=85',
        badge: 'LUXURY SEDAN · MERCEDES',
        title: 'Sang trọng mọi sự kiện',
      },
      {
        url: 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=1600&q=85',
        badge: 'ELECTRIC SUV · VINFAST',
        title: 'Êm ái, công nghệ thông minh',
      },
      {
        url: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=85',
        badge: 'MPV & SUV 7 CHỖ',
        title: 'Rộng rãi cho cả gia đình',
      },
    ];

    const loadedImages = fleetSpecs.map((item) => {
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.src = item.url;
      return img;
    });

    const stars = Array.from({ length: 75 }, () => ({
      angle: Math.random() * Math.PI * 2,
      dist: Math.random(),
      speed: 0.16 + Math.random() * 0.45,
      size: 1 + Math.random() * 2.1,
      gold: Math.random() > 0.65,
    }));

    const streaks = Array.from({ length: 18 }, () => ({
      x: Math.random(),
      y: 0.14 + Math.random() * 0.72,
      len: 70 + Math.random() * 170,
      speed: 0.004 + Math.random() * 0.008,
      alpha: 0.12 + Math.random() * 0.22,
      width: 1 + Math.random() * 1.8,
    }));

    let W = 1280;
    let H = 455;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);
    let elapsedMs = 0;
    let visualMs = 0;
    let lastTs = 0;
    let rafId = null;
    let isPlaying = !reducedMotion;
    let isVoiceEnabled = false;
    let isSpeakingChapter = false;
    let speakSafetyTimer = null;
    let currentChapterIdx = -1;

    /* ---------- Giọng đọc AI (Web Speech API - Mặc định English AI, cho phép đổi giọng) ---------- */
    const speechApi = window.speechSynthesis || null;
    let availableVoices = speechApi ? speechApi.getVoices() : [];
    let selectedVoiceUri = 'auto-en';

    function scoreVoice(voice, prefix) {
      const name = `${voice.name} ${voice.voiceURI}`.toLowerCase();
      let s = 0;
      if (name.includes('natural') || name.includes('neural')) s += 60;
      if (name.includes('online')) s += 35;
      if (prefix === 'en') {
        if (name.includes('aria') || name.includes('jenny') || name.includes('guy') || name.includes('ryan')) s += 30;
        if (name.includes('google us') || name.includes('google uk')) s += 28;
        if (voice.lang.toLowerCase() === 'en-us' || voice.lang.toLowerCase() === 'en-gb') s += 12;
      } else {
        if (name.includes('hoaimy') || name.includes('namminh')) s += 25;
      }
      if (name.includes('google')) s += 20;
      if (name.includes('microsoft')) s += 15;
      if (!voice.localService) s += 10;
      return s;
    }

    function populateVoiceSelect() {
      if (!speechApi) return;
      availableVoices = speechApi.getVoices();
      if (!voiceSelect) return;

      const enVoices = availableVoices
        .filter((v) => v.lang && v.lang.toLowerCase().startsWith('en'))
        .sort((a, b) => scoreVoice(b, 'en') - scoreVoice(a, 'en'))
        .slice(0, 8);
      const viVoices = availableVoices
        .filter((v) => v.lang && v.lang.toLowerCase().startsWith('vi'))
        .sort((a, b) => scoreVoice(b, 'vi') - scoreVoice(a, 'vi'))
        .slice(0, 4);

      const currentVal = voiceSelect.value || selectedVoiceUri;
      voiceSelect.replaceChildren();

      const addOption = (value, text) => {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = text;
        voiceSelect.appendChild(opt);
      };

      addOption('auto-en', 'English AI (Tự động)');
      enVoices.forEach((v) => addOption(v.voiceURI, `EN · ${v.name.replace(/Microsoft |Google |Online \(Natural\) - /g, '')}`));
      if (viVoices.length) {
        addOption('auto-vi', 'Tiếng Việt AI (Tự động)');
        viVoices.forEach((v) => addOption(v.voiceURI, `VI · ${v.name.replace(/Microsoft |Google |Online \(Natural\) - /g, '')}`));
      }

      if (Array.from(voiceSelect.options).some((o) => o.value === currentVal)) {
        voiceSelect.value = currentVal;
      } else {
        voiceSelect.value = 'auto-en';
      }
      selectedVoiceUri = voiceSelect.value;
    }

    if (speechApi) {
      populateVoiceSelect();
      speechApi.addEventListener?.('voiceschanged', populateVoiceSelect);
    }

    function resolveVoiceAndLang() {
      if (!availableVoices.length && speechApi) {
        availableVoices = speechApi.getVoices();
      }
      if (selectedVoiceUri === 'auto-vi') {
        const vi = availableVoices.filter((v) => v.lang?.toLowerCase().startsWith('vi')).sort((a, b) => scoreVoice(b, 'vi') - scoreVoice(a, 'vi'))[0] || null;
        return { voice: vi, lang: 'vi' };
      }
      if (selectedVoiceUri !== 'auto-en') {
        const picked = availableVoices.find((v) => v.voiceURI === selectedVoiceUri) || null;
        if (picked) {
          return {
            voice: picked,
            lang: picked.lang?.toLowerCase().startsWith('vi') ? 'vi' : 'en',
          };
        }
      }
      const en = availableVoices.filter((v) => v.lang?.toLowerCase().startsWith('en')).sort((a, b) => scoreVoice(b, 'en') - scoreVoice(a, 'en'))[0] || null;
      return { voice: en, lang: 'en' };
    }

    function clearSpeakHold() {
      isSpeakingChapter = false;
      if (speakSafetyTimer) {
        window.clearTimeout(speakSafetyTimer);
        speakSafetyTimer = null;
      }
    }

    function stopSpeech() {
      clearSpeakHold();
      if (speechApi) {
        try {
          speechApi.cancel();
        } catch (e) {
        }
      }
      if (subtitleEl) {
        subtitleEl.hidden = true;
        subtitleEl.textContent = '';
      }
      if (masterGain && audioCtx && isVoiceEnabled) {
        masterGain.gain.setTargetAtTime(0.07, audioCtx.currentTime, 0.25);
      }
    }

    function speakChapter(chapterIdx) {
      const chapter = CHAPTERS[chapterIdx];
      if (!chapter || !isVoiceEnabled || !isPlaying) return;

      const { voice, lang } = resolveVoiceAndLang();
      const text = lang === 'vi' ? chapter.vi : chapter.en;
      if (subtitleEl) {
        subtitleEl.textContent = text;
        subtitleEl.hidden = false;
      }

      if (!speechApi || typeof window.SpeechSynthesisUtterance !== 'function') {
        clearSpeakHold();
        return;
      }

      try {
        clearSpeakHold();
        speechApi.cancel();
        const utter = new window.SpeechSynthesisUtterance(text);
        if (voice) utter.voice = voice;
        utter.lang = voice?.lang || (lang === 'vi' ? 'vi-VN' : 'en-US');
        utter.rate = lang === 'en' ? 0.94 : 0.98;
        utter.pitch = 1.0;
        utter.volume = 1;

        isSpeakingChapter = true;
        speakSafetyTimer = window.setTimeout(() => {
          clearSpeakHold();
        }, 12500);

        utter.onstart = () => {
          if (masterGain && audioCtx && isVoiceEnabled) {
            masterGain.gain.setTargetAtTime(0.022, audioCtx.currentTime, 0.15);
          }
        };
        const finishSpeak = () => {
          clearSpeakHold();
          if (masterGain && audioCtx && isVoiceEnabled) {
            masterGain.gain.setTargetAtTime(0.07, audioCtx.currentTime, 0.3);
          }
        };
        utter.onend = finishSpeak;
        utter.onerror = finishSpeak;

        speechApi.speak(utter);
      } catch (e) {
        clearSpeakHold();
      }
    }

    /* ---------- Nhạc nền Web Audio API ---------- */
    let audioCtx = null;
    let masterGain = null;
    let chordTimer = null;

    function stopAudioLoop() {
      if (chordTimer) {
        window.clearInterval(chordTimer);
        chordTimer = null;
      }
    }

    function startAudioLoop() {
      if (!isVoiceEnabled || !isPlaying) return;
      try {
        const Ctor = window.AudioContext || window.webkitAudioContext;
        if (!Ctor) return;
        if (!audioCtx) {
          audioCtx = new Ctor();
          masterGain = audioCtx.createGain();
          masterGain.gain.value = 0.065;
          masterGain.connect(audioCtx.destination);
        }
        if (audioCtx.state === 'suspended') audioCtx.resume();
        stopAudioLoop();

        const chords = [
          [130.81, 196.0, 246.94, 293.66],
          [110.0, 164.81, 220.0, 246.94],
          [87.31, 130.81, 174.61, 220.0],
          [98.0, 146.83, 196.0, 246.94],
        ];
        let step = 0;
        const playChord = () => {
          if (!audioCtx || !masterGain || !isVoiceEnabled || !isPlaying) return;
          const now = audioCtx.currentTime;
          const notes = chords[step % chords.length];
          step++;
          notes.forEach((freq, i) => {
            const osc = audioCtx.createOscillator();
            const filter = audioCtx.createBiquadFilter();
            const gain = audioCtx.createGain();
            osc.type = i === 0 ? 'triangle' : 'sine';
            osc.frequency.setValueAtTime(freq, now);
            filter.type = 'lowpass';
            filter.frequency.setValueAtTime(520 + i * 130, now);
            filter.frequency.exponentialRampToValueAtTime(1050, now + 1.8);
            gain.gain.setValueAtTime(0.0001, now);
            gain.gain.linearRampToValueAtTime(i === 0 ? 0.3 : 0.14, now + 0.7);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 4.4);
            osc.connect(filter);
            filter.connect(gain);
            gain.connect(masterGain);
            osc.start(now);
            osc.stop(now + 4.5);
          });
        };
        playChord();
        chordTimer = window.setInterval(playChord, 4400);
      } catch (e) {
      }
    }

    function resize() {
      const rect = hero.getBoundingClientRect();
      W = Math.max(320, Math.floor(rect.width));
      H = Math.max(260, Math.floor(rect.height));
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.floor(W * dpr);
      canvas.height = Math.floor(H * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    const clamp01 = (v) => Math.max(0, Math.min(1, v));
    const easeOut = (t) => 1 - Math.pow(1 - clamp01(t), 3);

    function drawCoverImage(img, alpha, zoom = 1, panX = 0) {
      if (!img || !img.complete || !img.naturalWidth) return;
      ctx.save();
      ctx.globalAlpha = alpha;
      const imgRatio = img.naturalWidth / img.naturalHeight;
      const viewRatio = W / H;
      let drawW = W * zoom;
      let drawH = H * zoom;
      if (imgRatio > viewRatio) {
        drawW = drawH * imgRatio;
      } else {
        drawH = drawW / imgRatio;
      }
      const x = (W - drawW) / 2 + panX;
      const y = (H - drawH) * 0.45;
      ctx.drawImage(img, x, y, drawW, drawH);
      ctx.restore();
    }

    function drawPerspectiveRoad(tSec, focusX, speedMult) {
      const horizonY = H * 0.54;
      const sky = ctx.createLinearGradient(0, 0, 0, horizonY);
      sky.addColorStop(0, '#040c09');
      sky.addColorStop(0.65, '#0b261d');
      sky.addColorStop(1, '#134231');
      ctx.fillStyle = sky;
      ctx.fillRect(0, 0, W, horizonY);

      const glow = ctx.createRadialGradient(focusX, horizonY, 8, focusX, horizonY, W * 0.48);
      glow.addColorStop(0, 'rgba(110, 231, 183, 0.5)');
      glow.addColorStop(0.35, 'rgba(251, 191, 36, 0.16)');
      glow.addColorStop(1, 'rgba(0, 0, 0, 0)');
      ctx.fillStyle = glow;
      ctx.fillRect(0, 0, W, H);

      const road = ctx.createLinearGradient(0, horizonY, 0, H);
      road.addColorStop(0, '#081510');
      road.addColorStop(1, '#030605');
      ctx.fillStyle = road;
      ctx.fillRect(0, horizonY, W, H - horizonY);

      ctx.strokeStyle = 'rgba(52, 211, 153, 0.25)';
      ctx.lineWidth = 1.25;
      for (let i = -10; i <= 10; i++) {
        ctx.beginPath();
        ctx.moveTo(focusX + i * 16, horizonY);
        ctx.lineTo(focusX + i * (W * 0.19), H);
        ctx.stroke();
      }

      const horizLines = 11;
      for (let i = 0; i < horizLines; i++) {
        const phase = ((i / horizLines) + tSec * speedMult) % 1;
        const y = horizonY + Math.pow(phase, 2.3) * (H - horizonY);
        ctx.strokeStyle = `rgba(110, 231, 183, ${0.06 + phase * 0.34})`;
        ctx.lineWidth = 1 + phase * 1.8;
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(W, y);
        ctx.stroke();
      }

      for (let i = 0; i < 9; i++) {
        const p1 = ((i / 9) + tSec * speedMult * 1.45) % 1;
        const p2 = Math.min(1, p1 + 0.05);
        if (p2 <= p1) continue;
        const y1 = horizonY + Math.pow(p1, 2.4) * (H - horizonY);
        const y2 = horizonY + Math.pow(p2, 2.4) * (H - horizonY);
        ctx.strokeStyle = `rgba(251, 191, 36, ${0.28 + p1 * 0.68})`;
        ctx.lineWidth = 2 + p1 * 5.5;
        ctx.beginPath();
        ctx.moveTo(focusX, y1);
        ctx.lineTo(focusX, y2);
        ctx.stroke();
      }
    }

    function drawWarpAndStreaks(tSec, focusX, focusY, boost = 1) {
      for (const s of stars) {
        const d = (s.dist + tSec * s.speed * boost) % 1;
        const r = Math.pow(d, 2) * (W * 0.65);
        const x = focusX + Math.cos(s.angle) * r;
        const y = focusY + Math.sin(s.angle) * r * 0.58;
        const prevR = Math.max(0, r - 18 * d * boost);
        const px = focusX + Math.cos(s.angle) * prevR;
        const py = focusY + Math.sin(s.angle) * prevR * 0.58;

        ctx.strokeStyle = s.gold
          ? `rgba(253, 224, 71, ${0.14 + d * 0.55})`
          : `rgba(110, 231, 183, ${0.14 + d * 0.58})`;
        ctx.lineWidth = s.size * (0.45 + d * 0.8);
        ctx.beginPath();
        ctx.moveTo(px, py);
        ctx.lineTo(x, y);
        ctx.stroke();
      }

      for (const st of streaks) {
        st.x += st.speed * boost;
        if (st.x > 1.25) {
          st.x = -0.25;
          st.y = 0.14 + Math.random() * 0.72;
        }
        const x2 = st.x * W;
        const y2 = st.y * H;
        const grad = ctx.createLinearGradient(x2 - st.len, y2, x2, y2);
        grad.addColorStop(0, 'rgba(167, 243, 208, 0)');
        grad.addColorStop(0.7, `rgba(167, 243, 208, ${st.alpha})`);
        grad.addColorStop(1, `rgba(255, 255, 255, ${st.alpha * 1.4})`);
        ctx.strokeStyle = grad;
        ctx.lineWidth = st.width;
        ctx.beginPath();
        ctx.moveTo(x2 - st.len, y2);
        ctx.lineTo(x2, y2);
        ctx.stroke();
      }
    }

    function drawFrame(ms, allowSpeak = true) {
      const tSec = visualMs / 1000;
      const isWide = W >= 900;
      const stageX = isWide ? W * 0.72 : W * 0.55;
      const stageY = H * 0.5;

      ctx.clearRect(0, 0, W, H);
      ctx.fillStyle = '#06140f';
      ctx.fillRect(0, 0, W, H);

      const chapterIdx = Math.min(3, Math.floor(ms / CHAPTER_DURATION));
      if (chapterIdx !== currentChapterIdx) {
        currentChapterIdx = chapterIdx;
        if (chapterPill) chapterPill.textContent = CHAPTERS[chapterIdx].label;
        chapterDots.forEach((dot, idx) => {
          dot.setAttribute('aria-current', idx === chapterIdx ? 'true' : 'false');
        });
        if (allowSpeak && isVoiceEnabled && isPlaying) {
          speakChapter(chapterIdx);
        }
      }

      if (chapterIdx === 0) {
        const p = clamp01(ms / CHAPTER_DURATION);
        drawPerspectiveRoad(tSec, stageX, 0.52);
        drawWarpAndStreaks(tSec, stageX, H * 0.54, 1.25);

        if (isWide) {
          const pulse = 0.5 + 0.5 * Math.sin(tSec * 3);
          const halo = ctx.createRadialGradient(stageX, stageY * 0.86, 10, stageX, stageY * 0.86, 210);
          halo.addColorStop(0, `rgba(16, 185, 129, ${0.28 + pulse * 0.14})`);
          halo.addColorStop(1, 'rgba(0,0,0,0)');
          ctx.fillStyle = halo;
          ctx.fillRect(W * 0.4, 0, W * 0.6, H);

          ctx.save();
          ctx.translate(stageX, H * 0.44);
          const sc = 0.9 + 0.1 * easeOut(p * 1.4);
          ctx.scale(sc, sc);
          ctx.globalAlpha = easeOut(p * 2);
          ctx.textAlign = 'center';

          ctx.font = '800 13px "Plus Jakarta Sans", sans-serif';
          ctx.fillStyle = '#6ee7b7';
          ctx.fillText('THẾ HỆ THUÊ XE TỰ LÁI MỚI', 0, -48);

          const grad = ctx.createLinearGradient(-150, 0, 150, 0);
          grad.addColorStop(0, '#ffffff');
          grad.addColorStop(0.5, '#a7f3d0');
          grad.addColorStop(1, '#fde68a');
          ctx.font = '800 66px "Plus Jakarta Sans", sans-serif';
          ctx.fillStyle = grad;
          ctx.shadowColor = 'rgba(16, 185, 129, 0.5)';
          ctx.shadowBlur = 28;
          ctx.fillText('VIETCAR', 0, 14);

          ctx.shadowBlur = 0;
          ctx.font = '700 14px "Plus Jakarta Sans", sans-serif';
          ctx.fillStyle = 'rgba(226, 232, 240, 0.86)';
          ctx.fillText('18+ MẪU XE ĐỜI MỚI  •  GIAO NHẬN NHANH', 0, 48);
          ctx.restore();
        }
      } else if (chapterIdx === 1) {
        const local = ms - CHAPTER_DURATION;
        const slot = CHAPTER_DURATION / 4;
        const idx = Math.min(3, Math.floor(local / slot));
        const subP = (local % slot) / slot;
        const spec = fleetSpecs[idx];

        drawCoverImage(loadedImages[idx], 0.95, 1.04 + subP * 0.08, -subP * 28);
        drawWarpAndStreaks(tSec, stageX, stageY, 0.9);

        if (subP < 0.14) {
          ctx.fillStyle = `rgba(255,255,255,${(1 - subP / 0.14) * 0.16})`;
          ctx.fillRect(0, 0, W, H);
        }

        if (isWide) {
          ctx.save();
          const boxW = 310;
          const boxH = 84;
          const bx = W - boxW - 42;
          const by = H - boxH - 64;
          ctx.globalAlpha = easeOut(subP * 2.5);
          ctx.fillStyle = 'rgba(6, 20, 15, 0.78)';
          ctx.strokeStyle = 'rgba(110, 231, 183, 0.42)';
          ctx.lineWidth = 1.2;
          ctx.beginPath();
          ctx.roundRect(bx, by, boxW, boxH, 14);
          ctx.fill();
          ctx.stroke();

          ctx.textAlign = 'left';
          ctx.fillStyle = '#6ee7b7';
          ctx.font = '800 11px "Plus Jakarta Sans", sans-serif';
          ctx.fillText(spec.badge, bx + 18, by + 30);

          ctx.fillStyle = '#ffffff';
          ctx.font = '800 20px "Plus Jakarta Sans", sans-serif';
          ctx.fillText(spec.title, bx + 18, by + 58);
          ctx.restore();
        }
      } else if (chapterIdx === 2) {
        const p = clamp01((ms - CHAPTER_DURATION * 2) / CHAPTER_DURATION);
        drawPerspectiveRoad(tSec, stageX, 0.36);
        drawWarpAndStreaks(tSec, stageX, stageY, 0.6);

        if (isWide) {
          const baseX = W * 0.56;
          const spanW = W * 0.38;
          const nodes = [
            { name: 'CẦU GIẤY', x: baseX + spanW * 0.14, y: H * 0.34 },
            { name: 'TÂY HỒ', x: baseX + spanW * 0.45, y: H * 0.22 },
            { name: 'HOÀN KIẾM', x: baseX + spanW * 0.82, y: H * 0.38 },
            { name: 'NỘI BÀI', x: baseX + spanW * 0.58, y: H * 0.58 },
          ];

          for (let i = 0; i < nodes.length - 1; i++) {
            const a = nodes[i];
            const b = nodes[i + 1];
            const ctrlX = (a.x + b.x) / 2;
            const ctrlY = Math.min(a.y, b.y) - 46;

            ctx.strokeStyle = 'rgba(52, 211, 153, 0.48)';
            ctx.lineWidth = 2.2;
            ctx.setLineDash([7, 5]);
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.quadraticCurveTo(ctrlX, ctrlY, b.x, b.y);
            ctx.stroke();
            ctx.setLineDash([]);

            const pt = (p * 1.9 + i * 0.28) % 1;
            const qx = (1 - pt) * (1 - pt) * a.x + 2 * (1 - pt) * pt * ctrlX + pt * pt * b.x;
            const qy = (1 - pt) * (1 - pt) * a.y + 2 * (1 - pt) * pt * ctrlY + pt * pt * b.y;
            ctx.fillStyle = '#fde047';
            ctx.beginPath();
            ctx.arc(qx, qy, 4.5, 0, Math.PI * 2);
            ctx.fill();
          }

          nodes.forEach((n, i) => {
            const pulseR = 10 + 5 * Math.sin(tSec * 4 + i);
            ctx.fillStyle = 'rgba(16, 185, 129, 0.26)';
            ctx.beginPath();
            ctx.arc(n.x, n.y, pulseR + 8, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = '#34d399';
            ctx.beginPath();
            ctx.arc(n.x, n.y, 6, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = '#ffffff';
            ctx.font = '800 13px "Plus Jakarta Sans", sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(n.name, n.x, n.y - 16);
          });

          ctx.textAlign = 'center';
          ctx.fillStyle = '#a7f3d0';
          ctx.font = '800 13px "Plus Jakarta Sans", sans-serif';
          ctx.fillText('ĐẶT XE TRONG 60 GIÂY · HỖ TRỢ 24/7', baseX + spanW * 0.5, H - 72);
        }
      } else {
        const p = clamp01((ms - CHAPTER_DURATION * 3) / CHAPTER_DURATION);
        drawCoverImage(loadedImages[0], 0.85, 1.12 - p * 0.08, (1 - p) * 20);
        drawWarpAndStreaks(tSec, stageX, stageY, 0.55);

        if (isWide) {
          ctx.save();
          ctx.globalAlpha = easeOut(p * 2);
          ctx.textAlign = 'right';
          const rx = W - 44;
          ctx.fillStyle = '#fde68a';
          ctx.font = '800 12px "Plus Jakarta Sans", sans-serif';
          ctx.fillText('VIETCAR · DRIVE YOUR WAY', rx, H - 96);
          ctx.fillStyle = '#ffffff';
          ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
          ctx.fillText('Sẵn sàng cho mọi hành trình', rx, H - 68);
          ctx.restore();
        }
      }

      if (progressEl) {
        progressEl.style.width = `${((ms / TOTAL_MS) * 100).toFixed(2)}%`;
      }
    }

    function tick(ts) {
      if (!isPlaying) return;
      if (!lastTs) lastTs = ts;
      const dt = Math.min(80, ts - lastTs);
      lastTs = ts;
      visualMs += dt;

      const activeChapter = Math.min(3, Math.floor(elapsedMs / CHAPTER_DURATION));
      const chapterEnd = (activeChapter + 1) * CHAPTER_DURATION;
      let nextElapsed = elapsedMs + dt;

      // Không cắt ngang câu khi giọng đọc AI chưa đọc xong chương hiện tại
      if (isVoiceEnabled && isSpeakingChapter && nextElapsed >= chapterEnd) {
        nextElapsed = chapterEnd - 16;
      }

      elapsedMs = nextElapsed >= TOTAL_MS ? nextElapsed % TOTAL_MS : nextElapsed;
      drawFrame(elapsedMs, true);
      if (!document.hidden) {
        rafId = window.requestAnimationFrame(tick);
      } else {
        rafId = null;
      }
    }

    function updatePlayUi() {
      if (!playToggle) return;
      const icon = playToggle.querySelector('i');
      playToggle.setAttribute('aria-pressed', isPlaying ? 'false' : 'true');
      playToggle.title = isPlaying ? 'Tạm dừng intro' : 'Phát tiếp intro';
      if (icon) {
        icon.classList.toggle('fa-pause', isPlaying);
        icon.classList.toggle('fa-play', !isPlaying);
      }
    }

    function updateVoiceUi() {
      if (!muteToggle) return;
      const icon = muteToggle.querySelector('i');
      const label = muteToggle.querySelector('span');
      muteToggle.setAttribute('aria-pressed', isVoiceEnabled ? 'true' : 'false');
      muteToggle.classList.toggle('is-active', isVoiceEnabled);
      muteToggle.title = isVoiceEnabled ? 'Tắt giọng đọc AI và nhạc nền' : 'Bật giọng đọc AI và nhạc nền';
      if (icon) {
        icon.classList.toggle('fa-volume-xmark', !isVoiceEnabled);
        icon.classList.toggle('fa-volume-high', isVoiceEnabled);
      }
      if (label) {
        label.textContent = isVoiceEnabled
          ? (pageLang === 'en' ? 'AI Voice: ON' : 'Giọng AI: Đang bật')
          : (pageLang === 'en' ? 'Enable AI Voice' : 'Bật giọng AI');
      }
    }

    playToggle?.addEventListener('click', () => {
      isPlaying = !isPlaying;
      lastTs = 0;
      updatePlayUi();
      if (isPlaying) {
        if (isVoiceEnabled) {
          startAudioLoop();
          speakChapter(Math.max(0, currentChapterIdx));
        }
        rafId = window.requestAnimationFrame(tick);
      } else {
        stopAudioLoop();
        stopSpeech();
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = null;
        }
      }
    });

    muteToggle?.addEventListener('click', () => {
      isVoiceEnabled = !isVoiceEnabled;
      updateVoiceUi();
      if (isVoiceEnabled) {
        if (masterGain && audioCtx) {
          masterGain.gain.setTargetAtTime(0.065, audioCtx.currentTime, 0.08);
        }
        if (!isPlaying) {
          isPlaying = true;
          updatePlayUi();
          rafId = window.requestAnimationFrame(tick);
        }
        startAudioLoop();
        speakChapter(Math.max(0, currentChapterIdx));
      } else {
        if (masterGain && audioCtx) {
          masterGain.gain.setTargetAtTime(0, audioCtx.currentTime, 0.08);
        }
        stopAudioLoop();
        stopSpeech();
      }
    });

    chapterDots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const idx = Number(dot.dataset.heroChapterDot || 0);
        if (CHAPTERS[idx]) {
          elapsedMs = CHAPTERS[idx].start;
          currentChapterIdx = -1;
          lastTs = 0;
          drawFrame(elapsedMs, true);
        }
      });
    });

    voiceSelect?.addEventListener('change', () => {
      selectedVoiceUri = voiceSelect.value || 'auto-en';
      if (!isVoiceEnabled) {
        isVoiceEnabled = true;
        updateVoiceUi();
        if (!isPlaying) {
          isPlaying = true;
          updatePlayUi();
          rafId = window.requestAnimationFrame(tick);
        }
        startAudioLoop();
      }
      speakChapter(Math.max(0, currentChapterIdx));
    });

    resize();
    window.addEventListener('resize', resize);
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden && isPlaying && rafId === null) {
        lastTs = 0;
        rafId = window.requestAnimationFrame(tick);
      } else if (document.hidden) {
        stopAudioLoop();
        stopSpeech();
      }
    });
    window.addEventListener('beforeunload', () => {
      stopAudioLoop();
      stopSpeech();
    });

    updatePlayUi();
    updateVoiceUi();
    drawFrame(0, false);
    if (isPlaying) {
      rafId = window.requestAnimationFrame(tick);
    }
  });
})();
