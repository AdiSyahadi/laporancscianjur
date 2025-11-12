<section class="donation-card">
      <div class="donation-wrapper">
        <h2 class="total-donation">Rp {{ number_format($total_donasi, 0, ',', '.') }}</h2>
        <p class="label">Donasi Terkumpul</p>
        <div class="stats">
          <div class="stat-item">
            <p class="stat-value">{{ $jumlah_donatur }}</p>
            <p class="stat-label">Donatur</p>
          </div>
          <div class="stat-item">
            <p class="stat-value">{{ $jumlah_csAktif }}</p>
            <p class="stat-label">Jumlah CS Aktif</p>
          </div>
          <div class="stat-item">
            <p class="stat-value">{{ $jumlah_donasi }}</p>
            <p class="stat-label">Jumlah Donasi</p>
          </div>
        </div>
      </div>
    </section>