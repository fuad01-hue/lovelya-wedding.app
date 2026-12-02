<?php
require_once __DIR__ . '/../config/Database.php';

class InventoryModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllBarang(): array {
        return $this->db->query('SELECT * FROM barang_inventaris ORDER BY kode_barang ASC')->fetchAll();
    }

    public function createBarang(array $data): bool {
        $sql = 'INSERT INTO barang_inventaris (kode_barang, nama_barang, kategori, jumlah_stok, kondisi) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            strtoupper(trim($data['kode_barang'])),
            trim($data['nama_barang']),
            trim($data['kategori']),
            (int)$data['jumlah_stok'],
            $data['kondisi']
        ]);
    }

    public function catatBarangKeluar(int $idPesanan, int $idBarang, int $jumlah, int $idPj, string $catatan = ''): void {
        $this->db->beginTransaction();
        try {
            $stmtB = $this->db->prepare('SELECT nama_barang, jumlah_stok FROM barang_inventaris WHERE id_barang = ? FOR UPDATE');
            $stmtB->execute([$idBarang]);
            $barang = $stmtB->fetch();

            if (!$barang) {
                throw new RuntimeException('Barang inventaris tidak ditemukan.');
            }
            if ($jumlah <= 0 || $jumlah > (int)$barang['jumlah_stok']) {
                throw new RuntimeException('Stok tidak mencukupi. Stok tersedia untuk ' . $barang['nama_barang'] . ': ' . $barang['jumlah_stok'] . ' unit.');
            }

            $ins = $this->db->prepare(
                "INSERT INTO pergerakan_barang (id_pesanan, id_barang, id_penanggung_jawab, jenis_pergerakan, jumlah, tanggal, kondisi_kembali, catatan)
                 VALUES (?, ?, ?, 'Keluar', ?, NOW(), 'Baik', ?)"
            );
            $ins->execute([$idPesanan, $idBarang, $idPj, $jumlah, $catatan]);

            $upd = $this->db->prepare('UPDATE barang_inventaris SET jumlah_stok = jumlah_stok - ? WHERE id_barang = ?');
            $upd->execute([$jumlah, $idBarang]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function catatPengembalianDanDenda(array $data): void {
        $this->db->beginTransaction();
        try {
            $idPesanan = (int)$data['id_pesanan'];
            $idBarang = (int)$data['id_barang'];
            $idPj = (int)$data['id_penanggung_jawab'];
            $jmlBaik = max(0, (int)$data['jumlah_baik']);
            $jmlBermasalah = max(0, (int)$data['jumlah_bermasalah']);
            $jenisMasalah = $data['jenis_masalah'] ?? 'Rusak';
            $tarifDenda = max(0.0, (float)$data['tarif_denda']);
            $catatan = trim($data['catatan'] ?? '');

            if ($jmlBaik === 0 && $jmlBermasalah === 0) {
                throw new RuntimeException('Masukkan minimal 1 unit barang baik atau barang bermasalah (rusak/hilang).');
            }

            if ($jmlBaik > 0) {
                $insBaik = $this->db->prepare(
                    "INSERT INTO pergerakan_barang (id_pesanan, id_barang, id_penanggung_jawab, jenis_pergerakan, jumlah, tanggal, kondisi_kembali, catatan)
                     VALUES (?, ?, ?, 'Masuk', ?, NOW(), 'Baik', ?)"
                );
                $insBaik->execute([$idPesanan, $idBarang, $idPj, $jmlBaik, $catatan ?: 'Kembali kondisi baik']);

                $updStok = $this->db->prepare('UPDATE barang_inventaris SET jumlah_stok = jumlah_stok + ? WHERE id_barang = ?');
                $updStok->execute([$jmlBaik, $idBarang]);
            }

            if ($jmlBermasalah > 0) {
                $insMasalah = $this->db->prepare(
                    "INSERT INTO pergerakan_barang (id_pesanan, id_barang, id_penanggung_jawab, jenis_pergerakan, jumlah, tanggal, kondisi_kembali, catatan)
                     VALUES (?, ?, ?, 'Masuk', ?, NOW(), ?, ?)"
                );
                $insMasalah->execute([$idPesanan, $idBarang, $idPj, $jmlBermasalah, $jenisMasalah, $catatan]);

                $totalDenda = $jmlBermasalah * $tarifDenda;
                $insDenda = $this->db->prepare(
                    'INSERT INTO denda (id_pesanan, id_barang, jenis_denda, jumlah_unit, nominal, catatan)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $insDenda->execute([$idPesanan, $idBarang, $jenisMasalah, $jmlBermasalah, $totalDenda, $catatan]);

                $updPay = $this->db->prepare(
                    "UPDATE pesanan_jadwal SET status_pembayaran = 'DP'
                     WHERE id_pesanan = ? AND status_pembayaran = 'Lunas' AND ? > 0"
                );
                $updPay->execute([$idPesanan, $totalDenda]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getRiwayatPergerakan(): array {
        $sql = "SELECT pg.*, b.kode_barang, b.nama_barang, p.tanggal_acara, k.nama_klien, u.nama_lengkap AS pj_nama
                FROM pergerakan_barang pg
                JOIN barang_inventaris b ON pg.id_barang = b.id_barang
                JOIN pesanan_jadwal p ON pg.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                JOIN pengguna u ON pg.id_penanggung_jawab = u.id_user
                ORDER BY pg.tanggal DESC, pg.id_pergerakan DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAllDenda(): array {
        $sql = "SELECT d.*, b.kode_barang, b.nama_barang, p.tanggal_acara, k.nama_klien
                FROM denda d
                JOIN barang_inventaris b ON d.id_barang = b.id_barang
                JOIN pesanan_jadwal p ON d.id_pesanan = p.id_pesanan
                JOIN klien k ON p.id_klien = k.id_klien
                ORDER BY d.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
