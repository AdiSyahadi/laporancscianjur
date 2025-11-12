<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Absensi</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f8f8f8;
      color: #333;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .glass {
      width: 100%;
      max-width: 480px;
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
      padding: 1.5rem;
    }

    h2 {
      margin-top: 0;
      font-size: 20px;
      font-weight: 600;
      text-align: center;
      margin-bottom: 1rem;
    }

    label {
      display: block;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
      margin-top: 1rem;
    }

    select,
    textarea,
    input[type="text"],
    input[type="hidden"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 12px;
      font-size: 14px;
      background-color: #fff;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
      transition: border-color 0.2s ease;
    }

    select:focus,
    textarea:focus,
    input[type="text"]:focus {
      border-color: #00bfa5;
      outline: none;
    }

    textarea {
      min-height: 80px;
      resize: vertical;
    }

    button[type="submit"] {
      width: 100%;
      background-color: #00c6a9;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 1rem;
    }

    button[type="submit"]:hover {
      background-color: #009e89;
    }

    a.btn-home {
      display: inline-block;
      width: 100%;
      text-align: center;
      background-color: #ddd;
      color: #000;
      padding: 12px;
      border-radius: 12px;
      font-weight: 500;
      text-decoration: none;
      margin-top: 0.75rem;
    }
  </style>
</head>
<body>
  <form class="glass" method="POST" action="{{ route('absensi.store') }}">
    @csrf
    <h2>Form Absensi</h2>

    <label>Nama</label>
    <select name="nama" required style="max-height: 150px; overflow-y: auto; display: block;">
      @foreach($csList as $name)
        <option value="{{ $name }}">{{ $name }}</option>
      @endforeach
    </select>

    <label>Status</label>
    <select name="status" required>
      <option value="Hadir">Hadir</option>
      <option value="Izin">Izin</option>
      <option value="Sakit">Sakit</option>
      <option value="Tugas diluar">Tugas diluar</option>
    </select>

    <label>Ubudiyah</label>
    <select name="ubudiyah" required>
      <option value="Shalat Tahajud">Shalat Tahajud</option>
      <option value="Shalat Dhuha">Shalat Dhuha</option>
      <option value="Tidak Ubudiyah">Tidak Ubudiyah</option>
    </select>

    <input type="hidden" name="alamat" id="alamat">
    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">

    <label>Keterangan</label>
    <textarea name="keterangan" placeholder="Isi jika tidak melakukan kegiatan ubudiyah"></textarea>

    <button type="submit">Lanjut Upload Foto</button>
    <a href="{{ url('/') }}" class="btn-home">Kembali</a>
  </form>

  <script>
    function fetchAlamat(lat, lon) {
      const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`;
      fetch(url)
        .then(response => response.json())
        .then(data => {
          document.getElementById('alamat').value = data.display_name;
        })
        .catch(err => {
          console.log("Gagal fetch alamat: ", err);
        });
    }

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function (position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lon;
        fetchAlamat(lat, lon);
      }, function (error) {
        alert("Gagal mengambil lokasi: " + error.message);
      }, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
      });
    } else {
      alert("Browser tidak mendukung Geolocation");
    }
  </script>
</body>
</html>
