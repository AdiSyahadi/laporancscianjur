<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#059669"/>
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <title>Form Absensi</title>
  <link rel="stylesheet" href="{{ asset('css/style2.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f5f7fa; }
    
    .absensi-header { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    
    .absensi-header a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    
    .absensi-form { 
      background: white; 
      padding: 1.5rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    
    .absensi-form label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      color: #2d3748;
      margin: 1rem 0 0.5rem 0;
      font-size: 0.9rem;
    }
    
    .absensi-form label i { color: #059669; }
    
    .absensi-form select,
    .absensi-form textarea,
    .absensi-form input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.95rem;
      background: white;
    }
    
    .absensi-form select:focus,
    .absensi-form textarea:focus,
    .absensi-form input:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
    }
    
    .absensi-form select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 0.75rem center;
      background-repeat: no-repeat;
      background-size: 1rem;
      padding-right: 2.5rem;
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

    .btn-home {
      width: 100%;
      background: white;
      color: #059669;
      padding: 0.875rem;
      border: 1px solid #059669;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      margin-top: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.95rem;
    }
  </style>
</head>
<body>
  <div class="app-container">
    <div class="absensi-header">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <div>
        <p class="greeting">FORM ABSENSI</p>
        <h1 class="location" style="font-size: 1.25rem; margin: 0;">Data Kehadiran & Ubudiyah</h1>
      </div>
    </div>

    <div class="absensi-form">
  <form method="POST" action="{{ route('absensi.store') }}">
    @csrf

    <label><i class="bi bi-person-badge-fill"></i> Nama</label>
    <select name="nama" required>
      @foreach($csList as $name)
        <option value="{{ $name }}">{{ $name }}</option>
      @endforeach
    </select>

    <label><i class="bi bi-calendar-check-fill"></i> Status</label>
    <select name="status" required>
      <option value="Hadir">Hadir</option>
      <option value="Izin">Izin</option>
      <option value="Sakit">Sakit</option>
      <option value="Tugas diluar">Tugas diluar</option>
    </select>

    <label><i class="bi bi-stars"></i> Ubudiyah</label>
    <select name="ubudiyah" required>
      <option value="Shalat Tahajud">Shalat Tahajud</option>
      <option value="Shalat Dhuha">Shalat Dhuha</option>
      <option value="Tidak Ubudiyah">Tidak Ubudiyah</option>
    </select>

    <input type="hidden" name="alamat" id="alamat">
    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">

    <label><i class="bi bi-chat-left-text-fill"></i> Keterangan</label>
    <textarea name="keterangan" placeholder="Isi jika tidak melakukan kegiatan ubudiyah"></textarea>

    <button type="submit" class="btn-submit">
      <i class="bi bi-camera-fill"></i> Lanjut Upload Foto
    </button>
    <a href="{{ url('/') }}" class="btn-home">
      <i class="bi bi-house-fill"></i> Kembali
    </a>
  </form>
  </div>
</div>

<script src="{{ asset('sw.js') }}"></script>
<script>
  if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/sw.js").then(
      (registration) => console.log("Service worker registered:", registration),
      (error) => console.error("Service worker registration failed:", error)
    );
  }
</script>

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
