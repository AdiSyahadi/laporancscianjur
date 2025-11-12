<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Upload Foto</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #e0f7e9, #ffffff);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      margin: 0;
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }

    .glass {
      width: 100%;
      max-width: 430px;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 20px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    h2 {
      margin-top: 0;
      color: #1b4332;
    }

    video, img {
      width: 100%;
      border-radius: 12px;
      margin-bottom: 12px;
      border: 1px solid rgba(0, 0, 0, 0.1);
    }

    button, select {
      margin-top: 10px;
      background: #2d6a4f;
      color: white;
      padding: 10px;
      border-radius: 10px;
      border: none;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #1b4332;
    }

    select {
      background-color: #ffffff;
      color: #2d6a4f;
      font-weight: bold;
    }

    input[type="hidden"] {
      display: none;
    }
  </style>
</head>
<body>
  <div class="glass">
    <h2>Ambil Foto</h2>

    <select id="cameraSelect">
      <option disabled selected>Pilih Kamera...</option>
    </select>

    <video id="video" autoplay playsinline muted></video>
    <img id="preview" alt="Hasil Foto" style="display: none;" />

    <form method="POST" action="{{ route('absensi.foto.submit', $absensi->id) }}" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="image" id="imageData" />
      <button type="button" onclick="capture()">Ambil Foto</button>
      <button type="submit">Kirim</button>
    </form>
  </div>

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
