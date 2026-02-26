<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#059669"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <title>Blokir CS</title>
  <link rel="stylesheet" href="{{ asset('css/styles17.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f5f7fa; }
    .header-page { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .header-page a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    .header-page h1 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #2d3748;
      margin: 0;
    }
    .form-container { 
      background: white; 
      padding: 1.5rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      max-width: 600px;
      margin: 0 auto;
    }
    .form-container label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      color: #2d3748;
      margin: 1rem 0 0.5rem 0;
      font-size: 0.9rem;
    }
    .form-container label i { color: #059669; }
    .form-container input,
    .form-container select,
    .form-container textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.95rem;
      background: white;
    }
    .form-container input:focus,
    .form-container select:focus,
    .form-container textarea:focus {
      outline: none;
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
    }
    .form-actions {
      margin-top: 2rem;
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
      transition: all 0.2s;
    }
    .btn-submit:hover {
      background: #047857;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(5,150,105,0.3);
    }
    .btn-back {
      background: white;
      color: #059669;
      padding: 0.875rem 1.5rem;
      border: 1px solid #059669;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s;
    }
    .btn-back:hover {
      background: #f0fdf4;
    }
    .alert {
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 1px solid #86efac;
    }
    textarea {
      min-height: 100px;
      resize: vertical;
    }
  </style>
</head>
<body>
  <div class="app-container" style="max-width: 600px;">
    <div class="header-page">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <h1><i class="bi bi-person-x"></i> Blokir CS</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
      <i class="bi bi-check-circle-fill"></i>
      <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="form-container">
      <form action="{{ route('blokir-cs.store') }}" method="POST">
        @csrf

        <label for="nama_cs">
          <i class="bi bi-person-fill"></i>
          Nama CS
        </label>
        <select name="nama_cs" id="nama_cs" required>
          <option value="">-- Pilih CS --</option>
          @foreach($csList as $cs)
            <option value="{{ $cs }}">{{ $cs }}</option>
          @endforeach
        </select>

        <label for="tanggal_blokir">
          <i class="bi bi-calendar-event"></i>
          Tanggal Blokir
        </label>
        <input type="date" name="tanggal_blokir" id="tanggal_blokir" value="{{ date('Y-m-d') }}" required>

        <label for="jam_blokir">
          <i class="bi bi-clock"></i>
          Jam Blokir
        </label>
        <input type="time" name="jam_blokir" id="jam_blokir" value="{{ date('H:i') }}" required>

        <label for="alasan_blokir">
          <i class="bi bi-exclamation-triangle"></i>
          Alasan Blokir
        </label>
        <textarea name="alasan_blokir" id="alasan_blokir" placeholder="Masukkan alasan pemblokiran CS..." required></textarea>

        <label for="catatan">
          <i class="bi bi-chat-left-text"></i>
          Catatan Tambahan (Opsional)
        </label>
        <textarea name="catatan" id="catatan" placeholder="Catatan tambahan jika diperlukan..."></textarea>

        <div class="form-actions">
          <a href="{{ url('/') }}" class="btn-back">
            <i class="bi bi-x-circle"></i> Batal
          </a>
          <button type="submit" class="btn-submit">
            <i class="bi bi-shield-x"></i> Blokir CS
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
