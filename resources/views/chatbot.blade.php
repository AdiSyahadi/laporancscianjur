<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sakhi AI - AB Barat</title>
  <link rel="icon" type="image/png" href="https://lazalbahjah.org/wp-content/uploads/2024/03/11.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{ asset('css/chatbot/chatbot.css') }}">
  <!-- Marked.js for markdown parsing -->
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
</head>
<body>
  <div class="chat-wrapper" style="display: flex; flex-direction: column; height: 100%; min-height: 100vh; max-width: 100%;">
    <!-- Header -->
    <div class="chat-header">
      <button class="back-btn" onclick="window.location.href='{{ route('home') }}'">
        <i class="bi bi-arrow-left"></i>
      </button>
      <div class="header-info">
        <h1>Sakhi AI</h1>
        <div class="status">
          <span class="status-dot"></span>
          <span>Online & Ready to Help</span>
        </div>
      </div>
    </div>

    <!-- Chat Container -->
    <div class="chat-container" id="chatContainer">
      <!-- Welcome Screen -->
      <div class="welcome-screen" id="welcomeScreen">
        <div class="welcome-icon">
          <i class="bi bi-robot"></i>
        </div>
        <h2>Halo! 👋</h2>
        <p>Saya <strong>Sakhi AI</strong>, asisten cerdas LAZ Al-Bahjah wilayah barat. Siap membantu Anda dengan informasi donasi, statistik, dan pertanyaan lainnya.</p>
        
        <div class="quick-actions">
          <div class="quick-action" onclick="sendQuickMessage('Berapa total donasi hari ini?')">
            <div class="quick-action-icon">
              <i class="bi bi-cash-stack"></i>
            </div>
            <div class="quick-action-text">
              <h3>Total Donasi</h3>
              <p>Lihat perolehan hari ini</p>
            </div>
          </div>
          
          <div class="quick-action" onclick="sendQuickMessage('Berapa jumlah CS aktif?')">
            <div class="quick-action-icon">
              <i class="bi bi-people"></i>
            </div>
            <div class="quick-action-text">
              <h3>CS Aktif</h3>
              <p>Cek tim customer service</p>
            </div>
          </div>
          
          <div class="quick-action" onclick="sendQuickMessage('Bagaimana performa minggu ini?')">
            <div class="quick-action-icon">
              <i class="bi bi-graph-up"></i>
            </div>
            <div class="quick-action-text">
              <h3>Performa</h3>
              <p>Analisis trend donasi</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Typing Indicator -->
      <div class="message bot" style="display: none;">
        <div class="message-avatar">
          <i class="bi bi-robot"></i>
        </div>
        <div class="typing-indicator" id="typingIndicator">
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        </div>
      </div>
    </div>

    <!-- Input Area -->
    <div class="input-area">
      <div class="input-wrapper">
        <input 
          type="text" 
          id="chatInput" 
          placeholder="Ketik pesan Anda..."
          autocomplete="off"
        />
      </div>
      <button class="send-btn" id="sendBtn">
        <i class="bi bi-send-fill"></i>
      </button>
    </div>
  </div>

  <script>
    // Pass route to JavaScript
    const chatbotRoute = '{{ route("chatbot.chat") }}';
  </script>
  <script src="{{ asset('js/chatbot/chatbot.js') }}"></script>
</body>
</html>
