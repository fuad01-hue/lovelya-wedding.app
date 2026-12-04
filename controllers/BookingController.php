<?php
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/MasterModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PaymentModel.php';
require_once __DIR__ . '/../config/Security.php';

class BookingController {
    private BookingModel $bookingModel;
    private MasterModel $masterModel;
    private UserModel $userModel;
    private PaymentModel $paymentModel;

    public function __construct() {
        $this->bookingModel = new BookingModel();
        $this->masterModel = new MasterModel();
        $this->userModel = new UserModel();
        $this->paymentModel = new PaymentModel();
    }

    public function index(): void {
        Security::requireRole(['Admin', 'Owner']);
        $pesananList = $this->bookingModel->getAllPesanan();
        $klienList = $this->masterModel->getAllKlien();
        $paketList = $this->masterModel->getAllPaket();
        $rekomendasiSlot = $_SESSION['rekomendasi_slot'] ?? [];
        unset($_SESSION['rekomendasi_slot']);

        require __DIR__ . '/../views/booking/index.php';
    }

    public function simpan(): void {
        Security::requireRole(['Admin', 'Owner']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=pesanan');
            exit;
        }
        Security::verifyCsrf();

        $idKlien = (int)($_POST['id_klien'] ?? 0);
        $idPaket = (int)($_POST['id_paket'] ?? 0);
        $tanggal = trim($_POST['tanggal_acara'] ?? '');
        $slot = trim($_POST['slot_waktu'] ?? '');
        $lokasi = trim($_POST['lokasi_acara'] ?? '');
        $catatan = trim($_POST['catatan_dekorasi'] ?? '');

        if ($idKlien <= 0 || $idPaket <= 0 || $tanggal === '' || $slot === '' || $lokasi === '') {
            Security::setFlash('danger', 'Semua kolom wajib (Klien, Paket, Tanggal, Slot Waktu, Lokasi) harus diisi.');
            header('Location: index.php?page=pesanan');
            exit;
        }

        if ($this->bookingModel->cekBentrokJadwal($tanggal, $slot)) {
            $_SESSION['rekomendasi_slot'] = $this->bookingModel->getRekomendasiAlternatif($tanggal);
            Security::setFlash('danger', "Jadwal bentrok! Tanggal {$tanggal} pada slot {$slot} sudah terisi. Pilih salah satu rekomendasi alternatif di bawah.");
            header('Location: index.php?page=pesanan');
            exit;
        }

        $paket = $this->masterModel->getPaketById($idPaket);
        if (!$paket) {
            Security::setFlash('danger', 'Paket layanan tidak valid.');
            header('Location: index.php?page=pesanan');
            exit;
        }

        try {
            $newId = $this->bookingModel->simpanPesanan([
                'id_klien' => $idKlien,
                'id_paket' => $idPaket,
                'tanggal_acara' => $tanggal,
                'slot_waktu' => $slot,
                'lokasi_acara' => $lokasi,
                'catatan_dekorasi' => $catatan,
                'total_tagihan' => (float)$paket['harga']
            ]);
            Security::setFlash('success', 'Pesanan berhasil disimpan dengan status Booked.');
            header('Location: index.php?page=pesanan_detail&id=' . $newId);
            exit;
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
            header('Location: index.php?page=pesanan');
            exit;
        }
    }

    public function detail(): void {
        Security::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $pesanan = $this->bookingModel->getPesananById($id);
        if (!$pesanan) {
            Security::setFlash('danger', 'Data pesanan tidak ditemukan.');
            header('Location: index.php?page=pesanan');
            exit;
        }

        $penugasanList = $this->bookingModel->getPenugasanByPesanan($id);
        $timLapanganList = $this->userModel->getActiveFieldTeam();
        $pembayaranList = $this->paymentModel->getPembayaranByPesanan($id);
        $klienList = $this->masterModel->getAllKlien();
        $paketList = $this->masterModel->getAllPaket();

        require __DIR__ . '/../views/booking/detail.php';
    }

    public function update(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $id = (int)($_POST['id_pesanan'] ?? 0);
        $idPaket = (int)($_POST['id_paket'] ?? 0);
        $paket = $this->masterModel->getPaketById($idPaket);

        try {
            $this->bookingModel->updatePesanan($id, [
                'id_klien' => (int)$_POST['id_klien'],
                'id_paket' => $idPaket,
                'tanggal_acara' => trim($_POST['tanggal_acara']),
                'slot_waktu' => trim($_POST['slot_waktu']),
                'lokasi_acara' => trim($_POST['lokasi_acara']),
                'catatan_dekorasi' => trim($_POST['catatan_dekorasi'] ?? ''),
                'status_pesanan' => trim($_POST['status_pesanan']),
                'total_tagihan' => $paket ? (float)$paket['harga'] : 0
            ]);
            Security::setFlash('success', 'Perubahan jadwal & detail pesanan berhasil disimpan.');
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
        }
        header('Location: index.php?page=pesanan_detail&id=' . $id);
        exit;
    }

