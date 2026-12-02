<?php
require_once __DIR__ . '/../models/InventoryModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../config/Security.php';

class InventoryController {
    private InventoryModel $inventoryModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->inventoryModel = new InventoryModel();
        $this->bookingModel = new BookingModel();
    }

    public function index(): void {
        Security::requireRole(['Admin', 'Owner']);
        $barangList = $this->inventoryModel->getAllBarang();
        $pesananList = $this->bookingModel->getAllPesanan();
        $pergerakanList = $this->inventoryModel->getRiwayatPergerakan();
        $dendaList = $this->inventoryModel->getAllDenda();
        require __DIR__ . '/../views/inventory/index.php';
    }

    public function simpanBarang(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        try {
            $this->inventoryModel->createBarang($_POST);
            Security::setFlash('success', 'Barang inventaris baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            Security::setFlash('danger', 'Gagal menambah barang (pastikan kode barang unik): ' . $e->getMessage());
        }
        header('Location: index.php?page=inventaris');
        exit;
    }

    public function barangKeluar(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        try {
            $this->inventoryModel->catatBarangKeluar(
                (int)$_POST['id_pesanan'],
                (int)$_POST['id_barang'],
                (int)$_POST['jumlah'],
                (int)$_SESSION['user']['id_user'],
                trim($_POST['catatan'] ?? '')
            );
            Security::setFlash('success', 'Barang keluar acara berhasil dicatat & stok otomatis berkurang.');
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
        }
        header('Location: index.php?page=inventaris');
        exit;
    }

    public function barangKembali(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        try {
            $_POST['id_penanggung_jawab'] = (int)$_SESSION['user']['id_user'];
            $this->inventoryModel->catatPengembalianDanDenda($_POST);
            Security::setFlash('success', 'Pengembalian barang & rekap kondisi/denda berhasil disimpan.');
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
        }
        header('Location: index.php?page=inventaris');
        exit;
    }
}
