<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../config/Security.php';

class AuthController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                Security::setFlash('danger', 'Username dan kata sandi wajib diisi.');
                header('Location: index.php?page=login');
                exit;
            }

            $user = $this->userModel->findByUsername($username);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                Security::setFlash('danger', 'Login gagal: Username atau kata sandi salah.');
                header('Location: index.php?page=login');
                exit;
            }

            if ((int)$user['status_aktif'] !== 1) {
                Security::setFlash('danger', 'Akun Anda dinonaktifkan. Hubungi Owner (Bapak Zulfikar).');
                header('Location: index.php?page=login');
                exit;
            }

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id_user' => (int)$user['id_user'],
                'nama_lengkap' => $user['nama_lengkap'],
                'username' => $user['username'],
                'peran' => $user['peran'],
                'sub_peran' => $user['sub_peran']
            ];
            $_SESSION['last_activity'] = time();

            Security::setFlash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '.');
            header('Location: index.php?page=dashboard');
            exit;
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        session_start();
        Security::setFlash('info', 'Anda telah keluar dari sistem.');
        header('Location: index.php?page=login');
        exit;
    }
}
