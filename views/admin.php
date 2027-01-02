<h1>Dashboard admin</h1>
<section class="ringkas">
  <article class="panel"><h3>Total stok</h3><p><?= angka($r['stok']) ?> kg</p></article>
  <article class="panel"><h3>Perkiraan keuntungan</h3><p><?= rupiah($r['untung']) ?></p></article>
  <article class="panel"><h3>Jenis diterima</h3><p><?= (int) $r['diterima'] ?></p></article>
</section>

<div class="judul-baris"><h2>Data jenis sampah</h2><a class="tombol" href="index.php?hal=form">+ Tambah jenis</a></div>
<?php if (!$daftar): ?><p class="kosong">Belum ada data. Tambahkan jenis sampah pertama.</p><?php else: ?>
<input type="search" id="cari" placeholder="Ketik untuk mencari..." aria-label="Cari nama" autocomplete="off">
<table class="tabel">
<thead><tr><th>Nama</th><th>Golongan</th><th>Beli/kg</th><th>Jual/kg</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($daftar as $s): ?>
<tr data-nama="<?= aman(strtolower($s->nama)) ?>">
  <td data-label="Nama"><?= aman($s->nama) ?></td>
  <td data-label="Golongan"><?= aman($s->golongan) ?></td>
  <td data-label="Beli/kg"><?= rupiah($s->harga_beli) ?></td>
  <td data-label="Jual/kg"><?= rupiah($s->harga_jual) ?></td>
  <td data-label="Stok"><?= angka($s->stok) ?> kg</td>
  <td data-label="Status"><span class="status <?= $s->diterima() ? '' : 'mati' ?>"><?= $s->diterima() ? 'Diterima' : 'Tidak diterima' ?></span></td>
  <td data-label="Aksi" class="aksi"><a class="tombol garis" href="index.php?hal=form&amp;id=<?= $s->id ?>">Ubah</a>
    <form method="post" action="index.php?hal=hapus" data-yakin="Hapus data ini?"><input type="hidden" name="csrf" value="<?= tokenCsrf() ?>"><input type="hidden" name="id" value="<?= $s->id ?>"><button class="tombol garis">Hapus</button></form></td>
</tr>
<?php endforeach ?>
</tbody></table>
<p class="kosong" id="tanpa-hasil" hidden>Tidak ada data yang cocok.</p>
<?php endif ?>
