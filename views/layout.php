<?php $halAktif = $view === "publik" ? "publik" : ($view === "form" ? "admin" : $view); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= aman($judul) ?> - Bank Sampah Mawar</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="atas"><div class="wadah">
  <a class="merek" href="index.php">Bank Sampah Mawar</a>
  <?php if ($view !== "login"): ?>
  <nav>
    <a href="index.php" class="<?= $halAktif === 'publik' ? 'aktif' : '' ?>">Harga</a>
    <a href="index.php?hal=tentang" class="<?= $halAktif === 'tentang' ? 'aktif' : '' ?>">Tentang</a>
    <?php if (isset($_SESSION["admin"])): ?>
      <a href="index.php?hal=admin" class="<?= $halAktif === 'admin' ? 'aktif' : '' ?>">Admin</a>
      <form method="post" action="index.php?hal=logout"><input type="hidden" name="csrf" value="<?= tokenCsrf() ?>"><button class="keluar">Keluar</button></form>
    <?php else: ?>
      <a href="index.php?hal=login">Login Admin</a>
    <?php endif ?>
  </nav>
  <?php endif ?>
</div></header>
<main class="wadah">
  <?php if ($pesan): ?><p class="pesan <?= $jenisPesan === 'sukses' ? 'sukses' : 'gagal' ?>"><?= aman($pesan) ?></p><?php endif ?>
  <?php if ($view !== ""): ?>
    <?php include __DIR__ . "/" . $view . ".php"; ?>
  <?php else: ?>
    <h1><?= aman($judul) ?></h1>
    <p><a class="tombol" href="index.php">Kembali</a></p>
  <?php endif ?>
</main>
<footer>&copy; <?= date("Y") ?> Bank Sampah Mawar. Peduli Lingkungan, Selamatkan Bumi.</footer>
<script src="assets/app.js"></script>
</body>
</html>
