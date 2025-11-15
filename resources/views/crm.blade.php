<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#059669"/>
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <title>Laporan Perolehan CS</title>
  <link rel="stylesheet" href="{{ asset('css/style2.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f5f7fa; }
    .crm-header { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .crm-header a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    .crm-form { 
      background: white; 
      padding: 1.5rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .crm-form label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      color: #2d3748;
      margin: 1rem 0 0.5rem 0;
      font-size: 0.9rem;
    }
    .crm-form label i { color: #059669; }
    .crm-form input,
    .crm-form select,
    .crm-form textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.95rem;
      background: white;
    }
    .crm-form input:focus,
    .crm-form select:focus,
    .crm-form textarea:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
    }
    .crm-section {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid #e2e8f0;
    }
    .crm-section h2 {
      font-size: 1.1rem;
      font-weight: 600;
      color: #059669;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .crm-actions {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid #e2e8f0;
      display: flex;
      gap: 0.75rem;
    }
    .btn-submit {
      flex: 1;
      background: #059669;
      color: white;
      padding: 0.875rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-back {
      background: white;
      color: #059669;
      padding: 0.875rem;
      border: 1px solid #059669;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .success-alert {
      background: #d1fae5;
      color: #065f46;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border-left: 4px solid #059669;
    }
  </style>
</head>
<body>
  <div class="app-container">
    <div class="crm-header">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <div>
        <p class="greeting">FORM LAPORAN</p>
        <h1 class="location" style="font-size: 1.25rem; margin: 0;">Perolehan Customer Service</h1>
      </div>
    </div>

    @if (session('success'))
      <div class="success-alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <div class="crm-form">

      <form method="POST" action="{{ route('laporans.store') }}">
        @csrf

        <label for="tanggal"><i class="bi bi-calendar3"></i> Tanggal*</label>
        <input type="date" name="tanggal" id="tanggal" required value="{{ date('Y-m-d') }}" />

        <label for="tim"><i class="bi bi-people-fill"></i> Tim*</label>
        <select name="tim" id="tim" required>
            <option disabled selected>Pilih Tim</option>
            @foreach($teams as $team)
                <option value="{{ $team }}">{{ $team }}</option>
            @endforeach
        </select>

        <label for="nama_cs"><i class="bi bi-person-badge-fill"></i> Nama CS*</label>
        <select name="nama_cs" id="nama_cs" required class="select2">
            <option disabled selected>Pilih Nama</option>
            @foreach ($nama_cs as $cs)
                <option value="{{ $cs }}">{{ $cs }}</option>
            @endforeach
        </select>



        <label for="perolehan_jam"><i class="bi bi-clock-fill"></i> Perolehan Jam*</label>
        <select name="perolehan_jam" id="perolehan_jam" required class="select2">
            <option disabled selected>Select an option</option>
            <option value="08.00-09.00 WIB">08.00-09.00 WIB</option>
            <option value="09.00-10.00 WIB">09.00-10.00 WIB</option>
            <option value="10.00-11.00 WIB">10.00-11.00 WIB</option>
            <option value="11.00-12.00 WIB">11.00-12.00 WIB</option>
            <option value="12.00-13.00 WIB">12.00-13.00 WIB</option>
            <option value="13.00-14.00 WIB">13.00-14.00 WIB</option>
            <option value="14.00-15.00 WIB">14.00-15.00 WIB</option>
            <option value="15.00-16.00 WIB">15.00-16.00 WIB</option>
            <option value="16.00-17.00 WIB">16.00-17.00 WIB</option>
            <option value="17.00-24.00 WIB">17.00-24.00 WIB</option>
        </select>


        <label for="jml_database"><i class="bi bi-database-fill"></i> Database yang digunakan</label>
        <input type="text" name="jml_database" id="jml_database" />

        <label for="jml_perolehan"><i class="bi bi-cash-coin"></i> Jumlah Perolehan</label>
        <input type="text" name="jml_perolehan" id="jml_perolehan" />

        <div class="crm-section">
          <h2><i class="bi bi-bar-chart-fill"></i> Pilih Hasil Dari</h2>
          
          <label for="hasil_dari"><i class="bi bi-tag-fill"></i> Hasil Dari</label>
        <select name="hasil_dari" id="hasil_dari" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Cross Selling">Cross Selling</option>
            <option value="Infaq">Infaq</option>
            <option value="Wakaf">Wakaf</option>
            <option value="Produk">Produk</option>
            <option value="Zakat">Zakat</option>
            <option value="Platform">Platform</option>
        </select>


          <label for="followup_wa"><i class="bi bi-alarm-fill"></i> Jenis Waktu</label>
          <select name="followup_wa" id="followup_wa" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Subuh">Subuh</option>
            <option value="Jumat">Jumat</option>
            <option value="Harian">Harian</option>
        </select>
        </div>

        <div class="crm-section">
          <h2><i class="bi bi-diagram-3-fill"></i> Hasil Dari</h2>
          
          <label for="prg_cross_selling"><i class="bi bi-arrow-left-right"></i> Cross Selling</label>
        <select name="prg_cross_selling" id="prg_cross_selling" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Produk">Produk</option>
            <option value="Program AB Barat">Program AB Barat</option>
            <option value="Program Cabang">Program Cabang</option>
            <option value="Wakaf AB Barat">Wakaf AB Barat</option>
            <option value="AB Chicken/Berkah Box">AB Chicken/Berkah Box</option>
            <option value="Program Ramadhan">Program Ramadhan</option>
            <option value="Wakaf Cabang">Wakaf Cabang</option>
            <option value="Wakaf Quran">Wakaf Quran</option>
            <option value="Umroh/haji">Umroh/haji</option>
            <option value="Qurban">Qurban</option>
            <option value="Palestina">Palestina</option>
            <option value="TOBETOSI">TOBETOSI</option>
            <option value="Dana Sosial">Dana Sosial</option>
        </select>

          <label for="zakat"><i class="bi bi-star-fill"></i> Zakat</label>
          <select name="zakat" id="zakat" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Zakat Maal">Zakat Maal</option>
            <option value="Zakat Fitrah">Zakat Fitrah</option>
            <option value="Zakat Penghasilan">Zakat Penghasilan</option>
            <option value="Zakat Fidyah">Zakat Fidyah</option>
            <option value="Dana Subhat">Dana Subhat</option>
        </select>

          <label for="program"><i class="bi bi-building"></i> Wakaf</label>
          <select name="program" id="program" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Wakaf pembangunan">Wakaf pembangunan</option>
            <option value="Pembebasan lahan">Pembebasan lahan</option>
            <option value="Pengadaaan fasilitas">Pengadaaan fasilitas</option>
        </select>

          <label for="nama_produk"><i class="bi bi-box-seam"></i> Nama Produk</label>
          <select name="nama_produk" id="nama_produk" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Buku Buya Yahya">Buku Buya Yahya</option>
            <option value="Rendang Santri">Rendang Santri</option>
            <option value="Al-Quran">Al-Quran</option>
            <option value="Madu ANH">Madu ANH</option>
            <option value="Produk MH">Produk MH</option>
            <option value="Wakaf Tasbih">Wakaf Tasbih</option>
            <option value="Infaq Qurma">Infaq Qurma</option>
            <option value="Mukenah">Mukenah</option>
        </select>


          <label for="nama_platform"><i class="bi bi-globe"></i> Platform</label>
          <select name="nama_platform" id="nama_platform" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Bantu Bersama">Bantu Bersama</option>
            <option value="Sharing Happyness">Sharing Happyness</option>
            <option value="Sedekah Online">Sedekah Online</option>
            <option value="KITA BISA">KITA BISA</option>
            <option value="AMAL SOLEH">AMAL SOLEH</option>
            <option value="CHANNELING">CHANNELING</option>
            <option value="PARTNERSHIP">PARTNERSHIP</option>
            <option value="DONASI ONLINE">DONASI ONLINE</option>
        </select>

          <label for="channel"><i class="bi bi-cart-fill"></i> E-Commerce</label>
          <select name="channel" id="channel" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Shopee">Shopee</option>
            <option value="Lazada">Lazada</option>
            <option value="Tokopedia">Tokopedia</option>
        </select>

        </div>

        <div class="crm-section">
          <h2><i class="bi bi-person-fill"></i> Data Donatur</h2>
          
          <label for="no_hp"><i class="bi bi-telephone-fill"></i> Nomor HP</label>
          <input type="text" name="no_hp" id="no_hp" />

          <label for="kat_donatur"><i class="bi bi-bookmark-fill"></i> Kategori Donatur</label>
        <select name="kat_donatur" id="kat_donatur" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Retail">Retail</option>
            <option value="Corporate">Corporate</option>
            <option value="Community">Community</option>
        </select>


          <label for="did"><i class="bi bi-key-fill"></i> DID</label>
          <input type="text" name="did" id="did" />

          <label for="nama_donatur"><i class="bi bi-person-fill"></i> Nama Donatur</label>
          <input type="text" name="nama_donatur" id="nama_donatur" />

          <label for="jenis_kelamin"><i class="bi bi-gender-ambiguous"></i> Jenis Kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Laki-Laki">Laki-Laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        </div>

        <div class="crm-actions">
          <a href="{{ url('/') }}" class="btn-back">
            <i class="bi bi-house-fill"></i> Kembali
          </a>
          <button type="submit" class="btn-submit">
            <i class="bi bi-check-circle-fill"></i> Buat Laporan
          </button>
        </div>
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
  // === Phone number lookup with debounce (vanilla JS) ===
  let debounceTimer;
  const noHpInput = document.getElementById('no_hp');

  if (noHpInput) {
    noHpInput.addEventListener('input', function () {
      clearTimeout(debounceTimer);

      debounceTimer = setTimeout(function () {
        let noHp = noHpInput.value;

        if (noHp.length >= 5) {
          fetch('/lookup-donatur?no_hp=' + encodeURIComponent(noHp), {
            method: 'GET',
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data && Object.keys(data).length > 0) {
              document.getElementById('kat_donatur').value = data.kat_donatur || '';
              document.getElementById('did').value = data.did || '';
              document.getElementById('nama_donatur').value = data.nama_donatur || '';
              document.getElementById('jenis_kelamin').value = data.jenis_kelamin || '';
              document.getElementById('email').value = data.email || '';
              document.getElementById('alamat').value = data.alamat || '';
              document.getElementById('sosmed_account').value = data.sosmed_account || '';
              document.getElementById('program').value = data.program || '';
              document.getElementById('channel').value = data.channel || '';
              document.getElementById('fundraiser').value = data.fundraiser || '';
              document.getElementById('keterangan').value = data.keterangan || '';
            } else {
              clearFormFields();
            }
          })
          .catch(error => {
            console.error('Lookup error:', error);
            clearFormFields();
          });
        } else {
          clearFormFields();
        }
      }, 500);
    });
  }

  function clearFormFields() {
    document.getElementById('kat_donatur').value = '';
    document.getElementById('did').value = '';
    document.getElementById('nama_donatur').value = '';
    document.getElementById('jenis_kelamin').value = '';
    document.getElementById('email').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('sosmed_account').value = '';
    document.getElementById('program').value = '';
    document.getElementById('channel').value = '';
    document.getElementById('fundraiser').value = '';
    document.getElementById('keterangan').value = '';
  }

  // === Format ribuan untuk input jml_perolehan ===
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
