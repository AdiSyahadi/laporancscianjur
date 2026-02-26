console.log('✅ User profile module loaded');

// Close user sheet function
function closeUserSheet() {
  const overlay = document.getElementById('userSheetOverlay');
  const sheet = document.getElementById('userBottomSheet');
  
  if (overlay && sheet) {
    overlay.classList.remove('active');
    sheet.classList.remove('active');
    
    setTimeout(() => {
      overlay.remove();
      sheet.remove();
      document.body.style.overflow = '';
    }, 300);
  }
}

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
      console.log('🔍 Checking for existing bottom sheet...');
      // Cek apakah bottom sheet sudah ada
      let existingSheet = document.getElementById('userBottomSheet');
      if (existingSheet) {
        console.log('🗑️ Removing existing bottom sheet');
        closeUserSheet();
        return;
      }
      
      console.log('📦 Creating new bottom sheet...');
      
      // Get data dari button attributes
      const perolehan = userBtn.getAttribute('data-perolehan') || '0';
      const donatur = userBtn.getAttribute('data-donatur') || '0';
      const userName = userBtn.getAttribute('data-name') || 'User';
      const userEmail = userBtn.getAttribute('data-email') || 'user@example.com';
      
      console.log('📊 User data:', { perolehan, donatur, userName, userEmail });
      
      // Create overlay
      const overlay = document.createElement('div');
      overlay.id = 'userSheetOverlay';
      overlay.className = 'user-sheet-overlay';
      
      // Create bottom sheet
      const sheet = document.createElement('div');
      sheet.id = 'userBottomSheet';
      sheet.className = 'user-bottom-sheet';
      
      console.log('🎨 Building bottom sheet HTML...');
      sheet.innerHTML = `
        <div class="sheet-handle"></div>
        
        <div class="sheet-header">
          <div class="user-avatar-circle">
            <i class="bi bi-person-circle"></i>
          </div>
          <div class="sheet-user-info">
            <div class="sheet-user-name">${userName}</div>
            <div class="sheet-user-email">${userEmail}</div>
          </div>
        </div>
        
        <div class="sheet-content" id="sheetContent">
          <div class="sheet-stats">
            <div class="stat-box">
              <i class="bi bi-cash-coin"></i>
              <div class="stat-content">
                <div class="stat-label">Perolehan Hari Ini</div>
                <div class="stat-number">Rp ${perolehan}</div>
              </div>
            </div>
            <div class="stat-box">
              <i class="bi bi-people"></i>
              <div class="stat-content">
                <div class="stat-label">Total Donatur</div>
                <div class="stat-number">${donatur}</div>
              </div>
            </div>
          </div>
          
          <div class="sheet-divider"></div>
          
          <div class="sheet-menu">
            <a href="/profile" class="sheet-menu-item">
              <i class="bi bi-person"></i>
              <span>Profil Saya</span>
              <i class="bi bi-chevron-right arrow"></i>
            </a>
            
            <a href="/settings" class="sheet-menu-item">
              <i class="bi bi-gear"></i>
              <span>Pengaturan</span>
              <i class="bi bi-chevron-right arrow"></i>
            </a>
          </div>
          
          <div class="sheet-divider"></div>
          
          <form method="POST" action="/logout" style="margin: 0;">
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content || ''}">
            <button type="submit" class="sheet-logout-btn">
              <i class="bi bi-box-arrow-right"></i>
              <span>Logout</span>
            </button>
          </form>
        </div>
      `;
      
      console.log('📍 Appending to body...');
      document.body.appendChild(overlay);
      document.body.appendChild(sheet);
      document.body.style.overflow = 'hidden';
      console.log('✅ Bottom sheet appended');

      // Trigger animation
      requestAnimationFrame(() => {
        overlay.classList.add('active');
        sheet.classList.add('active');
      });

      // Close when clicking overlay
      overlay.addEventListener('click', closeUserSheet);
      
      // Add swipe down gesture to close
      let touchStartY = 0;
      let touchEndY = 0;
      let isDragging = false;
      
      sheet.addEventListener('touchstart', function(e) {
        touchStartY = e.touches[0].clientY;
        isDragging = true;
      }, { passive: true });
      
      sheet.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        
        touchEndY = e.touches[0].clientY;
        const deltaY = touchEndY - touchStartY;
        
        // Only allow dragging down
        if (deltaY > 0) {
          sheet.style.transform = `translateY(${deltaY}px)`;
          sheet.style.transition = 'none';
        }
      }, { passive: true });
      
      sheet.addEventListener('touchend', function(e) {
        if (!isDragging) return;
        isDragging = false;
        
        const deltaY = touchEndY - touchStartY;
        
        sheet.style.transition = 'transform 0.3s cubic-bezier(0.32, 0.72, 0, 1)';
        
        // If dragged down more than 100px, close the sheet
        if (deltaY > 100) {
          closeUserSheet();
        } else {
          // Snap back to original position
          sheet.style.transform = 'translateY(0)';
        }
        
        touchStartY = 0;
        touchEndY = 0;
      });
      
      console.log('✅ COMPLETE: Bottom sheet created successfully');
      
    } catch (error) {
      console.error('❌ ERROR in user profile sheet:', error);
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
