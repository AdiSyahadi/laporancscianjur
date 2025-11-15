<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="theme-color" content="#059669">
  <meta name="description" content="Form Partnership - LAZ AL-BAHJAH">
  <link rel="manifest" href="/manifest.json">
  <title>Form Partnership - LAZ AL-BAHJAH</title>
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Partnership Style -->
  <link rel="stylesheet" href="{{ asset('css/partnership/style.css') }}">
</head>
<body>
  <div class="app-container">
    <!-- Header -->
    <header>
      <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
        <a href="{{ url('/') }}" style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; background: #f0fdf4; border-radius: 8px; text-decoration: none; color: #059669; transition: all 0.2s;">
          <i class="bi bi-arrow-left" style="font-size: 1.25rem;"></i>
        </a>
        <div style="flex: 1;">
          <p class="greeting">FORM</p>
          <h1 class="location">Partnership</h1>
        </div>
      </div>
      
      {{-- User identity chip --}}
      @auth
        <div class="user-chip" id="userChip">
          <button type="button" class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false">
            <span class="user-avatar"><i class="bi bi-person-circle"></i></span>
            <span class="user-name">{{ Str::limit(Auth::user()->name, 16) }}</span>
            <i class="bi bi-caret-down-fill user-caret"></i>
          </button>

          <div class="user-dropdown" id="userDropdown" role="menu" aria-hidden="true">
            <div class="user-dropdown-inner">
            <div class="user-info">
              <div class="avatar-large"><i class="bi bi-person-circle"></i></div>
              <div class="user-meta">
                <div class="user-fullname">{{ Auth::user()->name }}</div>
                <div class="user-email">{{ Auth::user()->email }}</div>
              </div>
            </div>
            <div class="user-actions">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
              </form>
            </div>
          </div>
          </div>
        </div>
      @endauth
    </header>

    <!-- Alert Messages -->
    @if (session('success'))
      <div class="success-alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="error-alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
          <strong>Ada kesalahan input:</strong>
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <!-- Form Container -->
    <form method="POST" action="{{ route('partnership.store') }}">
      @csrf
      
      <div class="form-container">
        <!-- Data CS Section -->
        <div class="form-section">
          <h2><i class="bi bi-person-badge"></i> Data CS</h2>
          
          <div class="form-group">
            <label class="form-label required" for="tanggal">
              <i class="bi bi-calendar-event"></i> Tanggal
            </label>
            <input type="date" name="tanggal" id="tanggal" class="form-input" required value="{{ old('tanggal', date('Y-m-d')) }}" />
          </div>

          <div class="form-group">
            <label class="form-label required" for="nama_cs">
              <i class="bi bi-person"></i> Nama CS
            </label>
            <select name="nama_cs" id="nama_cs" class="form-select" required>
              <option value="" disabled selected>Pilih Nama CS</option>
              @foreach ($nama_cs as $cs)
                <option value="{{ $cs }}" {{ old('nama_cs') == $cs ? 'selected' : '' }}>{{ $cs }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label required" for="tim">
              <i class="bi bi-people"></i> Tim
            </label>
            <select name="tim" id="tim" class="form-select" required>
              <option value="" disabled selected>Pilih Tim</option>
              @foreach ($teams as $team)
                <option value="{{ $team }}" {{ old('tim') == $team ? 'selected' : '' }}>{{ $team }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="hasil_dari">
              <i class="bi bi-tag"></i> Hasil Dari
            </label>
            <select name="hasil_dari" id="hasil_dari" class="form-select">
              <option value="" disabled selected>Pilih Hasil Dari</option>
              <option value="Cross Selling" {{ old('hasil_dari') == 'Cross Selling' ? 'selected' : '' }}>Cross Selling</option>
              <option value="Infaq" {{ old('hasil_dari') == 'Infaq' ? 'selected' : '' }}>Infaq</option>
              <option value="Wakaf" {{ old('hasil_dari') == 'Wakaf' ? 'selected' : '' }}>Wakaf</option>
              <option value="Produk" {{ old('hasil_dari') == 'Produk' ? 'selected' : '' }}>Produk</option>
              <option value="Zakat" {{ old('hasil_dari') == 'Zakat' ? 'selected' : '' }}>Zakat</option>
              <option value="Platform" {{ old('hasil_dari') == 'Platform' ? 'selected' : '' }}>Platform</option>
              <option value="Partnership" {{ old('hasil_dari') == 'Partnership' ? 'selected' : '' }}>Partnership</option>
            </select>
          </div>
        </div>

        <!-- Data Mitra Section -->
        <div class="form-section">
          <h2><i class="bi bi-building"></i> Data Mitra</h2>
          
          <div class="form-group">
            <label class="form-label required" for="nama_donatur">
              <i class="bi bi-briefcase"></i> Nama Mitra
            </label>
            <input type="text" name="nama_donatur" id="nama_donatur" class="form-input" required value="{{ old('nama_donatur') }}" placeholder="Contoh: PT Mitra Sejahtera" />
          </div>

          <div class="form-group">
            <label class="form-label" for="no_hp">
              <i class="bi bi-telephone"></i> No HP Mitra
            </label>
            <input type="tel" name="no_hp" id="no_hp" class="form-input" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" />
            <p class="helper-text"><i class="bi bi-info-circle"></i> Format: 08xxxxxxxxxx</p>
          </div>
        </div>

        <!-- Data Bank Section -->
        <div class="form-section">
          <h2><i class="bi bi-credit-card"></i> Informasi Bank</h2>
          
          <div class="form-group">
            <label class="form-label" for="nama_bank">
              <i class="bi bi-bank"></i> Nama Bank
            </label>
            <select name="nama_bank" id="nama_bank" class="form-select">
              <option value="" disabled selected>Pilih Bank</option>
              <option value="Bank BRI" {{ old('nama_bank') == 'Bank BRI' ? 'selected' : '' }}>Bank BRI</option>
              <option value="Bank Mandiri" {{ old('nama_bank') == 'Bank Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
              <option value="Bank BNI" {{ old('nama_bank') == 'Bank BNI' ? 'selected' : '' }}>Bank BNI</option>
              <option value="Bank BCA" {{ old('nama_bank') == 'Bank BCA' ? 'selected' : '' }}>Bank BCA</option>
              <option value="Bank Syariah Indonesia" {{ old('nama_bank') == 'Bank Syariah Indonesia' ? 'selected' : '' }}>Bank Syariah Indonesia</option>
              <option value="Bank BTN" {{ old('nama_bank') == 'Bank BTN' ? 'selected' : '' }}>Bank BTN</option>
              <option value="Bank CIMB Niaga" {{ old('nama_bank') == 'Bank CIMB Niaga' ? 'selected' : '' }}>Bank CIMB Niaga</option>
              <option value="Bank Permata" {{ old('nama_bank') == 'Bank Permata' ? 'selected' : '' }}>Bank Permata</option>
              <option value="Bank Danamon" {{ old('nama_bank') == 'Bank Danamon' ? 'selected' : '' }}>Bank Danamon</option>
              <option value="Bank Muamalat" {{ old('nama_bank') == 'Bank Muamalat' ? 'selected' : '' }}>Bank Muamalat</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="no_rek">
              <i class="bi bi-credit-card-2-front"></i> Nomor Rekening
            </label>
            <input type="text" name="no_rek" id="no_rek" class="form-input" value="{{ old('no_rek') }}" placeholder="Contoh: 1234567890" />
          </div>
        </div>

        <!-- Data Transaksi Section -->
        <div class="form-section">
          <h2><i class="bi bi-cash-coin"></i> Data Transaksi</h2>
          
          <div class="form-group">
            <label class="form-label" for="jml_perolehan">
              <i class="bi bi-currency-dollar"></i> Nominal
            </label>
            <input type="text" name="jml_perolehan" id="jml_perolehan" class="form-input" value="{{ old('jml_perolehan') }}" placeholder="Contoh: 5000000" />
            <p class="helper-text"><i class="bi bi-info-circle"></i> Format otomatis: 1.000.000</p>
          </div>

          <div class="form-group">
            <label class="form-label" for="keterangan">
              <i class="bi bi-chat-left-text"></i> Keterangan
            </label>
            <input type="text" name="keterangan" id="keterangan" class="form-input" value="{{ old('keterangan') }}" placeholder="Contoh: Partnership untuk program pendidikan" />
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn-submit">
        <i class="bi bi-check-circle"></i> Simpan Partnership
      </button>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // User dropdown functionality (sama seperti index)
    (function () {
      function initUserDropdown() {
        const userBtn = document.getElementById('userBtn');
        const userDropdown = document.getElementById('userDropdown');
        const userChip = document.getElementById('userChip');

        if (!userBtn || !userDropdown) return;

        userBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          const isShown = userDropdown.classList.toggle('show');
          userBtn.setAttribute('aria-expanded', isShown ? 'true' : 'false');
        });

        document.addEventListener('click', function (ev) {
          if (!userChip || !userChip.contains(ev.target)) {
            userDropdown.classList.remove('show');
            userBtn && userBtn.setAttribute('aria-expanded', 'false');
          }
        });

        document.addEventListener('keydown', function (ev) {
          if (ev.key === 'Escape') {
            userDropdown.classList.remove('show');
            userBtn && userBtn.setAttribute('aria-expanded', 'false');
          }
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUserDropdown);
      } else {
        initUserDropdown();
      }
    })();

    // Format ribuan untuk input jml_perolehan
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
