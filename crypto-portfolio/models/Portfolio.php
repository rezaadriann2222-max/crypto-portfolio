<?php
require_once __DIR__ . '/../config/database.php';
class Portfolio {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function getAll(): array {
        $r = $this->db->getConn()->query("SELECT * FROM portfolio ORDER BY id DESC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        return $rows;
    }
    public function getById(int $id): ?array {
        $s = $this->db->prepareAndExecute("SELECT * FROM portfolio WHERE id=?", 'i', [$id]);
        if (!$s) return null;
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function getSummary(): array {
        $r = $this->db->getConn()->query("SELECT COUNT(*) as total_koin, SUM(jumlah_koin*harga_beli) as total_investasi FROM portfolio");
        return $r ? $r->fetch_assoc() : ['total_koin'=>0,'total_investasi'=>0];
    }
    public function create(string $simbol, float $jumlah, int $harga): array {
        $v = $this->validate($simbol, $jumlah, $harga);
        if (!$v['valid']) return ['success'=>false,'message'=>$v['message']];
        $simbol = strtoupper(trim($simbol));
        $s = $this->db->prepareAndExecute("INSERT INTO portfolio (simbol_koin,jumlah_koin,harga_beli) VALUES (?,?,?)", 'sdi', [$simbol,$jumlah,$harga]);
        if (!$s || $this->db->getAffectedRows() < 1) return ['success'=>false,'message'=>'Gagal menyimpan ke database.'];
        return ['success'=>true,'message'=>"Koin {$simbol} berhasil ditambahkan!",'id'=>$this->db->getLastId()];
    }
    public function update(int $id, string $simbol, float $jumlah, int $harga): array {
        $v = $this->validate($simbol, $jumlah, $harga);
        if (!$v['valid']) return ['success'=>false,'message'=>$v['message']];
        if (!$this->getById($id)) return ['success'=>false,'message'=>'Data tidak ditemukan.'];
        $simbol = strtoupper(trim($simbol));
        $this->db->prepareAndExecute("UPDATE portfolio SET simbol_koin=?,jumlah_koin=?,harga_beli=? WHERE id=?", 'sdii', [$simbol,$jumlah,$harga,$id]);
        return ['success'=>true,'message'=>"Data {$simbol} berhasil diupdate!"];
    }
    public function delete(int $id): array {
        if (!$this->getById($id)) return ['success'=>false,'message'=>'Data tidak ditemukan.'];
        $this->db->prepareAndExecute("DELETE FROM portfolio WHERE id=?", 'i', [$id]);
        return $this->db->getAffectedRows() >= 1
            ? ['success'=>true,'message'=>'Data berhasil dihapus!']
            : ['success'=>false,'message'=>'Gagal menghapus.'];
    }
    private function validate(string $s, float $j, int $h): array {
        $s = trim($s);
        if (empty($s)) return ['valid'=>false,'message'=>'Simbol koin tidak boleh kosong.'];
        if (!preg_match('/^[A-Za-z0-9]{1,20}$/', $s)) return ['valid'=>false,'message'=>'Simbol hanya huruf/angka maks 20 karakter.'];
        if ($j <= 0) return ['valid'=>false,'message'=>'Jumlah koin harus lebih dari 0.'];
        if ($h <= 0) return ['valid'=>false,'message'=>'Harga beli harus lebih dari 0.'];
        return ['valid'=>true,'message'=>''];
    }
}
