<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- PWA Meta -->
  <meta name="theme-color" content="#007bff"/>
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SATU DATA LAZ AL-BAHJAH</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/styles17.css') }}">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> 

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <!-- Performance Debug Script -->
  <script src="{{ asset('js/debug-performance.js') }}"></script>
</head>
<body>
  <div class="app-container">
    <header class="main-header">
      <div class="header-content">
        <div class="brand-section">
          <h1 class="app-title">LAZ AL-BAHJAH</h1>
          <p class="app-subtitle">Wilayah Cianjur</p>
        </div>
        <div class="user-section">
          @auth
            <button type="button" class="user-profile-btn" id="userProfileBtn" 
              data-perolehan="{{ number_format($total_donasi, 0, ',', '.') }}"
              data-donatur="{{ $jumlah_donatur }}"
              data-name="{{ auth()->user()->name }}"
              data-email="{{ auth()->user()->email }}">
              <i class="bi bi-person-circle"></i>
            </button>
          @else
            <a href="{{ route('login') }}" class="user-profile-btn">
              <i class="bi bi-person-circle"></i>
            </a>
          @endauth
        </div>
      </div>
    </header>

    <section class="donation-card">
      <div class="donation-wrapper">
        <h2 class="total-donation">Rp {{ number_format($total_donasi, 0, ',', '.') }}</h2>
        <p class="label">Perolehan hari ini</p>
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

    <!-- ADDITIVE: Insight Cards Section - tidak menghapus logic lama -->
    <section class="insight-cards">
      <div class="insight-scroll">
        
        <!-- Card 1: Pertumbuhan vs Kemarin -->
        <div class="insight-card trend">
          <div class="insight-header">
            <i class="bi bi-graph-up-arrow insight-icon"></i>Pertumbuhan Harian
          </div>
          <div class="insight-main">
            @if($trend_percentage > 0)
              +{{ $trend_percentage }}%
            @elseif($trend_percentage < 0)
              {{ $trend_percentage }}%
            @else
              0%
            @endif
            <div class="insight-main-subtitle">vs kemarin</div>
          </div>
          <div class="insight-sub">
            <i class="bi bi-currency-dollar"></i>Rata-rata donasi: Rp {{ number_format($average_donasi, 0, ',', '.') }}
          </div>
        </div>

        <!-- Card 2: Top Performer -->
        <div class="insight-card performance">
          <div class="insight-header">
            <i class="bi bi-trophy insight-icon"></i>Top Performer
          </div>
          <div class="insight-main">
            @if($top_cs)
              {{ $top_cs->nama_cs }}
              @php
                $top_percentage = $top_cs->target_harian > 0 ? round(($top_cs->total_perolehan / $top_cs->target_harian) * 100) : 0;
              @endphp
              <div class="insight-main-subtitle">{{ $top_percentage }}% dari target</div>
            @else
              -
              <div class="insight-main-subtitle">Belum ada data</div>
            @endif
          </div>
          <div class="insight-sub">
            <i class="bi bi-fire"></i>{{ $cs_above_target }} CS above target
          </div>
        </div>

        <!-- Card 4: Target Progress -->
        <div class="insight-card">
          <div class="insight-header">
            <i class="bi bi-bullseye insight-icon"></i>Target Progress
          </div>
          <div class="insight-main">
            {{ $target_progress }}%
            <div class="insight-main-subtitle">target keseluruhan hari ini</div>
          </div>
          <div class="insight-sub">
            @php
              $remaining = $total_target_harian - $total_donasi;
            @endphp
            @if($remaining > 0)
              <i class="bi bi-exclamation-circle"></i>Sisa Rp {{ number_format($remaining, 0, ',', '.') }}
            @else
              <i class="bi bi-check-circle"></i>Target tercapai!
            @endif
          </div>
        </div>

      </div>
    </section>

    <section class="services-grid">
  <!-- Row 1 -->
  <a href="{{ url('/penyebaran') }}" class="service">
    <i class="bi bi-building"></i>
    <span>Penyebaran</span>
  </a>

  <a href="{{ url('/pengambilan') }}" class="service">
    <i class="bi bi-truck"></i>
    <span>Pengambilan</span>
  </a>

  <a href="{{ url('/crm') }}" class="service">
    <i class="bi bi-clipboard-data"></i>
    <span>CRM</span>
  </a>

  <a href="{{ url('/partnership') }}" class="service">
    <i class="bi bi-people-fill"></i>
    <span>Partnership</span>
  </a>

  <a href="{{ url('/kalkulator') }}" class="service">
    <i class="bi bi-calculator"></i>
    <span>Kalkulator</span>
  </a>

  <!-- Row 2 -->
  <a href="{{ url('/blokir-cs') }}" class="service">
    <i class="bi bi-person-x"></i>
    <span>Blokir CS</span>
  </a>

  <a href="{{ url('/status-cs') }}" class="service">
    <i class="bi bi-person-check"></i>
    <span>Status CS</span>
  </a>

  <a href="{{ url('/absen-cs') }}" class="service">
    <i class="bi bi-clock-history"></i>
    <span>Absensi</span>
  </a>

  <a href="{{ url('/kehadiran') }}" class="service">
    <i class="bi bi-moon-stars"></i>
    <span>Ubudiyah</span>
  </a>

  <button type="button" class="service" id="moreMenuBtn">
    <i class="bi bi-grid-3x3-gap"></i>
    <span>More</span>
  </button>
