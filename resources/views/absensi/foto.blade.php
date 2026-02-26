<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="theme-color" content="#059669"/>
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <title>Upload Foto</title>
  <link rel="stylesheet" href="{{ asset('css/styles17.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f5f7fa; }
    
    .foto-header { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    
    .foto-header a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    
    .foto-container { 
      background: white; 
      padding: 1.5rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      text-align: center;
    }

    video, #preview {
      width: 100%;
      border-radius: 12px;
      margin: 0.75rem 0;
      border: 2px solid #e2e8f0;
      transform: scaleX(-1);
    }

    select {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.95rem;
      background: white;
      appearance: none;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 0.75rem center;
      background-repeat: no-repeat;
      background-size: 1rem;
      padding-right: 2.5rem;
      margin-bottom: 1rem;
    }

    select:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
    }

    .btn-capture, .btn-submit {
      width: 100%;
      background: #059669;
      color: white;
      padding: 0.875rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.95rem;
    }

    .btn-capture:active, .btn-submit:active {
      transform: scale(0.98);
    }
  </style>
</head>
<body>
  <div class="app-container">
    <div class="foto-header">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <div>
        <p class="greeting">UPLOAD FOTO</p>
        <h1 class="location" style="font-size: 1.25rem; margin: 0;">Foto Absensi</h1>
      </div>
    </div>

    <div class="foto-container">

    <select id="cameraSelect">
      <option disabled selected><i class="bi bi-camera-video"></i> Pilih Kamera...</option>
    </select>

    <video id="video" autoplay playsinline muted></video>
    <img id="preview" alt="Hasil Foto" style="display: none;" />

    <form method="POST" action="{{ route('absensi.foto.submit', $absensi->id) }}" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="image" id="imageData" />
      <button type="button" class="btn-capture" onclick="capture()">
        <i class="bi bi-camera-fill"></i> Ambil Foto
      </button>
      <button type="submit" class="btn-submit">
        <i class="bi bi-check-circle-fill"></i> Kirim
      </button>
    </form>
    </div>
  </div>

  <script src="{{ asset('sw.js') }}"></script>
  <script>
    if ("serviceWorker" in navigator) {
      navigator.serviceWorker.register("/sw.js").then(
        (registration) => console.log("Service worker registered:", registration),
        (error) => console.error("Service worker registration failed:", error)
      );
    }
  </script>

  <script>
  const video = document.getElementById('video');
  const preview = document.getElementById('preview');
  const canvas = document.createElement('canvas');
  const imageData = document.getElementById('imageData');
  const cameraSelect = document.getElementById('cameraSelect');

  let stream = null;

  // Inisialisasi saat halaman siap
  document.addEventListener('DOMContentLoaded', async () => {
    await initCameraDefault(); // Langsung nyalakan kamera default
    getLocation();             // Ambil lokasi tanpa mengganggu kamera
    populateCameraOptions();   // Ambil daftar kamera
  });

  // Fungsi untuk nyalakan kamera default (menggunakan kamera belakang jika ada)
  async function initCameraDefault() {
    try {
      stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment' },
        audio: false
      });
      video.srcObject = stream;
    } catch (err) {
      alert("Gagal mengakses kamera default.");
      console.error(err);
    }
  }

  // Ambil lokasi tanpa mematikan kamera
  function getLocation() {
    if (!("geolocation" in navigator)) {
      console.warn("Browser tidak mendukung geolocation.");
      return;
    }

    navigator.geolocation.getCurrentPosition(
      pos => console.log("Lokasi diperoleh:", pos.coords),
      err => console.warn("Gagal mengambil lokasi:", err.message)
    );
  }

  // Ambil dan tampilkan daftar kamera ke <select>
  async function populateCameraOptions() {
    try {
      const devices = await navigator.mediaDevices.enumerateDevices();
      const videoDevices = devices.filter(device => device.kind === 'videoinput');

      cameraSelect.innerHTML = '<option disabled selected>Pilih Kamera...</option>';
      videoDevices.forEach((device, index) => {
        const option = document.createElement('option');
        option.value = device.deviceId;

        const label = device.label.toLowerCase();
        if (label.includes('front')) {
          option.text = 'Kamera Depan';
        } else if (label.includes('back') || label.includes('rear')) {
          option.text = 'Kamera Belakang';
        } else {
          option.text = `Kamera ${index + 1}`;
        }

        cameraSelect.appendChild(option);
      });
    } catch (err) {
      console.error("Gagal mendapatkan daftar kamera:", err);
    }
  }

  // Ganti kamera saat user memilih dari <select>
  cameraSelect.addEventListener('change', async () => {
    const deviceId = cameraSelect.value;
    if (deviceId) {
      await switchCamera(deviceId);
    }
  });

  // Ganti kamera berdasarkan deviceId
  async function switchCamera(deviceId) {
    if (stream) {
      stream.getTracks().forEach(track => track.stop());
    }

    try {
      stream = await navigator.mediaDevices.getUserMedia({
        video: { deviceId: { exact: deviceId } },
        audio: false
      });
      video.srcObject = stream;
    } catch (err) {
      alert("Tidak bisa mengganti kamera.");
      console.error(err);
    }
  }

  // Fungsi untuk menangkap gambar dari video
  function capture() {
    if (!video || video.videoWidth === 0 || video.videoHeight === 0) {
      alert("Kamera belum siap. Silakan tunggu sebentar.");
      return;
    }

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    
    // Flip horizontal untuk hasil foto normal
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0);

    const dataURL = canvas.toDataURL('image/png');
    imageData.value = dataURL;

    preview.src = dataURL;
    preview.style.display = 'block';
    video.style.display = 'none';

    // Matikan kamera setelah foto diambil
    if (stream) {
      stream.getTracks().forEach(track => track.stop());
    }

    alert("Foto berhasil diambil!");
  }
</script>

</body>
</html>
