/* =======================================================
   Posyandu Online - app.js
   Modul JavaScript (Vanilla JS, tanpa library JS eksternal
   selain Chart.js untuk grafik pertumbuhan)
   ======================================================= */

document.addEventListener('DOMContentLoaded', function () {
    initToggleSidebar();
    initLiveSearch();
    initHitungUsiaOtomatis();
    initValidasiFormBalita();
    initEstimasiStatusGizi();
    initKonfirmasiHapus();
    initPrintLaporan();
});

/* -------------------------------------------------------
   1. Toggle sidebar (mobile)
   ------------------------------------------------------- */
function initToggleSidebar() {
    var btn = document.getElementById('btnToggleSidebar');
    if (!btn) return;
    btn.addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('show');
    });
}

/* -------------------------------------------------------
   2. Live search / filter tabel tanpa reload halaman
      Cara pakai: beri input dengan atribut data-live-search
      berisi ID target tabel, contoh:
      <input data-live-search="tabelBalita">
      <table id="tabelBalita">...
   ------------------------------------------------------- */
function initLiveSearch() {
    var inputs = document.querySelectorAll('[data-live-search]');
    inputs.forEach(function (input) {
        var targetId = input.getAttribute('data-live-search');
        var table = document.getElementById(targetId);
        if (!table) return;

        input.addEventListener('keyup', function () {
            var keyword = input.value.toLowerCase().trim();
            var rows = table.querySelectorAll('tbody tr');
            var found = 0;

            rows.forEach(function (row) {
                if (row.dataset.empty === '1') return; // baris "data tidak ditemukan" bawaan server, abaikan
                var text = row.innerText.toLowerCase();
                var match = text.indexOf(keyword) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) found++;
            });

            var emptyState = table.querySelector('.js-empty-state');
            if (emptyState) {
                emptyState.style.display = found === 0 ? '' : 'none';
            }
        });
    });
}

/* -------------------------------------------------------
   3. Hitung usia otomatis (real-time) saat tanggal lahir diisi
      Dipakai di form tambah/edit balita
   ------------------------------------------------------- */
function initHitungUsiaOtomatis() {
    var inputTgl = document.getElementById('tanggal_lahir');
    var output = document.getElementById('previewUsia');
    if (!inputTgl || !output) return;

    function hitung() {
        var tgl = inputTgl.value;
        if (!tgl) {
            output.textContent = '';
            return;
        }
        var lahir = new Date(tgl);
        var now = new Date();

        if (lahir > now) {
            output.textContent = 'Tanggal lahir tidak boleh di masa depan.';
            output.className = 'form-text text-danger';
            return;
        }

        var tahun = now.getFullYear() - lahir.getFullYear();
        var bulan = now.getMonth() - lahir.getMonth();
        var hari = now.getDate() - lahir.getDate();

        if (hari < 0) bulan--;
        if (bulan < 0) { bulan += 12; tahun--; }

        output.textContent = 'Usia saat ini: ' + tahun + ' tahun ' + bulan + ' bulan';
        output.className = 'form-text text-success';
    }

    inputTgl.addEventListener('change', hitung);
    inputTgl.addEventListener('keyup', hitung);
    hitung(); // jalankan sekali saat halaman dimuat (untuk mode edit)
}

/* -------------------------------------------------------
   4. Validasi form balita secara real-time (vanilla JS)
      Memberi highlight merah/hijau tanpa perlu submit dulu
   ------------------------------------------------------- */
