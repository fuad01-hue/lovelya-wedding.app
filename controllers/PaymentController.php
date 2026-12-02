<?php
require_once __DIR__ . '/../models/PaymentModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../config/Security.php';

class PaymentController {
    private PaymentModel $paymentModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->paymentModel = new PaymentModel();
        $this->bookingModel = new BookingModel();
    }

    public function index(): void {
        Security::requireRole(['Admin', 'Owner']);
        $pembayaranList = $this->paymentModel->getAllPembayaran();
        $pesananList = $this->bookingModel->getAllPesanan();
        require __DIR__ . '/../views/payment/index.php';
    }

    public function simpan(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $idPesanan = (int)($_POST['id_pesanan'] ?? 0);
        $tanggalBayar = str_replace('T', ' ', trim($_POST['tanggal_bayar'] ?? date('Y-m-d H:i:s')));
        $nominal = (float)($_POST['nominal'] ?? 0);
        $metode = trim($_POST['metode_bayar'] ?? 'Transfer Bank');
        $keterangan = trim($_POST['keterangan'] ?? '');

        try {
            $idKuitansi = $this->paymentModel->catatPembayaran($idPesanan, $tanggalBayar, $nominal, $metode, $keterangan);
            Security::setFlash('success', 'Pembayaran berhasil dicatat & status pembayaran diperbarui otomatis.');
            header('Location: index.php?page=kuitansi&id=' . $idKuitansi);
            exit;
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
            header('Location: index.php?page=pembayaran');
            exit;
        }
    }

    public function kuitansi(): void {
        Security::requireRole(['Admin', 'Owner']);
        $id = (int)($_GET['id'] ?? 0);
        $kuitansi = $this->paymentModel->getKuitansiById($id);
        if (!$kuitansi) {
            Security::setFlash('danger', 'Kuitansi tidak ditemukan.');
            header('Location: index.php?page=pembayaran');
            exit;
        }
        require __DIR__ . '/../views/payment/kuitansi.php';
    }
}
