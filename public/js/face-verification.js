document.addEventListener("DOMContentLoaded", () => {
  const panel = document.querySelector("[data-face-verification]");
  if (!panel) return;

  const startButton = panel.querySelector("[data-face-start]");
  const scanButton = panel.querySelector("[data-face-scan]");
  const video = panel.querySelector("[data-face-video]");
  const consent = panel.querySelector("[data-face-consent]");
  const skipVerification = panel.querySelector("[name=\"face_skip\"]");
  const verifiedInput = panel.querySelector("[data-face-verified]");
  const status = panel.querySelector("[data-face-status]");
  const referenceUrl = panel.dataset.referenceUrl;
  const modelUrl = panel.dataset.modelUrl;
  const libraryUrl = panel.dataset.libraryUrl;
  const isEnglish = window.vietCarCurrency && window.vietCarCurrency.language === "en";
  const englishMessages = {
    "Không khởi tạo được thư viện so khớp khuôn mặt.": "Could not initialize the face-matching library.",
    "Không tải được thư viện so khớp khuôn mặt.": "Could not load the face-matching library.",
    "Không tìm thấy khuôn mặt trong ảnh CCCD. Hãy tải ảnh mặt trước rõ nét lên hồ sơ.": "No face was found in the ID image. Upload a clear front-side image to your profile.",
    "Hãy xác nhận đồng ý xử lý khuôn mặt trên thiết bị trước khi mở camera.": "Consent to on-device face processing before opening the camera.",
    "Trình duyệt này không hỗ trợ camera. Hãy dùng Chrome hoặc Edge mới trên localhost/HTTPS.": "This browser does not support camera access. Use a recent version of Chrome or Edge on localhost/HTTPS.",
    "Đang tải mô hình nhận diện và kiểm tra ảnh CCCD...": "Loading face models and checking your ID image...",
    "Đưa mặt vào giữa khung hình, nhìn thẳng và bấm “Quét và so khớp”.": "Center your face, look at the camera, then select “Scan and match”.",
    "Bạn chưa cấp quyền camera. Hãy cho phép camera trên trình duyệt rồi thử lại.": "Camera access was denied. Allow camera access in your browser and try again.",
    "Không thể khởi động xác minh khuôn mặt.": "Could not start face verification.",
    "Mở camera và nạp ảnh CCCD trước khi quét.": "Open the camera and load your ID image before scanning.",
    "Đang so khớp khuôn mặt trên thiết bị...": "Matching your face on this device...",
    "Chưa nhận diện được khuôn mặt. Hãy tăng ánh sáng và nhìn thẳng vào camera.": "No face was detected. Improve the lighting and look at the camera.",
    "Khuôn mặt chưa khớp với ảnh CCCD. Hãy thử lại trong nơi đủ sáng hoặc cập nhật ảnh CCCD rõ hơn.": "Your face did not match the ID image. Try again in better lighting or upload a clearer ID image.",
    "Đã so khớp khuôn mặt. Bạn có thể tiếp tục gửi yêu cầu thuê xe.": "Face matched. You can continue with your booking.",
    "Không thể hoàn tất so khớp khuôn mặt.": "Could not complete face matching.",
    "Bạn có thể chọn bỏ qua xác minh khuôn mặt và tiếp tục đặt xe.": "You can skip face verification and continue booking.",
    "Đã chọn bỏ qua xác minh khuôn mặt. Bạn có thể tiếp tục đặt xe.": "Face verification skipped. You can continue booking.",
    "Bạn có thể hoàn tất so khớp trên thiết bị hoặc chọn bỏ qua xác minh khuôn mặt.": "Complete on-device matching or skip face verification."
  };

  if (!startButton || !scanButton || !video || !consent || !skipVerification || !verifiedInput || !status || !referenceUrl) return;

  const detectionOptions = { inputSize: 512, scoreThreshold: 0.2 };
  let libraryPromise;
  let modelsPromise;
  let referenceDescriptor = null;
  let cameraStream = null;

  const setStatus = (message, state) => {
    status.textContent = isEnglish ? (englishMessages[message] || message) : message;
    status.classList.remove("text-slate-600", "text-rose-700", "text-emerald-700", "text-amber-800");
    status.classList.add(state === "success" ? "text-emerald-700" : state === "error" ? "text-rose-700" : "text-amber-800");
  };

  const stopCamera = () => {
    if (cameraStream) {
      cameraStream.getTracks().forEach((track) => track.stop());
      cameraStream = null;
    }
    video.srcObject = null;
    video.classList.add("hidden");
    scanButton.classList.add("hidden");
  };
  window.addEventListener("pagehide", stopCamera);

  const loadFaceLibrary = () => {
    if (window.faceapi) return Promise.resolve();
    if (!libraryPromise) {
      libraryPromise = new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = libraryUrl;
        script.onload = () => {
          if (window.faceapi) {
            resolve();
          } else {
            libraryPromise = null;
            reject(new Error("Không khởi tạo được thư viện so khớp khuôn mặt."));
          }
        };
        script.onerror = () => {
          libraryPromise = null;
          reject(new Error("Không tải được thư viện so khớp khuôn mặt."));
        };
        document.head.appendChild(script);
      });
    }
    return libraryPromise;
  };

  const loadModels = async () => {
    await loadFaceLibrary();
    if (!modelsPromise) {
      modelsPromise = Promise.all([
        window.faceapi.nets.tinyFaceDetector.loadFromUri(modelUrl),
        window.faceapi.nets.faceLandmark68Net.loadFromUri(modelUrl),
        window.faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl),
      ]);
    }
    try {
      await modelsPromise;
    } catch (error) {
      modelsPromise = null;
      throw error;
    }
  };

  const loadReferenceDescriptor = async () => {
    const image = new Image();
    image.crossOrigin = "anonymous";
    image.referrerPolicy = "same-origin";
    image.src = referenceUrl;
    await image.decode();

    const result = await window.faceapi
      .detectSingleFace(image, new window.faceapi.TinyFaceDetectorOptions(detectionOptions))
      .withFaceLandmarks()
      .withFaceDescriptor();
    if (!result) {
      throw new Error("Không tìm thấy khuôn mặt trong ảnh CCCD. Hãy tải ảnh mặt trước rõ nét lên hồ sơ.");
    }
    return result.descriptor;
  };

  startButton.addEventListener("click", async () => {
    if (!consent.checked) {
      setStatus("Hãy xác nhận đồng ý xử lý khuôn mặt trên thiết bị trước khi mở camera.", "warning");
      consent.focus();
      return;
    }
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      setStatus("Trình duyệt này không hỗ trợ camera. Hãy dùng Chrome hoặc Edge mới trên localhost/HTTPS.", "error");
      return;
    }

    stopCamera();
    verifiedInput.value = "0";
    referenceDescriptor = null;
    startButton.disabled = true;
    setStatus("Đang tải mô hình nhận diện và kiểm tra ảnh CCCD...", "warning");

    try {
      await loadModels();
      referenceDescriptor = await loadReferenceDescriptor();
      cameraStream = await navigator.mediaDevices.getUserMedia({
        audio: false,
        video: { facingMode: "user", width: { ideal: 640 }, height: { ideal: 480 } },
      });
      video.srcObject = cameraStream;
      video.classList.remove("hidden");
      await video.play();
      scanButton.classList.remove("hidden");
      setStatus("Đưa mặt vào giữa khung hình, nhìn thẳng và bấm “Quét và so khớp”.", "warning");
    } catch (error) {
      stopCamera();
      console.error("[VietCar face verification]", error);
      if (error.name === "NotAllowedError" || error.name === "PermissionDeniedError") {
        setStatus("Bạn chưa cấp quyền camera. Hãy cho phép camera trên trình duyệt rồi thử lại.", "error");
      } else {
        setStatus(error.message || "Không thể khởi động xác minh khuôn mặt.", "error");
      }
    } finally {
      startButton.disabled = false;
    }
  });

  scanButton.addEventListener("click", async () => {
    if (!referenceDescriptor || !video.srcObject) {
      setStatus("Mở camera và nạp ảnh CCCD trước khi quét.", "error");
      return;
    }

    scanButton.disabled = true;
    setStatus("Đang so khớp khuôn mặt trên thiết bị...", "warning");
    try {
      const result = await window.faceapi
        .detectSingleFace(video, new window.faceapi.TinyFaceDetectorOptions(detectionOptions))
        .withFaceLandmarks()
        .withFaceDescriptor();
      if (!result) {
        setStatus("Chưa nhận diện được khuôn mặt. Hãy tăng ánh sáng và nhìn thẳng vào camera.", "error");
        return;
      }

      const distance = window.faceapi.euclideanDistance(referenceDescriptor, result.descriptor);
      if (distance > 0.6) {
        verifiedInput.value = "0";
        setStatus("Khuôn mặt chưa khớp với ảnh CCCD. Hãy thử lại trong nơi đủ sáng hoặc cập nhật ảnh CCCD rõ hơn.", "error");
        return;
      }

      verifiedInput.value = "1";
      referenceDescriptor = null;
      stopCamera();
      setStatus("Đã so khớp khuôn mặt. Bạn có thể tiếp tục gửi yêu cầu thuê xe.", "success");
    } catch (error) {
      console.error("[VietCar face verification]", error);
      setStatus(error.message || "Không thể hoàn tất so khớp khuôn mặt.", "error");
    } finally {
      scanButton.disabled = false;
    }
  });

  consent.addEventListener("change", () => {
    if (!consent.checked) {
      verifiedInput.value = "0";
      referenceDescriptor = null;
      stopCamera();
      setStatus("Bạn có thể chọn bỏ qua xác minh khuôn mặt và tiếp tục đặt xe.", "warning");
    }
  });

  skipVerification.addEventListener("change", () => {
    if (skipVerification.checked) {
      verifiedInput.value = "0";
      referenceDescriptor = null;
      stopCamera();
      setStatus("Đã chọn bỏ qua xác minh khuôn mặt. Bạn có thể tiếp tục đặt xe.", "success");
    } else {
      setStatus("Bạn có thể hoàn tất so khớp trên thiết bị hoặc chọn bỏ qua xác minh khuôn mặt.", "warning");
    }
  });

});
