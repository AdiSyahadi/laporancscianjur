<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669"/>
    <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <title>Absen CS</title>
    <link rel="stylesheet" href="{{ asset('css/styles17.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('css/absen/absen1.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

</head>
<body>
<div class="app-container">
    <div class="absen-header">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <div>
        <p class="greeting">FORM ABSENSI</p>
        <h1 class="location" style="font-size: 1.25rem; margin: 0;">Kehadiran Customer Service</h1>
      </div>
    </div>

    @if (session('success'))
      <div class="success-alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <div class="absen-form">
    <form method="POST" action="{{ route('absen.store') }}" enctype="multipart/form-data">
        @csrf

        <label for="nama_cs"><i class="bi bi-person-badge-fill"></i> Nama CS</label>
        <select name="nama_cs" required>
            <option value="" disabled selected>Pilih Nama</option>
            @foreach($nama_cs as $nama)
                <option value="{{ $nama }}">{{ $nama }}</option>
            @endforeach
        </select>



        <label for="status_kehadiran"><i class="bi bi-calendar-check-fill"></i> Status Kehadiran</label>
        <select name="status_kehadiran" required>
            <option value="HadirWFO">Hadir WFO</option>
            <option value="HadirWFH">Hadir WFH</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Dinas Luar">Dinas Luar</option>
        </select>

        <label for="tanggal"><i class="bi bi-calendar3"></i> Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" required>

        <label for="jam"><i class="bi bi-clock-fill"></i> Jam</label>
        <input type="time" name="jam" id="jam" required>

        <label for="tipe_absen"><i class="bi bi-door-open-fill"></i> Tipe Absen</label>
        <select name="tipe_absen" required>
            <option value="Masuk">Masuk</option>
            <option value="Pulang">Pulang</option>
        </select>

        <label for="cameraSelect"><i class="bi bi-camera-video-fill"></i> Pilih Kamera</label>
        <select id="cameraSelect" onchange="switchCamera(this.value)">
            <option value="user">Depan</option>
            <option value="environment" selected>Belakang</option>
        </select>

        <label for="foto"><i class="bi bi-camera-fill"></i> Ambil Foto</label>
        <video id="video" autoplay playsinline></video>
        <canvas id="canvas"></canvas>
        <input type="hidden" name="foto_base64" id="foto_base64">
        <button type="button" class="btn-photo" onclick="takePhoto()">
          <i class="bi bi-camera"></i> Ambil Foto
        </button>
        <img id="preview" src="" alt="Preview Foto" style="display: none;">

        <label><i class="bi bi-geo-alt-fill"></i> Lokasi GPS</label>
        <div id="map">
            <div class="map-loading">
                <i class="bi bi-geo-alt-fill" style="font-size: 1.5rem;"></i>
                <span>Memuat peta...</span>
            </div>
        </div>

        <input type="hidden" id="lokasi" name="lokasi">

        <label for="lokasi_nama"><i class="bi bi-geo-alt-fill"></i> Nama Lokasi</label>
        <input type="text" id="lokasi_nama" name="lokasi_nama" readonly>

        <label for="keterangan"><i class="bi bi-chat-left-text-fill"></i> Keterangan</label>
        <textarea name="keterangan" rows="3"></textarea>

        <button type="submit" class="btn-submit">
          <i class="bi bi-check-circle-fill"></i> Kirim Absen
        </button>
    </form>
    </div>
</div>

<script>
  if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/sw.js").then(
      (registration) => console.log("Service worker registered:", registration),
      (error) => console.error("Service worker registration failed:", error)
    );
  }
</script>

<script src="{{ asset('js/absen/absen1.js') }}"></script>
</body>
</html>
