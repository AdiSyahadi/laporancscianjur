 // Isi otomatis tanggal hari ini saat halaman dimuat
  document.addEventListener("DOMContentLoaded", function () {
    const today = new Date().toISOString().split("T")[0];
    const tanggalInput = document.getElementById("tanggal");
    if (tanggalInput) {
      tanggalInput.value = today;
    }
  });

  // Event ketika form disubmit
  document.getElementById("laporanForm").addEventListener("submit", function (e) {
    e.preventDefault();
    alert("Laporan berhasil dikirim!");
  });