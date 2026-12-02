<?php
require_once __DIR__ . '/../config/Database.php';

class PaymentModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function generateNomorKuitansi(): string {
        $prefix = 'KWT-' . date('Ymd') . '-';
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pembayaran WHERE no_kuitansi LIKE ?');
        $stmt->execute([$prefix . '%']);
        $seq = ((int)$stmt->fetchColumn()) + 1;
        return $prefix . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }

    public function catatPembayaran(int $idPesanan, string $tanggalBayar, float $nominal, string $metode, string $keterangan = ''): int {
        $this->db->beginTransaction();
        try {
            $stmtP = $this->db->prepare(
                "SELECT p.total_tagihan, p.status_pesanan,
                        COALESCE((SELECT SUM(nominal) FROM pembayaran WHERE id_pesanan = p.id_pesanan), 0) AS sudah_bayar,
                        COALESCE((SELECT SUM(nominal) FROM denda WHERE id_pesanan = p.id_pesanan), 0) AS total_denda
                 FROM pesanan_jadwal p WHERE p.id_pesanan = ? FOR UPDATE"
            );
            $stmtP->execute([$idPesanan]);
            $pesanan = $stmtP->fetch();

            if (!$pesanan) {
                throw new RuntimeException('Data pesanan tidak ditemukan.');
            }
            if ($pesanan['status_pesanan'] === 'Dibatalkan') {
                throw new RuntimeException('Tidak dapat mencatat pembayaran pada pesanan yang sudah dibatalkan.');
            }

            $grandTotal = (float)$pesanan['total_tagihan'] + (float)$pesanan['total_denda'];
            $sudahBayar = (float)$pesanan['sudah_bayar'];
            $sisaTagihan = $grandTotal - $sudahBayar;

            if ($nominal <= 0) {
                throw new RuntimeException('Nominal pembayaran harus lebih dari Rp 0.');
            }
            if ($nominal > $sisaTagihan) {
                throw new RuntimeException('Nominal pembayaran melebihi sisa tagihan (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').');
            }

            $minimalDp = 0.30 * $grandTotal;
            if ($sudahBayar == 0.0 && $nominal < $minimalDp) {
                throw new RuntimeException('Melanggar Aturan Bisnis (BR-01): Pembayaran DP awal minimal 30% dari total tagihan (Minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ').');
            }

            $totalBaru = $sudahBayar + $nominal;
            $sisaBaru = $grandTotal - $totalBaru;
            $statusHeader = ($sisaBaru <= 0.0) ? 'Lunas' : 'DP';
            $jenisTrx = ($sisaBaru <= 0.0) ? 'Pelunasan' : 'DP';
            $noKuitansi = $this->generateNomorKuitansi();

            $ins = $this->db->prepare(
                'INSERT INTO pembayaran (id_pesanan, tanggal_bayar, nominal, metode_bayar, no_kuitansi, status_pembayaran, keterangan)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([$idPesanan, $tanggalBayar, $nominal, $metode, $noKuitansi, $jenisTrx, $keterangan]);
            $idPembayaran = (int)$this->db->lastInsertId();

            $upd = $this->db->prepare('UPDATE pesanan_jadwal SET status_pembayaran = ? WHERE id_pesanan = ?');
            $upd->execute([$statusHeader, $idPesanan]);

            $this->db->commit();
            return $idPembayaran;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getAllPembayaran(): array {
        $sql = "SELECT pb.*, p.tanggal_acara, p.total_tagihan, p.status_pembayaran AS status_pesanan_bayar,
                       k.nama_klien, pk.nama_paket
                FROM pembayaran pb
                JOIN pesanan_jadwal p ON pb.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                ORDER BY pb.tanggal_bayar DESC, pb.id_pembayaran DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getPembayaranByPesanan(int $idPesanan): array {
        $stmt = $this->db->prepare('SELECT * FROM pembayaran WHERE id_pesanan = ? ORDER BY tanggal_bayar ASC');
        $stmt->execute([$idPesanan]);
        return $stmt->fetchAll();
    }

    public function getKuitansiById(int $idPembayaran): ?array {
        $sql = "SELECT pb.*, p.tanggal_acara, p.slot_waktu, p.lokasi_acara, p.total_tagihan, p.status_pembayaran AS status_keseluruhan,
                       k.nama_klien, k.no_telepon, k.alamat AS alamat_klien, pk.nama_paket,
                       COALESCE((SELECT SUM(nominal) FROM pembayaran WHERE id_pesanan = p.id_pesanan AND id_pembayaran <= pb.id_pembayaran), 0) AS kumulatif_bayar,
                       COALESCE((SELECT SUM(nominal) FROM denda WHERE id_pesanan = p.id_pesanan), 0) AS total_denda
                FROM pembayaran pb
                JOIN pesanan_jadwal p ON pb.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN paket_layanan pk ON p.id_paket = pk.id_paket
                WHERE pb.id_pembayaran = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPembayaran]);
        return $stmt->fetch() ?: null;
    }
}
