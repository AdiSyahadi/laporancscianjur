<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absen CS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
   <style>
    /* Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f4f9;
        color: #333;
        font-size: 16px;
        line-height: 1.6;
        width: 100vw;
        overflow-x: hidden;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 100%;
        max-width: 450px;
        background-color: #fff;
        margin: 20px auto;
        padding: 20px 20px;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.8s ease-out;
    }

    h2, h1 {
        text-align: center;
        color: #333;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #333;
        font-size: 14px;
    }

    input, select, textarea {
        width: 100%;
        padding: 14px 40px 14px 14px;
        font-size: 14px;
        border-radius: 15px;
        border: 1px solid #e0e0e0;
        background-color: #f4f4f9;
        transition: all 0.3s ease;
        height: 48px;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #00bfa5;
        box-shadow: 0 0 8px rgba(0, 191, 165, 0.5);
        outline: none;
    }

    select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23333' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
    }

    button {
        display: block;
        width: 100%;
        padding: 14px;
        background: linear-gradient(90deg, #00bfa5, #00a897);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 20px;
    }

    button:hover {
        background: linear-gradient(90deg, #009688, #00796b);
    }

    video, img {
        width: 100%;
        border-radius: 12px;
        margin-top: 10px;
    }

    #map, .map {
        height: 300px;
        margin-top: 10px;
        margin-bottom: 10px;
        border: 1px solid #e0e0e0;
        border-radius: 15px;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        background-color: #fff;
        margin: 20% auto;
        padding: 20px;
        border-radius: 15px;
        width: 80%;
        max-width: 320px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        text-align: center;
        color: #333;
    }

    .modal-content h3 {
        margin-top: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .close-btn {
        margin-top: 20px;
        padding: 10px 20px;
        background: linear-gradient(90deg, #00bfa5, #00a897);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
    }

    .close-btn:hover {
        background: linear-gradient(90deg, #009688, #00796b);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


</head>
<body>
<div class="container">
    <h2>FORM KEHADIRAN CS</h2>
        @if (session('success'))
            <div id="successModal" class="modal">
                <div class="modal-content">
                    <h3>✅ Terima Kasih!</h3>
                    <p>{{ session('success') }}</p>
                    <button class="close-btn" onclick="document.getElementById('successModal').style.display='none'">Tutup</button>
                </div>
            </div>
        @endif
    <form method="POST" action="{{ route('absen.store') }}" enctype="multipart/form-data">
        @csrf

        <label for="nama_cs">Nama CS</label>
        <select name="nama_cs" required>
            <option value="" disabled selected>Pilih Nama</option>
            @foreach($nama_cs as $nama)
                <option value="{{ $nama }}">{{ $nama }}</option>
            @endforeach
        </select>



        <label for="status_kehadiran">Status Kehadiran</label>
        <select name="status_kehadiran" required>
            <option value="HadirWFO">Hadir WFO</option>
            <option value="HadirWFH">Hadir WFH</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Dinas Luar">Dinas Luar</option>
        </select>

        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" required>

        <label for="jam">Jam</label>
        <input type="time" name="jam" id="jam" required>

        <label for="tipe_absen">Absen</label>
        <select name="tipe_absen" required>
            <option value="Masuk">Masuk</option>
            <option value="Pulang">Pulang</option>
        </select>

        <label for="cameraSelect">Pilih Kamera</label>
        <select id="cameraSelect" onchange="switchCamera(this.value)">
            <option value="user">Depan</option>
            <option value="environment" selected>Belakang</option>
        </select>

        <label for="foto">Ambil Foto</label>
        <video id="video" autoplay playsinline></video>
        <canvas id="canvas" style="display: none;"></canvas>
        <input type="hidden" name="foto_base64" id="foto_base64">
        <button type="button" onclick="takePhoto()">📷 Ambil Foto</button>
        <img id="preview" src="" alt="Preview Foto" style="display: none;">

        <div id="map"></div>

        <input type="hidden" id="lokasi" name="lokasi">

        <label for="lokasi_nama">Nama Lokasi</label>
        <input type="text" id="lokasi_nama" name="lokasi_nama" readonly>

        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" rows="3"></textarea>

        <button type="submit">Kirim Absen</button>
    </form>
</div>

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

        // Lokasi
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                document.getElementById('lokasi').value = `${lat},${lon}`;

                const map = L.map('map').setView([lat, lon], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                L.marker([lat, lon]).addTo(map).bindPopup('Lokasi Anda').openPopup();

                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('lokasi_nama').value = data.display_name || 'Alamat tidak ditemukan';
                    })
                    .catch(() => {
                        document.getElementById('lokasi_nama').value = 'Gagal memuat alamat';
                    });
            }, err => {
                alert("Gagal mendapatkan lokasi: " + err.message);
            });
        } else {
            alert("Geolocation tidak didukung di browser ini.");
        }

        // Tampilkan modal jika ada
        const modal = document.getElementById("successModal");
        if (modal) {
            modal.style.display = "block";
        }
    });
</script>
</body>
</html>
