<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Perolehan CS</title>
  <link rel="stylesheet" href="{{ asset('css/crm/style.css') }}" />
</head>
<body>
  <main class="form-container">
    <h1>Laporan Perolehan CS</h1>

    @if (session('success'))
      <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('laporans.store') }}">
      @csrf

      <label for="tanggal">Tanggal*</label>
      <input type="date" name="tanggal" id="tanggal" required value="{{ date('Y-m-d') }}" />


      <label for="tim">Tim</label>
      <select name="tim" id="tim" required>
            <option disabled selected>Select an option</option>
            <option value="AB BARAT">AB BARAT</option>
            <option value="WAKAF">WAKAF</option>
            <option value="CABANG">CABANG</option>
            <option value="PRODUK">PRODUK</option>
            <option value="PLATFORM">PLATFORM</option>
            <option value="OFFLINE">OFFLINE</option>
            <option value="CRM">CRM</option>
            <option value="PARTNERSHIP">PARTNERSHIP</option>
        </select>

      <label for="nama_cs">Nama CS*</label>
        <select name="nama_cs" id="nama_cs" required class="select2">
            <option disabled selected>Pilih Nama</option>
            @foreach ($nama_cs as $cs)
                <option value="{{ is_object($cs) ? $cs->name : $cs }}">
                    {{ is_object($cs) ? $cs->name : $cs }}
                </option>
            @endforeach
        </select>



      <label for="perolehan_jam">Perolehan Jam*</label>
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


      <label for="jml_database">Database yang digunakan</label>
      <input type="text" name="jml_database" id="jml_database" />

      <label for="jml_perolehan">Jumlah Perolehan</label>
      <input type="text" name="jml_perolehan" id="jml_perolehan" />

      <hr />

      <h2>Pilih Hasil Dari</h2>
      <label for="hasil_dari">Hasil Dari</label>
        <select name="hasil_dari" id="hasil_dari" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Cross Selling">Cross Selling</option>
            <option value="Infaq">Infaq</option>
            <option value="Wakaf">Wakaf</option>
            <option value="Produk">Produk</option>
            <option value="Zakat">Zakat</option>
            <option value="Platform">Platform</option>
        </select>


      <label for="followup_wa">Jenis Waktu</label>
        <select name="followup_wa" id="followup_wa" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Subuh">Subuh</option>
            <option value="Jumat">Jumat</option>
            <option value="Harian">Harian</option>
        </select>
      <hr/>
      <h2>Hasil Dari</h2>
      <label for="prg_cross_selling">Cross Selling</label>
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

      <label for="zakat">Zakat</label>
        <select name="zakat" id="zakat" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Zakat Maal">Zakat Maal</option>
            <option value="Zakat Fitrah">Zakat Fitrah</option>
            <option value="Zakat Penghasilan">Zakat Penghasilan</option>
            <option value="Zakat Fidyah">Zakat Fidyah</option>
            <option value="Dana Subhat">Dana Subhat</option>
        </select>

      <label for="program">Wakaf</label>
        <select name="program" id="program" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Wakaf pembangunan">Wakaf pembangunan</option>
            <option value="Pembebasan lahan">Pembebasan lahan</option>
            <option value="Pengadaaan fasilitas">Pengadaaan fasilitas</option>
        </select>

      <label for="nama_produk">Nama Produk</label>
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


      <label for="nama_platform">Platform</label>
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

      <label for="channel">E-Commerce</label>
        <select name="channel" id="channel" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Shopee">Shopee</option>
            <option value="Lazada">Lazada</option>
            <option value="Tokopedia">Tokopedia</option>
        </select>

      <hr />

      <h2>Data Donatur</h2>
      <label for="no_hp">Nomor HP</label>
      <input type="text" name="no_hp" id="no_hp" />

      <label for="kat_donatur">Kategori Donatur</label>
        <select name="kat_donatur" id="kat_donatur" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Retail">Retail</option>
            <option value="Corporate">Corporate</option>
            <option value="Community">Community</option>
        </select>


      <label for="did">DID</label>
      <input type="text" name="did" id="did" />

      <label for="nama_donatur">Nama Donatur</label>
      <input type="text" name="nama_donatur" id="nama_donatur" />

      <label for="jenis_kelamin">Jenis Kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin" class="select2">
            <option disabled selected>Select an option</option>
            <option value="Laki-Laki">Laki-Laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

      <div class="actions">
        <button type="submit" class="btn-green">Buat Laporan</button>
        <a href="{{ url('/') }}" class="btn-home">Kembali</a>
      </div>
    </form>
  </main>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  let debounceTimer;

  $('#no_hp').on('input', function () {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(function () {
      let noHp = $('#no_hp').val();

      if (noHp.length >= 5) {
        $.ajax({
          url: '/lookup-donatur',
          method: 'GET',
          data: { no_hp: noHp },
          success: function (response) {
            if (response) {
              $('#kat_donatur').val(response.kat_donatur);
              $('#did').val(response.did);
              $('#nama_donatur').val(response.nama_donatur);
              $('#jenis_kelamin').val(response.jenis_kelamin);
              $('#email').val(response.email);
              $('#alamat').val(response.alamat);
              $('#sosmed_account').val(response.sosmed_account);
              $('#program').val(response.program);
              $('#channel').val(response.channel);
              $('#fundraiser').val(response.fundraiser);
              $('#keterangan').val(response.keterangan);
            } else {
              clearFormFields();
            }
          },
          error: function () {
            clearFormFields();
          }
        });
      } else {
        clearFormFields();
      }
    }, 500);
  });

  function clearFormFields() {
    $('#kat_donatur').val('');
    $('#did').val('');
    $('#nama_donatur').val('');
    $('#jenis_kelamin').val('');
    $('#email').val('');
    $('#alamat').val('');
    $('#sosmed_account').val('');
    $('#program').val('');
    $('#channel').val('');
    $('#fundraiser').val('');
    $('#keterangan').val('');
  }

  // === Format ribuan untuk input jml_perolehan ===
  $('#jml_perolehan').on('input', function () {
    let input = $(this).val().replace(/\./g, '');
    if (!isNaN(input)) {
      $(this).val(Number(input).toLocaleString('id-ID'));
    }
  });

  // Hapus titik sebelum submit form
  $('form').on('submit', function () {
    let raw = $('#jml_perolehan').val().replace(/\./g, '');
    $('#jml_perolehan').val(raw);
  });
</script>


  <script src="{{ asset('js/crm/script.js') }}"></script>
</body>
</html>
