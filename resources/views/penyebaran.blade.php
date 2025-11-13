<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="#059669">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>Form Penyebaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/penyebaran/style.css') }}">
</head>
<body>
    <div class="app-container">
        <div class="header">
            <a href="{{ url('/') }}" class="back-button">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1>Form Penyebaran</h1>
            <div class="header-spacer"></div>
        </div>

        @if(session('success'))
        <div class="success-alert">
            <div class="success-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="success-content">
                <div class="success-title">Berhasil!</div>
                <div class="success-message">{{ session('success') }}</div>
            </div>
        </div>
        @endif

        <div class="form-container">
        <form id="tokoForm" method="POST" action="/penyebaran">
            @csrf
            <div class="form-group">
                <label for="tanggal_registrasi">
                    <i class="bi bi-calendar-event"></i>
                    Tanggal
                </label>
                <input type="date" id="tanggal_registrasi" name="tanggal_registrasi" required>
            </div>

            <div class="form-group">
                <label for="nama_cs">
                    <i class="bi bi-person"></i>
                    Nama CS
                </label>
                <select id="nama_cs" name="nama_cs" required>
                    <option value="" disabled selected>Pilih Nama CS</option>
                    <option value="Topik">Topik</option>
                    <option value="Fauzan">Fauzan</option>
                    <option value="Nandi">Nandi</option>
                    <option value="Reza">Reza</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nomor_kencleng">
                    <i class="bi bi-upc-scan"></i>
                    Nomor Kencleng
                </label>
                <input type="text" id="nomor_kencleng" name="nomor_kencleng" placeholder="Contoh: KNC001" required>
            </div>

            <div class="form-group">
                <label for="nama_toko">
                    <i class="bi bi-shop"></i>
                    Nama Toko
                </label>
                <input type="text" id="nama_toko" name="nama_toko" placeholder="Contoh: Toko Berkah" required>
            </div>

            <div class="form-group">
                <label for="nama_donatur">
                    <i class="bi bi-person-badge"></i>
                    Nama Pemilik
                </label>
                <input type="text" id="nama_donatur" name="nama_donatur" placeholder="Contoh: Ahmad Ridwan" required>
            </div>

            <div class="form-group">
                <label for="no_hp">
                    <i class="bi bi-phone"></i>
                    No. HP
                </label>
                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
            </div>

            <h5><i class="bi bi-camera"></i> Foto Toko</h5>
            <div class="photo-options">
                <div class="photo-method-buttons">
                    <button type="button" class="method-btn active" onclick="switchPhotoMethod('camera')">
                        <i class="bi bi-camera-fill"></i>
                        <span>Ambil Foto</span>
                    </button>
                    <button type="button" class="method-btn" onclick="switchPhotoMethod('upload')">
                        <i class="bi bi-upload"></i>
                        <span>Upload Foto</span>
                    </button>
                </div>

                <div class="camera-section active">
                    <select id="cameraSelect">
                        <option disabled selected>Pilih Kamera...</option>
                    </select>
                    <video id="video" autoplay playsinline></video>
                    <button type="button" id="captureBtn" onclick="captureOrRetake()">
                        <i class="bi bi-camera"></i> Ambil Foto
                    </button>
                </div>

                <div class="upload-section">
                    <div class="upload-area" onclick="document.getElementById('fileInput').click()" 
                         ondrop="handleDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                        <div class="upload-icon">
                            <i class="bi bi-cloud-upload"></i>
                        </div>
                        <div class="upload-text">Klik untuk pilih foto atau drag & drop</div>
                        <div class="upload-subtext">Format: JPG, PNG, max 5MB</div>
                    </div>
                    <input type="file" id="fileInput" accept="image/*" onchange="handleFileSelect(event)">
                </div>

                <div class="preview-container hidden">
                    <img id="preview" src="" alt="Preview Foto">
                    <button type="button" class="remove-photo" onclick="removePhoto()">×</button>
                </div>
            </div>

            <input type="hidden" name="foto_base64" id="foto_base64">

            <h5><i class="bi bi-check-circle"></i> Status</h5>
            <div class="form-group">
                <select id="status" name="status" required>
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="Di tolak">Di tolak</option>
                    <option value="Di terima">Di terima</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">
                    <i class="bi bi-card-text"></i>
                    Keterangan
                </label>
                <textarea name="keterangan" rows="3" placeholder="Tambahkan keterangan..."></textarea>
            </div>

            <h5><i class="bi bi-geo-alt"></i> Lokasi</h5>
            <div class="form-group">
                <label for="search-address">Cari Alamat</label>
                <div class="search-location">
                    <i class="bi bi-search"></i>
                    <input type="text" id="search-address" placeholder="Ketik alamat untuk mencari..." autocomplete="off">
                    <span id="loadingIndicator" class="loading hidden"></span>
                </div>
                <button type="button" id="useCurrentLocation">
                    <i class="bi bi-geo-alt-fill"></i> Gunakan Lokasi Saya
                </button>
            </div>

            <div class="form-group">
                <label for="alamat">Lokasi di Peta</label>
                <div id="map" class="map"></div>
                <div id="locationStatus" class="location-tracking hidden">
                    <div class="location-dot"></div>
                    <span>Menelusuri lokasi Anda...</span>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">
                    <i class="bi bi-map"></i>
                    Alamat
                </label>
                <input type="text" id="alamat" name="alamat" placeholder="Alamat akan otomatis terisi" readonly>
            </div>

            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <button type="submit" class="btn-submit">
                <i class="bi bi-check-circle"></i>
                Simpan Data
            </button>
        </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Service Worker Registration
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ asset('sw.js') }}').then(registration => {
                console.log('Service Worker registered');
            }).catch(error => {
                console.log('Service Worker registration failed:', error);
            });
        }
    </script>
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
                const ctx = canvas.getContext('2d');
                // Flip canvas to correct mirror effect
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(video, 0, 0);
                // Reset transform
                ctx.setTransform(1, 0, 0, 1, 0, 0);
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
            previewContainer.classList.remove('hidden');
            if (currentMethod === 'camera') {
                video.classList.add('hidden');
                captureBtn.innerHTML = "<i class='bi bi-arrow-clockwise'></i> Ulangi Foto";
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
            previewContainer.classList.add('hidden');
            if (currentMethod === 'camera') {
                video.classList.remove('hidden');
                captureBtn.innerHTML = "<i class='bi bi-camera'></i> Ambil Foto";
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