// PERFORMANCE DEBUGGING SCRIPT
console.log('🚀 DEBUG: Performance monitoring started');

// Track page load time
window.addEventListener('load', function() {
  const loadTime = performance.now();
  console.log(`⏱️ Page fully loaded in ${loadTime.toFixed(2)}ms`);
});

// Track DOM ready time
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function() {
    const domTime = performance.now();
    console.log(`📄 DOM ready in ${domTime.toFixed(2)}ms`);
  });
} else {
  console.log('📄 DOM already ready');
}

// Detect long-running scripts (potential freeze)
let lastCheckTime = performance.now();
setInterval(function() {
  const currentTime = performance.now();
  const timeDiff = currentTime - lastCheckTime;
  
  if (timeDiff > 200) { // If more than 200ms passed, something blocked
    console.warn(`⚠️ POTENTIAL FREEZE DETECTED! ${timeDiff.toFixed(2)}ms blocked`);
  }
  
  lastCheckTime = currentTime;
}, 100);

// Monitor all clicks
document.addEventListener('click', function(e) {
  console.log('🖱️ Click detected on:', e.target.tagName, e.target.className || e.target.id);
}, true);

// Monitor all script errors
window.addEventListener('error', function(e) {
  console.error('❌ JavaScript Error:', e.message, 'at', e.filename, 'line', e.lineno);
});

console.log('✅ DEBUG: All monitoring activated');
