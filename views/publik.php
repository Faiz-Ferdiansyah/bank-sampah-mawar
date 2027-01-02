<h1>Harga beli sampah hari ini</h1>
<p class="sub">Harga sampah sesuai data penimbangan.</p>

<section class="panel">
  <h2>Hitung perkiraan uang</h2>
  <?php if (!$semua): ?><p class="kosong">Belum ada jenis sampah yang diterima.</p><?php else: ?>
  <form id="kalkulator" class="baris">
    <label>Jenis sampah
      <select id="jenis"><?php foreach ($semua as $s): ?><option value="<?= (int) $s->harga_beli ?>"><?= aman($s->nama) ?></option><?php endforeach ?></select></label>
    <label>Berat (kg)<input type="number" id="berat" min="0" step="0.01" placeholder="contoh: 2.5"></label>
  </form>
  <output id="hasil">Masukkan berat sampah.</output>
  <?php endif ?>
</section>

<h2>Daftar harga</h2>
<div class="baris saringan">
  <form method="get" action="index.php" class="baris">
    <label>Golongan
      <select name="golongan"><option value="">Semua golongan</option><?php foreach (JenisSampah::GOLONGAN as $o): ?><option <?= $o === $g ? 'selected' : '' ?>><?= aman($o) ?></option><?php endforeach ?></select></label>
    <button class="tombol">Saring</button>
  </form>
  <label class="melebar">Cari nama<input type="search" id="cari" placeholder="Ketik untuk mencari..." autocomplete="off"></label>
</div>
<?php if (!$daftar): ?><p class="kosong">Belum ada jenis sampah yang diterima.</p><?php endif ?>
<ul class="grid-harga">
  <?php foreach ($daftar as $s): ?>
  <li class="panel" data-nama="<?= aman(strtolower($s->nama)) ?>">
    <span class="gol"><?= aman($s->golongan) ?></span>
    <span><?= aman($s->nama) ?></span>
    <strong><?= rupiah($s->harga_beli) ?> <small>/kg</small></strong>
  </li>
  <?php endforeach ?>
</ul>
<p class="kosong" id="tanpa-hasil" hidden>Tidak ada jenis sampah yang cocok.</p>
