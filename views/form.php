<section class="panel sedang">
<h2><?= aman($judul) ?></h2>
<?php if ($errors): ?><ul class="pesan gagal"><?php foreach ($errors as $e): ?><li><?= aman($e) ?></li><?php endforeach ?></ul><?php endif ?>
<form method="post" action="index.php?hal=simpan" class="form-samping" data-periksa data-stok-lama="<?= aman($stokLama) ?>" novalidate>
  <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>"><input type="hidden" name="id" value="<?= $s->id ?>">
  <label for="nama">Nama jenis sampah</label><input id="nama" name="nama" value="<?= aman($s->nama) ?>" required minlength="3" maxlength="60">
  <label for="golongan">Golongan</label>
  <select id="golongan" name="golongan" required><option value="">Pilih golongan</option><?php foreach (JenisSampah::GOLONGAN as $o): ?><option <?= $o === $s->golongan ? 'selected' : '' ?>><?= aman($o) ?></option><?php endforeach ?></select>
  <label for="harga_beli">Harga beli per kg (Rp)</label><input type="number" id="harga_beli" name="harga_beli" min="1" value="<?= aman($s->harga_beli) ?>" required>
  <label for="harga_jual">Harga jual per kg (Rp)</label><input type="number" id="harga_jual" name="harga_jual" min="1" value="<?= aman($s->harga_jual) ?>" required>
  <label for="stok">Stok (kg)</label><input type="number" id="stok" name="stok" min="0" step="0.01" value="<?= aman($s->stok) ?>" required>
  <label for="status">Status</label>
  <select id="status" name="status"><option value="diterima">Diterima</option><option value="tidak" <?= $s->diterima() ? '' : 'selected' ?>>Tidak diterima</option></select>
  <p class="pesan gagal" data-salah hidden></p>
  <div class="tombol-form"><button class="tombol">Simpan</button> <a class="tombol garis" href="index.php?hal=admin">Batal</a></div>
</form>
</section>
