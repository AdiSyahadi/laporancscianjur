/**
 * Sakhi AI Chatbot JavaScript
 * LAZ Al-Bahjah - AB Barat
 */

// DOM Elements
const chatContainer = document.getElementById('chatContainer');
const chatInput = document.getElementById('chatInput');
const sendBtn = document.getElementById('sendBtn');
const welcomeScreen = document.getElementById('welcomeScreen');
const typingIndicator = document.getElementById('typingIndicator');

// Get CSRF token
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

/**
 * Auto-scroll to bottom of chat
 */
function scrollToBottom() {
  chatContainer.scrollTop = chatContainer.scrollHeight;
}

/**
 * Get current time in HH:MM format
 */
function getCurrentTime() {
  const now = new Date();
  return now.getHours().toString().padStart(2, '0') + ':' + 
         now.getMinutes().toString().padStart(2, '0');
}

/**
 * Add message to chat
 * @param {string} text - Message text
 * @param {boolean} isUser - Is user message or bot message
 */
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

/**
 * Show typing indicator
 */
function showTyping() {
  typingIndicator.classList.add('active');
  typingIndicator.parentElement.style.display = 'flex';
  scrollToBottom();
}

/**
 * Hide typing indicator
 */
function hideTyping() {
  typingIndicator.classList.remove('active');
  typingIndicator.parentElement.style.display = 'none';
}

/**
 * Call Gemini API for real AI response
 * @param {string} message - User message
 * @returns {Promise<string>} AI response
 */
async function getAIResponse(message) {
  try {
    const response = await fetch(chatbotRoute, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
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

/**
 * Send message to chatbot
 */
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

/**
 * Send quick message from welcome screen
 * @param {string} message - Predefined message
 */
function sendQuickMessage(message) {
  chatInput.value = message;
  sendMessage();
}

/**
 * Event Listeners
 */
sendBtn.addEventListener('click', sendMessage);
chatInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    sendMessage();
  }
});

// Auto-focus input on load
chatInput.focus();
