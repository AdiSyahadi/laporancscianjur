<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="theme-color" content="#059669">
  <meta name="description" content="Login - LAZ AL-BAHJAH Barat">
  <link rel="manifest" href="/manifest.json">
  <title>Login - LAZ AL-BAHJAH</title>
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      background: #f5f7fa;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      overflow-y: auto;
    }

    .login-container {
      max-width: 420px;
      width: 100%;
      margin: auto;
    }

    .login-card {
      background: white;
      border-radius: 1.5rem;
      padding: 2rem 1.75rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .logo-section {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .logo-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, #059669, #047857);
      border-radius: 1.25rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 0.875rem;
      box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3);
    }

    .logo-icon i {
      font-size: 2.25rem;
      color: white;
    }

    .app-name {
      font-size: 1.375rem;
      font-weight: 800;
      color: #059669;
      margin-bottom: 0.25rem;
    }

    .app-tagline {
      font-size: 0.8125rem;
      color: #6b7280;
    }

    .welcome-text {
      font-size: 1.0625rem;
      font-weight: 600;
      color: #2d3748;
      margin-bottom: 0.375rem;
    }

    .subtitle-text {
      font-size: 0.8125rem;
      color: #6b7280;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.8125rem;
      font-weight: 600;
      color: #2d3748;
      margin-bottom: 0.5rem;
    }

    .form-label i {
      color: #059669;
      font-size: 1rem;
    }

    .form-input {
      width: 100%;
      padding: 0.75rem 0.875rem;
      border: 1px solid #e2e8f0;
      border-radius: 0.75rem;
      font-size: 0.875rem;
      color: #2d3748;
      background: white;
      transition: all 0.2s;
    }

    .form-input:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
    }

    .form-input::placeholder {
      color: #9ca3af;
    }

    .remember-section {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.25rem;
    }

    .remember-section input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #059669;
    }

    .remember-section label {
      font-size: 0.875rem;
      color: #4b5563;
      cursor: pointer;
    }

    .btn-login {
      width: 100%;
      padding: 0.875rem;
      background: linear-gradient(135deg, #059669, #047857);
      color: white;
      border: none;
      border-radius: 0.75rem;
      font-size: 0.9375rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.625rem;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
      transition: all 0.2s;
      margin-bottom: 0.5rem;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(5, 150, 105, 0.4);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .btn-login i {
      font-size: 1.125rem;
    }

    .error-alert {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fca5a5;
      padding: 0.75rem 0.875rem;
      border-radius: 0.75rem;
      font-size: 0.8125rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .error-alert i {
      font-size: 1.125rem;
      flex-shrink: 0;
    }

    @media (max-width: 480px) {
      .login-card {
        padding: 2rem 1.5rem;
      }

      .logo-icon {
        width: 70px;
        height: 70px;
      }

      .logo-icon i {
        font-size: 2rem;
      }

      .app-name {
        font-size: 1.25rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="logo-section">
        <div class="logo-icon" style="background: white; box-shadow: 0 8px 20px rgba(5,150,105,0.15); display: flex; align-items: center; justify-content: center;">
          <img src="https://lazalbahjah.org/wp-content/uploads/2024/03/11.png" alt="Logo LAZ Al-Bahjah" style="height:70px;width:70px;object-fit:contain;display:block;" />
        </div>
        <h1 class="app-name">LAZ AL-BAHJAH</h1>
        <p class="app-tagline">Wilayah Barat</p>
      </div>

      <h2 class="welcome-text">Selamat Datang Kembali</h2>
      <p class="subtitle-text">Silakan masuk untuk melanjutkan</p>

      @if ($errors->any())
        <div class="error-alert">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span id="errorMessage">{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" id="loginForm">
        @csrf
        
        <div class="form-group">
          <label class="form-label" for="email">
            <i class="bi bi-envelope"></i> Email
          </label>
          <input type="email" name="email" id="email" class="form-input" required autofocus value="{{ old('email') }}" placeholder="nama@email.com" />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">
            <i class="bi bi-lock"></i> Password
          </label>
          <input type="password" name="password" id="password" class="form-input" required placeholder="Minimal 8 karakter" minlength="8" />
          @error('password')
            <small style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</small>
          @enderror
        </div>

        <div class="remember-section">
          <input type="checkbox" name="remember" id="remember">
          <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-login" id="loginBtn">
          <i class="bi bi-box-arrow-in-right"></i> <span id="btnText">Masuk</span>
        </button>
      </form>
    </div>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const btnText = document.getElementById('btnText');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const errorMessage = document.getElementById('errorMessage')?.textContent || '';
    
    // Disable form
    function disableForm() {
      emailInput.disabled = true;
      passwordInput.disabled = true;
      loginBtn.disabled = true;
      loginBtn.style.opacity = '0.5';
      loginBtn.style.cursor = 'not-allowed';
    }
    
    // Enable form
    function enableForm() {
      emailInput.disabled = false;
      passwordInput.disabled = false;
      loginBtn.disabled = false;
      loginBtn.style.opacity = '1';
      loginBtn.style.cursor = 'pointer';
      btnText.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> <span>Masuk</span>';
    }
    
    // Update countdown
    function updateCountdown(lockoutEnd, lockoutKey) {
      const now = Date.now();
      const remaining = Math.max(0, Math.ceil((lockoutEnd - now) / 1000));
      
      if (remaining > 0) {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        btnText.innerHTML = `<i class="bi bi-lock-fill"></i> Tunggu ${minutes}:${seconds.toString().padStart(2, '0')}`;
        disableForm();
        setTimeout(() => updateCountdown(lockoutEnd, lockoutKey), 1000);
      } else {
        localStorage.removeItem(lockoutKey);
        enableForm();
      }
    }
    
    // Check lockout on page load
    function checkLockout() {
      // Check all possible lockout keys in localStorage
      for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (key && key.startsWith('login_lockout_')) {
          const lockoutEnd = parseInt(localStorage.getItem(key));
          const now = Date.now();
          
          if (lockoutEnd > now) {
            // Still locked out
            updateCountdown(lockoutEnd, key);
            return true;
          } else {
            // Expired lockout, remove it
            localStorage.removeItem(key);
          }
        }
      }
      return false;
    }
    
    // Check immediately on page load
    checkLockout();
    
    // Handle new lockout from server error
    if (errorMessage.includes('Terlalu banyak percobaan login')) {
      const minutesMatch = errorMessage.match(/(\d+)\s*menit/);
      const minutes = minutesMatch ? parseInt(minutesMatch[1]) : 5;
      const lockoutSeconds = minutes * 60;
      
      const lockoutKey = 'login_lockout_' + (emailInput.value || 'unknown');
      let lockoutEnd = localStorage.getItem(lockoutKey);
      
      if (!lockoutEnd) {
        lockoutEnd = Date.now() + (lockoutSeconds * 1000);
        localStorage.setItem(lockoutKey, lockoutEnd);
      } else {
        lockoutEnd = parseInt(lockoutEnd);
      }
      
      updateCountdown(lockoutEnd, lockoutKey);
    }
    
    // Prevent form submission when disabled
    loginForm.addEventListener('submit', function(e) {
      if (loginBtn.disabled) {
        e.preventDefault();
        return false;
      }
    });
  </script>
</body>
</html>