    public function batalkan(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $id = (int)($_POST['id_pesanan'] ?? 0);
        try {
            $this->bookingModel->batalkanPesanan($id);
            Security::setFlash('warning', 'Pesanan berhasil dibatalkan. Slot waktu kini tersedia kembali.');
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
        }
        header('Location: index.php?page=pesanan_detail&id=' . $id);
        exit;
    }

    public function assignTim(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $idPesanan = (int)($_POST['id_pesanan'] ?? 0);
        $idUser = (int)($_POST['id_user'] ?? 0);
        $peran = trim($_POST['peran_penugasan'] ?? '');

        if ($idPesanan > 0 && $idUser > 0 && $peran !== '') {
            $this->bookingModel->assignTim($idPesanan, $idUser, $peran);
            Security::setFlash('success', 'Anggota Tim Lapangan berhasil ditugaskan.');
        }
        header('Location: index.php?page=pesanan_detail&id=' . $idPesanan);
        exit;
    }

    public function jadwalTimLapangan(): void {
        Security::requireRole(['Tim Lapangan']);
        $idUser = (int)$_SESSION['user']['id_user'];
        $jadwalList = $this->bookingModel->getJadwalByUser($idUser);
        require __DIR__ . '/../views/booking/jadwal_tim.php';
    }

    public function simpanCustomer(): void {
        Security::requireRole(['customer', 'Pelanggan']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        Security::verifyCsrf();

        $idPaket = (int)($_POST['id_paket'] ?? 0);
        $tanggal = trim($_POST['tanggal_acara'] ?? '');
        $slot = trim($_POST['slot_waktu'] ?? '');
        $lokasi = trim($_POST['lokasi_acara'] ?? '');
        $noWa = preg_replace('/[^0-9]/', '', $_POST['no_telepon'] ?? '');
        $catatan = trim($_POST['catatan_dekorasi'] ?? '');

        if ($noWa !== '' && strpos($noWa, '0') === 0) {
            $noWa = '62' . substr($noWa, 1);
        }

        if ($idPaket <= 0 || $tanggal === '' || $slot === '' || $lokasi === '' || $noWa === '') {
            Security::setFlash('danger', 'Harap lengkapi Paket, Tanggal Acara, Slot Waktu, Lokasi, dan Nomor WhatsApp.');
            header('Location: index.php?page=dashboard#form-pemesanan');
            exit;
        }

        if ($this->bookingModel->cekBentrokJadwal($tanggal, $slot)) {
            $_SESSION['rekomendasi_slot'] = $this->bookingModel->getRekomendasiAlternatif($tanggal);
            Security::setFlash('danger', "Maaf, tanggal {$tanggal} pada slot {$slot} sudah terisi. Silakan pilih salah satu rekomendasi jadwal kosong di bawah.");
            header('Location: index.php?page=dashboard#form-pemesanan');
            exit;
        }

        $paket = $this->masterModel->getPaketById($idPaket);
        if (!$paket) {
            Security::setFlash('danger', 'Paket layanan yang dipilih tidak ditemukan.');
            header('Location: index.php?page=dashboard#form-pemesanan');
            exit;
        }

        try {
            $namaPelanggan = $_SESSION['user']['nama_lengkap'] ?? $_SESSION['user']['username'] ?? 'Pelanggan';
            $idKlien = $this->masterModel->findOrCreateKlien($namaPelanggan, $noWa, $lokasi);

            $newId = $this->bookingModel->simpanPesanan([
                'id_klien' => $idKlien,
                'id_paket' => $idPaket,
                'tanggal_acara' => $tanggal,
                'slot_waktu' => $slot,
                'lokasi_acara' => $lokasi,
                'catatan_dekorasi' => $catatan,
                'total_tagihan' => (float)$paket['harga']
            ]);

            $_SESSION['customer_booking_success'] = [
                'id_pesanan' => $newId,
                'nama_pelanggan' => $namaPelanggan,
                'nama_paket' => $paket['nama_paket'],
                'harga' => (float)$paket['harga'],
                'tanggal_acara' => $tanggal,
                'slot_waktu' => $slot,
                'lokasi_acara' => $lokasi,
                'no_telepon' => $noWa,
                'catatan_dekorasi' => $catatan
            ];

            Security::setFlash('success', 'Pesanan Anda berhasil disimpan! Silakan lanjutkan konfirmasi ke WhatsApp Admin.');
            header('Location: index.php?page=dashboard#konfirmasi-pesanan');
            exit;
        } catch (Throwable $e) {
            Security::setFlash('danger', $e->getMessage());
            header('Location: index.php?page=dashboard#form-pemesanan');
            exit;
        }
    }
}
