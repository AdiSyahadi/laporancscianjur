// Set default date to today
document.getElementById('tanggal_registrasi').valueAsDate = new Date();

// Initialize map with temporary default location (akan diperbarui jika lokasi user ditemukan)
const defaultCenter = [-6.8239, 107.1408]; // Pusat Kota Cianjur
const map = L.map('map').setView(defaultCenter, 13);

// Add OpenStreetMap tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Marker yang bisa digeser
let marker = L.marker(defaultCenter, { draggable: true }).addTo(map);

// Fungsi untuk update alamat dari koordinat
function updateAddress(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {
            const address = data.display_name || "Alamat tidak ditemukan";
            document.getElementById('alamat').value = address;
        })
        .catch(error => {
            console.error('Error fetching address:', error);
            document.getElementById('alamat').value = "Gagal mendapatkan alamat";
        });
}

// Fungsi untuk update latitude dan longitude ke input
function updateLatLng(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
}

// Event: marker digeser
marker.on('dragend', function (event) {
    const latlng = event.target.getLatLng();
    marker.setLatLng(latlng);
    updateLatLng(latlng.lat, latlng.lng);
    updateAddress(latlng.lat, latlng.lng);
});

// Tambahkan kontrol pencarian lokasi
const geocoder = L.Control.geocoder({
    defaultMarkGeocode: false
}).addTo(map);

// Event: hasil pencarian lokasi
geocoder.on('markgeocode', function (event) {
    const { center } = event.geocode;
    const lat = center.lat;
    const lng = center.lng;

    marker.setLatLng([lat, lng]);
    map.setView([lat, lng], 15);
    updateLatLng(lat, lng);
    updateAddress(lat, lng);
});

// Deteksi lokasi pengguna secara otomatis
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function (position) {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;

            map.setView([userLat, userLng], 15);
            marker.setLatLng([userLat, userLng]);
            updateLatLng(userLat, userLng);
            updateAddress(userLat, userLng);
        },
        function (error) {
            console.warn('Gagal mendapatkan lokasi pengguna, gunakan lokasi default.');
            updateLatLng(defaultCenter[0], defaultCenter[1]);
            updateAddress(defaultCenter[0], defaultCenter[1]);
        }
    );
} else {
    console.warn('Geolocation tidak didukung di browser ini.');
    updateLatLng(defaultCenter[0], defaultCenter[1]);
    updateAddress(defaultCenter[0], defaultCenter[1]);
}

// Handle submit form
document.getElementById('tokoForm').addEventListener('submit', function (event) {
    // event.preventDefault(); // Uncomment kalau tidak mau reload halaman setelah submit

    const tanggal_registrasi = document.getElementById('tanggal_registrasi').value;
    const nama_cs = document.getElementById('nama_cs').value;
    const nomor_kencleng = document.getElementById('nomor_kencleng').value;
    const nama_toko = document.getElementById('nama_toko').value;
    const nama_donatur = document.getElementById('nama_donatur').value;
    const no_hp = document.getElementById('no_hp').value;
    const alamat = document.getElementById('alamat').value;
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;

    if (!tanggal_registrasi || !nama_cs || !nomor_kencleng || !nama_toko || !nama_donatur || !no_hp || !alamat || !latitude || !longitude) {
        alert('Harap lengkapi semua field!');
        return;
    }

    // Simulasi menyimpan data (tanpa 'did')
    console.log({
        tanggal_registrasi,
        nama_cs,
        nomor_kencleng,
        nama_toko,
        nama_donatur,
        no_hp,
        alamat,
        latitude,
        longitude
    });
});
