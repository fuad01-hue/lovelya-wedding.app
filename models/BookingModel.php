<?php
require_once __DIR__ . '/../config/Database.php';

class BookingModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function cekBentrokJadwal(string $tanggal, string $slot, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $sql = "SELECT COUNT(*) FROM pesanan_jadwal
                    WHERE tanggal_acara = ? AND slot_waktu = ? AND status_pesanan != 'Dibatalkan' AND id_pesanan != ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$tanggal, $slot, $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) FROM pesanan_jadwal
                    WHERE tanggal_acara = ? AND slot_waktu = ? AND status_pesanan != 'Dibatalkan'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$tanggal, $slot]);
        }
        return ((int)$stmt->fetchColumn()) > 0;
    }

    public function getRekomendasiAlternatif(string $tanggal): array {
        $allSlots = [
            'Pagi (08:00 - 13:00)',
            'Siang/Sore (14:00 - 19:00)',
            'Full Day (08:00 - 21:00)'
        ];
        $rekomendasi = [];
        for ($i = 0; $i <= 5; $i++) {
            $tglCek = date('Y-m-d', strtotime($tanggal . " +{$i} days"));
            foreach ($allSlots as $slot) {
                if (!$this->cekBentrokJadwal($tglCek, $slot)) {
                    $rekomendasi[] = ['tanggal' => $tglCek, 'slot' => $slot];
                    if (count($rekomendasi) >= 4) {
                        return $rekomendasi;
                    }
                }
            }
        }
        return $rekomendasi;
    }

    public function simpanPesanan(array $data): int {
        $this->db->beginTransaction();
        try {
            $lockStmt = $this->db->prepare(
                "SELECT COUNT(*) FROM pesanan_jadwal
                 WHERE tanggal_acara = ? AND slot_waktu = ? AND status_pesanan != 'Dibatalkan' FOR UPDATE"
            );
            $lockStmt->execute([$data['tanggal_acara'], $data['slot_waktu']]);
            if ((int)$lockStmt->fetchColumn() > 0) {
                $this->db->rollBack();
                throw new RuntimeException('Jadwal bentrok! Slot waktu pada tanggal tersebut baru saja dipesan.');
            }

            $sql = 'INSERT INTO pesanan_jadwal
                    (id_klien, id_paket, tanggal_acara, slot_waktu, lokasi_acara, catatan_dekorasi, status_pesanan, total_tagihan, status_pembayaran)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['id_klien'],
                $data['id_paket'],
                $data['tanggal_acara'],
                $data['slot_waktu'],
                $data['lokasi_acara'],
                $data['catatan_dekorasi'],
                'Booked',
                $data['total_tagihan'],
                'Belum Bayar'
            ]);
            $newId = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $newId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function updatePesanan(int $id, array $data): bool {
        $this->db->beginTransaction();
        try {
            $lockStmt = $this->db->prepare(
                "SELECT COUNT(*) FROM pesanan_jadwal
                 WHERE tanggal_acara = ? AND slot_waktu = ? AND status_pesanan != 'Dibatalkan' AND id_pesanan != ? FOR UPDATE"
            );
            $lockStmt->execute([$data['tanggal_acara'], $data['slot_waktu'], $id]);
            if ((int)$lockStmt->fetchColumn() > 0) {
                $this->db->rollBack();
                throw new RuntimeException('Jadwal bentrok dengan pesanan lain pada tanggal dan slot waktu tersebut.');
            }

            $sql = 'UPDATE pesanan_jadwal
                    SET id_klien = ?, id_paket = ?, tanggal_acara = ?, slot_waktu = ?, lokasi_acara = ?, catatan_dekorasi = ?, status_pesanan = ?, total_tagihan = ?
                    WHERE id_pesanan = ?';
            $stmt = $this->db->prepare($sql);
            $ok = $stmt->execute([
                $data['id_klien'],
                $data['id_paket'],
                $data['tanggal_acara'],
                $data['slot_waktu'],
                $data['lokasi_acara'],
                $data['catatan_dekorasi'],
                $data['status_pesanan'],
                $data['total_tagihan'],
                $id
            ]);
            $this->db->commit();
            return $ok;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function batalkanPesanan(int $id): bool {
        $cek = $this->db->prepare('SELECT COALESCE(SUM(nominal), 0) FROM pembayaran WHERE id_pesanan = ?');
        $cek->execute([$id]);
        if ((float)$cek->fetchColumn() > 0) {
            throw new RuntimeException('Melanggar Aturan Bisnis (BR-03): Pesanan yang sudah memiliki pembayaran DP/Pelunasan tidak dapat dibatalkan.');
        }
        $stmt = $this->db->prepare("UPDATE pesanan_jadwal SET status_pesanan = 'Dibatalkan' WHERE id_pesanan = ?");
        return $stmt->execute([$id]);
    }

    public function getAllPesanan(): array {
        $sql = "SELECT p.*, k.nama_klien, k.no_telepon, pk.nama_paket,
                       COALESCE((SELECT SUM(nominal) FROM pembayaran pb WHERE pb.id_pesanan = p.id_pesanan), 0) AS total_terbayar,
                       COALESCE((SELECT SUM(nominal) FROM denda d WHERE d.id_pesanan = p.id_pesanan), 0) AS total_denda
                FROM pesanan_jadwal p
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                ORDER BY p.tanggal_acara ASC, p.id_pesanan DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getJadwalTerisiPublik(): array {
        $sql = "SELECT tanggal_acara, slot_waktu, status_pesanan
                FROM pesanan_jadwal
                WHERE status_pesanan != 'Dibatalkan' AND tanggal_acara >= CURDATE()
                ORDER BY tanggal_acara ASC, slot_waktu ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getPesananById(int $id): ?array {
        $sql = "SELECT p.*, k.nama_klien, k.no_telepon, k.alamat AS alamat_klien, pk.nama_paket, pk.deskripsi AS deskripsi_paket,
                       COALESCE((SELECT SUM(nominal) FROM pembayaran pb WHERE pb.id_pesanan = p.id_pesanan), 0) AS total_terbayar,
                       COALESCE((SELECT SUM(nominal) FROM denda d WHERE d.id_pesanan = p.id_pesanan), 0) AS total_denda
                FROM pesanan_jadwal p
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                WHERE p.id_pesanan = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getJadwalByUser(int $idUser): array {
        $sql = "SELECT p.*, k.nama_klien, k.no_telepon, pk.nama_paket, pt.peran_penugasan
                FROM penugasan_tim pt
                JOIN pesanan_jadwal p ON pt.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                WHERE pt.id_user = ? AND p.status_pesanan != 'Dibatalkan'
                ORDER BY p.tanggal_acara ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idUser]);
        return $stmt->fetchAll();
    }

    public function assignTim(int $idPesanan, int $idUser, string $peranPenugasan): bool {
        $sql = 'INSERT INTO penugasan_tim (id_pesanan, id_user, peran_penugasan)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE peran_penugasan = VALUES(peran_penugasan)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$idPesanan, $idUser, $peranPenugasan]);
    }

    public function getPenugasanByPesanan(int $idPesanan): array {
        $sql = 'SELECT pt.*, u.nama_lengkap, u.sub_peran
                FROM penugasan_tim pt
                JOIN pengguna u ON pt.id_user = u.id_user
                WHERE pt.id_pesanan = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPesanan]);
        return $stmt->fetchAll();
    }
}