</section>

    <!-- More Menu Bottom Sheet -->
    <div class="more-menu-overlay" id="moreMenuOverlay"></div>
    <div class="more-menu-sheet" id="moreMenuSheet">
      <div class="more-menu-header">
        <h3>Menu Lainnya</h3>
        <button type="button" class="close-more-menu" id="closeMoreMenu">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
      <div class="more-menu-content">
        <a href="{{ route('profile') }}" class="more-menu-item">
          <i class="bi bi-person-circle"></i>
          <span>Profil Saya</span>
        </a>
        <a href="{{ route('settings') }}" class="more-menu-item">
          <i class="bi bi-gear"></i>
          <span>Pengaturan</span>
        </a>
        <a href="#" class="more-menu-item">
          <i class="bi bi-question-circle"></i>
          <span>Bantuan</span>
        </a>
        <a href="{{ route('about') }}" class="more-menu-item">
          <i class="bi bi-info-circle"></i>
          <span>Tentang Aplikasi</span>
        </a>
      </div>
    </div>

    <section class="promo-banner">
  <div class="slider" id="slider">
    <div class="slide">
      <img src="{{ asset('images/slide1.jpg') }}"  alt="Slide 1" />
      <div class="banner-text">
        <h2>Berita Pondok</h2>
        <button onclick="nextSlide()"><i class="bi bi-arrow-right-circle-fill"></i></button>
      </div>
    </div>
    <div class="slide">
      <img src="{{ asset('images/slide2.jpg') }}"  alt="Slide 2" />
      <div class="banner-text">
        <h2>Info Terbaru</h2>
        <button onclick="nextSlide()"><i class="bi bi-arrow-right-circle-fill"></i></button>
      </div>
    </div>
  </div>
