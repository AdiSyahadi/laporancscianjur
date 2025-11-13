console.log('✅ User profile module loaded');

// Initialize user profile dropdown
function initUserProfile() {
  console.log('🔍 START: Initializing user profile...');
  
  const userBtn = document.getElementById('userProfileBtn');
  
  if (!userBtn) {
    console.log('⚠️ User button not found - user not authenticated');
    return;
  }
  
  console.log('✅ User button found:', userBtn);
  
  // Click handler untuk user button
  userBtn.addEventListener('click', function(e) {
    console.log('🖱️ CLICK EVENT: User button clicked');
    e.preventDefault();
    e.stopPropagation();
    
    try {
      console.log('🔍 Checking for existing dropdown...');
      // Cek apakah dropdown sudah ada
      let existingMenu = document.getElementById('userDropdownMenu');
      if (existingMenu) {
        console.log('🗑️ Removing existing dropdown');
        existingMenu.remove();
        return;
      }
      
      console.log('📦 Creating new dropdown menu...');
      
      // Get data dari button attributes
      const perolehan = userBtn.getAttribute('data-perolehan') || '0';
      const donatur = userBtn.getAttribute('data-donatur') || '0';
      const userName = userBtn.getAttribute('data-name') || 'User';
      const userEmail = userBtn.getAttribute('data-email') || 'user@example.com';
      
      console.log('📊 User data:', { perolehan, donatur, userName, userEmail });
      
      // Create dropdown menu
      const dropdown = document.createElement('div');
      dropdown.id = 'userDropdownMenu';
      dropdown.className = 'user-dropdown-menu';
      
      console.log('🎨 Building dropdown HTML...');
      dropdown.innerHTML = `
        <div class="user-dropdown-header">
          <div class="user-avatar-large">
            <i class="bi bi-person-circle"></i>
          </div>
          <div class="user-info-detail">
            <div class="user-name-large">${userName}</div>
            <div class="user-email-small">${userEmail}</div>
          </div>
        </div>
        
        <div class="user-stats-grid">
          <div class="user-stat-item">
            <div class="stat-icon">
              <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-detail">
              <div class="stat-label">Perolehan</div>
              <div class="stat-value">Rp ${perolehan}</div>
            </div>
          </div>
          <div class="user-stat-item">
            <div class="stat-icon">
              <i class="bi bi-people"></i>
            </div>
            <div class="stat-detail">
              <div class="stat-label">Donatur</div>
              <div class="stat-value">${donatur}</div>
            </div>
          </div>
        </div>
        
        <div class="user-dropdown-divider"></div>
        
        <a href="#" class="user-dropdown-item" onclick="event.preventDefault(); alert('Fitur Profil akan segera hadir!'); return false;">
          <i class="bi bi-person"></i>
          <span>Profil Saya</span>
        </a>
        
        <a href="#" class="user-dropdown-item" onclick="event.preventDefault(); alert('Fitur Pengaturan akan segera hadir!'); return false;">
          <i class="bi bi-gear"></i>
          <span>Pengaturan</span>
        </a>
        
        <div class="user-dropdown-divider"></div>
        
        <form method="POST" action="/logout" style="margin: 0;">
          <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content || ''}">
          <button type="submit" class="user-dropdown-item logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
          </button>
        </form>
      `;
      
      console.log('📍 Positioning dropdown...');
      // Position relative to parent
      userBtn.parentElement.style.position = 'relative';
      userBtn.parentElement.appendChild(dropdown);
      console.log('✅ Dropdown appended to parent');

      // Close when clicking outside
      console.log('🎯 Adding close listener...');
      setTimeout(() => {
        document.addEventListener('click', function closeDropdown(e) {
          if (!dropdown.contains(e.target) && !userBtn.contains(e.target)) {
            console.log('👋 Closing dropdown (clicked outside)');
            dropdown.remove();
            document.removeEventListener('click', closeDropdown);
          }
        });
        console.log('✅ Close listener attached');
      }, 10);
      
      console.log('✅ COMPLETE: Dropdown created successfully');
      
    } catch (error) {
      console.error('❌ ERROR in user profile dropdown:', error);
      console.error('Stack trace:', error.stack);
      alert('Terjadi kesalahan: ' + error.message);
    }
  });
  
  console.log('✅ COMPLETE: User profile initialized successfully');
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
  console.log('⏳ DOM still loading, waiting for DOMContentLoaded...');
  document.addEventListener('DOMContentLoaded', initUserProfile);
} else {
  console.log('✅ DOM already loaded, initializing now');
  initUserProfile();
}