function initValidasiFormBalita() {
    var form = document.getElementById('formBalita');
    if (!form) return;

    var wajibDiisi = form.querySelectorAll('[required]');

    wajibDiisi.forEach(function (field) {
        field.addEventListener('blur', function () {
            validasiField(field);
        });
        field.addEventListener('input', function () {
            if (field.classList.contains('is-invalid')) {
                validasiField(field);
            }
        });
    });

    form.addEventListener('submit', function (e) {
        var semuaValid = true;
        wajibDiisi.forEach(function (field) {
            if (!validasiField(field)) semuaValid = false;
        });

        // Validasi khusus: NIK harus 16 digit angka
        var nik = form.querySelector('[name="nik"]');
        if (nik && nik.value.trim() !== '' && !/^\d{16}$/.test(nik.value.trim())) {
            nik.classList.add('is-invalid');
            setFeedback(nik, 'NIK harus terdiri dari 16 digit angka.');
            semuaValid = false;
        }

        if (!semuaValid) {
            e.preventDefault();
            var firstInvalid = form.querySelector('.is-invalid');
            if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    function validasiField(field) {
        var valid = field.value.trim() !== '';
        field.classList.toggle('is-invalid', !valid);
        field.classList.toggle('is-valid', valid);
        if (!valid) setFeedback(field, 'Field ini wajib diisi.');
        return valid;
    }

    function setFeedback(field, pesan) {
        var next = field.nextElementSibling;
        if (!next || !next.classList.contains('invalid-feedback')) {
            next = document.createElement('div');
            next.className = 'invalid-feedback';
            field.parentNode.insertBefore(next, field.nextSibling);
        }
        next.textContent = pesan;
    }
}

/* -------------------------------------------------------
   5. Estimasi status gizi real-time saat mengisi form
      penimbangan (sebelum data disimpan ke server)
   ------------------------------------------------------- */
function initEstimasiStatusGizi() {
    var inputBB = document.getElementById('berat_badan');
    var selectBalita = document.getElementById('id_balita');
    var inputTanggal = document.getElementById('tanggal_periksa');
    var output = document.getElementById('previewStatusGizi');

    if (!inputBB || !output) return;

    function estimasi() {
        var bb = parseFloat(inputBB.value);
        if (isNaN(bb) || bb <= 0) {
            output.innerHTML = '';
            output.style.display = 'none';
            return;
        }
        output.style.display = '';

        var usiaBulan = 0;
        var opt = selectBalita ? selectBalita.selectedOptions[0] : null;
        var tglLahir = opt ? opt.getAttribute('data-tgl-lahir') : null;
        var tglPeriksa = inputTanggal && inputTanggal.value ? new Date(inputTanggal.value) : new Date();

        if (tglLahir) {
            var lahir = new Date(tglLahir);
            usiaBulan = (tglPeriksa.getFullYear() - lahir.getFullYear()) * 12 + (tglPeriksa.getMonth() - lahir.getMonth());
            if (usiaBulan < 0) usiaBulan = 0;
        }

        // Estimasi median berat badan sederhana (sama seperti perhitungan di server)
        var medianBB = usiaBulan > 24
            ? 3.3 + (24 * 0.5) + ((usiaBulan - 24) * 0.2)
            : 3.3 + (usiaBulan * 0.5);

        var selisihPersen = ((bb - medianBB) / medianBB) * 100;
        var status = 'Gizi Baik';
        var badgeClass = 'badge-gizi-baik';

        if (selisihPersen <= -30) { status = 'Gizi Buruk'; badgeClass = 'badge-gizi-buruk'; }
        else if (selisihPersen <= -15) { status = 'Gizi Kurang'; badgeClass = 'badge-gizi-kurang'; }
        else if (selisihPersen >= 20) { status = 'Gizi Lebih'; badgeClass = 'badge-gizi-lebih'; }

        output.innerHTML = 'Estimasi (usia ' + usiaBulan + ' bln): <span class="badge ' + badgeClass + '">' + status + '</span>' +
            '<br><small class="text-muted">Estimasi otomatis di sisi browser, hasil akhir tetap dihitung ulang oleh server.</small>';
    }

    inputBB.addEventListener('keyup', estimasi);
    inputBB.addEventListener('change', estimasi);
    if (selectBalita) selectBalita.addEventListener('change', estimasi);
    if (inputTanggal) inputTanggal.addEventListener('change', estimasi);
}

/* -------------------------------------------------------
   6. Konfirmasi hapus data yang lebih rapi (pengganti confirm() bawaan)
      Elemen tombol hapus perlu class "btn-hapus-konfirmasi"
      dan atribut data-pesan (opsional)
   ------------------------------------------------------- */
function initKonfirmasiHapus() {
    var tombolHapus = document.querySelectorAll('.btn-hapus-konfirmasi');
    tombolHapus.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var pesan = btn.getAttribute('data-pesan') || 'Yakin ingin menghapus data ini?';
            if (!window.confirm(pesan)) {
                e.preventDefault();
            }
        });
    });
}

/* -------------------------------------------------------
   7. Cetak laporan (window.print) - dipakai di halaman detail balita
   ------------------------------------------------------- */
function initPrintLaporan() {
    var btn = document.getElementById('btnPrintLaporan');
    if (!btn) return;
    btn.addEventListener('click', function () {
        window.print();
    });
}
