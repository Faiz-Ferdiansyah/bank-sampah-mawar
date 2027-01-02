<section class="hero">
  <div>
    <h1>Tentang Aplikasi</h1>
    <p>Bank Sampah Mawar adalah aplikasi pengelolaan bank sampah yang membantu masyarakat menabung sampah dan menjaga lingkungan tetap bersih.</p>
  </div>
  <svg viewBox="0 0 200 180" role="img" aria-label="Ilustrasi bumi dan tempat sampah daur ulang">
    <circle cx="90" cy="85" r="68" fill="#2f86d6"/>
    <path d="M45 50q30-30 62-18l-8 22-24 6-6 24-24-8zM78 105l30-6 14 24-24 24-16-18z" fill="#8fd3c8"/>
    <path d="M32 40C8 38 8 14 8 14s26-2 24 26zM40 160C10 162 8 132 8 132s30-4 32 28z" fill="#3fa66b"/>
    <path d="M112 88h76v12h-76zM118 102h64l-6 72h-52z" fill="#0f8f83"/>
    <path d="M150 118l12 20h-24zM136 146h14v10h-18zM164 146l8 10h-16v-10z" fill="#fff"/>
  </svg>
</section>

<section class="tujuan">
  <h2>Tujuan Kami</h2>
  <ul><li>Mengurangi sampah di lingkungan</li><li>Meningkatkan kesadaran masyarakat</li><li>Memberikan nilai ekonomi dari sampah</li></ul>
</section>

<section class="panel"><h2>Klien kami</h2>
<p>Bu Lilis mengelola Bank Sampah Mawar dan menimbang sampah warga setiap Minggu. Harga tiap jenis berubah-ubah, sehingga halaman Harga menjadi papan harga yang sama dengan yang dibayarkan.</p></section>

<section class="panel"><h2>Konsep dasar web: dari mengetik domain sampai halaman tampil</h2>
<ol>
  <li><strong>Mengetik domain.</strong> Pengguna membuka <code>https://banksampahmawar-uas.my.id</code> di browser.</li>
  <li><strong>DNS.</strong> Browser memeriksa cache. Bila belum ada, DNS resolver mencari alamat IP lewat root server, server <code>.id</code>, lalu nameserver hosting.</li>
  <li><strong>Server.</strong> Browser menyambung ke alamat IP itu di port 443 dan memeriksa sertifikat SSL.</li>
  <li><strong>Request.</strong> Browser mengirim permintaan HTTP, misalnya <code>GET /index.php</code>.</li>
  <li><strong>Pemrosesan.</strong> Web server menjalankan PHP, PHP mengambil data dari MySQL, lalu menyusun HTML.</li>
  <li><strong>Response.</strong> Server membalas dengan kode status (mis. 200) dan HTML, lalu browser menampilkannya beserta CSS dan JavaScript.</li>
</ol></section>

<section class="panel"><h2>Tim pengembang</h2>
<table class="tabel"><thead><tr><th>Nama</th><th>NIM</th></tr></thead><tbody>
<?php foreach (['Faiz Ferdiansyah' => '24111027', 'Difta Liguwanda' => '24111040', 'Aulia Luna Sari Sitanggang' => '24111061', 'Adelia Azzahrah' => '24111069'] as $nama => $nim): ?>
<tr><td data-label="Nama"><?= aman($nama) ?></td><td data-label="NIM"><?= aman($nim) ?></td></tr>
<?php endforeach ?>
</tbody></table></section>