</section>

    <!-- ADDITIVE: AI-Generated Insight -->
    @if(!empty($ai_insight))
    <section class="ai-insight">
      <div class="ai-insight-header">
        <i class="bi bi-lightbulb"></i> Smart Insights
      </div>
      <p class="ai-insight-text">{{ $ai_insight }}</p>
      <div class="ai-insight-footer">
        <span><i class="bi bi-clock"></i> Real-time analysis</span>
        <span class="ai-badge"><i class="bi bi-stars"></i> Powered by AI</span>
      </div>
    </section>
    @else
    <section class="ai-insight">
      <div class="ai-insight-header">
        <i class="bi bi-info-circle"></i> Smart Insights
      </div>
      <p class="ai-insight-text">Insight sedang dimuat... Sistem AI sedang menganalisis data terkini untuk memberikan rekomendasi strategis.</p>
      <div class="ai-insight-footer">
        <span><i class="bi bi-hourglass-split"></i> Loading...</span>
        <span class="ai-badge"><i class="bi bi-gear"></i> Processing</span>
      </div>
    </section>
    @endif

    <!-- ADDITIVE: Forecasting Insight Card - Narrative Style with Real Data -->
    @if(!empty($forecasting_insight))
    <section class="forecasting-insight">
      <div class="forecasting-insight-header">
        <i class="bi bi-graph-up-arrow"></i> Forecasting Analytics
      </div>
      <div class="forecasting-content">
        <div class="forecasting-narrative">
          <div class="forecasting-text">{!! nl2br(e($forecasting_insight)) !!}</div>
        </div>
        <div class="forecasting-summary">
          <div class="summary-item">
            <i class="bi bi-people"></i>
            <span><strong>{{ $forecasting_summary['total_cs_monthly'] ?? $jumlah_csAktif }}</strong> CS Active</span>
          </div>
          <div class="summary-item">
            <i class="bi bi-calendar-month"></i>
            <span>Monthly Avg: <strong>Rp {{ number_format($forecasting_summary['avg_daily_monthly'] ?? 0, 0, ',', '.') }}</strong></span>
            <small style="display: block; font-size: 0.75rem; color: #666; margin-top: 0.25rem;">Rata-rata perolehan harian bulan ini</small>
          </div>
          <div class="summary-item">
            <i class="bi bi-graph-{{ ($forecasting_summary['mom_growth'] ?? 0) >= 0 ? 'up' : 'down' }}"></i>
            <span>MoM Growth: <strong>{{ ($forecasting_summary['mom_growth'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($forecasting_summary['mom_growth'] ?? 0, 1) }}%</strong></span>
            <small style="display: block; font-size: 0.75rem; color: #666; margin-top: 0.25rem;">Pertumbuhan dibanding bulan lalu</small>
          </div>
        </div>
      </div>
      <div class="forecasting-footer">
        <span><i class="bi bi-cpu"></i> Monthly Analysis</span>
        <span class="forecast-badge"><i class="bi bi-robot"></i> AI Forecasting</span>
      </div>
    </section>
    @else
    <section class="forecasting-insight">
      <div class="forecasting-insight-header">
        <i class="bi bi-graph-down-arrow"></i> Forecasting Analytics
      </div>
      <div class="forecasting-content">
        <div class="forecasting-narrative">
          <p class="forecasting-text">Sistem sedang mengumpulkan data historis untuk analisis prediktif yang akurat. Forecasting insights akan tersedia setelah minimal 3-7 hari data operasional terkumpul untuk memberikan prediksi yang reliable.</p>
        </div>
        <div class="forecasting-summary">
          <div class="summary-item">
            <i class="bi bi-hourglass-split"></i>
            <span>Status: <strong>Mengumpulkan Data</strong></span>
          </div>
          <div class="summary-item">
            <i class="bi bi-calendar-check"></i>
            <span>Ready: <strong>3-7 Hari</strong></span>
          </div>
          <div class="summary-item">
            <i class="bi bi-shield-check"></i>
            <span>Akurasi: <strong>95%+</strong></span>
          </div>
        </div>
      </div>
      <div class="forecasting-footer">
        <span><i class="bi bi-database"></i> Data Collection</span>
        <span class="forecast-badge"><i class="bi bi-gear"></i> Initializing</span>
      </div>
    </section>
    @endif

    <!-- Performa CS -->
    <section class="cs-performance">
      <h2>Performa CS Hari Ini:</h2>
      @if($csPerformances->isEmpty())
        <p>Belum ada data masuk hari ini.</p>
      @else
        <div class="cs-list">
          @foreach($csPerformances as $index => $cs)
            <div class="cs-item {{ $index >= 4 ? 'cs-hidden' : '' }}" style="margin-bottom: 1rem; cursor:pointer;" onclick="showCsModal({{ $cs->id }})">
              <div class="cs-info">
                <img src="{{ asset('images/icon.png') }}" alt="CS Avatar" />
                <div>
                  <p class="cs-nama">{{ $cs->nama_cs }}</p>
                  <p class="cs-tim">{{ $cs->tim }}</p>
                  <!-- Status Badge -->
                  @if($cs->is_blocked)
                    <span class="cs-status-badge blocked">
                      <i class="bi bi-x-circle-fill"></i> Not Active
                    </span>
                  @else
                    <span class="cs-status-badge active">
                      <i class="bi bi-check-circle-fill"></i> Active
                    </span>
                  @endif
                </div>
              </div>
              <div class="cs-perolehan">
                <p class="jumlah">Rp {{ number_format($cs->total_perolehan, 0, ',', '.') }}</p>
                @php
                  $target = $cs->target_harian ?? 0;
                  $perolehan = $cs->total_perolehan;
                  $persen = $target > 0 ? ($perolehan / $target) * 100 : 0;
                  if ($persen >= 100) {
                      $warnaPersen = 'green';
                      $ikon = '🎉';
                  } elseif ($persen >= 60) {
                      $warnaPersen = 'orange';
                      $ikon = '🟡';
                  } else {
                      $warnaPersen = 'red';
                      $ikon = '💸';
                  }
                  $lebarBar = min($persen, 100);
                  $selisih = $perolehan - $target;
                @endphp
                <p class="persen" style="color: {{ $warnaPersen }}">
                  @if($selisih < 0)
                    {{ $ikon }} Kurang Rp {{ number_format(abs($selisih), 0, ',', '.') }} dari Target
                  @else
                    {{ $ikon }} Lebih Rp {{ number_format($selisih, 0, ',', '.') }} dari Target
                  @endif
                </p>
                <p class="donasi-count" style="margin: 4px 0; font-size: 0.9rem; color: #333;">
                  💰 {{ $cs->jumlah_donasi ?? 0 }} Donasi Hari Ini
                </p>
                <p class="database-count" style="margin: 4px 0; font-size: 0.9rem; color: #555;">
                  🗃️ {{ $cs->jml_database ?? 0 }} Database
                </p>
                <div style="background-color: #eee; height: 8px; border-radius: 5px; overflow: hidden;">   
                  <div style="width: {{ $lebarBar }}%; background-color: {{ $warnaPersen }}; height: 100%;"></div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        @if($csPerformances->count() > 4)
          <div style="text-align: center; margin-top: 1rem; margin-bottom: 5rem;">
            <button id="toggleCsButton" onclick="toggleCS()" style="padding: 0.5rem 1rem; border: none; background-color: #046937; color: white; border-radius: 5px; cursor: pointer;">
              Tampilkan Semua
            </button>
          </div>
        @endif
      @endif
      <!-- Modal Pop Up Detail CS -->
      <div id="csModal" class="modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.5);">
        <div class="modal-content" style="background:#fff; margin:10% auto; padding:20px; border-radius:10px; width:90%; max-width:400px; position:relative;">
          <span class="close" onclick="closeCsModal()" style="position:absolute; top:10px; right:20px; font-size:24px; cursor:pointer;">&times;</span>
          <div id="csModalBody">
            <!-- Detail CS akan muncul di sini -->
          </div>
        </div>
      </div>

    <script>
    console.log('📦 Loading CS Modal script...');
    // Simpan data CS ke JS agar bisa diakses saat klik
    const csData = @json($csPerformances);
    console.log('📊 CS Data loaded:', csData.length, 'items');
    console.log('💾 CS Data size:', JSON.stringify(csData).length, 'bytes');

    function showCsModal(csId) {
      const cs = csData.find(item => item.id == csId);
      if (!cs) return;
      let persen = (cs.target_harian ?? 0) > 0 ? (cs.total_perolehan / cs.target_harian) * 100 : 0;
      let warnaPersen = persen >= 100 ? 'green' : persen >= 60 ? 'orange' : 'red';
      let tanda = persen >= 60 ? '+' : '-';
      let ikon = persen >= 100 ? '🎉' : persen >= 60 ? '🟡' : '💸';
      let lebarBar = Math.min(persen, 100);
      
      // Status Badge untuk modal
      let statusBadge = cs.is_blocked 
        ? '<span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:12px;font-size:0.8rem;background:#ef4444;color:white;margin-top:8px;"><i class="bi bi-x-circle-fill"></i> Not Active</span>'
        : '<span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:12px;font-size:0.8rem;background:#10b981;color:white;margin-top:8px;"><i class="bi bi-check-circle-fill"></i> Active</span>';

      document.getElementById('csModalBody').innerHTML = `
        <div style="text-align:center;">
          <img src="{{ asset('images/icon.png') }}" style="border-radius:50%; margin-bottom:10px; width:60px; height:60px;" />
          <h3>${cs.nama_cs}</h3>
          <p><b>Tim:</b> ${cs.tim}</p>
          <p><b>Status:</b> ${statusBadge}</p>
          <p><b>Perolehan:</b> Rp ${parseInt(cs.total_perolehan).toLocaleString('id-ID')}</p>
          <p><b>Target Harian:</b> Rp ${parseInt(cs.target_harian).toLocaleString('id-ID')}</p>
          <p style="color:${warnaPersen};"><b>${ikon} ${tanda}${Math.abs(persen).toFixed(1)}% dari target</b></p>
          <div style="background:#eee; height:8px; border-radius:5px; overflow:hidden; margin-bottom:10px;">
            <div style="width:${lebarBar}%; background:${warnaPersen}; height:100%;"></div>
          </div>
          <p><b>Jumlah Donasi Hari Ini:</b> ${cs.jumlah_donasi ?? 0}</p>
          <p><b>Database:</b> ${cs.jml_database ?? 0}</p>
          <p><b>Keterangan:</b> ${cs.keterangan ?? '-'}</p>
        </div>
      `;
      document.getElementById('csModal').style.display = 'block';
    }

    function closeCsModal() {
      document.getElementById('csModal').style.display = 'none';
    }
    console.log('✅ CS Modal script loaded');
    </script>

    <nav class="menu-bar">
      <div class="menu-item active">
        <i class="bi bi-house-door-fill"></i>
        <span>Home</span>
      </div>
      <a href="{{ route('chatbot') }}" class="menu-item">
        <i class="bi bi-robot"></i>
        <span>Chat AI</span>
      </a>
      <a href="{{ url('https://admin.abdashboard.com/')  }}" class="menu-item">
        <i class="bi bi-person-fill"></i>
        <span>Admin</span>
      </a>
    </nav>
  </div>

  <!-- JS -->
  <script>
    console.log('📦 Loading script3.js...');
  </script>
  <script src="{{ asset('js/scripts3.js') }}"></script>
  <script>
    console.log('✅ script3.js loaded');
    console.log('📦 Loading html5-qrcode...');
  </script>
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <script>
    console.log('✅ html5-qrcode loaded');
  </script>
  
  <!-- More Menu Bottom Sheet Script -->
  <script>
    console.log('📦 Loading More Menu script...');
    (function() {
      const moreBtn = document.getElementById('moreMenuBtn');
      const overlay = document.getElementById('moreMenuOverlay');
      const sheet = document.getElementById('moreMenuSheet');
      const closeBtn = document.getElementById('closeMoreMenu');

      function openMoreMenu() {
        overlay.classList.add('active');
        sheet.classList.add('active');
        document.body.style.overflow = 'hidden';
      }

      function closeMoreMenu() {
        overlay.classList.remove('active');
        sheet.classList.remove('active');
        document.body.style.overflow = '';
      }

      if (moreBtn) {
        moreBtn.addEventListener('click', openMoreMenu);
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', closeMoreMenu);
      }

      if (overlay) {
        overlay.addEventListener('click', closeMoreMenu);
      }

      // Close on ESC key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          closeMoreMenu();
        }
      });
      console.log('✅ More Menu script loaded');
    })();
  </script>

  <!-- User Profile Script -->
  <script>
    console.log('📦 Loading user-profile.js...');
  </script>
  <script src="{{ asset('js/user-profiles4.js') }}" defer></script>
  
  <!-- PWA JS - DISABLED FOR DEBUGGING -->
  <!--
  <script src="{{ asset('/sw.js') }}"></script>
  <script>
      if ("serviceWorker" in navigator) {
          navigator.serviceWorker.register("/sw.js").then(
              (registration) => {
                  console.log("Service worker registration succeeded:", registration);
              },
              (error) => {
                  console.error(`Service worker registration failed: ${error}`);
              }
          );
      } else {
          console.error("Service workers are not supported.");
      }
  </script>
  -->
  
  <!-- Unregister existing service worker -->
  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistrations().then(function(registrations) {
        for(let registration of registrations) {
          registration.unregister();
          console.log('Service Worker unregistered:', registration);
        }
      });
    }
  </script>
  <script>
    let deferredPrompt;

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        
        // Check if user has dismissed the prompt before OR already installed
        const hasSeenPrompt = localStorage.getItem('pwa_install_dismissed');
        const isInstalled = isPWAInstalled();
        
        if (!hasSeenPrompt && !isInstalled) {
            // Show bottom sheet after 3 seconds
            setTimeout(() => {
                showPWABottomSheet();
            }, 3000);
        }
    });

    // Check if PWA is already installed
    function isPWAInstalled() {
        // Check if running in standalone mode (PWA installed)
        if (window.matchMedia('(display-mode: standalone)').matches) {
            return true;
        }
        
        // Check if running as installed PWA on iOS
        if (window.navigator.standalone === true) {
            return true;
        }
        
        // Check localStorage flag (set when app is installed)
        if (localStorage.getItem('pwa_installed') === 'true') {
            return true;
        }
        
        return false;
    }

    // Listen for app installed event
    window.addEventListener('appinstalled', () => {
        console.log('PWA was installed');
        localStorage.setItem('pwa_installed', 'true');
        localStorage.setItem('pwa_install_dismissed', 'true');
        dismissPWASheet();
    });

    function showPWABottomSheet() {
        // Check if bottom sheet already exists
        if (document.getElementById('pwaBottomSheet')) return;

        const overlay = document.createElement('div');
        overlay.id = 'pwaOverlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9998;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;

        const bottomSheet = document.createElement('div');
        bottomSheet.id = 'pwaBottomSheet';
        bottomSheet.style.cssText = `
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 20px 20px 0 0;
            padding: 1.5rem;
            z-index: 9999;
            box-shadow: 0 -4px 24px rgba(0,0,0,0.15);
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            max-width: 480px;
            margin: 0 auto;
        `;

        bottomSheet.innerHTML = `
            <div style="width: 40px; height: 4px; background: #e5e7eb; border-radius: 2px; margin: 0 auto 1.25rem;"></div>
            
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.25rem;">
                <div style="width: 56px; height: 56px; background: linear-gradient(135deg, #00712D 0%, #005a24 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.75rem; flex-shrink: 0;">
                    <i class="bi bi-phone-fill"></i>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #1a1a1a; margin: 0 0 0.25rem 0;">Install Aplikasi</h3>
                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0;">Akses lebih cepat & bekerja offline</p>
                </div>
                <button onclick="dismissPWASheet()" style="background: none; border: none; color: #9ca3af; font-size: 1.5rem; padding: 0.25rem; cursor: pointer; line-height: 1;">
                    <i class="bi bi-x"></i>
                </button>
            </div>

            <div style="background: #f8f9fa; border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <i class="bi bi-lightning-charge-fill" style="color: #00712D; font-size: 1.25rem;"></i>
                    <span style="font-size: 0.875rem; color: #374151; font-weight: 500;">Akses instant tanpa browser</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <i class="bi bi-wifi-off" style="color: #00712D; font-size: 1.25rem;"></i>
                    <span style="font-size: 0.875rem; color: #374151; font-weight: 500;">Bekerja offline</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="bi bi-bell-fill" style="color: #00712D; font-size: 1.25rem;"></i>
                    <span style="font-size: 0.875rem; color: #374151; font-weight: 500;">Notifikasi real-time</span>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button onclick="dismissPWASheet(true)" style="flex: 1; padding: 0.875rem; background: #fff; color: #6b7280; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                    Nanti Saja
                </button>
                <button onclick="installPWA()" style="flex: 1; padding: 0.875rem; background: linear-gradient(135deg, #00712D 0%, #005a24 100%); color: #fff; border: none; border-radius: 10px; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(0, 113, 45, 0.3);">
                    <i class="bi bi-download"></i> Install Sekarang
                </button>
            </div>
        `;

        document.body.appendChild(overlay);
        document.body.appendChild(bottomSheet);

        // Trigger animation
        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
            bottomSheet.style.transform = 'translateY(0)';
        });

        // Close on overlay click
        overlay.addEventListener('click', () => dismissPWASheet());
    }

    function dismissPWASheet(remember = false) {
        const overlay = document.getElementById('pwaOverlay');
        const bottomSheet = document.getElementById('pwaBottomSheet');
        
        if (!overlay || !bottomSheet) return;

        overlay.style.opacity = '0';
        bottomSheet.style.transform = 'translateY(100%)';

        setTimeout(() => {
            overlay.remove();
            bottomSheet.remove();
        }, 400);

        if (remember) {
            localStorage.setItem('pwa_install_dismissed', 'true');
        }
    }

    function installPWA() {
        if (!deferredPrompt) {
            // Check if already installed
            if (isPWAInstalled()) {
                alert('Aplikasi sudah terinstall! Buka dari home screen perangkat Anda.');
            } else {
                alert('Browser tidak mendukung instalasi PWA atau aplikasi sudah terinstall');
            }
            dismissPWASheet();
            return;
        }

        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('PWA App installed');
                localStorage.setItem('pwa_installed', 'true');
                localStorage.setItem('pwa_install_dismissed', 'true');
            } else {
                console.log('PWA App dismissed');
            }
            deferredPrompt = null;
            dismissPWASheet();
        });
    }
</script>


</body>
</html>