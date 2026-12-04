<?php
session_start();

// Jika sudah login, langsung arahkan ke halaman utama
if (isset($_SESSION['user_id']) || isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config/Database.php';

$pdo = null;
if (isset($conn) && $conn instanceof PDO) {
    $pdo = $conn;
} elseif (class_exists('Database')) {
    $db = new Database();
    if (method_exists($db, 'getConnection')) {
        $pdo = $db->getConnection();
    } elseif (method_exists($db, 'connect')) {
        $pdo = $db->connect();
    }
}

$errors = [];
$success = '';
$old = [
    'nama'     => '',
    'no_hp'    => '',
    'username' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama             = trim($_POST['nama'] ?? '');
    $no_hp            = trim($_POST['no_hp'] ?? '');
    $username         = trim($_POST['username'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    $old['nama']     = $nama;
    $old['no_hp']    = $no_hp;
    $old['username'] = $username;

    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if ($no_hp === '') {
        $errors[] = 'Nomor WhatsApp / telepon wajib diisi.';
    }
    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username harus 4–30 karakter (hanya huruf, angka, atau garis bawah).';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    } elseif ($password !== $password_confirm) {
        $errors[] = 'Konfirmasi kata sandi tidak cocok.';
    }

    if (empty($errors) && $pdo instanceof PDO) {
        try {
            // Periksa struktur kolom tabel users agar kompatibel dengan skema database
            $colsStmt = $pdo->query("DESCRIBE users");
            $columns = $colsStmt->fetchAll(PDO::FETCH_ASSOC);

            $colNames = [];
            $roleType = '';
            foreach ($columns as $col) {
                $field = $col['Field'];
                $colNames[] = $field;
                if ($field === 'role') {
                    $roleType = strtolower($col['Type']);
                }
            }

            // Jika kolom role masih bertipe ENUM tanpa 'customer', ubah ke VARCHAR(50)
            if ($roleType !== '' && strpos($roleType, 'enum(') === 0 && strpos($roleType, 'customer') === false) {
                $pdo->exec("ALTER TABLE users MODIFY role VARCHAR(50) NOT NULL DEFAULT 'customer'");
            }

            // Cek apakah username sudah dipakai
            $cekStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
            $cekStmt->execute([':username' => $username]);
            if ((int)$cekStmt->fetchColumn() > 0) {
                $errors[] = 'Username sudah terdaftar. Silakan gunakan username lain.';
            } else {
                // Tentukan kolom nama & kontak sesuai tabel users
                $nameCol = 'nama';
                foreach (['nama_lengkap', 'nama', 'full_name', 'name'] as $candidate) {
                    if (in_array($candidate, $colNames, true)) {
                        $nameCol = $candidate;
                        break;
                    }
                }

                $phoneCol = null;
                foreach (['no_hp', 'no_telepon', 'telepon', 'phone', 'whatsapp'] as $candidate) {
                    if (in_array($candidate, $colNames, true)) {
                        $phoneCol = $candidate;
                        break;
                    }
                }

                $insertFields = [$nameCol, 'username', 'password'];
                $insertParams = [
                    ':nama'     => $nama,
                    ':username' => $username,
                    ':password' => password_hash($password, PASSWORD_DEFAULT),
                ];

                if (in_array('role', $colNames, true)) {
                    $insertFields[] = 'role';
                    $insertParams[':role'] = 'customer';
                }

                if ($phoneCol !== null) {
                    $insertFields[] = $phoneCol;
                    $insertParams[':phone'] = $no_hp;
                }

                if (in_array('status', $colNames, true)) {
                    $insertFields[] = 'status';
                    $insertParams[':status'] = 'aktif';
                } elseif (in_array('is_active', $colNames, true)) {
                    $insertFields[] = 'is_active';
                    $insertParams[':is_active'] = 1;
                }

                $placeholders = array_keys($insertParams);
                $sql = sprintf(
                    "INSERT INTO users (%s) VALUES (%s)",
                    implode(', ', $insertFields),
                    implode(', ', $placeholders)
                );

                $insStmt = $pdo->prepare($sql);
                $insStmt->execute($insertParams);

                $success = 'Pendaftaran berhasil! Akun pelanggan Anda sudah aktif. Silakan masuk menggunakan username dan kata sandi yang baru dibuat.';
                $old = ['nama' => '', 'no_hp' => '', 'username' => ''];
            }
        } catch (Throwable $e) {
            $errors[] = 'Terjadi kendala saat menyimpan pendaftaran: ' . $e->getMessage();
        }
    } elseif (!($pdo instanceof PDO)) {
        $errors[] = 'Koneksi database tidak tersedia.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Daftar Pelanggan Baru — Lovelya Wedding</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=7">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #faf7f2;
            color: #241d19;
            overflow-x: hidden;
        }
        .auth-split {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .brand-side {
            flex: 0 0 42%;
            background: linear-gradient(155deg, #1c1613 0%, #2c221d 100%);
            color: #f7f3ee;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-header {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .brand-header img {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .brand-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #f3e5ab;
            margin: 0;
        }
        .brand-sub {
            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #c5b6a6;
            margin-top: 2px;
        }
        .brand-hero {
            margin: 2.5rem 0;
        }
        .brand-hero h2 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.9rem;
            line-height: 1.3;
            color: #ffffff;
            margin: 0 0 0.85rem 0;
        }
        .brand-hero p {
            color: #d6ccc2;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0 0 1.25rem 0;
        }
        .benefit-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.65rem;
        }
        .benefit-list li {
            font-size: 0.88rem;
            color: #efe7dd;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .benefit-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #d4af37;
            flex-shrink: 0;
        }
        .brand-footer {
            font-size: 0.8rem;
            color: #9e9185;
        }
        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.25rem 1.5rem;
        }
        .form-box {
            width: 100%;
            max-width: 440px;
        }
        .eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #9e472a;
            margin-bottom: 0.35rem;
        }
        .form-box h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.75rem;
            margin: 0 0 0.45rem 0;
            color: #1f1916;
        }
        .form-box .desc {
            font-size: 0.9rem;
            color: #6b6057;
            margin: 0 0 1.4rem 0;
            line-height: 1.5;
        }
        .alert-err {
            background: #fdf0ed;
            border: 1px solid #eab8ad;
            color: #8f2d18;
            padding: 0.8rem 0.95rem;
            border-radius: 10px;
            font-size: 0.86rem;
            margin-bottom: 1rem;
        }
        .alert-err ul {
            margin: 0;
            padding-left: 1.15rem;
        }
        .alert-ok {
            background: #eef8f1;
            border: 1px solid #b5dfc2;
            color: #1c5e35;
            padding: 0.9rem 1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            line-height: 1.5;
            margin-bottom: 1.1rem;
        }
        .field {
            margin-bottom: 0.95rem;
        }
        .field label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #362d27;
            margin-bottom: 0.35rem;
        }
        .field input {
            width: 100%;
            padding: 0.72rem 0.85rem;
            border: 1px solid #d8cfc4;
            border-radius: 9px;
            background: #ffffff;
            font-size: 16px;
            color: #1f1916;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field input:focus {
            outline: none;
            border-color: #9e472a;
            box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.14);
        }
        .btn-submit {
            width: 100%;
            padding: 0.82rem 1rem;
            background: #9e472a;
            color: #ffffff;
            border: none;
            border-radius: 9px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 0.35rem;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #843920;
        }
        .btn-login-now {
            display: inline-block;
            margin-top: 0.6rem;
            padding: 0.55rem 0.9rem;
            background: #1c5e35;
            color: #ffffff;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .login-link-box {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid #e6dfd5;
            text-align: center;
            font-size: 0.9rem;
            color: #5c5248;
        }
        .login-link-box a {
            color: #9e472a;
            font-weight: 700;
            text-decoration: none;
        }
        .login-link-box a:hover {
            text-decoration: underline;
        }

        @media (max-width: 820px) {
            .auth-split {
                flex-direction: column;
            }
            .brand-side {
                flex: none;
                width: 100%;
                padding: 1.5rem 1.25rem;
            }
            .brand-hero {
                margin: 1.1rem 0 0.5rem 0;
            }
            .brand-hero h2 {
                font-size: 1.35rem;
            }
            .benefit-list, .brand-footer {
                display: none;
            }
            .form-side {
                padding: 1.5rem 1.25rem 2.25rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-split">
        <div class="brand-side">
            <div class="brand-header">
                <img src="assets/img/logo.svg?v=7" alt="Logo LW Lovelya Wedding">
                <div>
                    <div class="brand-title">Lovelya Wedding</div>
                    <div class="brand-sub">Wedding Organizer &amp; Event</div>
                </div>
            </div>

            <div class="brand-hero">
                <h2>Mulai Rencanakan Hari Bahagia Anda</h2>
                <p>Buat akun pelanggan untuk mengecek ketersediaan tanggal acara, melihat pilihan paket pernikahan, dan memantau status pembayaran Anda.</p>
                <ul class="benefit-list">
                    <li><span class="benefit-dot"></span> Cek jadwal &amp; slot waktu acara secara langsung</li>
                    <li><span class="benefit-dot"></span> Transparansi rincian paket, DP, dan pelunasan</li>
                    <li><span class="benefit-dot"></span> Koordinasi cepat bersama tim Lovelya Wedding</li>
                </ul>
            </div>

            <div class="brand-footer">&copy; <?= date('Y') ?> Lovelya Wedding. Seluruh hak cipta dilindungi.</div>
        </div>

        <div class="form-side">
            <div class="form-box">
                <div class="eyebrow">Registrasi Pelanggan Baru</div>
                <h1>Buat Akun Baru</h1>
                <p class="desc">Lengkapi data diri di bawah ini untuk mendaftar sebagai pelanggan Lovelya Wedding.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert-err">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success !== ''): ?>
                    <div class="alert-ok">
                        <div><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                        <a href="index.php" class="btn-login-now">Masuk ke Akun Sekarang &rarr;</a>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php" autocomplete="off">
                    <div class="field">
                        <label for="nama">Nama Lengkap (Calon Pengantin / Pemesan)</label>
                        <input type="text" id="nama" name="nama" placeholder="Contoh: Nadia Putri" value="<?= htmlspecialchars($old['nama'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field">
                        <label for="no_hp">Nomor WhatsApp / Telepon</label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" value="<?= htmlspecialchars($old['no_hp'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Contoh: nadiaputri" value="<?= htmlspecialchars($old['username'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="field">
                        <label for="password_confirm">Konfirmasi Kata Sandi</label>
                        <input type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi kata sandi" required>
                    </div>

                    <button type="submit" class="btn-submit">Daftar Akun Pelanggan</button>
                </form>

                <div class="login-link-box">
                    Sudah memiliki akun? <a href="index.php">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
