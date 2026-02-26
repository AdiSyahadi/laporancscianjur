console.log('📜 script3.js: START loading');

function toggleCS() {
  console.log('🔄 toggleCS: Function called');
  const allItems = document.querySelectorAll('.cs-item');
  const btn = document.getElementById("toggleCsButton");

  if (!btn) return;

  if (btn.textContent.includes("Tampilkan")) {
    // Tampilkan semua item (sampai index 9)
    allItems.forEach((item, index) => {
      if (index >= 4 && index < 25) {
        item.style.display = 'flex'; // atau 'block' tergantung struktur CSS Anda
      }
    });
    btn.textContent = "Sembunyikan";
  } else {
    // Sembunyikan item dari index 4 sampai 9
    allItems.forEach((item, index) => {
      if (index >= 4 && index < 25) {
        item.style.display = 'none';
      }
    });
    btn.textContent = "Tampilkan Semua";
  }
}
// Auto Slide Promo
let currentSlide = 0;
let slideInterval;

function showNextSlide() {
  const slides = document.querySelectorAll('.slide');
  slides.forEach((slide, index) => {
    slide.classList.remove('active');
  });
  currentSlide = (currentSlide + 1) % slides.length;
  slides[currentSlide].classList.add('active');
}

function stopSlider() {
  clearInterval(slideInterval);
}

function nextSlide() {
  stopSlider();
  showNextSlide();
  startSlider(); // mulai ulang setelah klik
}

function startSlider() {
  slideInterval = setInterval(showNextSlide, 5000);
}

document.addEventListener("DOMContentLoaded", function () {
  console.log('📄 script3.js: DOMContentLoaded event fired');
  document.querySelector('.slide')?.classList.add('active');
  startSlider();
  console.log('🎬 script3.js: Slider started');
  
  // ADDITIVE: Initialize insight cards functionality - tidak hapus logic lama
  initializeInsightCards();
  console.log('💡 script3.js: Insight cards initialized');
});

// ADDITIVE: Smooth scrolling dan snap untuk insight cards
function initializeInsightCards() {
  const insightScroll = document.querySelector('.insight-scroll');
  if (!insightScroll) return;

  let isScrolling = false;
  let scrollTimeout;

  // Enhanced smooth scrolling dengan snap effect
  insightScroll.addEventListener('scroll', function() {
    isScrolling = true;
    clearTimeout(scrollTimeout);
    
    scrollTimeout = setTimeout(function() {
      if (!isScrolling) return;
      
      const cardWidth = 300 + 16; // card width + gap (updated size)
      const scrollLeft = insightScroll.scrollLeft;
      const targetScroll = Math.round(scrollLeft / cardWidth) * cardWidth;
      
      if (Math.abs(scrollLeft - targetScroll) > 5) {
        insightScroll.scrollTo({
          left: targetScroll,
          behavior: 'smooth'
        });
      }
      
      isScrolling = false;
    }, 100);
  });

  // Touch gestures untuk mobile
  let startX = 0;
  let scrollStart = 0;

  insightScroll.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
    scrollStart = insightScroll.scrollLeft;
  });

  insightScroll.addEventListener('touchmove', function(e) {
    if (!startX) return;
    
    const currentX = e.touches[0].clientX;
    const diffX = startX - currentX;
    insightScroll.scrollLeft = scrollStart + diffX;
  });

  insightScroll.addEventListener('touchend', function() {
    startX = 0;
    // Trigger snap setelah touch end
    const event = new Event('scroll');
    insightScroll.dispatchEvent(event);
  });
}

console.log('✅ script3.js: COMPLETE - All functions defined');