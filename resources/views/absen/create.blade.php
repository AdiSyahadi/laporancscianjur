<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669"/>
    <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <title>Absen CS</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
   <style>
    body { background: #f5f7fa; }
    
    .absen-header { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    
    .absen-header a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    
    .absen-form { 
      background: white; 
      padding: 1.5rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      max-width: 100%;
      margin: 0 auto;
    }
    
    .absen-form label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      color: #2d3748;
      margin: 1rem 0 0.5rem 0;
      font-size: 0.9rem;
    }
    
    .absen-form label i { color: #059669; }
    
    .absen-form input,
    .absen-form select,
    .absen-form textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.95rem;
      background: white;
    }
    
    .absen-form input:focus,
    .absen-form select:focus,
    .absen-form textarea:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
    }
    
    .absen-form select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 0.75rem center;
      background-repeat: no-repeat;
      background-size: 1rem;
      padding-right: 2.5rem;
    }

    video, #preview {
        width: 100%;
        border-radius: 12px;
        margin-top: 0.5rem;
        border: 2px solid #e2e8f0;
        transform: scaleX(-1);
    }

    #map {
        width: 100%;
        height: 300px;
        min-height: 300px;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        position: relative;
    }

    .map-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #64748b;
        font-size: 0.875rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-photo {
      width: 100%;
      background: #059669;
      color: white;
      padding: 0.75rem;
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

    .btn-submit {
      width: 100%;
      background: #059669;
      color: white;
      padding: 0.875rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.95rem;
    }

    .btn-photo:active, .btn-submit:active {
      transform: scale(0.98);
    }

    .success-alert {
      background: #d1fae5;
      color: #065f46;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border-left: 4px solid #059669;
    }

    canvas { display: none; }
</style>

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

<script>
    let currentStream;

    async function switchCamera(facingMode) {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
        }

        try {
            const constraints = { video: { facingMode } };
            const stream = await navigator.mediaDevices.getUserMedia(constraints);
            const video = document.getElementById('video');
            video.srcObject = stream;
            currentStream = stream;
        } catch (error) {
            alert("Tidak bisa mengakses kamera: " + error);
        }
    }

    function takePhoto() {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const preview = document.getElementById('preview');
        const fotoBase64 = document.getElementById('foto_base64');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        
        // Langsung draw tanpa flip karena video sudah di-flip dengan CSS
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        const dataUrl = canvas.toDataURL('image/jpeg');
        fotoBase64.value = dataUrl;
        preview.src = dataUrl;
        preview.style.display = 'block';
    }

    document.addEventListener("DOMContentLoaded", function () {
        const jamInput = document.getElementById('jam');
        const tanggalInput = document.getElementById('tanggal');

        // Set jam otomatis
        const now = new Date();
        jamInput.value = now.toTimeString().slice(0, 5);
        tanggalInput.value = now.toISOString().slice(0, 10);

        switchCamera('environment');

        // Lokasi GPS & Map
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                document.getElementById('lokasi').value = `${lat},${lon}`;

                // Hapus loading indicator
                const mapContainer = document.getElementById('map');
                const loadingEl = mapContainer.querySelector('.map-loading');
                if (loadingEl) loadingEl.remove();

                // Fix Leaflet marker icons path
                delete L.Icon.Default.prototype._getIconUrl;
                L.Icon.Default.mergeOptions({
                    iconRetinaUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                    iconUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon.png',
                    shadowUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-shadow.png'
                });

                // Inisialisasi map
                const map = L.map('map').setView([lat, lon], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Tambah marker dengan icon custom
                L.marker([lat, lon]).addTo(map)
                  .bindPopup('<strong>Lokasi Anda</strong>')
                  .openPopup();

                // Force map resize setelah loading
                setTimeout(() => map.invalidateSize(), 100);

                // Reverse geocoding untuk nama lokasi (via proxy untuk avoid CORS)
                fetch(`/geocode-reverse?lat=${lat}&lon=${lon}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('lokasi_nama').value = data.display_name || 'Alamat tidak ditemukan';
                    })
                    .catch(() => {
                        document.getElementById('lokasi_nama').value = 'Gagal memuat alamat';
                    });
            }, err => {
                // Error handling visual untuk map
                const mapContainer = document.getElementById('map');
                mapContainer.innerHTML = `
                    <div class="map-loading">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem; color: #dc2626;"></i>
                        <span style="color: #dc2626;">Gagal mendapatkan lokasi</span>
                        <small style="color: #64748b; font-size: 0.75rem;">${err.message}</small>
                    </div>
                `;
                document.getElementById('lokasi_nama').value = 'Lokasi tidak tersedia';
            });
        } else {
            const mapContainer = document.getElementById('map');
            mapContainer.innerHTML = `
                <div class="map-loading">
                    <i class="bi bi-x-circle-fill" style="font-size: 1.5rem; color: #dc2626;"></i>
                    <span style="color: #dc2626;">Geolocation tidak didukung</span>
                </div>
            `;
            document.getElementById('lokasi_nama').value = 'Browser tidak mendukung GPS';
        }
    });
</script>
</body>
</html>
