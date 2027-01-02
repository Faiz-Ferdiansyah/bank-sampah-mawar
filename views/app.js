// Validasi form di browser (server tetap memeriksa ulang)
document.querySelectorAll('[data-periksa]').forEach(function (f) {
  f.addEventListener('submit', function (e) {
    var beli = f.querySelector('#harga_beli'), jual = f.querySelector('#harga_jual');
    var salah = '';
    f.querySelectorAll('[required]').forEach(function (i) {
      if (!i.value.trim()) salah = 'Semua isian wajib diisi.';
    });
    if (!salah && beli && Number(jual.value) <= Number(beli.value)) salah = 'Harga jual harus lebih tinggi dari harga beli.';
    if (!salah && beli && f.querySelector('#status').value === 'tidak' &&
        (Number(f.querySelector('#stok').value) > 0 || Number(f.dataset.stokLama) > 0)) {
      salah = 'Stok masih ada, jenis ini tidak boleh menjadi tidak diterima.';
    }
    var kotak = f.querySelector('[data-salah]');
    kotak.textContent = salah;
    kotak.hidden = !salah;
    if (salah) e.preventDefault();
  });
});
document.querySelectorAll('[data-yakin]').forEach(function (f) {
  f.addEventListener('submit', function (e) { if (!confirm(f.dataset.yakin)) e.preventDefault(); });
});
// Pencarian langsung (kartu harga dan tabel admin)
var cari = document.getElementById('cari');
if (cari) cari.addEventListener('input', function () {
  var q = cari.value.trim().toLowerCase();
  var tampil = 0;
  var items = document.querySelectorAll('[data-nama]');
  items.forEach(function (el) {
    el.hidden = !el.dataset.nama.includes(q);
    if (!el.hidden) tampil++;
  });
  var kosong = document.getElementById('tanpa-hasil');
  if (kosong) kosong.hidden = tampil > 0 || items.length === 0;
});
// Hitung perkiraan uang
var jenis = document.getElementById('jenis'), berat = document.getElementById('berat');
function hitung() {
  var kg = Number(berat.value);
  document.getElementById('hasil').textContent = kg > 0
    ? 'Perkiraan uang: Rp' + Math.round(Number(jenis.value) * kg).toLocaleString('id-ID')
    : 'Masukkan berat sampah.';
}
if (jenis) { jenis.addEventListener('change', hitung); berat.addEventListener('input', hitung); }
// Tombol Hitung / Enter tidak memuat ulang halaman
var kalkulator = document.getElementById('kalkulator');
if (kalkulator) kalkulator.addEventListener('submit', function (e) { e.preventDefault(); hitung(); });
