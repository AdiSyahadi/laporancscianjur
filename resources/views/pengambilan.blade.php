<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengambilan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link rel="stylesheet" href="{{ asset('css/pengambilan/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Form Pengambilan</h1>

        <!-- MODAL SUKSES -->
        @if(session('success'))
            <div id="successModal" class="modal-success-overlay">
                <div class="modal-success-box">
                    <button onclick="document.getElementById('successModal').style.display='none'" class="modal-success-close">&times;</button>
                    <h3 class="modal-success-title">Berhasil!</h3>
                    <p class="modal-success-message">{{ session('success') }}</p>
                    <div class="modal-success-actions">
                        <a href="{{ url('/pengambilan') }}" class="btn-success">Input lagi</a>
                        <a href="{{ url('/') }}" class="btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
            @endif


            <form id="tokoForm" action="{{ route('pengambilan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="tanggal">Tanggal:</label>
                    <div class="input-icon">
                        <input type="date" id="tanggal" name="tanggal" required>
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
                    <label for="tim">Tim:</label>
                    <div class="input-icon">
                        <select id="tim" name="tim" required>
                            <option value="" disabled selected>Pilih Tim</option>
                            <option value="KENCLENG">KENCLENG</option>
                        </select>
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <!-- Optional: Input DID kalau mau manual, kalau otomatis lewat Controller, bagian ini bisa dihapus -->
                
                <div class="form-group">
                    <label for="did">Nomor Kencleng:</label>
                    <div class="input-icon">
                        <input type="text" id="did" name="did" placeholder="Masukan nomor kencleng" required>
                        <i class="fas fa-barcode"></i>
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
                        <input type="text" id="nama_donatur" name="nama_donatur" placeholder="Masukkan nama donatur" required>
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jml_perolehan">Jumlah Perolehan:</label>
                    <div class="input-icon">
                        <input type="text" id="jml_perolehan" name="jml_perolehan" placeholder="Masukkan nilai perolehan" required>
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
               <!-- <div class="form-group">
                    <label for="no_hp">No. HP:</label>
                    <div class="input-icon">
                        <input type="text" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" required>
                        <i class="fas fa-phone"></i>
                    </div>
                </div> -->
                <button type="submit">Simpan</button>
                <a href="{{ url('/') }}" class="btn-home">Kembali</a>
            </form>
            
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="{{ asset('js/pengambilan/script.js') }}"></script>
    <script>
        // Fungsi untuk format ke rupiah
        function formatRupiah(angka, prefix = 'Rp ') {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split   	 = number_string.split(','),
                sisa     	 = split[0].length % 3,
                rupiah     	 = split[0].substr(0, sisa),
                ribuan     	 = split[0].substr(sisa).match(/\d{3}/gi);
        
            if (ribuan) {
                var separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
        
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix + rupiah;
        }
        
        const jmlPerolehanInput = document.getElementById('jml_perolehan');
        
        // Format saat ketik
        jmlPerolehanInput.addEventListener('input', function(e) {
            var value = this.value.replace(/[^0-9]/g, '');
            this.value = formatRupiah(value, 'Rp ');
        });
        
        // Bersihkan saat submit
        document.getElementById('tokoForm').addEventListener('submit', function(e) {
            jmlPerolehanInput.value = jmlPerolehanInput.value.replace(/[^0-9]/g, '');
        });
        </script>        
</body>
</html>
