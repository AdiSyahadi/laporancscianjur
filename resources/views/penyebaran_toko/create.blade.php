<!DOCTYPE html>
<html>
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
    <h1>Input Data Penyebaran Toko</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('penyebaran.store') }}" method="POST">
        @csrf
        <label>Tanggal: <input type="date" name="tanggal" required></label><br>
        <label>Nama CS: <input type="text" name="nama_cs" required></label><br>
        <label>Nama Toko: <input type="text" name="nama_toko" required></label><br>
        <label>Nama Pemilik: <input type="text" name="nama_pemilik" required></label><br>
        <label>Nomor Kencleng: <input type="text" name="nomor_kencleng" required></label><br>
        <label>No HP: <input type="text" name="no_hp" required></label><br>
        <label>Alamat: <textarea name="alamat" required></textarea></label><br>
        <label>Latitude: <input type="text" name="latitude"></label><br>
        <label>Longitude: <input type="text" name="longitude"></label><br>
        <button type="submit">Simpan</button>
    </form>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script src="{{ asset('js/penyebaran/script.js') }}"></script>
</body>
</html>
