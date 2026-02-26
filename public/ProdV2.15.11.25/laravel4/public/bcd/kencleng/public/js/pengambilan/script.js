// Set default date to today
document.getElementById('tanggal').valueAsDate = new Date();

// Initialize the map with default location set to Pusat Kota Cianjur
const defaultCenter = [-6.8239, 107.1408]; // Coordinates for Pusat Kota Cianjur
const map = L.map('map').setView(defaultCenter, 13); // Default zoom level

// Add OpenStreetMap tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Add a marker that can be moved
let marker = L.marker(defaultCenter, { draggable: true }).addTo(map);

// Function to update address input based on marker position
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

// Update address when marker is dragged
marker.on('dragend', function (event) {
    const latlng = event.target.getLatLng();
    marker.setLatLng(latlng); // Ensure marker is updated
    updateAddress(latlng.lat, latlng.lng);
});

// Add Leaflet Control Geocoder for search functionality
const geocoder = L.Control.geocoder({
    defaultMarkGeocode: false // Prevent automatic marker placement
}).addTo(map);

// Handle geocoder result
geocoder.on('markgeocode', function (event) {
    const { center } = event.geocode; // Get the center coordinates of the searched location
    const lat = center.lat;
    const lng = center.lng;

    // Move the marker to the searched location
    marker.setLatLng([lat, lng]);
    map.setView([lat, lng], 15); // Zoom in to the searched location

    // Update the address input
    updateAddress(lat, lng);
});

// Update address initially with default location
updateAddress(defaultCenter[0], defaultCenter[1]);

// Handle form submission
document.getElementById('tokoForm').addEventListener('submit', function (event) {
    //event.preventDefault();

    const tanggal = document.getElementById('tanggal').value;
    const namaCS = document.getElementById('nama_cs').value;
    const tim = document.getElementById('tim').value;
    const namaToko = document.getElementById('nama_toko').value;
    const namaPemilik = document.getElementById('nama_donatur').value;
    const perolehan = document.getElementById('jml_perolehan').value;
    const noHP = document.getElementById('no_hp').value;
    const alamat = document.getElementById('alamat').value;

    if (!tanggal || !namaCS || !tim || !namaToko || !namaPemilik || !perolehan || !noHP || !alamat) {
        alert('Harap lengkapi semua field!');
        return;
    }

    // Simulate saving data (you can replace this with an actual API call)
    console.log({
        tanggal,
        namaCS,
        tim,
        namaToko,
        namaPemilik,
        perolehan,
        noHP,
        alamat
    });

    //format Rupiah dibawah sini
    

    alert('Data berhasil disimpan!');
});
