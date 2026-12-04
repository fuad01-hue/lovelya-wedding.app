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

    public function findOrCreateKlien(string $nama, string $telp, string $alamat): int {
        $stmt = $this->db->prepare('SELECT id_klien FROM klien WHERE LOWER(nama_klien) = LOWER(?) LIMIT 1');
        $stmt->execute([$nama]);
        $existingId = $stmt->fetchColumn();
        if ($existingId) {
            if ($telp !== '') {
                $upd = $this->db->prepare('UPDATE klien SET no_telepon = ?, alamat = ? WHERE id_klien = ?');
                $upd->execute([$telp, $alamat, (int)$existingId]);
            }
            return (int)$existingId;
        }
        $ins = $this->db->prepare('INSERT INTO klien (nama_klien, no_telepon, alamat) VALUES (?, ?, ?)');
        $ins->execute([$nama, $telp, $alamat]);
        return (int)$this->db->lastInsertId();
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
