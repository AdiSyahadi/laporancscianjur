<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sakhi AI - AB Barat</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- Marked.js for markdown parsing -->
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      height: 100vh;
      margin: 0;
      padding: 0;
      overflow: hidden;
    }

    /* Header */
    .chat-header {
      background: linear-gradient(135deg, #00712D 0%, #005a24 100%);
      color: white;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      position: relative;
      z-index: 10;
    }

    .back-btn {
      background: rgba(255,255,255,0.2);
      border: none;
      color: white;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s;
    }

    .back-btn:hover {
      background: rgba(255,255,255,0.3);
      transform: scale(1.05);
    }

    .header-info {
      flex: 1;
    }

    .header-info h1 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 2px;
    }

    .status {
      font-size: 12px;
      opacity: 0.9;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .status-dot {
      width: 8px;
      height: 8px;
      background: #4ade80;
      border-radius: 50%;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }

    /* Chat Container */
    .chat-container {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 8px 20px 16px 20px;
      background: white;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    /* Messages */
    .message {
      display: flex;
      gap: 10px;
      max-width: 85%;
      animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .message.user {
      align-self: flex-end;
      flex-direction: row-reverse;
    }

    .message-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .message.bot .message-avatar {
      background: linear-gradient(135deg, #00712D, #005a24);
      color: white;
    }

    .message.user .message-avatar {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: white;
    }

    .message-content {
      background: #f3f4f6;
      padding: 12px 16px;
      border-radius: 18px;
      position: relative;
    }

    .message.user .message-content {
      background: linear-gradient(135deg, #00712D, #005a24);
      color: white;
    }

    .message-text {
      font-size: 14px;
      line-height: 1.5;
      word-wrap: break-word;
    }

    /* Markdown Styling */
    .message-text strong {
      font-weight: 600;
      color: inherit;
    }

    .message.user .message-text strong {
      font-weight: 700;
    }

    .message-text ul,
    .message-text ol {
      margin: 8px 0;
      padding-left: 20px;
    }

    .message-text li {
      margin: 4px 0;
    }

    .message-text p {
      margin: 6px 0;
    }

    .message-text p:first-child {
      margin-top: 0;
    }

    .message-text p:last-child {
      margin-bottom: 0;
    }

    .message-time {
      font-size: 11px;
      color: #9ca3af;
      margin-top: 4px;
    }

    .message.user .message-time {
      color: rgba(255,255,255,0.7);
    }

    /* Typing Indicator */
    .typing-indicator {
      display: none;
      padding: 12px 16px;
      background: #f3f4f6;
      border-radius: 18px;
      width: fit-content;
    }

    .typing-indicator.active {
      display: flex;
      gap: 4px;
    }

    .typing-dot {
      width: 8px;
      height: 8px;
      background: #9ca3af;
      border-radius: 50%;
      animation: typing 1.4s infinite;
    }

    .typing-dot:nth-child(2) {
      animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
      animation-delay: 0.4s;
    }

    @keyframes typing {
      0%, 60%, 100% {
        transform: translateY(0);
      }
      30% {
        transform: translateY(-10px);
      }
    }

    /* Suggestions */
    .suggestions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin: 10px 0;
    }

    .suggestion-chip {
      background: white;
      border: 1px solid #e5e7eb;
      padding: 8px 14px;
      border-radius: 20px;
      font-size: 13px;
      cursor: pointer;
      transition: all 0.2s;
    }

    .suggestion-chip:hover {
      background: #f9fafb;
      border-color: #00712D;
      color: #00712D;
    }

    /* Input Area */
    .input-area {
      background: white;
      padding: 16px 20px;
      border-top: 1px solid #e5e7eb;
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .input-wrapper {
      flex: 1;
      background: #f3f4f6;
      border-radius: 24px;
      display: flex;
      align-items: center;
      padding: 0 16px;
    }

    #chatInput {
      flex: 1;
      background: transparent;
      border: none;
      padding: 12px 0;
      font-size: 14px;
      outline: none;
    }

    .send-btn {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: none;
      background: linear-gradient(135deg, #00712D, #005a24);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s;
      font-size: 18px;
    }

    .send-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0,113,45,0.3);
    }

    .send-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: scale(1);
    }

    /* Welcome Screen */
    .welcome-screen {
      text-align: center;
      padding: 4px 20px 8px 20px;
      max-width: 100%;
    }

    .welcome-icon {
      width: 56px;
      height: 56px;
      background: linear-gradient(135deg, #00712D, #005a24);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      color: white;
      margin: 0 auto 8px;
      box-shadow: 0 8px 20px rgba(0,113,45,0.2);
    }

    .welcome-screen h2 {
      font-size: 20px;
      color: #1f2937;
      margin-bottom: 4px;
    }

    .welcome-screen p {
      font-size: 13px;
      color: #6b7280;
      margin-bottom: 12px;
      line-height: 1.4;
    }

    /* Quick Actions */
    .quick-actions {
      display: grid;
      gap: 8px;
      margin-top: 8px;
    }

    .quick-action {
      background: white;
      border: 1px solid #e5e7eb;
      padding: 12px;
      border-radius: 12px;
      text-align: left;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .quick-action:hover {
      border-color: #00712D;
      box-shadow: 0 4px 12px rgba(0,113,45,0.1);
      transform: translateY(-2px);
    }

    .quick-action-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #00712D15, #00712D05);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #00712D;
      font-size: 18px;
      flex-shrink: 0;
    }

    .quick-action-text {
      flex: 1;
    }

    .quick-action-text h3 {
      font-size: 14px;
      font-weight: 600;
      color: #1f2937;
      margin-bottom: 1px;
    }

    .quick-action-text p {
      font-size: 11px;
      color: #6b7280;
      margin: 0;
    }

    /* Scrollbar */
    .chat-container::-webkit-scrollbar {
      width: 6px;
    }

    .chat-container::-webkit-scrollbar-track {
      background: #f3f4f6;
    }

    .chat-container::-webkit-scrollbar-thumb {
      background: #d1d5db;
      border-radius: 3px;
    }

    .chat-container::-webkit-scrollbar-thumb:hover {
      background: #9ca3af;
    }

    /* Force Mobile-Only Layout */
    @media (min-width: 768px) {
      body {
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
      }

      .chat-wrapper {
        max-width: 480px !important;
        width: 480px !important;
        height: 90vh;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
      }

      .chat-header {
        border-radius: 16px 16px 0 0;
      }
    }
  </style>
</head>
<body>
  <div class="chat-wrapper" style="display: flex; flex-direction: column; height: 100%; min-height: 100vh; max-width: 100%;">
    <!-- Header -->
    <div class="chat-header">
      <button class="back-btn" onclick="window.location.href='{{ url('/index') }}'">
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
        <p>Saya <strong>Sakhi AI</strong>, asisten cerdas AB Barat. Siap membantu Anda dengan informasi donasi, statistik, dan pertanyaan lainnya.</p>
        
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
    const chatContainer = document.getElementById('chatContainer');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const welcomeScreen = document.getElementById('welcomeScreen');
    const typingIndicator = document.getElementById('typingIndicator');

    // Data dari server (dari index)
    const appData = {
      total_donasi: {{ $total_donasi ?? 0 }},
      jumlah_donatur: {{ $jumlah_donatur ?? 0 }},
      jumlah_csAktif: {{ $jumlah_csAktif ?? 0 }},
      jumlah_donasi: {{ $jumlah_donasi ?? 0 }}
    };

    // Auto-scroll to bottom
    function scrollToBottom() {
      chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // Get current time
    function getCurrentTime() {
      const now = new Date();
      return now.getHours().toString().padStart(2, '0') + ':' + 
             now.getMinutes().toString().padStart(2, '0');
    }

    // Add message
    function addMessage(text, isUser = false) {
      // Hide welcome screen on first message
      if (welcomeScreen) {
        welcomeScreen.style.display = 'none';
      }

      const messageDiv = document.createElement('div');
      messageDiv.className = `message ${isUser ? 'user' : 'bot'}`;
      
      messageDiv.innerHTML = `
        <div class="message-avatar">
          <i class="bi bi-${isUser ? 'person-fill' : 'robot'}"></i>
        </div>
        <div class="message-content">
          <div class="message-text">${isUser ? text : marked.parse(text)}</div>
          <div class="message-time">${getCurrentTime()}</div>
        </div>
      `;
      
      chatContainer.appendChild(messageDiv);
      scrollToBottom();
    }

    // Show typing indicator
    function showTyping() {
      typingIndicator.classList.add('active');
      typingIndicator.parentElement.style.display = 'flex';
      scrollToBottom();
    }

    // Hide typing indicator
    function hideTyping() {
      typingIndicator.classList.remove('active');
      typingIndicator.parentElement.style.display = 'none';
    }

    // Call Gemini API for real AI response
    async function getAIResponse(message) {
      try {
        const response = await fetch('{{ route("chatbot.chat") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ message: message })
        });

        const data = await response.json();
        
        // Debug: log response
        console.log('API Response:', data);

        if (data.success && data.response) {
          // Return raw response, let marked.js handle formatting
          return data.response;
        } else {
          // Show error details for debugging
          console.error('API Error:', data);
          let errorMsg = data.response || 'Maaf, saya sedang mengalami gangguan. Silakan coba lagi. 🙏';
          if (data.error) {
            errorMsg += `<br><br><small style="color:#ef4444;">Debug: ${data.error}</small>`;
          }
          return errorMsg;
        }
      } catch (error) {
        console.error('Error calling AI:', error);
        return `Maaf, terjadi kesalahan koneksi. Silakan coba lagi dalam beberapa saat. 🔧<br><br><small style="color:#ef4444;">Debug: ${error.message}</small>`;
      }
    }

    // Send message
    async function sendMessage() {
      const message = chatInput.value.trim();
      if (!message) return;

      // Disable input while processing
      chatInput.disabled = true;
      sendBtn.disabled = true;

      // Add user message
      addMessage(message, true);
      chatInput.value = '';

      // Show typing
      showTyping();

      // Get AI response
      const response = await getAIResponse(message);
      
      // Hide typing and show response
      hideTyping();
      addMessage(response);

      // Re-enable input
      chatInput.disabled = false;
      sendBtn.disabled = false;
      chatInput.focus();
    }

    // Quick message from welcome screen
    function sendQuickMessage(message) {
      chatInput.value = message;
      sendMessage();
    }

    // Event listeners
    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        sendMessage();
      }
    });

    // Auto-focus input
    chatInput.focus();
  </script>
</body>
</html>
