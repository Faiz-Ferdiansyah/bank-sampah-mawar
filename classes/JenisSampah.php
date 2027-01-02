<?php
// Class benda: menyimpan data satu jenis sampah dan aturan klien
class JenisSampah {
    const GOLONGAN = ['Plastik', 'Kertas', 'Logam', 'Kaca', 'Lainnya'];
    public $id, $nama, $golongan, $harga_beli, $harga_jual, $stok, $status, $diperbarui_pada;

    public function __construct(array $d = []) {
        $this->id = (int) ($d['id'] ?? 0);
        foreach (['nama', 'golongan', 'harga_beli', 'harga_jual', 'stok'] as $k) {
            $this->$k = is_scalar($d[$k] ?? null) ? trim((string) $d[$k]) : '';
        }
        $this->status = is_string($d['status'] ?? null) ? $d['status'] : 'diterima';
        $this->diperbarui_pada = $d['diperbarui_pada'] ?? null;
    }
    public function diterima() { return $this->status === 'diterima'; }
    public function bolehDihapus() { return (float) $this->stok <= 0; }
    public function keuntungan() { return ($this->harga_jual - $this->harga_beli) * $this->stok; }

    // $lama = data sebelum diubah (null saat menambah)
    public function periksa(?JenisSampah $lama = null) {
        $e = [];
        if (strlen($this->nama) < 3 || strlen($this->nama) > 60) $e[] = 'Nama harus 3 sampai 60 karakter.';
        if (!in_array($this->golongan, self::GOLONGAN, true)) $e[] = 'Golongan tidak valid.';
        $beli = ctype_digit((string) $this->harga_beli) && $this->harga_beli > 0 && $this->harga_beli <= 10000000;
        $jual = ctype_digit((string) $this->harga_jual) && $this->harga_jual > 0 && $this->harga_jual <= 10000000;
        if (!$beli || !$jual) $e[] = 'Harga harus bilangan bulat 1 sampai 10.000.000.';
        // Aturan 1
        elseif ((int) $this->harga_jual <= (int) $this->harga_beli) $e[] = 'Harga jual harus lebih tinggi dari harga beli.';
        if (!is_numeric($this->stok) || $this->stok < 0 || $this->stok > 100000) $e[] = 'Stok harus angka 0 sampai 100.000.';
        if (!in_array($this->status, ['diterima', 'tidak'], true)) $e[] = 'Status tidak valid.';
        // Aturan 3
        $masihAda = ($lama && !$lama->bolehDihapus()) || (float) $this->stok > 0;
        if ($this->status === 'tidak' && $masihAda) $e[] = 'Stok masih ada, jenis ini tidak boleh diubah menjadi tidak diterima.';
        return $e;
    }
}
