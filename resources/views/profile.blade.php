<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya</title>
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
      padding: 0;
      margin: 0;
    }

    .profile-header {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 2rem 1rem;
      background: linear-gradient(180deg, #00712D 0%, #005a24 100%);
      color: #fff;
      gap: 1rem;
    }

    .profile-photo-wrapper {
      position: relative;
    }

    .profile-photo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255,255,255,0.3);
    }

    .profile-photo-placeholder {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: #fff;
      font-weight: 700;
      border: 4px solid rgba(255,255,255,0.3);
    }

    .profile-info {
      text-align: center;
    }

    .profile-info h2 {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 0.25rem;
    }

    .profile-info p {
      color: rgba(255,255,255,0.9);
      font-size: 0.875rem;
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

    .form-section {
      padding: 1.5rem 1rem;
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

    .form-input:disabled {
      background: #f9fafb;
      cursor: not-allowed;
    }

    .file-input {
      width: 100%;
      padding: 0.75rem;
      border: 2px dashed #e5e7eb;
      border-radius: 8px;
      cursor: pointer;
      background: #f9fafb;
      font-size: 0.875rem;
      transition: all 0.2s;
    }

    .file-input:hover {
      border-color: #00712D;
      background: #f0fdf4;
    }

    .btn-group {
      display: flex;
      gap: 0.75rem;
      margin-top: 1.5rem;
      flex-direction: column;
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

    .btn-secondary {
      background: #fff;
      color: #666;
      border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover {
      background: #f9fafb;
    }

    .divider {
      height: 8px;
      background: #f8f9fa;
      margin: 0;
    }

    .section-title {
      font-size: 1rem;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .error-text {
      color: #dc2626;
      font-size: 0.75rem;
      margin-top: 0.25rem;
      display: block;
    }

    .photo-preview {
      margin-top: 0.75rem;
      display: none;
    }

    .photo-preview img {
      max-width: 100%;
      border-radius: 8px;
      border: 2px solid #e5e7eb;
    }

    .form-hint {
      color: #6b7280;
      font-size: 0.75rem;
      margin-top: 0.25rem;
      display: block;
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
      <h1>Profil Saya</h1>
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

    <div class="card">
      <div class="profile-header">
        <div class="profile-photo-wrapper">
          @if($user->profile_photo)
            <img src="{{ 'https://abbarat.abdashboard.com/' . $user->profile_photo }}" alt="Profile Photo" class="profile-photo">
          @else
            <div class="profile-photo-placeholder">
              {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
          @endif
        </div>
        <div class="profile-info">
          <h2>{{ $user->name }}</h2>
          <p><i class="bi bi-envelope"></i> {{ $user->email }}</p>
        </div>
      </div>

      <div class="form-section">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="section-title">
            <i class="bi bi-person-fill"></i> Informasi Pribadi
          </div>

          <div class="form-group">
            <label class="form-label" for="name">
              Nama Lengkap
            </label>
            <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <small class="error-text">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="email">
              Email
            </label>
            <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            @error('email')
              <small class="error-text">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="profile_photo">
              <i class="bi bi-camera"></i> Foto Profil
            </label>
            <input type="file" name="profile_photo" id="profile_photo" class="file-input" accept="image/*">
            <small class="form-hint">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            @error('profile_photo')
              <small class="error-text">{{ $message }}</small>
            @enderror
            <div class="photo-preview" id="photoPreview">
              <img id="previewImage" src="" alt="Preview">
            </div>
          </div>

          @if($user->profile_photo)
            <div class="form-group">
              <form method="POST" action="{{ route('profile.deletePhoto') }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus foto profil?')">
                  <i class="bi bi-trash"></i> Hapus Foto Profil
                </button>
              </form>
            </div>
          @endif

          <div class="divider"></div>

          <div class="section-title">
            <i class="bi bi-shield-lock"></i> Ubah Password (Opsional)
          </div>

          <div class="form-group">
            <label class="form-label" for="current_password">
              Password Saat Ini
            </label>
            <input type="password" name="current_password" id="current_password" class="form-input" placeholder="Kosongkan jika tidak ingin ubah password">
            @error('current_password')
              <small class="error-text">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="new_password">
              Password Baru
            </label>
            <input type="password" name="new_password" id="new_password" class="form-input" placeholder="Minimal 8 karakter">
            @error('new_password')
              <small class="error-text">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="new_password_confirmation">
              Konfirmasi Password Baru
            </label>
            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-input" placeholder="Ulangi password baru">
          </div>

          <div class="btn-group">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('home') }}" class="btn btn-secondary">
              <i class="bi bi-x-circle"></i> Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Preview foto sebelum upload
    document.getElementById('profile_photo').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('previewImage').src = e.target.result;
          document.getElementById('photoPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>
