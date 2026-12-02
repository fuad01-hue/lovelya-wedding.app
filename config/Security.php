<?php
/**
 * Keamanan Aplikasi & Manajemen Sesi
 * Memenuhi FR-01, FR-02, NFR-06 (CSRF Token), NFR-08 (Timeout 30 Menit), NFR-13
 */
class Security {
    private const SESSION_TIMEOUT = 1800; // 30 menit sesuai NFR-08

    public static function initSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.cookie_httponly', '1');
            session_start();
        }

        if (isset($_SESSION['user'])) {
            $now = time();
            if (isset($_SESSION['last_activity']) && ($now - $_SESSION['last_activity']) > self::SESSION_TIMEOUT) {
                session_unset();
                session_destroy();
                session_start();
                self::setFlash('warning', 'Sesi Anda berakhir otomatis karena tidak ada aktivitas selama 30 menit. Silakan login kembali.');
                header('Location: index.php?page=login');
                exit;
            }
            $_SESSION['last_activity'] = $now;
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function getCsrfToken(): string {
        return $_SESSION['csrf_token'] ?? '';
    }

    public static function csrfField(): string {
        return '<input type="hidden" name="csrf_token" value="' . self::e(self::getCsrfToken()) . '">';
    }

    public static function verifyCsrf(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die('Akses ditolak: Token keamanan CSRF tidak valid atau kedaluwarsa. Muat ulang halaman dan coba lagi.');
        }
    }

    public static function requireLogin(): void {
        if (!isset($_SESSION['user'])) {
            self::setFlash('warning', 'Silakan login terlebih dahulu untuk mengakses sistem.');
            header('Location: index.php?page=login');
            exit;
        }
    }

    public static function requireRole(array $allowedRoles): void {
        self::requireLogin();
        $userRole = $_SESSION['user']['peran'] ?? '';
        if (!in_array($userRole, $allowedRoles, true)) {
            http_response_code(403);
            self::setFlash('danger', 'Akses ditolak: Peran Anda (' . $userRole . ') tidak memiliki izin untuk halaman atau tindakan tersebut.');
            header('Location: index.php?page=dashboard');
            exit;
        }
    }

    public static function e(?string $value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function rupiah(float|int|string $angka): string {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }

    public static function tanggalIndo(string $dateStr): string {
        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];
        $ts = strtotime($dateStr);
        if (!$ts) return $dateStr;
        return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    }

    public static function setFlash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash(): ?array {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
