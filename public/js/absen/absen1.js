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
