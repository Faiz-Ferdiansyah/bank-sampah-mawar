<?php
// Tahap 1: class Database, tugasnya hanya membuka koneksi ke MySQL
class Database
{
    // protected: class turunan (Aksi dan Admin) boleh memakai
    protected $koneksi;

    public function __construct()
    {
        $c = require __DIR__ . "/../config.php";
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        // gagal koneksi atau query akan melempar mysqli_sql_exception
        $this->koneksi = new mysqli($c["host"], $c["user"], $c["pass"], $c["db"]);
        $this->koneksi->set_charset("utf8mb4");
    }
}
