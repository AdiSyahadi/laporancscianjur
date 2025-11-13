<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Zakat</title>
    <link rel="stylesheet" href="{{ asset('css/kalkulator/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body>
    <div class="container">
        <div class="tab-container">
            <div class="tab active" onclick="switchTab('zakat-maal')">Zakat Harta (Maal)</div>
            <div class="tab" onclick="switchTab('zakat-profesi')">Zakat Penghasilan</div>
        </div>

        <!-- Zakat Maal Form -->
        <form id="zakat-maal" class="tab-content active">
            <div class="form-group">
                <label for="hargaemas-maal">Masukkan Harga Emas saat ini:</label>
                <input type="text" id="hargaemas-maal" placeholder="Contoh: 1500000" oninput="formatInput(this)" required>
            </div>
            <div class="form-group">
                <label for="nisab-tahun-maal">Nisab Satu Tahun:</label>
                <input type="text" id="nisab-tahun-maal" readonly>
                <small>Catatan: Nisab 1 tahun : harga 1 gram emas x 85 gram</small>
            </div>
            <!-- Form Input Harta Simpanan -->
            <div class="form-group">
                <label for="a">a. Uang Tunai, Tabungan, Deposito atau sejenisnya</label>
                <input type="text" id="a" placeholder="Contoh: 50000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="b">b. Saham atau surat-surat berharga lainnya</label>
                <input type="text" id="b" placeholder="Contoh: 25000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="c">c. Real Estate (tidak termasuk rumah tinggal yang dipakai sekarang)</label>
                <input type="text" id="c" placeholder="Contoh: 100000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="d">d. Emas, Perak atau sejenisnya</label>
                <input type="text" id="d" placeholder="Contoh: 30000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="e">e. Mobil (lebih dari keperluan pekerjaan anggota keluarga)</label>
                <input type="text" id="e" placeholder="Contoh: 150000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="f">f. Jumlah Harta Simpanan (A+B+C+D+E)</label>
                <input type="text" id="f" readonly>
            </div>
            <div class="form-group">
                <label for="g">g. Hutang Pribadi yg jatuh tempo dalam tahun ini</label>
                <input type="text" id="g" placeholder="Contoh: 10000000" oninput="formatInput(this); updateHartaSimpananMaal();" required>
            </div>
            <div class="form-group">
                <label for="h">h. Harta simpanan kena zakat(F-G)</label>
                <input type="text" id="h" readonly>
            </div>
            <button type="button" onclick="hitungZakat('maal')">Hitung Zakat</button>
            <a href="{{ url('/') }}" class="btn-home">Kembali</a>
        </form>

        <!-- Zakat Profesi Form -->
        <form id="zakat-profesi" class="tab-content">
            <div class="form-group">
                <label for="penghasilan-profesi">Penghasilan dalam 1 bulan:</label>
                <input type="text" id="penghasilan-profesi" placeholder="Contoh: 15000000" oninput="formatInput(this); updatePenghasilanBersihProfesi();" required>
            </div>
            <div class="form-group">
                <label for="kebutuhan-profesi">Kebutuhan Pokok dalam 1 bulan:</label>
                <input type="text" id="kebutuhan-profesi" placeholder="Contoh: 8000000" oninput="formatInput(this); updatePenghasilanBersihProfesi();" required>
            </div>
            <div class="form-group">
                <label for="penghasilan-bersih-profesi">Penghasilan Bersih:</label>
                <input type="text" id="penghasilan-bersih-profesi" readonly>
            </div>
            <div class="form-group">
                <label for="hargaemas-profesi">Masukkan Harga Emas saat ini:</label>
                <input type="text" id="hargaemas-profesi" placeholder="Contoh: 1500000" oninput="formatInput(this); updateNisab('profesi');" required>
            </div>
            <div class="form-group">
                <label for="nisab-tahun-profesi">Nisab Satu Tahun:</label>
                <input type="text" id="nisab-tahun-profesi" readonly>
                <small>Catatan: Nisab 1 tahun : harga 1 gram emas x 85 gram</small>
            </div>
            <div class="form-group">
                <label for="nisab-bulan-profesi">Nisab Satu Bulan:</label>
                <input type="text" id="nisab-bulan-profesi" readonly>
                <small>Catatan: Nisab 1 bulan : nisab 1 tahun / 12 bulan</small>
            </div>
            <button type="button" onclick="hitungZakat('profesi')">Hitung Zakat</button>
            <a href="{{ url('/') }}" class="btn-home">Kembali</a>
        </form>

        <!-- Elemen Hasil -->
        <div id="result"></div>
        <div id="buttons-below-nisab" style="display: none;">
            <button class="reset-button" onclick="resetForm()">Reset</button>
            <a href="https://lazalbahjahbarat.id/" class="action-button sedekah-button" >Sedekah Sekarang</a>
        </div>
        <div id="buttons-above-nisab" style="display: none;">
            <button class="reset-button" onclick="resetForm()">Reset</button>
            <a id="zakat-button" class="action-button zakat-button" target="_blank">Zakat Sekarang</a>
        </div>
    </div>

    <script src="{{ asset('js/kalkulator/scripts.js') }}"></script>
</body>
</html>
