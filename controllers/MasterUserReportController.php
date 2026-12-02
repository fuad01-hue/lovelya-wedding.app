<?php
require_once __DIR__ . '/../models/MasterModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ReportModel.php';
require_once __DIR__ . '/../config/Security.php';

class MasterController {
    private MasterModel $masterModel;

    public function __construct() {
        $this->masterModel = new MasterModel();
    }

    public function index(): void {
        Security::requireRole(['Admin', 'Owner']);
        $klienList = $this->masterModel->getAllKlien();
        $paketList = $this->masterModel->getAllPaket();
        require __DIR__ . '/../views/master/index.php';
    }

    public function simpanKlien(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $this->masterModel->createKlien(
            trim($_POST['nama_klien']),
            trim($_POST['no_telepon']),
            trim($_POST['alamat'])
        );
        Security::setFlash('success', 'Data klien berhasil disimpan.');
        header('Location: index.php?page=master');
        exit;
    }

    public function simpanPaket(): void {
        Security::requireRole(['Admin', 'Owner']);
        Security::verifyCsrf();
        $this->masterModel->createPaket(
            trim($_POST['nama_paket']),
            trim($_POST['deskripsi']),
            (float)$_POST['harga']
        );
        Security::setFlash('success', 'Paket layanan berhasil disimpan.');
        header('Location: index.php?page=master');
        exit;
    }
}

class UserController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function index(): void {
        Security::requireRole(['Owner']);
        $users = $this->userModel->getAll();
        require __DIR__ . '/../views/users/index.php';
    }

    public function simpan(): void {
        Security::requireRole(['Owner']);
        Security::verifyCsrf();
        try {
            $this->userModel->create($_POST);
            Security::setFlash('success', 'Akun pengguna baru berhasil dibuat.');
        } catch (Throwable $e) {
            Security::setFlash('danger', 'Gagal membuat akun: ' . $e->getMessage());
        }
        header('Location: index.php?page=pengguna');
        exit;
    }

    public function toggle(): void {
        Security::requireRole(['Owner']);
        Security::verifyCsrf();
        $id = (int)($_POST['id_user'] ?? 0);
        if ($id === (int)$_SESSION['user']['id_user']) {
            Security::setFlash('warning', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        } else {
            $this->userModel->toggleStatus($id);
            Security::setFlash('info', 'Status aktif akun pengguna diperbarui.');
        }
        header('Location: index.php?page=pengguna');
        exit;
    }
}

class ReportController {
    private ReportModel $reportModel;

    public function __construct() {
        $this->reportModel = new ReportModel();
    }

    public function index(): void {
        Security::requireRole(['Owner']);
        $tglMulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
        $tglSelesai = $_GET['tgl_selesai'] ?? date('Y-m-t', strtotime('+2 months'));

        $lapPesanan = $this->reportModel->getLaporanPesanan($tglMulai, $tglSelesai);
        $lapKeuangan = $this->reportModel->getLaporanKeuangan($tglMulai, $tglSelesai);
        $lapInventaris = $this->reportModel->getLaporanInventaris($tglMulai, $tglSelesai);

        require __DIR__ . '/../views/reports/index.php';
    }
}
