<?php
/**
 * Front Controller - Sistem Informasi Manajemen Pemesanan, Transaksi, dan Inventaris
 * Lovelya Wedding (Arsitektur 3 Lapis: Presentation -> Business Logic -> Data Access)
 */
require_once __DIR__ . '/config/Security.php';
require_once __DIR__ . '/config/AppConfig.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BookingController.php';
require_once __DIR__ . '/controllers/PaymentController.php';
require_once __DIR__ . '/controllers/InventoryController.php';
require_once __DIR__ . '/controllers/MasterUserReportController.php';

Security::initSession();

$isLoggedIn = isset($_SESSION['user_id']) || isset($_SESSION['user']);
$isLoginPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['username'], $_POST['password']);
$page = $_GET['page'] ?? ($isLoggedIn ? 'dashboard' : ($isLoginPost ? 'login' : 'landing'));

switch ($page) {
    case 'landing':
        if ($isLoggedIn) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require __DIR__ . '/views/landing.php';
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'dashboard':
        Security::requireLogin();
        $userRole = $_SESSION['user']['peran'] ?? '';
        if (in_array($userRole, ['customer', 'Pelanggan'], true)) {
            $masterModel = new MasterModel();
            $bookingModel = new BookingModel();
            $paketList = $masterModel->getAllPaket();
            $jadwalTerisi = $bookingModel->getJadwalTerisiPublik();
            $rekomendasiSlot = $_SESSION['rekomendasi_slot'] ?? [];
            unset($_SESSION['rekomendasi_slot']);
            $customerBookingSuccess = $_SESSION['customer_booking_success'] ?? null;
            unset($_SESSION['customer_booking_success']);
            require __DIR__ . '/views/dashboard/customer.php';
        } else {
            $reportModel = new ReportModel();
            $bookingModel = new BookingModel();
            $ringkasan = $reportModel->getRingkasanDashboard();
            $jadwalSemua = $bookingModel->getAllPesanan();
            require __DIR__ . '/views/dashboard/index.php';
        }
        break;

    case 'customer_pesan_simpan':
        (new BookingController())->simpanCustomer();
        break;

    case 'pesanan':
        (new BookingController())->index();
        break;
    case 'pesanan_simpan':
        (new BookingController())->simpan();
        break;
    case 'pesanan_detail':
        (new BookingController())->detail();
        break;
    case 'pesanan_update':
        (new BookingController())->update();
        break;
    case 'pesanan_batalkan':
        (new BookingController())->batalkan();
        break;
    case 'pesanan_assign_tim':
        (new BookingController())->assignTim();
        break;
    case 'jadwal_tim':
        (new BookingController())->jadwalTimLapangan();
        break;

    case 'pembayaran':
        (new PaymentController())->index();
        break;
    case 'pembayaran_simpan':
        (new PaymentController())->simpan();
        break;
    case 'kuitansi':
        (new PaymentController())->kuitansi();
        break;

    case 'inventaris':
        (new InventoryController())->index();
        break;
    case 'inventaris_simpan_barang':
        (new InventoryController())->simpanBarang();
        break;
    case 'inventaris_keluar':
        (new InventoryController())->barangKeluar();
        break;
    case 'inventaris_kembali':
        (new InventoryController())->barangKembali();
        break;

    case 'master':
        (new MasterController())->index();
        break;
    case 'master_simpan_klien':
        (new MasterController())->simpanKlien();
        break;
    case 'master_simpan_paket':
        (new MasterController())->simpanPaket();
        break;

    case 'pengguna':
        (new UserController())->index();
        break;
    case 'pengguna_simpan':
        (new UserController())->simpan();
        break;
    case 'pengguna_toggle':
        (new UserController())->toggle();
        break;
    case 'laporan':
        (new ReportController())->index();
        break;

    default:
        header('Location: index.php?page=dashboard');
        exit;
}
