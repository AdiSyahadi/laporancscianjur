<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyebaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2d6a4f;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon input,
        .input-icon select {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #2d6a4f;
        }

        .input-icon input:focus,
        .input-icon select:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 10px rgba(45, 106, 79, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        textarea {
            width: 100%;
            border-radius: 10px;
            border: 2px solid #e1e1e1;
            padding: 12px 15px;
            font-size: 16px;
            resize: vertical;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        textarea:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 10px rgba(45, 106, 79, 0.1);
        }

        .photo-options {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .photo-method-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .method-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #e1e1e1;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 14px;
            color: #666;
        }

        .method-btn.active {
            background: #2d6a4f;
            color: white;
            border-color: #2d6a4f;
        }

        .method-btn:hover {
            border-color: #2d6a4f;
        }

        .camera-section,
        .upload-section {
            display: none;
        }

        .camera-section.active,
        .upload-section.active {
            display: block;
        }

        video, img#preview {
            width: 100%;
            border-radius: 12px;
            margin-bottom: 12px;
            border: 2px solid #e1e1e1;
            max-height: 300px;
            object-fit: cover;
        }

        .upload-area {
            border: 2px dashed #2d6a4f;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8fff9;
        }

        .upload-area:hover {
            background: #e8f5e8;
            border-color: #1b4332;
        }

        .upload-area.dragover {
            background: #e8f5e8;
            border-color: #1b4332;
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 48px;
            color: #2d6a4f;
            margin-bottom: 15px;
        }

        .upload-text {
            color: #2d6a4f;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .upload-subtext {
            color: #666;
            font-size: 14px;
        }

        #fileInput {
            display: none;
        }

        button, select {
            margin-top: 10px;
            background: #2d6a4f;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        button:hover {
            background: #1b4332;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(45, 106, 79, 0.3);
        }

        .btn-home {
            display: inline-block;
            text-align: center;
            text-decoration: none;
            background: #6c757d;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            margin-top: 10px;
            width: 100%;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }

        .map {
            height: 300px;
            border-radius: 10px;
            margin-bottom: 10px;
            border: 2px solid #e1e1e1;
        }

        h5 {
            color: #2d6a4f;
            margin: 20px 0 10px 0;
            font-weight: 600;
        }

        .modal-success-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-success-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            position: relative;
        }

        .modal-success-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .modal-success-title {
            color: #2d6a4f;
            margin-bottom: 15px;
            font-size: 24px;
            font-weight: 600;
        }

        .modal-success-message {
            color: #666;
            margin-bottom: 25px;
            font-size: 16px;
        }

        .modal-success-actions {
            display: flex;
            gap: 15px;
        }

        .btn-success,
        .btn-secondary {
            flex: 1;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-success {
            background: #2d6a4f;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .preview-container {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .remove-photo {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .remove-photo:hover {
            background: #dc3545;
            transform: scale(1.1);
        }

        /* Custom Geocoder Input */
        .search-location {
            position: relative;
            margin-bottom: 10px;
        }

        .search-location input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            background: white;
            transition: all 0.3s ease;
        }

        .search-location i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #2d6a4f;
        }

        .search-location input:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 10px rgba(45, 106, 79, 0.1);
        }

        /* Loading indicator */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #2d6a4f;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
            vertical-align: middle;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Location tracking indicator */
        .location-tracking {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 5px;
            font-size: 14px;
            color: #2d6a4f;
        }

        .location-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #2d6a4f;
            border-radius: 50%;
            margin-right: 5px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Penyebaran</h1>

        <div id="successModal" class="modal-success-overlay" style="display: none;">
            <div class="modal-success-box">
                <button onclick="document.getElementById('successModal').style.display='none'" class="modal-success-close">&times;</button>
                <h3 class="modal-success-title">Berhasil!</h3>
                <p class="modal-success-message">Data berhasil disimpan!</p>
                <div class="modal-success-actions">
                    <a href="#" onclick="location.reload()" class="btn-success">Input lagi</a>
                    <a href="/" class="btn-secondary">Kembali</a>
                </div>
            </div>
        </div>

        <form id="tokoForm" method="POST" action="/penyebaran">
            @csrf
            <div class="form-group">
                <label for="tanggal_registrasi">Tanggal:</label>
                <div class="input-icon">
                    <input type="date" id="tanggal_registrasi" name="tanggal_registrasi" required>
                    <i class="fas fa-calendar"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="nama_cs">Nama CS:</label>
                <div class="input-icon">
                    <select id="nama_cs" name="nama_cs" required>
                        <option value="" disabled selected>Pilih Nama CS</option>
                        <option value="Topik">Topik</option>
                        <option value="Fauzan">Fauzan</option>
                        <option value="Nandi">Nandi</option>
                        <option value="Reza">Reza</option>
                    </select>
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="nomor_kencleng">Nomor Kencleng:</label>
                <div class="input-icon">
                    <input type="text" id="nomor_kencleng" name="nomor_kencleng" placeholder="Masukkan nomor kencleng" required>
                    <i class="fas fa-coins"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="nama_toko">Nama Toko:</label>
                <div class="input-icon">
                    <input type="text" id="nama_toko" name="nama_toko" placeholder="Masukkan nama toko" required>
                    <i class="fas fa-store"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="nama_donatur">Nama Pemilik:</label>
                <div class="input-icon">
                    <input type="text" id="nama_donatur" name="nama_donatur" placeholder="Masukkan nama pemilik" required>
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP:</label>
                <div class="input-icon">
                    <input type="text" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" required>
                    <i class="fas fa-phone"></i>
                </div>
            </div>

            <h5>Foto Toko</h5>
            <div class="photo-options">
                <div class="photo-method-buttons">
                    <button type="button" class="method-btn active" onclick="switchPhotoMethod('camera')">
                        <i class="fas fa-camera"></i><br>Ambil Foto
                    </button>
                    <button type="button" class="method-btn" onclick="switchPhotoMethod('upload')">
                        <i class="fas fa-upload"></i><br>Upload Foto
                    </button>
                </div>

                <div class="camera-section active">
                    <select id="cameraSelect">
                        <option disabled selected>Pilih Kamera...</option>
                    </select>
                    <video id="video" autoplay playsinline></video>
                    <button type="button" id="captureBtn" onclick="captureOrRetake()">📷 Ambil Foto</button>
                </div>

                <div class="upload-section">
                    <div class="upload-area" onclick="document.getElementById('fileInput').click()" 
                         ondrop="handleDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">Klik untuk pilih foto atau drag & drop</div>
                        <div class="upload-subtext">Format: JPG, PNG, max 5MB</div>
                    </div>
                    <input type="file" id="fileInput" accept="image/*" onchange="handleFileSelect(event)">
                </div>

                <div class="preview-container" style="display: none;">
                    <img id="preview" src="" alt="Preview Foto">
                    <button type="button" class="remove-photo" onclick="removePhoto()">×</button>
                </div>
            </div>

            <input type="hidden" name="foto_base64" id="foto_base64">

            <h5>STATUS</h5>
            <div class="form-group">
                <div class="input-icon">
                    <select id="status" name="status" required>
                        <option value="" disabled selected>Pilih Status</option>
                        <option value="Di tolak">Di tolak</option>
                        <option value="Di terima">Di terima</option>
                    </select>
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Tambahkan keterangan..."></textarea>
            </div>

            <!-- Kolom pencarian alamat -->
            <div class="form-group">
                <label for="search-address">Cari Alamat:</label>
                <div class="search-location">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-address" placeholder="Ketik alamat untuk mencari..." autocomplete="off">
                    <span id="loadingIndicator" class="loading" style="display: none;"></span>
                </div>
                <button type="button" id="useCurrentLocation" style="font-size:14px; padding:8px; margin-top:5px; width:auto;">
                    📍 Gunakan Lokasi Saya
                </button>
            </div>

            <!-- Peta -->
            <div class="form-group">
                <label for="alamat">Lokasi di Peta:</label>
                <div id="map" class="map"></div>
                <div id="locationStatus" class="location-tracking" style="display: none;">
                    <div class="location-dot"></div>
                    <span>Menelusuri lokasi Anda...</span>
                </div>
            </div>

            <!-- Input alamat otomatis -->
            <div class="form-group">
                <div class="input-icon">
                    <input type="text" id="alamat" name="alamat" placeholder="Alamat akan otomatis terisi" readonly>
                    <i class="fas fa-map-marker-alt"></i>
                </div>
            </div>

            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <button type="submit">Simpan Data</button>
            <a href="/" class="btn-home">Kembali</a>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Variabel global
        let map, marker, userMarker;
        const video = document.getElementById('video');
        const preview = document.getElementById('preview');
        const canvas = document.createElement('canvas');
        const imageData = document.getElementById('foto_base64');
        const cameraSelect = document.getElementById('cameraSelect');
        const captureBtn = document.getElementById('captureBtn');
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.querySelector('.preview-container');
        const searchInput = document.getElementById('search-address');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const locationStatus = document.getElementById('locationStatus');
        const useCurrentLocationBtn = document.getElementById('useCurrentLocation');

        let stream = null;
        let isPreview = false;
        let currentMethod = 'camera';
        let searchTimeout = null;
        let lastSearchQuery = '';
        let locationWatchId = null;
        let isLocationTracingActive = false;
        let isSearchModeActive = false;

        // Koordinat pusat Indonesia dan batas wilayah
        const INDONESIA_CENTER = [-2.5489, 118.0149];
        const INDONESIA_BOUNDS = [
            [-10.0, 95.0],
            [6.0, 141.0]
        ];

        // Ikon marker user
        const userIcon = L.divIcon({
            html: `<div style="
                width: 20px; 
                height: 20px; 
                background-color: #2d6a4f; 
                border: 3px solid white; 
                border-radius: 50%; 
                box-shadow: 0 0 10px rgba(0,0,0,0.3);
                transform: translate(-50%, -50%);
            "></div>`,
            className: 'user-location-marker',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', async () => {
            await initCameraDefault();
            initMap();
            populateCameraOptions();

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_registrasi').value = today;

            // Event listener pencarian
            searchInput.addEventListener('input', function(e) {
                const query = this.value.trim();

                // Hentikan pelacakan saat pencarian
                if (locationWatchId && !isSearchModeActive) {
                    navigator.geolocation.clearWatch(locationWatchId);
                    locationWatchId = null;
                    isLocationTracingActive = false;
                    locationStatus.style.display = 'none';
                }

                isSearchModeActive = true;

                if (searchTimeout) clearTimeout(searchTimeout);
                if (!query || query.length < 3) return;
                if (query === lastSearchQuery) return;

                loadingIndicator.style.display = 'inline-block';
                
                searchTimeout = setTimeout(() => {
                    cariAlamatOtomoatis(query);
                }, 500);
            });

            // Saat keluar dari input
            searchInput.addEventListener('blur', function() {
                setTimeout(() => {
                    isSearchModeActive = false;
                }, 100);
            });

            // Tombol "Gunakan Lokasi Saya"
            useCurrentLocationBtn.addEventListener('click', () => {
                isSearchModeActive = false;
                startLocationTracking();
            });

            // Mulai pelacakan awal
            startLocationTracking();
        });

        function startLocationTracking() {
            if (locationWatchId) return; // Jangan duplikasi

            if (navigator.geolocation) {
                locationStatus.style.display = 'flex';
                isLocationTracingActive = true;

                navigator.geolocation.getCurrentPosition(
                    successPosition,
                    errorPosition,
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );

                locationWatchId = navigator.geolocation.watchPosition(
                    successPosition,
                    errorPosition,
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            } else {
                locationStatus.style.display = 'none';
            }
        }

        function successPosition(position) {
            const { latitude, longitude } = position.coords;
            
            if (!isValidIndonesianLocation(latitude, longitude)) {
                locationStatus.innerHTML = '<span>Lokasi di luar Indonesia</span>';
                setTimeout(() => locationStatus.style.display = 'none', 3000);
                return;
            }

            // Jangan update jika sedang mencari atau sudah ada marker
            if (isSearchModeActive || marker) {
                return;
            }

            if (userMarker) map.removeLayer(userMarker);
            userMarker = L.marker([latitude, longitude], { icon: userIcon }).addTo(map);

            if (!marker) {
                map.setView([latitude, longitude], 15);
            }

            document.getElementById('latitude').value = latitude;
            document.getElementById('longitude').value = longitude;
            getReverseGeocode(latitude, longitude);
        }

        function errorPosition(error) {
            locationStatus.style.display = 'none';
            console.log('Error lokasi:', error.message);
        }

        async function getReverseGeocode(lat, lng) {
            if (isSearchModeActive || marker) return;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&countrycodes=id`);
                const data = await response.json();
                if (data.display_name) {
                    document.getElementById('alamat').value = data.display_name;
                }
            } catch (err) {
                console.error('Gagal reverse geocode:', err);
            }
        }

        async function cariAlamatOtomoatis(query) {
            if (!query || query.length < 3) {
                loadingIndicator.style.display = 'none';
                return;
            }

            lastSearchQuery = query;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1&countrycodes=id&viewbox=${INDONESIA_BOUNDS[0][1]},${INDONESIA_BOUNDS[0][0]},${INDONESIA_BOUNDS[1][1]},${INDONESIA_BOUNDS[1][0]}&bounded=1`);
                const data = await response.json();

                if (data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lng = parseFloat(data[0].lon);
                    const address = data[0].display_name;

                    if (isValidIndonesianLocation(lat, lng)) {
                        if (marker) map.removeLayer(marker);
                        if (userMarker) {
                            map.removeLayer(userMarker);
                            userMarker = null;
                        }

                        marker = L.marker([lat, lng]).addTo(map);
                        map.setView([lat, lng], 15);

                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;
                        document.getElementById('alamat').value = address;
                        searchInput.value = address;
                    }
                }
            } catch (err) {
                console.error('Gagal cari alamat:', err);
            } finally {
                loadingIndicator.style.display = 'none';
            }
        }

        function isValidIndonesianLocation(lat, lng) {
            return lat >= INDONESIA_BOUNDS[0][0] && lat <= INDONESIA_BOUNDS[1][0] &&
                   lng >= INDONESIA_BOUNDS[0][1] && lng <= INDONESIA_BOUNDS[1][1];
        }

        function initMap() {
            map = L.map('map', {
                maxBounds: L.latLngBounds(
                    L.latLng(INDONESIA_BOUNDS[0][0], INDONESIA_BOUNDS[0][1]),
                    L.latLng(INDONESIA_BOUNDS[1][0], INDONESIA_BOUNDS[1][1])
                ),
                maxBoundsViscosity: 1.0
            }).setView(INDONESIA_CENTER, 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 18,
                minZoom: 5
            }).addTo(map);

            map.on('click', function(e) {
                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                if (isValidIndonesianLocation(lat, lng)) {
                    if (marker) map.removeLayer(marker);
                    if (userMarker) {
                        map.removeLayer(userMarker);
                        userMarker = null;
                    }

                    marker = L.marker([lat, lng]).addTo(map);
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&countrycodes=id`)
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('alamat').value = data.display_name || `${lat}, ${lng}`;
                            searchInput.value = data.display_name || '';
                        })
                        .catch(() => {
                            document.getElementById('alamat').value = `${lat}, ${lng}`;
                        });
                } else {
                    alert('Lokasi hanya dapat dipilih di wilayah Indonesia.');
                }
            });
        }

        // Kamera & Foto (tetap sama)
        async function initCameraDefault() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
                video.srcObject = stream;
            } catch (err) {
                console.error("Gagal akses kamera:", err);
            }
        }

        async function populateCameraOptions() {
            try {
                const devices = await navigator.mediaDevices.enumerateDevices();
                const videoDevices = devices.filter(d => d.kind === 'videoinput');
                cameraSelect.innerHTML = '<option disabled selected>Pilih Kamera...</option>';
                videoDevices.forEach((d, i) => {
                    const opt = document.createElement('option');
                    opt.value = d.deviceId;
                    opt.text = d.label.includes('back') ? 'Kamera Belakang' : d.label.includes('front') ? 'Kamera Depan' : `Kamera ${i+1}`;
                    cameraSelect.appendChild(opt);
                });
            } catch (err) {
                console.error("Gagal deteksi kamera:", err);
            }
        }

        cameraSelect.addEventListener('change', async () => {
            const id = cameraSelect.value;
            if (id && stream) {
                stream.getTracks().forEach(t => t.stop());
                stream = await navigator.mediaDevices.getUserMedia({ video: { deviceId: { exact: id } }, audio: false });
                video.srcObject = stream;
            }
        });

        function switchPhotoMethod(method) {
            currentMethod = method;
            document.querySelectorAll('.method-btn').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
            document.querySelector('.camera-section').classList.toggle('active', method === 'camera');
            document.querySelector('.upload-section').classList.toggle('active', method === 'upload');
            resetPhotoPreview();
            if (method === 'upload' && stream) {
                stream.getTracks().forEach(t => t.stop());
            } else if (method === 'camera') {
                initCameraDefault();
            }
        }

        function captureOrRetake() {
            if (!isPreview) {
                if (!video.videoWidth) return alert("Kamera belum siap.");
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                showPreview(canvas.toDataURL('image/jpeg', 0.8));
            } else {
                resetPhotoPreview();
                initCameraDefault();
            }
        }

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (file && file.size <= 5 * 1024 * 1024) {
                const r = new FileReader();
                r.onload = () => showPreview(r.result);
                r.readAsDataURL(file);
            } else {
                alert('File terlalu besar! Maks 5MB.');
            }
        }

        function handleDragOver(e) { e.preventDefault(); e.target.classList.add('dragover'); }
        function handleDragLeave(e) { e.target.classList.remove('dragover'); }
        function handleDrop(e) { e.preventDefault(); e.target.classList.remove('dragover'); const f = e.dataTransfer.files[0]; if (f) handleFileSelect({ target: { files: [f] } }); }

        function showPreview(dataURL) {
            imageData.value = dataURL;
            preview.src = dataURL;
            previewContainer.style.display = 'block';
            if (currentMethod === 'camera') {
                video.style.display = 'none';
                captureBtn.innerText = "🔄 Ulangi Foto";
                isPreview = true;
                stream.getTracks().forEach(t => t.stop());
            }
        }

        function removePhoto() {
            resetPhotoPreview();
            fileInput.value = '';
            if (currentMethod === 'camera') initCameraDefault();
        }

        function resetPhotoPreview() {
            imageData.value = '';
            preview.src = '';
            previewContainer.style.display = 'none';
            if (currentMethod === 'camera') {
                video.style.display = 'block';
                captureBtn.innerText = "📷 Ambil Foto";
                isPreview = false;
            }
        }

         document.getElementById('tokoForm').addEventListener('submit', async function(e) {
            e.preventDefault(); // cegah reload

            // Validasi
            if (!imageData.value) {
                alert('Silakan ambil atau upload foto!');
                return;
            }
            if (!document.getElementById('latitude').value) {
                alert('Silakan pilih lokasi di peta!');
                return;
            }
            const lat = parseFloat(document.getElementById('latitude').value);
            const lng = parseFloat(document.getElementById('longitude').value);
            if (!isValidIndonesianLocation(lat, lng)) {
                alert('Lokasi harus di wilayah Indonesia.');
                return;
            }

            // Kirim data via AJAX
            const form = e.target;
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                });

                if (response.ok) {
                    document.getElementById('successModal').style.display = 'flex';
                    form.reset();
                } else {
                    alert("Gagal simpan data!");
                }
            } catch (err) {
                console.error("Error submit:", err);
                alert("Terjadi error, coba lagi!");
            }
        });


        // Cleanup
        window.addEventListener('beforeunload', function() {
            if (locationWatchId) {
                navigator.geolocation.clearWatch(locationWatchId);
            }
            if (stream) {
                stream.getTracks().forEach(t => t.stop());
            }
        });
    </script>
</body>
</html>