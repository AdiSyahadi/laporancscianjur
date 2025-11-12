const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const preview = document.getElementById('preview');
const cameraSelect = document.getElementById('cameraSelect');
let currentStream = null;

function goToCamera() {
  document.getElementById('form-page').style.display = 'none';
  document.getElementById('camera-page').style.display = 'block';
  initCamera();
}

function goBackToForm() {
  stopCamera();
  document.getElementById('form-page').style.display = 'block';
  document.getElementById('camera-page').style.display = 'none';
}

function goHome() {
  window.location.href = '/'; // ubah sesuai URL home-mu
}

function stopCamera() {
  if (currentStream) {
    currentStream.getTracks().forEach(track => track.stop());
  }
}

async function initCamera() {
  const devices = await navigator.mediaDevices.enumerateDevices();
  const videoDevices = devices.filter(device => device.kind === 'videoinput');
  cameraSelect.innerHTML = '';

  videoDevices.forEach((device, index) => {
    const option = document.createElement('option');
    option.value = device.deviceId;
    option.text = device.label || `Kamera ${index + 1}`;
    cameraSelect.appendChild(option);
  });

  cameraSelect.onchange = startStream;
  startStream();
}

async function startStream() {
  stopCamera();
  const constraints = {
    video: {
      deviceId: cameraSelect.value ? { exact: cameraSelect.value } : undefined,
      facingMode: "environment"
    }
  };
  try {
    const stream = await navigator.mediaDevices.getUserMedia(constraints);
    currentStream = stream;
    video.srcObject = stream;
  } catch (err) {
    alert("Gagal mengakses kamera: " + err.message);
  }
}

function takePhoto() {
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  canvas.getContext('2d').drawImage(video, 0, 0);
  const dataUrl = canvas.toDataURL('image/png');
  preview.src = dataUrl;
  preview.style.display = 'block';
}

function submitForm() {
  const data = {
    nama: document.getElementById('nama').value,
    status: document.getElementById('status').value,
    ubudiyah: document.getElementById('ubudiyah').value,
    keterangan: document.getElementById('keterangan').value,
    alamat: document.getElementById('alamat').value,
    latitude: document.getElementById('latitude').value,
    longitude: document.getElementById('longitude').value,
    foto: preview.src
  };

  document.addEventListener("DOMContentLoaded", function () {
    const now = new Date();
    const jam = now.toTimeString().split(' ')[0]; // hh:mm:ss
    const tanggal = now.toISOString().split('T')[0]; // yyyy-mm-dd

    document.getElementById("jam").value = jam;
    document.getElementById("tanggal").value = tanggal;
});


  console.log('Data absen dikirim:', data);
  alert("Absensi berhasil dikirim!");
  // TODO: Kirim ke backend menggunakan fetch/ajax
}
