<?php
require_once __DIR__ . '/../config/Database.php';

class MasterModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllKlien(): array {
        return $this->db->query('SELECT * FROM klien ORDER BY nama_klien ASC')->fetchAll();
    }

    public function createKlien(string $nama, string $telp, string $alamat): bool {
        $stmt = $this->db->prepare('INSERT INTO klien (nama_klien, no_telepon, alamat) VALUES (?, ?, ?)');
        return $stmt->execute([$nama, $telp, $alamat]);
    }

    public function getAllPaket(): array {
        return $this->db->query('SELECT * FROM paket_layanan ORDER BY harga ASC')->fetchAll();
    }

    public function getPaketById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM paket_layanan WHERE id_paket = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function createPaket(string $nama, string $deskripsi, float $harga): bool {
        $stmt = $this->db->prepare('INSERT INTO paket_layanan (nama_paket, deskripsi, harga) VALUES (?, ?, ?)');
        return $stmt->execute([$nama, $deskripsi, $harga]);
    }
}
