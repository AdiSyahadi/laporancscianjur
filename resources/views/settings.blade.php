<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan</title>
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
    }

    .container {
      max-width: 480px;
      margin: 0 auto;
      background: #fff;
      min-height: 100vh;
    }

    .header {
      background: #00712D;
      color: #fff;
      padding: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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

    .card {
      background: #fff;
      padding: 1.5rem 1rem;
      margin: 0;
    }

    .alert {
      padding: 0.875rem 1rem;
      margin: 1rem;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.875rem;
    }

    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 1px solid #6ee7b7;
    }

    .alert-error {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fca5a5;
    }

    .section-title {
      font-size: 1rem;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .section-description {
      color: #6b7280;
      font-size: 0.813rem;
      margin-bottom: 1.25rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-label {
      display: block;
      font-size: 0.813rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 0.5rem;
    }

    .form-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      font-size: 0.875rem;
      transition: all 0.2s;
    }

    .form-input:focus {
      outline: none;
      border-color: #00712D;
      box-shadow: 0 0 0 3px rgba(0, 113, 45, 0.1);
    }

    .btn {
      width: 100%;
      padding: 0.875rem;
      border: none;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .btn-primary {
      background: #00712D;
      color: #fff;
    }

    .btn-primary:hover {
      background: #005a24;
    }

    .btn-danger {
      background: #ef4444;
      color: #fff;
    }

    .btn-danger:hover {
      background: #dc2626;
    }

    .error-text {
      color: #dc2626;
      font-size: 0.75rem;
      margin-top: 0.25rem;
      display: block;
    }

    .divider {
      height: 8px;
      background: #f8f9fa;
      margin: 1.5rem -1rem;
    }

    .warning-box {
      background: #fef3c7;
      border: 1px solid #fbbf24;
      border-radius: 8px;
      padding: 0.875rem;
      margin-bottom: 1.25rem;
      display: flex;
      gap: 0.625rem;
      font-size: 0.813rem;
      color: #92400e;
    }

    .warning-box i {
      font-size: 1.125rem;
      flex-shrink: 0;
    }

    @media (min-width: 768px) {
      body {
        background: #e5e7eb;
      }
      .container {
        margin-top: 2rem;
        margin-bottom: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        min-height: auto;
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
      <h1>Pengaturan</h1>
    </div>

    @if(session('success'))
      <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ $errors->first() }}
      </div>
    @endif

    <!-- Ubah Password -->
    <div class="card">
      <div class="section-title">
        <i class="bi bi-shield-lock"></i> Ubah Password
      </div>
      <p class="section-description">
        Pastikan akun Anda menggunakan password yang kuat dan aman.
      </p>

      <form method="POST" action="{{ route('settings.updatePassword') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
          <label class="form-label" for="current_password">
            Password Saat Ini
          </label>
          <input type="password" name="current_password" id="current_password" class="form-input" required>
          @error('current_password')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label" for="new_password">
            Password Baru
          </label>
          <input type="password" name="new_password" id="new_password" class="form-input" required minlength="8" placeholder="Minimal 8 karakter">
          @error('new_password')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label" for="new_password_confirmation">
            Konfirmasi Password Baru
          </label>
          <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-input" required placeholder="Ulangi password baru">
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save"></i> Perbarui Password
        </button>
      </form>
    </div>

    <div class="divider"></div>

    <!-- Logout dari Semua Perangkat -->
    <div class="card">
      <div class="section-title">
        <i class="bi bi-phone-fill"></i> Kelola Sesi Login
      </div>
      <p class="section-description">
        Logout dari semua perangkat lain yang sedang menggunakan akun Anda.
      </p>

      <div class="warning-box">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
          <strong>Perhatian!</strong> Tindakan ini akan mengeluarkan Anda dari semua perangkat lain yang sedang login dengan akun ini. Perangkat saat ini akan tetap login.
        </div>
      </div>

      <form method="POST" action="{{ route('settings.logoutAllDevices') }}" onsubmit="return confirm('Yakin ingin logout dari semua perangkat lain?')">
        @csrf
        @method('POST')

        <div class="form-group">
          <label class="form-label" for="password">
            Konfirmasi Password
          </label>
          <input type="password" name="password" id="password" class="form-input" required placeholder="Masukkan password Anda">
          @error('password')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <button type="submit" class="btn btn-danger">
          <i class="bi bi-box-arrow-right"></i> Logout dari Semua Perangkat
        </button>
      </form>
    </div>
  </div>
</body>
</html>
