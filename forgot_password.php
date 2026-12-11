<?php
require_once __DIR__ . '/config/Security.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/AppConfig.php';

Security::initSession();

if (isset($_SESSION['user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}

$pdo = Database::getConnection();

function normalizePhone62(string $raw): string {
    $digits = preg_replace('/[^0-9]/', '', $raw);
    if ($digits !== '' && strpos($digits, '0') === 0) {
        return '62' . substr($digits, 1);
    }
    return $digits;
}

$errors = [];
$success = '';
$step = 1;
$fpState = $_SESSION['fp_reset'] ?? null;
if (is_array($fpState) && !empty($fpState['id']) && !empty($fpState['table'])) {
    $step = 2;
}

if (isset($_GET['reset'])) {
    unset($_SESSION['fp_reset']);
    header('Location: forgot_password.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'find_account') {
        $identifier = trim(preg_replace('/\s+/', ' ', $_POST['identifier'] ?? ''));
        if ($identifier === '') {
            $errors[] = 'Masukkan Nama Lengkap atau Username akun Anda.';
        } else {
            try {
                $existingTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                $tableName = null;
                foreach (['pengguna', 'users'] as $candidateTable) {
                    if (in_array($candidateTable, $existingTables, true)) {
                        $tableName = $candidateTable;
                        break;
                    }
                }

                if ($tableName === null) {
                    throw new RuntimeException('Tabel akun pengguna belum tersedia di database.');
                }

                $colsStmt = $pdo->query("DESCRIBE `{$tableName}`");
                $colNames = array_column($colsStmt->fetchAll(PDO::FETCH_ASSOC), 'Field');

                $idCol = in_array('id_user', $colNames, true) ? 'id_user' : 'id';
                $nameCol = in_array('nama_lengkap', $colNames, true) ? 'nama_lengkap' : (in_array('nama', $colNames, true) ? 'nama' : 'username');
                $passCol = in_array('password_hash', $colNames, true) ? 'password_hash' : 'password';

                $stmt = $pdo->prepare("SELECT * FROM `{$tableName}` WHERE LOWER(username) = LOWER(?) OR LOWER(`{$nameCol}`) = LOWER(?) LIMIT 1");
                $stmt->execute([$identifier, $identifier]);
                $foundUser = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$foundUser) {
                    $errors[] = 'Akun dengan Nama Lengkap atau Username tersebut tidak ditemukan.';
                } else {
                    // Cari nomor WhatsApp tersimpan di tabel akun atau tabel klien
                    $storedPhone = '';
                    foreach (['no_hp', 'no_telepon', 'telepon', 'phone', 'whatsapp'] as $phoneCol) {
                        if (!empty($foundUser[$phoneCol])) {
                            $storedPhone = normalizePhone62((string)$foundUser[$phoneCol]);
                            break;
                        }
                    }

                    if ($storedPhone === '' && in_array('klien', $existingTables, true)) {
                        $klienStmt = $pdo->prepare("SELECT no_telepon FROM klien WHERE LOWER(nama_klien) = LOWER(?) LIMIT 1");
                        $klienStmt->execute([(string)($foundUser[$nameCol] ?? $foundUser['username'])]);
                        $klienPhone = $klienStmt->fetchColumn();
                        if ($klienPhone) {
                            $storedPhone = normalizePhone62((string)$klienPhone);
                        }
                    }

                    $_SESSION['fp_reset'] = [
                        'table'        => $tableName,
                        'id_col'       => $idCol,
                        'pass_col'     => $passCol,
                        'id'           => (int)$foundUser[$idCol],
                        'display_name' => (string)($foundUser[$nameCol] ?? $foundUser['username']),
                        'username'     => (string)$foundUser['username'],
                        'stored_phone' => $storedPhone,
                    ];
                    $fpState = $_SESSION['fp_reset'];
                    $step = 2;
                }
            } catch (Throwable $e) {
                $errors[] = 'Terjadi kesalahan saat mencari akun: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'reset_password') {
        if (!is_array($fpState) || empty($fpState['id']) || empty($fpState['table'])) {
            $errors[] = 'Sesi pemulihan kata sandi telah berakhir. Silakan cari akun Anda kembali.';
            $step = 1;
        } else {
            $step = 2;
            $waInput = normalizePhone62((string)($_POST['no_wa'] ?? ''));
            $newPass = $_POST['new_password'] ?? '';
            $confirmPass = $_POST['confirm_password'] ?? '';

            if (!empty($fpState['stored_phone'])) {
                if ($waInput === '') {
                    $errors[] = 'Nomor WhatsApp wajib diisi untuk memverifikasi kepemilikan akun.';
                } elseif ($waInput !== $fpState['stored_phone']) {
                    $errors[] = 'Nomor WhatsApp tidak cocok dengan data akun terdaftar. Hubungi Admin jika nomor Anda berubah.';
                }
            }

            if (strlen($newPass) < 6) {
                $errors[] = 'Kata sandi baru minimal 6 karakter.';
            } elseif ($newPass !== $confirmPass) {
                $errors[] = 'Konfirmasi kata sandi baru tidak cocok.';
            }

            if (empty($errors)) {
                try {
                    $hashed = password_hash($newPass, PASSWORD_BCRYPT);
                    $updSql = sprintf(
                        "UPDATE `%s` SET `%s` = ? WHERE `%s` = ?",
                        $fpState['table'],
                        $fpState['pass_col'],
                        $fpState['id_col']
                    );
                    $updStmt = $pdo->prepare($updSql);
                    $updStmt->execute([$hashed, (int)$fpState['id']]);

                    $success = 'Kata sandi untuk akun "' . $fpState['display_name'] . '" berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.';
                    unset($_SESSION['fp_reset']);
                    $fpState = null;
                    $step = 3;
                } catch (Throwable $e) {
                    $errors[] = 'Gagal memperbarui kata sandi: ' . $e->getMessage();
                }
            }
        }
    }
}

$waHelpUrl = AppConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya butuh bantuan untuk reset kata sandi akun saya.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=13">
    <title>Lupa Kata Sandi — Lovelya Wedding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/atelier.css?v=13" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
            background-color: #FAF6F2;
        }

        .login-split {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            min-height: 100vh;
            width: 100%;
        }

        .login-showcase {
            background-color: var(--bg-rail);
            color: #F5F0E6;
            padding: 56px 64px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            min-width: 0;
        }

        .login-showcase-copy {
            max-width: 500px;
            position: relative;
            z-index: 2;
        }

        .login-showcase-kicker {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: #D8B47C;
            margin-bottom: 14px;
        }

        .login-showcase-title {
            font-size: 44px;
            font-weight: 600;
            line-height: 1.12;
            color: #FAF6EE;
            margin-bottom: 18px;
        }

        .login-showcase-desc {
            color: #B9B3A8;
            font-size: 14.5px;
            line-height: 1.65;
            margin-bottom: 0;
        }

        .login-showcase-footer {
            font-size: 12px;
            color: #8B857B;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            padding-top: 16px;
            position: relative;
            z-index: 2;
        }

        .login-form-pane {
            background-color: #FAF6F2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.75rem;
            min-width: 0;
        }

        .login-card {
            background: #FFFFFF;
            border: 1px solid #E7DDD1;
            border-radius: 18px;
            padding: 2.25rem 2rem;
            box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06);
            width: 100%;
            max-width: 430px;
            min-width: 0;
        }

        .lw-pw-wrap {
            position: relative;
            width: 100%;
            display: block;
        }

        .lw-pw-wrap input {
            padding-right: 2.85rem !important;
        }

        .lw-pw-eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #8C8075;
            cursor: pointer;
            padding: 6px;
            margin: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.15s ease;
        }

        .lw-pw-eye:hover {
            color: #1C201E;
        }

        .fp-account-badge {
            background: #FAF6F2;
            border: 1px solid #E4DDD1;
            border-radius: 10px;
            padding: 0.75rem 0.95rem;
            margin-bottom: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .fp-wa-help {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 0.65rem 1rem;
            border-radius: var(--radius-sm);
            border: 1px solid #B5DFC2;
            background: #F4FBF6;
            color: #1B6B3B;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .fp-wa-help:hover {
            background: #E8F6EC;
            color: #14522D;
        }

        .form-control-atelier {
            font-size: 16px;
        }

        @media (max-width: 860px) {
            .login-split {
                grid-template-columns: 1fr;
                min-height: 100vh;
            }

            .login-showcase {
                padding: 1.5rem 1.25rem;
                justify-content: flex-start;
                gap: 0.85rem;
            }

            .login-showcase-title {
                font-size: 1.5rem;
                margin-bottom: 0.35rem;
            }

            .login-showcase-desc,
            .login-showcase-footer,
            .login-showcase-art {
                display: none !important;
            }

            .login-showcase-kicker {
                margin-bottom: 0.3rem;
            }

            .login-form-pane {
                padding: 1.5rem 1rem 2.25rem;
                align-items: flex-start;
            }

            .login-card {
                padding: 1.65rem 1.35rem;
                border-radius: 16px;
            }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=15">
    <link rel="shortcut icon" href="assets/img/logo.svg?v=15">
    <link rel="apple-touch-icon" href="assets/img/logo.svg?v=15">
</head>
<body>
<div class="login-split">
    <!-- Panel Gelap Kiri -->
    <div class="login-showcase">
        <div class="d-flex align-items-center gap-3">
            <div class="rail-monogram" style="width:44px;height:44px;font-size:19px;">LW</div>
            <div>
                <div class="rail-brand-title" style="font-size:23px;">Lovelya Wedding</div>
                <div class="rail-brand-sub">Wedding Organizer &amp; Bridal Atelier</div>
            </div>
        </div>

        <div class="login-showcase-copy">
            <div class="login-showcase-kicker">Pemulihan Akses Akun</div>
            <h1 class="font-serif-display login-showcase-title">
                Atur ulang kata sandi Anda dengan cepat dan aman.
            </h1>
            <p class="login-showcase-desc">
                Masukkan Nama Lengkap atau Username terdaftar untuk memverifikasi akun Anda dan membuat kata sandi baru.
            </p>
        </div>

        <div class="login-showcase-footer">
            Sponsor Proyek: Bapak Zulfikar &middot; Arsitektur 3 Lapis (PHP PDO &amp; MySQL)
        </div>

        <svg class="login-showcase-art" viewBox="0 0 200 200" fill="none" stroke="#E5C185" stroke-width="1">
            <circle cx="100" cy="100" r="88"/>
            <circle cx="100" cy="100" r="68"/>
            <path d="M100 12 C125 55, 125 145, 100 188"/>
            <path d="M100 12 C75 55, 75 145, 100 188"/>
            <path d="M12 100 C55 75, 145 75, 188 100"/>
            <path d="M12 100 C55 125, 145 125, 188 100"/>
        </svg>
    </div>

    <!-- Panel Kanan Kartu Putih -->
    <div class="login-form-pane">
        <div class="login-card">
            <div class="page-kicker">LUPA KATA SANDI</div>
            <h2 class="font-serif-display" style="font-size: 30px; font-weight: 600; margin-bottom: 6px;">
                <?= $step === 1 ? 'Cari Akun Anda' : ($step === 2 ? 'Buat Kata Sandi Baru' : 'Kata Sandi Diperbarui') ?>
            </h2>
            <p style="color: var(--ink-secondary); font-size: 13.5px; margin-bottom: 20px;">
                <?php if ($step === 1): ?>
                    Langkah 1 dari 2: Masukkan Nama Lengkap (pelanggan) atau Username (staf).
                <?php elseif ($step === 2): ?>
                    Langkah 2 dari 2: Verifikasi akun &amp; masukkan kata sandi baru Anda.
                <?php else: ?>
                    Akun Anda kini siap digunakan kembali.
                <?php endif; ?>
            </p>

            <?php if (!empty($errors)): ?>
                <div class="atelier-alert danger mb-3" style="display:block;">
                    <ul class="mb-0 ps-3" style="font-size: 13px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= Security::e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($step === 3 && $success !== ''): ?>
                <div class="atelier-alert success mb-3" style="display:block;">
                    <div class="mb-3"><?= Security::e($success) ?></div>
                    <a href="index.php?page=login" class="btn-atelier-primary w-100">Masuk ke Akun Sekarang &rarr;</a>
                </div>

            <?php elseif ($step === 2 && is_array($fpState)): ?>
                <div class="fp-account-badge">
                    <div>
                        <div style="font-size: 11px; color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.06em;">Akun Ditemukan</div>
                        <div style="font-weight: 700; font-size: 14px; color: var(--ink-primary);"><?= Security::e($fpState['display_name']) ?></div>
                    </div>
                    <a href="forgot_password.php?reset=1" class="btn-atelier-outline btn-sm">Ganti Akun</a>
                </div>

                <form method="POST" action="forgot_password.php">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="action" value="reset_password">

                    <?php if (!empty($fpState['stored_phone'])): ?>
                        <div class="mb-3">
                            <label class="form-label-atelier" for="fpWaInput">Verifikasi Nomor WhatsApp Terdaftar</label>
                            <input type="tel" id="fpWaInput" name="no_wa" class="form-control-atelier" required placeholder="Contoh: 081234567890">
                            <div style="font-size: 11.5px; color: var(--ink-muted); margin-top: 4px;">
                                Masukkan nomor WhatsApp yang digunakan saat mendaftar.
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label-atelier" for="newPasswordInput">Kata Sandi Baru</label>
                        <div class="lw-pw-wrap">
                            <input type="password" id="newPasswordInput" name="new_password" class="form-control-atelier" required minlength="6" placeholder="Minimal 6 karakter">
                            <button type="button" class="lw-pw-eye" data-target="newPasswordInput" aria-label="Tampilkan kata sandi baru">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-atelier" for="confirmPasswordInput">Konfirmasi Kata Sandi Baru</label>
                        <div class="lw-pw-wrap">
                            <input type="password" id="confirmPasswordInput" name="confirm_password" class="form-control-atelier" required minlength="6" placeholder="Ulangi kata sandi baru">
                            <button type="button" class="lw-pw-eye" data-target="confirmPasswordInput" aria-label="Tampilkan konfirmasi kata sandi">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-atelier-primary w-100 py-2">Simpan Kata Sandi Baru</button>
                </form>

            <?php else: ?>
                <form method="POST" action="forgot_password.php">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="action" value="find_account">

                    <div class="mb-4">
                        <label class="form-label-atelier" for="identifierInput">Nama Lengkap / Username</label>
                        <input type="text" id="identifierInput" name="identifier" class="form-control-atelier" required autofocus placeholder="Contoh: Nadia Putri atau admin">
                    </div>

                    <button type="submit" class="btn-atelier-primary w-100 py-2">Cari Akun &amp; Lanjutkan</button>
                </form>
            <?php endif; ?>

            <div class="mt-4 pt-3 border-top d-flex flex-column gap-2 text-center">
                <a href="<?= Security::e($waHelpUrl) ?>" target="_blank" rel="noopener" class="fp-wa-help">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    <span>Bantuan Reset via WhatsApp Admin</span>
                </a>
                <a href="index.php?page=login" style="font-size: 13px; color: var(--accent-terracotta); font-weight: 600; text-decoration: none; margin-top: 4px;">
                    &larr; Kembali ke Halaman Masuk
                </a>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

    document.querySelectorAll('.lw-pw-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if (!input) return;
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.innerHTML = isHidden ? eyeOff : eyeOpen;
        });
    });

    var waInput = document.getElementById('fpWaInput');
    if (waInput) {
        waInput.addEventListener('input', function () {
            var val = this.value.replace(/[^0-9]/g, '');
            if (val.startsWith('0')) {
                val = '62' + val.substring(1);
            }
            this.value = val;
        });
    }
})();
</script>
</body>
</html>
