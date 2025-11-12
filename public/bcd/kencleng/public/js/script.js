let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const slider = document.querySelector('#slider'); // Gunakan ID untuk seleksi

// Pastikan ada slide sebelum menjalankan slider
if (slides.length > 0) {
  function goToSlide(index) {
    currentSlide = (index + slides.length) % slides.length; // Pastikan indeks valid
    slider.style.transform = `translateX(-${currentSlide * 100}%)`; // Geser slide
  }

  // Pindah ke slide berikutnya setiap 3 detik
  setInterval(() => {
    goToSlide(currentSlide + 1);
  }, 3000);
}