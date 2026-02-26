<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SATU DATA LAZ AL-BAHJAH</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://unpkg.com/phosphor-icons"></script> <!-- Icon source -->
</head>
<body>
  <div class="app-container">
    <header>
      <p class="greeting">SATU DATA</p>
      <h1 class="location">LAZ AL-BAHJAH BARAT<i class=""></i></h1>
      <div class="search-box">
        <input type="text" placeholder="Mencari sesuatu?" />
      </div>
    </header>

    <section class="services-grid">
      <!-- Form Penyebaran -->
      <a href="{{ url('/penyebaran') }}" class="service">
        <i class="ph ph-house-line"></i><span>Penyebaran Kencleng</span>
      </a>
    
      <!-- Form Pengambilan -->
      <a href="{{ url('/pengambilan') }}" class="service">
        <i class="ph ph-package"></i><span>Pengambilan Kencleng</span>
      </a>
    
      <!-- Absen -->
      <div class="service">
        <i class="ph ph-clipboard-text"></i><span>Laporan cs CRM</span>
      </div>
    
      <!-- Pengajuan Izin -->
      <div class="service">
        <i class="ph ph-calculator"></i><span>Kalkulator Zakat</span>
      </div>
    
      <!-- Lihat Perolehan -->
      <a href="/admin" class="service">
        <i class="ph ph-chart-bar"></i><span>Dashboard Perolehan</span>
      </a>    
    
      <!-- Login -->
      <div class="service">
        <i class="ph ph-sign-in"></i><span>Login</span>
      </div>
    </section>
    
    <section class="promo-banner">
      <div class="slider" id="slider">
        <div class="slide">
          <img src="https://static.promediateknologi.id/crop/0x0:0x0/0x0/webp/photo/p2/63/2023/09/18/20230918_230526_0000-1709070272.png" alt="Slide 1" />
          <div class="banner-text">
            <h2>Berita Pondok</h2>
            <button><i class="ph ph-arrow-right"></i></button>
          </div>
        </div>
        <div class="slide">
          <img src="https://albahjah.or.id/wp-content/uploads/2019/07/banner-bg-scaled.jpg" alt="Slide 2" />
          <div class="banner-text">
            <h2>Info Terbaru</h2>
            <button><i class="ph ph-arrow-right"></i></button>
          </div>
        </div>
      </div>
    </section>  

    <!-- Performa CS -->
    <section class="cs-performance">
      <h2>Performa CS :</h2>
      <div class="cs-list">

        <!-- Item CS 1 -->
        <div class="cs-item">
          <div class="cs-info">
            <img src="https://i.pravatar.cc/40?img=1" alt="CS Avatar" />
            <div>
              <p class="cs-nama">CS BOGOR</p>
              <p class="cs-tim">Tim Ab Barat</p>
            </div>
          </div>
          <div class="cs-perolehan">
            <p class="jumlah">Rp 2.450.000</p>
            <p class="persen">+81.67% dari target</p>
          </div>
        </div>

        <!-- Item CS 2 -->
        <div class="cs-item">
          <div class="cs-info">
            <img src="https://i.pravatar.cc/40?img=2" alt="CS Avatar" />
            <div>
              <p class="cs-nama">CS CIANJUR</p>
              <p class="cs-tim">Tim Cabang</p>
            </div>
          </div>
          <div class="cs-perolehan">
            <p class="jumlah">Rp 3.100.000</p>
            <p class="persen">+92.30% dari target</p>
          </div>
        </div>

        <!-- Item CS 3 -->
        <div class="cs-item">
          <div class="cs-info">
            <img src="https://i.pravatar.cc/40?img=3" alt="CS Avatar" />
            <div>
              <p class="cs-nama">CS TANGERANG</p>
              <p class="cs-tim">Tim Wakaf</p>
            </div>
          </div>
          <div class="cs-perolehan">
            <p class="jumlah">Rp 1.980.000</p>
            <p class="persen">+65.12% dari target</p>
          </div>
        </div>

      </div>
    </section>


    <nav class="menu-bar">
      <div class="menu-item">
        <i class="ph ph-house-line"></i>
        <span>Home</span>
      </div>
      <div class="menu-item">
        <i class="ph ph-qr-code"></i>
        <span>Scan QR-Code</span>
      </div>
      <div class="menu-item">
        <i class="ph ph-user"></i>
        <span>Profile</span>
      </div>
    </nav>
  </div>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
