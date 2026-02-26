function toggleCS() {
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
  document.querySelector('.slide')?.classList.add('active');
  startSlider();
});