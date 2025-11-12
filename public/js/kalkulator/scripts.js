
// Fungsi untuk memformat input menjadi format rupiah (dengan titik pemisah ribuan)
function formatInput(input) {
    let value = input.value.replace(/\D/g, ''); // Menghapus karakter non-digit
    input.value = formatRupiah(value); // Memformat menjadi rupiah
}

// Fungsi untuk memformat angka menjadi format rupiah dengan titik setiap tiga digit
function formatRupiah(angka) {
    if (!angka) return '';
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Menambahkan titik setiap tiga digit
}

// Fungsi untuk mengubah string format rupiah menjadi integer
function parseRupiah(rupiah) {
    return parseInt(rupiah.replace(/[^0-9]+/g, ""), 10); // Menghapus titik dan mengubah ke integer
}

function updateNisab(type) {
    const hargaEmas = parseRupiah(document.getElementById(`hargaemas-${type}`).value);
    const nisabTahunEl = document.getElementById(`nisab-tahun-${type}`);
    const nisabBulanEl = document.getElementById(`nisab-bulan-${type}`);

    if (!isNaN(hargaEmas)) {
        const nisabTahun = hargaEmas * 85;
        const nisabBulan = Math.floor(nisabTahun / 12);
        if (nisabTahunEl) nisabTahunEl.value = formatRupiah(nisabTahun);
        if (nisabBulanEl) nisabBulanEl.value = formatRupiah(nisabBulan);
    }
}

function updatePenghasilanBersihProfesi() {
    const penghasilan = parseRupiah(document.getElementById('penghasilan-profesi').value);
    const kebutuhan = parseRupiah(document.getElementById('kebutuhan-profesi').value);
    const penghasilanBersih = penghasilan - kebutuhan;
    document.getElementById('penghasilan-bersih-profesi').value = formatRupiah(penghasilanBersih);
    updateNisab('profesi');
}

function updateHartaSimpananMaal() {
    const a = parseRupiah(document.getElementById('a').value);
    const b = parseRupiah(document.getElementById('b').value);
    const c = parseRupiah(document.getElementById('c').value);
    const d = parseRupiah(document.getElementById('d').value);
    const e = parseRupiah(document.getElementById('e').value);
    const g = parseRupiah(document.getElementById('g').value);
    
    const totalSimpanan = a + b + c + d + e;
    const hartaKenaZakat = totalSimpanan - g;

    document.getElementById('f').value = formatRupiah(totalSimpanan);
    document.getElementById('h').value = formatRupiah(hartaKenaZakat);
    updateNisab('maal');
}

function hitungZakat(type) {
    let nisabTerpenuhi = false;
    let zakat = 0;

    if (type === 'maal') {
        updateHartaSimpananMaal();
        const hartaKenaZakat = parseRupiah(document.getElementById('h').value);
        const nisabTahun = parseRupiah(document.getElementById('nisab-tahun-maal').value);

        if (hartaKenaZakat >= nisabTahun) {
            nisabTerpenuhi = true;
            zakat = hartaKenaZakat * 0.025;
        }
    } else if (type === 'profesi') {
        updatePenghasilanBersihProfesi();
        const penghasilanBersih = parseRupiah(document.getElementById('penghasilan-bersih-profesi').value);
        const nisabBulan = parseRupiah(document.getElementById('nisab-bulan-profesi').value);

        if (penghasilanBersih >= nisabBulan) {
            nisabTerpenuhi = true;
            zakat = penghasilanBersih * 0.025;
        }
    }

    // Tampilkan hasil dan kontrol tombol berdasarkan nisab terpenuhi
    const resultEl = document.getElementById('result');
    const zakatButton = document.getElementById('zakat-button'); // Tombol "Zakat Sekarang"
    if (nisabTerpenuhi) {
        resultEl.innerHTML = `Zakat yang harus dibayarkan adalah: Rp ${formatRupiah(zakat)}`;
        document.getElementById('buttons-above-nisab').style.display = 'block';
        document.getElementById('buttons-below-nisab').style.display = 'none';

        // Perbarui tautan sesuai jenis zakat
        if (type === 'maal') {
            zakatButton.href = "https://lazalbahjahbarat.id/campaign/zakat-maal-harta/donate-now";
        } else if (type === 'profesi') {
            zakatButton.href = "https://lazalbahjahbarat.id/campaign/zakat-penghasilan/donate-now";
        }
    } else {
        resultEl.innerHTML = 'Tidak mencapai nisab, tidak wajib membayar zakat.';
        document.getElementById('buttons-below-nisab').style.display = 'block';
        document.getElementById('buttons-above-nisab').style.display = 'none';
    }
}



function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach((tab) => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab').forEach((tab) => {
        tab.classList.remove('active');
    });
    document.getElementById(tabId).classList.add('active');
    document.querySelector(`[onclick="switchTab('${tabId}')"]`).classList.add('active');
}

function resetForm() {
    document.querySelectorAll('input').forEach((input) => {
        input.value = '';
    });
    document.getElementById('result').innerHTML = '';
    document.getElementById('buttons-above-nisab').style.display = 'none';
    document.getElementById('buttons-below-nisab').style.display = 'none';
}