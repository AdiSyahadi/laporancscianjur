document.addEventListener("DOMContentLoaded", function () {
    // Ambil tanggal hari ini dan isi (jika ada input tanggal)
    const today = new Date().toISOString().split("T")[0];
    const tanggalInput = document.getElementById("tanggal");
    if (tanggalInput) {
        tanggalInput.value = today;
    }

    // Ambil lokasi saat halaman dibuka
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                // Masukkan latitude dan longitude ke input hidden
                document.getElementById("latitude").value = lat;
                document.getElementById("longitude").value = lon;

                // Ambil alamat (reverse geocoding pakai OpenStreetMap)
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`)
                    .then((response) => response.json())
                    .then((data) => {
                        const address = data.display_name;
                        document.getElementById("alamat").value = address;
                    })
                    .catch((error) => console.error("Gagal ambil alamat:", error));
            },
            function (error) {
                console.error("Gagal ambil lokasi:", error);
            }
        );
    } else {
        console.warn("Geolocation tidak didukung di browser ini.");
    }

    // Inisialisasi kamera
    const video = document.getElementById("video");
    const canvas = document.getElementById("canvas");
    const preview = document.getElementById("preview");
    const fotoInput = document.getElementById("fotoInput");
    const cameraSelect = document.getElementById("cameraSelect");
    let currentStream;

    function getCameras() {
        navigator.mediaDevices.enumerateDevices()
            .then(devices => {
                const videoDevices = devices.filter(device => device.kind === 'videoinput');
                cameraSelect.innerHTML = '';
                videoDevices.forEach((device, index) => {
                    const option = document.createElement('option');
                    option.value = device.deviceId;
                    option.text = device.label || `Kamera ${index + 1}`;
                    cameraSelect.appendChild(option);
                });

                if (videoDevices.length > 0) {
                    startCamera(videoDevices[0].deviceId);
                }
            });
    }

    function startCamera(deviceId) {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
        }

        navigator.mediaDevices.getUserMedia({
            video: { deviceId: { exact: deviceId } }
        }).then(stream => {
            currentStream = stream;
            video.srcObject = stream;
        }).catch(err => {
            console.error("Gagal mengakses kamera:", err);
        });
    }

    cameraSelect.addEventListener("change", function () {
        startCamera(this.value);
    });

    getCameras(); // jalankan saat halaman dibuka

    window.takePhoto = function () {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext("2d").drawImage(video, 0, 0);
        const imageData = canvas.toDataURL("image/png");
        preview.src = imageData;
        preview.style.display = "block";
        fotoInput.value = imageData;
    };

    window.submitForm = function () {
        document.getElementById("absensiForm").submit();
    };

    window.goToCamera = function () {
        document.getElementById("form-page").style.display = "none";
        document.getElementById("camera-page").style.display = "block";
    };

    window.goBackToForm = function () {
        document.getElementById("form-page").style.display = "block";
        document.getElementById("camera-page").style.display = "none";
    };
});
