<?php
require_once __DIR__ . '/../config/Database.php';

class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare('SELECT * FROM pengguna WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAll(): array {
        $stmt = $this->db->query('SELECT id_user, nama_lengkap, username, peran, sub_peran, status_aktif, created_at FROM pengguna ORDER BY id_user ASC');
        return $stmt->fetchAll();
    }

    public function getActiveFieldTeam(): array {
        $stmt = $this->db->prepare("SELECT id_user, nama_lengkap, sub_peran FROM pengguna WHERE peran = 'Tim Lapangan' AND status_aktif = 1 ORDER BY nama_lengkap ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $sql = 'INSERT INTO pengguna (nama_lengkap, username, password_hash, peran, sub_peran, status_aktif) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nama_lengkap'],
            $data['username'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['peran'],
            $data['sub_peran'] ?: null,
            (int)$data['status_aktif']
        ]);
    }

    public function toggleStatus(int $id): bool {
        $stmt = $this->db->prepare('UPDATE pengguna SET status_aktif = IF(status_aktif = 1, 0, 1) WHERE id_user = ?');
        return $stmt->execute([$id]);
    }
}
