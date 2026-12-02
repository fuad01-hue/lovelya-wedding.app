<?php
require_once __DIR__ . '/../config/Database.php';

class ReportModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getRingkasanDashboard(): array {
        $totalPesanan = (int)$this->db->query("SELECT COUNT(*) FROM pesanan_jadwal WHERE status_pesanan != 'Dibatalkan'")->fetchColumn();
        $totalMasuk = (float)$this->db->query("SELECT COALESCE(SUM(nominal), 0) FROM pembayaran")->fetchColumn();
        $totalTagihan = (float)$this->db->query("SELECT COALESCE(SUM(total_tagihan), 0) FROM pesanan_jadwal WHERE status_pesanan != 'Dibatalkan'")->fetchColumn();
        $totalDenda = (float)$this->db->query("SELECT COALESCE(SUM(nominal), 0) FROM denda")->fetchColumn();
        $stokKritis = (int)$this->db->query("SELECT COUNT(*) FROM barang_inventaris WHERE jumlah_stok <= 2")->fetchColumn();

        $stmtH2 = $this->db->query(
            "SELECT p.*, k.nama_klien, k.no_telepon,
                    COALESCE((SELECT SUM(nominal) FROM pembayaran WHERE id_pesanan = p.id_pesanan), 0) AS sudah_bayar,
                    COALESCE((SELECT SUM(nominal) FROM denda WHERE id_pesanan = p.id_pesanan), 0) AS denda_pesanan
             FROM pesanan_jadwal p
             JOIN klien k ON p.id_klien = k.id_klien
             WHERE p.status_pesanan = 'Booked'
               AND p.status_pembayaran != 'Lunas'
               AND p.tanggal_acara <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
             ORDER BY p.tanggal_acara ASC"
        );

        return [
            'total_pesanan' => $totalPesanan,
            'total_masuk' => $totalMasuk,
            'sisa_piutang' => max(0, ($totalTagihan + $totalDenda) - $totalMasuk),
            'total_denda' => $totalDenda,
            'stok_kritis' => $stokKritis,
            'pengingat_h2' => $stmtH2->fetchAll()
        ];
    }

    public function getLaporanPesanan(string $tglMulai, string $tglSelesai): array {
        $sql = "SELECT p.*, k.nama_klien, pk.nama_paket,
                       COALESCE((SELECT SUM(nominal) FROM pembayaran WHERE id_pesanan = p.id_pesanan), 0) AS terbayar,
                       COALESCE((SELECT SUM(nominal) FROM denda WHERE id_pesanan = p.id_pesanan), 0) AS denda
                FROM pesanan_jadwal p
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                WHERE p.tanggal_acara BETWEEN ? AND ?
                ORDER BY p.tanggal_acara ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tglMulai, $tglSelesai]);
        return $stmt->fetchAll();
    }

    public function getLaporanKeuangan(string $tglMulai, string $tglSelesai): array {
        $sql = "SELECT pb.*, p.tanggal_acara, k.nama_klien, pk.nama_paket
                FROM pembayaran pb
                JOIN pesanan_jadwal p ON pb.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                WHERE DATE(pb.tanggal_bayar) BETWEEN ? AND ?
                ORDER BY pb.tanggal_bayar ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tglMulai, $tglSelesai]);
        return $stmt->fetchAll();
    }

    public function getLaporanInventaris(string $tglMulai, string $tglSelesai): array {
        $sql = "SELECT d.*, b.kode_barang, b.nama_barang, p.tanggal_acara, k.nama_klien
                FROM denda d
                JOIN barang_inventaris b ON d.id_barang = b.id_barang
                JOIN pesanan_jadwal p ON d.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                WHERE DATE(d.created_at) BETWEEN ? AND ?
                ORDER BY d.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tglMulai, $tglSelesai]);
        return $stmt->fetchAll();
    }
}
