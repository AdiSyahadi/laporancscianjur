<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyebaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link rel="stylesheet" href="{{ asset('css/penyebaran/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Form Penyebaran</h1>

        @if(session('success'))
            <div id="successModal" class="modal-success-overlay">
                <div class="modal-success-box">
                    <button onclick="document.getElementById('successModal').style.display='none'" class="modal-success-close">&times;</button>
                    <h3 class="modal-success-title">Berhasil!</h3>
                    <p class="modal-success-message">{{ session('success') }}</p>
                    <div class="modal-success-actions">
                        <a href="{{ url('/penyebaran') }}" class="btn-success">Input lagi</a>
                        <a href="{{ url('/') }}" class="btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        @endif

        <form id="tokoForm" method="POST" action="{{ url('/penyebaran') }}">
            @csrf
            <div class="form-group">
                <label for="tanggal_registrasi">Tanggal:</label>
                <div class="input-icon">
                    <input type="date" id="tanggal_registrasi" name="tanggal_registrasi" required>
                </div>
            </div>
            <div class="form-group">
                <label for="nama_cs">Nama CS:</label>
                <div class="input-icon">
                    <select id="nama_cs" name="nama_cs" required>
                        <option value="" disabled selected>Pilih Nama CS</option>
                        <option value="Topik">Topik</option>
                        <option value="Friman">Friman</option>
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
            <!--<div class="form-group">
                <label for="kode_donatur">Kode Donatur:</label>
                <div class="input-icon">
                    <select id="kode_donatur" name="kode_donatur" required>
                        <option value="" disabled selected>Pilih Kode Donatur</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                    <i class="fas fa-barcode"></i>
                </div>
            </div> -->                       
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
            <div class="form-group">
                <label for="alamat">Alamat (Pilih dari Peta):</label>
                <div id="map" class="map"></div>
                <input type="text" id="alamat" name="alamat" placeholder="Alamat akan otomatis terisi" readonly>
            </div>

            <!-- Latitude & Longitude Hidden -->
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <button type="submit">Simpan</button>
            <a href="{{ url('/') }}" class="btn-home">Kembali</a>
        </form>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="{{ asset('js/penyebaran/script.js') }}"></script>
</body>
</html>
