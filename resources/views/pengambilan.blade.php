<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="#059669">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>Form Pengambilan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/pengambilan/style.css') }}">
</head>
<body>
    <div class="app-container">
        <div class="header">
            <a href="{{ url('/') }}" class="back-button">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1>Form Pengambilan</h1>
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
            <form id="tokoForm" action="{{ route('pengambilan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="tanggal">
                        <i class="bi bi-calendar-event"></i>
                        Tanggal
                    </label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="nama_cs">
                        <i class="bi bi-person"></i>
                        Nama CS
                    </label>
                    <select id="nama_cs" name="nama_cs" required>
                        <option value="" disabled selected>Pilih Nama CS</option>
                        @foreach($nama_cs as $cs)
                            <option value="{{ $cs }}">{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="tim">
                        <i class="bi bi-people"></i>
                        Tim
                    </label>
                    <select id="tim" name="tim" required>
                        <option value="" disabled selected>Pilih Tim</option>
                        @foreach($teams as $team)
                            <option value="{{ $team }}">{{ $team }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Optional: Input DID kalau mau manual, kalau otomatis lewat Controller, bagian ini bisa dihapus -->
                
                <div class="form-group">
                    <label for="did">
                        <i class="bi bi-upc-scan"></i>
                        Nomor Kencleng
                    </label>
                    <input type="text" id="did" name="did" placeholder="Contoh: KNC001" required>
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
                    <label for="jml_perolehan">
                        <i class="bi bi-cash-coin"></i>
                        Jumlah Perolehan
                    </label>
                    <input type="text" id="jml_perolehan" name="jml_perolehan" placeholder="Contoh: 150000" required>
                </div>
               <!-- <div class="form-group">
                    <label for="no_hp">No. HP:</label>
                    <div class="input-icon">
                        <input type="text" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" required>
                        <i class="fas fa-phone"></i>
                    </div>
                </div> -->
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle"></i>
                    Simpan Data
                </button>
            </form>
        </div>
    </div>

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
        
        if (jmlPerolehanInput) {
            // Format saat user mengetik
            jmlPerolehanInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, ''); // Hapus semua non-digit
                if (value) {
                    this.value = parseInt(value).toLocaleString('id-ID');
                }
            });

            // Hapus format sebelum submit
            const form = jmlPerolehanInput.closest('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    let rawValue = jmlPerolehanInput.value.replace(/\./g, '');
                    jmlPerolehanInput.value = rawValue;
                });
            }
        }
        </script>        
</body>
</html>
