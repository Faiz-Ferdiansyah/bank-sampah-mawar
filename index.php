<?php
// Satu pintu untuk semua halaman: index.php?hal=...
ini_set("display_errors", "0");
date_default_timezone_set("Asia/Jakarta");
require_once __DIR__ . "/classes/Database.php";
require_once __DIR__ . "/classes/JenisSampah.php";
require_once __DIR__ . "/classes/Aksi.php";

// ---------- Session ----------
$https = ($_SERVER["HTTPS"] ?? "") === "on" || ($_SERVER["HTTP_X_FORWARDED_PROTO"] ?? "") === "https";
ini_set("session.use_strict_mode", "1");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax", "secure" => $https]);
session_start();

// keluar otomatis kalau admin diam lebih dari 30 menit
if (isset($_SESSION["admin"])) {
    if (time() - ($_SESSION["aktif"] ?? time()) > 1800) {
        unset($_SESSION["admin"]);
        $_SESSION["pesan"] = "Sesi berakhir, silakan login lagi.";
    }
    $_SESSION["aktif"] = time();
}

// ---------- Fungsi bantu ----------
function aman($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8"); }
function rupiah($angka) { return "Rp" . number_format((float) $angka, 0, ",", "."); }
function angka($n) { return rtrim(rtrim(number_format((float) $n, 2, ",", "."), "0"), ","); }
// ambil isian berupa teks saja (kiriman array diabaikan)
function teks($data, $kunci) { return is_string($data[$kunci] ?? null) ? $data[$kunci] : ""; }

function tokenCsrf()
{
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}

function cekCsrf()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals(tokenCsrf(), teks($_POST, "csrf"))) {
        http_response_code(403);
        exit("Permintaan ditolak: token CSRF tidak cocok.");
    }
}

// pindah halaman, pesan dititipkan di session (flash)
function pindah($hal, $pesan = "", $jenis = "sukses")
{
    if ($pesan !== "") {
        $_SESSION["pesan"] = $pesan;
        $_SESSION["jenis"] = $jenis;
    }
    header("Location: index.php?hal=" . $hal);
    exit;
}

function tampilHalaman($view, $data = [])
{
    extract($data);
    $pesan = $_SESSION["pesan"] ?? "";
    $jenisPesan = $_SESSION["jenis"] ?? "gagal";
    unset($_SESSION["pesan"], $_SESSION["jenis"]);
    include __DIR__ . "/views/layout.php";
}

set_exception_handler(function ($ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    tampilHalaman("", ["judul" => "Terjadi gangguan"]);
});

// ---------- Halaman ----------
$hal = defined("BUAT_ADMIN") ? "buat_admin" : (teks($_GET, "hal") ?: "publik");
// buat_admin hanya bisa dibuka lewat buat_admin.php (hapus file itu = fitur mati)
if ($hal === "buat_admin" && !defined("BUAT_ADMIN")) {
    $hal = "tidak_ada";
}
if (in_array($hal, ["admin", "form", "simpan", "hapus", "logout"], true) && !isset($_SESSION["admin"])) {
    pindah("login");
}

switch ($hal) {
    case "publik":
        $g = teks($_GET, "golongan");
        if (!in_array($g, JenisSampah::GOLONGAN, true)) {
            $g = "";
        }
        $aksi = new Aksi();
        tampilHalaman("publik", ["judul" => "Harga hari ini", "g" => $g,
            "daftar" => $aksi->tampilkan($g, true), "semua" => $aksi->tampilkan("", true)]);
        break;

    case "tentang":
        tampilHalaman("tentang", ["judul" => "Tentang"]);
        break;

    case "login":
    case "buat_admin":
        $aksi = new Aksi();
        if ($hal === "buat_admin" && $aksi->adaAdmin()) {
            exit("Admin sudah ada. Hapus file buat_admin.php.");
        }
        $u = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            cekCsrf();
            $u = trim(teks($_POST, "username"));
            $p = teks($_POST, "password");
            if ($hal === "login") {
                $admin = $aksi->loginAdmin($u, $p);
                if ($admin !== null) {
                    session_regenerate_id(true);
                    $_SESSION["admin"] = $admin["username"];
                    pindah("admin");
                }
                $_SESSION["pesan"] = "Username atau password salah.";
            } elseif (strlen($u) >= 3 && strlen($p) >= 8) {
                $aksi->tambahAdmin($u, $p);
                pindah("login", "Admin dibuat. Sekarang hapus buat_admin.php.");
            } else {
                $_SESSION["pesan"] = "Username minimal 3 dan password minimal 8 karakter.";
            }
        }
        tampilHalaman("login", ["judul" => $hal === "login" ? "Login Admin" : "Buat akun admin", "u" => $u]);
        break;

    case "logout":
        cekCsrf();
        unset($_SESSION["admin"], $_SESSION["csrf"]);
        session_regenerate_id(true);
        pindah("login", "Anda sudah keluar.");

    case "admin":
        $aksi = new Aksi();
        tampilHalaman("admin", ["judul" => "Dashboard admin", "daftar" => $aksi->tampilkan(), "r" => $aksi->ringkasan()]);
        break;

    case "form":
        $id = (int) teks($_GET, "id");
        $asli = $id ? (new Aksi())->detail($id) : null;
        if ($id && !$asli) {
            pindah("admin", "Data tidak ditemukan.", "gagal");
        }
        $lama = $_SESSION["lama"] ?? null;
        $errors = $_SESSION["error"] ?? [];
        unset($_SESSION["lama"], $_SESSION["error"]);
        $s = $lama ? new JenisSampah($lama) : ($asli ?? new JenisSampah(["stok" => 0]));
        tampilHalaman("form", ["judul" => $id ? "Ubah jenis sampah" : "Tambah jenis sampah",
            "s" => $s, "errors" => $errors, "stokLama" => $asli ? (float) $asli->stok : 0]);
        break;

    case "simpan":
        cekCsrf();
        $aksi = new Aksi();
        $s = new JenisSampah($_POST);
        $lama = $s->id ? $aksi->detail($s->id) : null;
        if ($s->id && !$lama) {
            pindah("admin", "Data tidak ditemukan.", "gagal");
        }
        $error = $s->periksa($lama);
        if ($aksi->namaDipakai($s->nama, $s->id)) {
            $error[] = "Nama jenis sampah sudah dipakai.";
        }
        if (!$error) {
            try {
                $s->id ? $aksi->update($s) : $aksi->simpan($s);
                pindah("admin", "Data " . $s->nama . " disimpan.");
            } catch (mysqli_sql_exception $ex) {
                if ($ex->getCode() !== 1062) { // 1062 = nama kembar
                    throw $ex;
                }
                $error[] = "Nama jenis sampah sudah dipakai.";
            }
        }
        // isian lama tidak hilang
        $_SESSION["error"] = $error;
        $_SESSION["lama"] = (array) $s;
        pindah("form&id=" . $s->id);

    case "hapus":
        cekCsrf();
        $aksi = new Aksi();
        $lama = $aksi->detail((int) teks($_POST, "id"));
        if (!$lama) {
            pindah("admin", "Data tidak ditemukan.", "gagal");
        }
        if (!$lama->bolehDihapus() || !$aksi->hapus($lama->id)) {
            pindah("admin", "Ditolak: stok masih ada, jenis ini tidak boleh dihapus.", "gagal");
        }
        pindah("admin", "Data " . $lama->nama . " dihapus.");

    default:
        http_response_code(404);
        tampilHalaman("", ["judul" => "Halaman tidak ditemukan"]);
}
