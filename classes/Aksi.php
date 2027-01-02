<?php
// Tahap 2: class Aksi, semua query (jenis_sampah dan admin) (prepared statement)
class Aksi extends Database
{
    // Read: semua baris, bisa disaring per golongan
    public function tampilkan($golongan = "", $hanyaDiterima = false)
    {
        $sql = "SELECT * FROM jenis_sampah WHERE (? = '' OR golongan = ?)";
        if ($hanyaDiterima) {
            $sql .= " AND status = 'diterima'";
        }
        $stmt = $this->koneksi->prepare($sql . " ORDER BY golongan, nama");
        $stmt->bind_param("ss", $golongan, $golongan);
        $stmt->execute();

        $daftar = [];
        foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $baris) {
            $daftar[] = new JenisSampah($baris);
        }
        return $daftar;
    }

    // Read: satu baris berdasarkan id, null kalau tidak ada
    public function detail($id)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM jenis_sampah WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $baris = $stmt->get_result()->fetch_assoc();
        return $baris ? new JenisSampah($baris) : null;
    }

    // Aturan 2: nama tidak boleh sama
    public function namaDipakai($nama, $id)
    {
        $stmt = $this->koneksi->prepare("SELECT id FROM jenis_sampah WHERE nama = ? AND id <> ?");
        $stmt->bind_param("si", $nama, $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() !== null;
    }

    // Create
    public function simpan(JenisSampah $s)
    {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO jenis_sampah (nama, golongan, harga_beli, harga_jual, stok, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssiids", $s->nama, $s->golongan, $s->harga_beli, $s->harga_jual, $s->stok, $s->status);
        return $stmt->execute();
    }

    // Update
    public function update(JenisSampah $s)
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE jenis_sampah SET nama = ?, golongan = ?, harga_beli = ?, harga_jual = ?, stok = ?, status = ?
             WHERE id = ?"
        );
        $stmt->bind_param("ssiidsi", $s->nama, $s->golongan, $s->harga_beli, $s->harga_jual, $s->stok, $s->status, $s->id);
        return $stmt->execute();
    }

    // Delete: stok harus kosong (Aturan 3)
    public function hapus($id)
    {
        $stmt = $this->koneksi->prepare("DELETE FROM jenis_sampah WHERE id = ? AND stok <= 0");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    // tiga angka untuk halaman admin
    public function ringkasan()
    {
        return $this->koneksi->query(
            "SELECT COALESCE(SUM(stok), 0) AS stok,
                    COALESCE(SUM((harga_jual - harga_beli) * stok), 0) AS untung,
                    COALESCE(SUM(status = 'diterima'), 0) AS diterima
             FROM jenis_sampah"
        )->fetch_assoc();
    }

    // ---------- Akun admin ----------
    public function tambahAdmin($username, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->koneksi->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash);
        return $stmt->execute();
    }

    // mengembalikan data admin kalau cocok, null kalau tidak
    public function loginAdmin($username, $password)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        if ($admin !== null && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return null;
    }

    public function adaAdmin()
    {
        return $this->koneksi->query("SELECT id FROM admin LIMIT 1")->num_rows > 0;
    }
}
