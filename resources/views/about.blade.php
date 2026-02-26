<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Aplikasi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: #f8f9fa;
      min-height: 100vh;
      padding: 0;
      overflow-x: hidden;
    }

    .container {
      max-width: 480px;
      margin: 0 auto;
      background: #fff;
      min-height: 100vh;
      position: relative;
    }

    .header {
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      color: #fff;
      padding: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .btn-back {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      background: rgba(255,255,255,0.2);
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-size: 1.25rem;
      transition: all 0.2s;
    }

    .btn-back:hover {
      background: rgba(255,255,255,0.3);
    }

    .header h1 {
      font-size: 1.125rem;
      font-weight: 600;
      flex: 1;
    }

    .hero-section {
      background: linear-gradient(180deg, #00712D 0%, #005a24 100%);
      color: #fff;
      padding: 3rem 1.5rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      border-radius: 50%;
      animation: pulse 4s ease-in-out infinite;
    }

    .hero-section::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -10%;
      width: 250px;
      height: 250px;
      background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
      border-radius: 50%;
      animation: pulse 6s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.5; }
      50% { transform: scale(1.1); opacity: 0.8; }
    }

    .hero-icon {
      width: 80px;
      height: 80px;
      background: rgba(255,255,255,0.95);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 2.5rem;
      backdrop-filter: blur(10px);
      position: relative;
      z-index: 1;
      padding: 0.75rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .hero-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .hero-title {
      font-size: 1.75rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      position: relative;
      z-index: 1;
    }

    .hero-subtitle {
      font-size: 1rem;
      opacity: 0.95;
      margin-bottom: 0.5rem;
      position: relative;
      z-index: 1;
    }

    .hero-version {
      display: inline-block;
      background: rgba(255,255,255,0.2);
      padding: 0.375rem 0.875rem;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-top: 0.75rem;
      position: relative;
      z-index: 1;
    }

    .content-section {
      padding: 2rem 1.5rem;
    }

    .section-title {
      font-size: 1.125rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
      gap: 0.625rem;
    }

    .section-title i {
      color: #00712D;
      font-size: 1.5rem;
    }

    .feature-grid {
      display: grid;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .feature-card {
      background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 1.25rem;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #00712D 0%, #005a24 100%);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .feature-card:hover {
      box-shadow: 0 8px 16px rgba(0, 113, 45, 0.15);
      transform: translateY(-2px);
      border-color: #00712D;
    }

    .feature-card:hover::before {
      opacity: 1;
    }

    .feature-header {
      display: flex;
      align-items: flex-start;
      gap: 0.875rem;
      margin-bottom: 0.75rem;
    }

    .feature-icon {
      width: 44px;
      height: 44px;
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.25rem;
      flex-shrink: 0;
      box-shadow: 0 4px 8px rgba(0, 113, 45, 0.2);
    }

    .feature-content h3 {
      font-size: 1rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 0.375rem;
    }

    .feature-content p {
      font-size: 0.875rem;
      color: #6b7280;
      line-height: 1.5;
    }

    .tech-stack {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
      margin-bottom: 2rem;
    }

    .tech-item {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 0.875rem;
      display: flex;
      align-items: center;
      gap: 0.625rem;
      transition: all 0.2s;
    }

    .tech-item:hover {
      border-color: #00712D;
      box-shadow: 0 4px 8px rgba(0, 113, 45, 0.1);
    }

    .tech-icon {
      width: 36px;
      height: 36px;
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #00712D;
      font-size: 1.125rem;
    }

    .tech-name {
      font-size: 0.875rem;
      font-weight: 600;
      color: #374151;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      border-radius: 12px;
      padding: 1.25rem;
      text-align: center;
      color: #fff;
      box-shadow: 0 4px 12px rgba(0, 113, 45, 0.25);
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 0.25rem;
      background: linear-gradient(180deg, #fff 0%, rgba(255,255,255,0.8) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-label {
      font-size: 0.75rem;
      opacity: 0.9;
      font-weight: 500;
    }

    .divider {
      height: 8px;
      background: #f8f9fa;
      margin: 2rem -1.5rem;
    }

    .info-box {
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
      border: 1px solid #86efac;
      border-radius: 12px;
      padding: 1.25rem;
      margin-bottom: 1.5rem;
    }

    .info-box-header {
      display: flex;
      align-items: center;
      gap: 0.625rem;
      margin-bottom: 0.75rem;
    }

    .info-box-icon {
      width: 32px;
      height: 32px;
      background: #00712D;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1rem;
    }

    .info-box-title {
      font-size: 1rem;
      font-weight: 700;
      color: #065f46;
    }

    .info-box-content {
      font-size: 0.875rem;
      color: #047857;
      line-height: 1.6;
    }

    .footer-section {
      background: #f8f9fa;
      padding: 2rem 1.5rem;
      text-align: center;
      border-top: 1px solid #e5e7eb;
    }

    .footer-logo {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.5rem;
    }

    .footer-text {
      font-size: 0.813rem;
      color: #6b7280;
      margin-bottom: 1rem;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      margin-bottom: 1rem;
    }

    .footer-link {
      color: #00712D;
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 600;
      transition: all 0.2s;
    }

    .footer-link:hover {
      color: #005a24;
    }

    .copyright {
      font-size: 0.75rem;
      color: #9ca3af;
    }

    @media (min-width: 768px) {
      body {
        background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
      }
      .container {
        margin-top: 2rem;
        margin-bottom: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        min-height: auto;
      }
      .header {
        border-radius: 16px 16px 0 0;
      }
      .tech-stack {
        grid-template-columns: repeat(3, 1fr);
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <a href="{{ route('home') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
      </a>
      <h1>Tentang Aplikasi</h1>
    </div>

    <div class="hero-section">
      <div class="hero-icon">
        <img src="https://lazalbahjah.org/wp-content/uploads/2024/03/11.png" alt="LAZ AL-BAHJAH">
      </div>
      <h2 class="hero-title">SATU DATA</h2>
      <p class="hero-subtitle">LAZ AL BAHJAH WILAYAH BARAT</p>
      <span class="hero-version">v2.0 - Enterprise Edition</span>
    </div>

    <div class="content-section">
      <div class="section-title">
        <i class="bi bi-stars"></i>
        Fitur Unggulan
      </div>

      <div class="feature-grid">
        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-lightning-charge-fill"></i>
            </div>
            <div class="feature-content">
              <h3>Real-time AI Forecasting</h3>
              <p>Prediksi perolehan dengan machine learning, update otomatis setiap 30 menit berdasarkan data terkini.</p>
            </div>
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="feature-content">
              <h3>Smart Analytics</h3>
              <p>Analisis mendalam performa CS, trend harian, dan insight strategis untuk optimasi fundraising.</p>
            </div>
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-shield-check"></i>
            </div>
            <div class="feature-content">
              <h3>Enterprise Security</h3>
              <p>Rate limiting, security headers, audit logging, dan enkripsi data untuk perlindungan maksimal.</p>
            </div>
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-phone-fill"></i>
            </div>
            <div class="feature-content">
              <h3>Mobile-First Design</h3>
              <p>Interface responsif dengan PWA support, optimized untuk produktivitas di lapangan.</p>
            </div>
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-people-fill"></i>
            </div>
            <div class="feature-content">
              <h3>CRM Terintegrasi</h3>
              <p>Manajemen donatur, partnership, dan database terpusat dengan lookup system cepat.</p>
            </div>
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-header">
            <div class="feature-icon">
              <i class="bi bi-calendar-check"></i>
            </div>
            <div class="feature-content">
              <h3>Smart Attendance</h3>
              <p>Absensi digital dengan GPS tracking dan photo verification untuk akurasi kehadiran.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <div class="section-title">
        <i class="bi bi-cpu-fill"></i>
        Teknologi Stack
      </div>

      <div class="tech-stack">
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-code-slash"></i>
          </div>
          <span class="tech-name">Laravel</span>
        </div>
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-robot"></i>
          </div>
          <span class="tech-name">AI Engine</span>
        </div>
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-database-fill"></i>
          </div>
          <span class="tech-name">MySQL</span>
        </div>
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-palette-fill"></i>
          </div>
          <span class="tech-name">Modern CSS</span>
        </div>
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-bar-chart-fill"></i>
          </div>
          <span class="tech-name">Analytics</span>
        </div>
        <div class="tech-item">
          <div class="tech-icon">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <span class="tech-name">Security+</span>
        </div>
      </div>

      <div class="divider"></div>

      <div class="section-title">
        <i class="bi bi-award-fill"></i>
        Statistik Aplikasi
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value">19+</div>
          <div class="stat-label">Active CS</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">1K+</div>
          <div class="stat-label">Daily Records</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">99.9%</div>
          <div class="stat-label">Uptime</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">&lt;2s</div>
          <div class="stat-label">Load Time</div>
        </div>
      </div>

      <div class="info-box">
        <div class="info-box-header">
          <div class="info-box-icon">
            <i class="bi bi-lightbulb-fill"></i>
          </div>
          <h3 class="info-box-title">Mengapa AB Barat Dashboard?</h3>
        </div>
        <div class="info-box-content">
          Dibangun khusus untuk memaksimalkan efisiensi fundraising dengan pendekatan data-driven. Sistem AI kami menganalisis pola perolehan, memberikan rekomendasi strategis, dan memprediksi target pencapaian secara real-time. Dengan fokus pada user experience dan keamanan enterprise-level, aplikasi ini menjadi solusi komprehensif untuk manajemen operasional modern.
        </div>
      </div>

      <div class="info-box" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-color: #86efac; cursor: pointer;" onclick="showPWAInstallPrompt()">
        <div class="info-box-header">
          <div class="info-box-icon">
            <i class="bi bi-phone-fill"></i>
          </div>
          <h3 class="info-box-title">Install Aplikasi</h3>
        </div>
        <div class="info-box-content">
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <span>Install untuk akses lebih cepat & bekerja offline</span>
            <i class="bi bi-download" style="font-size: 1.5rem; color: #00712D;"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-section">
      <!--<div class="footer-logo">AB BARAT</div>-->
      <p class="footer-text">
        Powered by AI • Built with Modern Technology
      </p>
      <!--<div class="footer-links">-->
      <!--  <a href="#" class="footer-link">Privacy Policy</a>-->
      <!--  <a href="#" class="footer-link">Terms of Service</a>-->
      <!--  <a href="#" class="footer-link">Support</a>-->
      <!--</div>-->
      <p class="copyright">
        © 2025 Team IT AB BARAT.
      </p>
    </div>
  </div>

  <script>
    let deferredPrompt;

    // Capture the beforeinstallprompt event
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
    });

    // Listen for app installed event
    window.addEventListener('appinstalled', () => {
        console.log('PWA was installed');
        localStorage.setItem('pwa_installed', 'true');
        alert('Aplikasi berhasil diinstall! Buka dari home screen perangkat Anda.');
    });

    // Check if PWA is already installed
    function isPWAInstalled() {
        if (window.matchMedia('(display-mode: standalone)').matches) {
            return true;
        }
        if (window.navigator.standalone === true) {
            return true;
        }
        if (localStorage.getItem('pwa_installed') === 'true') {
            return true;
        }
        return false;
    }

    function showPWAInstallPrompt() {
        // Check if already installed
        if (isPWAInstalled()) {
            alert('Aplikasi sudah terinstall! Buka dari home screen perangkat Anda.');
            return;
        }

        if (!deferredPrompt) {
            alert('Browser tidak mendukung instalasi PWA. Gunakan Chrome/Edge di Android atau Safari di iOS.');
            return;
        }

        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('PWA App installed');
                localStorage.setItem('pwa_installed', 'true');
            } else {
                console.log('PWA App dismissed');
            }
            deferredPrompt = null;
        });
    }
  </script>
</body>
</html>
