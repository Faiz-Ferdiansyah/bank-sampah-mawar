<section class="panel login">
  <span class="bulat"><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#fff" d="M17 9V7A5 5 0 0 0 7 7v2H5v12h14V9zM9 7a3 3 0 0 1 6 0v2H9z"/></svg></span>
  <h1><?= aman($judul) ?></h1>
  <p class="sub">Masuk untuk mengelola data</p>
  <form method="post" data-periksa novalidate>
    <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
    <div class="ikon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 3.5-7 8-7s8 2 8 7z"/></svg>
      <input id="username" name="username" placeholder="Username" aria-label="Username" autocomplete="username" value="<?= aman($u) ?>" required></div>
    <div class="ikon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9V7A5 5 0 0 0 7 7v2H5v12h14V9zM9 7a3 3 0 0 1 6 0v2H9z"/></svg>
      <input type="password" id="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required></div>
    <p class="pesan gagal" data-salah hidden></p>
    <button class="tombol penuh"><?= $judul === "Login Admin" ? "Login" : "Buat akun" ?></button>
  </form>
</section>
