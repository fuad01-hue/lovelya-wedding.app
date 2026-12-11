<?php
require_once __DIR__ . '/config/Security.php';
require_once __DIR__ . '/config/Database.php';

Security::initSession();

if (isset($_SESSION['user_id']) || isset($_SESSION['user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}

$pdo = Database::getConnection();

$errors = [];
$success = '';
$registeredName = '';
$old = [
    'nama'             => '',
    'no_hp'            => '',
    'panggilan_wanita' => '',
    'panggilan_pria'   => '',
    'jenis_acara'      => 'Pernikahan',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama             = trim(preg_replace('/\s+/', ' ', $_POST['nama'] ?? ''));
    $password         = $_POST['password'] ?? '';
    $no_hp            = preg_replace('/[^0-9]/', '', $_POST['no_hp'] ?? '');
    $panggilan_wanita = trim($_POST['panggilan_wanita'] ?? '');
    $panggilan_pria   = trim($_POST['panggilan_pria'] ?? '');
    $jenis_acara      = trim($_POST['jenis_acara'] ?? 'Pernikahan');
    $setuju           = isset($_POST['setuju']);

    if ($no_hp !== '' && strpos($no_hp, '0') === 0) {
        $no_hp = '62' . substr($no_hp, 1);
    }

    $old = [
        'nama'             => $nama,
        'no_hp'            => $no_hp,
        'panggilan_wanita' => $panggilan_wanita,
        'panggilan_pria'   => $panggilan_pria,
        'jenis_acara'      => $jenis_acara,
    ];

    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($nama) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    }

    if ($no_hp !== '' && strlen($no_hp) < 10) {
        $errors[] = 'Nomor WhatsApp tidak valid.';
    }

    if (!$setuju) {
        $errors[] = 'Silakan centang persetujuan syarat & ketentuan layanan.';
    }

    if (empty($errors) && $pdo instanceof PDO) {
        try {
            // Deteksi tabel pengguna (skema lovelya_wedding.sql) atau users tanpa placeholder pada SHOW TABLES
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
            $columns = $colsStmt->fetchAll(PDO::FETCH_ASSOC);

            $colMap = [];
            $roleCol = null;
            $roleType = '';
            foreach ($columns as $col) {
                $field = $col['Field'];
                $colMap[$field] = $col;
                if (in_array($field, ['peran', 'role'], true)) {
                    $roleCol = $field;
                    $roleType = strtolower($col['Type']);
                }
            }

            if ($roleCol !== null && strpos($roleType, 'enum(') === 0 && strpos($roleType, "'customer'") === false) {
                $pdo->exec("ALTER TABLE `{$tableName}` MODIFY `{$roleCol}` VARCHAR(50) NOT NULL DEFAULT 'customer'");
            }

            $cekStmt = $pdo->prepare("SELECT COUNT(*) FROM `{$tableName}` WHERE LOWER(username) = LOWER(?)");
            $cekStmt->execute([$nama]);
            if ((int)$cekStmt->fetchColumn() > 0) {
                $errors[] = 'Nama lengkap tersebut sudah terdaftar. Silakan masuk atau tambahkan nama belakang Anda.';
            } else {
                $colNames = array_keys($colMap);
                $nameCol = in_array('nama_lengkap', $colNames, true) ? 'nama_lengkap' : (in_array('nama', $colNames, true) ? 'nama' : 'username');
                $passCol = in_array('password_hash', $colNames, true) ? 'password_hash' : 'password';
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $rowData = [
                    $nameCol  => $nama,
                    'username' => $nama,
                    $passCol  => $hashedPassword,
                ];

                if ($roleCol !== null) {
                    $rowData[$roleCol] = 'customer';
                }

                foreach (['no_hp', 'no_telepon', 'telepon', 'phone', 'whatsapp'] as $phoneCandidate) {
                    if (in_array($phoneCandidate, $colNames, true)) {
                        $rowData[$phoneCandidate] = $no_hp;
                        break;
                    }
                }

                if (in_array('status_aktif', $colNames, true)) {
                    $rowData['status_aktif'] = 1;
                } elseif (in_array('status', $colNames, true)) {
                    $rowData['status'] = 'aktif';
                } elseif (in_array('is_active', $colNames, true)) {
                    $rowData['is_active'] = 1;
                }

                // Pastikan seluruh kolom NOT NULL tanpa default terisi nilai aman
                foreach ($colMap as $field => $meta) {
                    if (array_key_exists($field, $rowData)) {
                        continue;
                    }
                    $isAutoInc = stripos((string)($meta['Extra'] ?? ''), 'auto_increment') !== false;
                    $isNotNull = ($meta['Null'] ?? '') === 'NO';
                    $hasDefault = $meta['Default'] !== null;
                    if ($isAutoInc || !$isNotNull || $hasDefault) {
                        continue;
                    }

                    $type = strtolower((string)($meta['Type'] ?? ''));
                    if ($field === 'email') {
                        $rowData[$field] = '';
                    } elseif (preg_match('/^(tinyint|smallint|mediumint|int|bigint|decimal|float|double)/', $type)) {
                        $rowData[$field] = 0;
                    } elseif ($type === 'date') {
                        $rowData[$field] = date('Y-m-d');
                    } elseif (in_array($type, ['datetime', 'timestamp'], true)) {
                        $rowData[$field] = date('Y-m-d H:i:s');
                    } else {
                        $rowData[$field] = '';
                    }
                }

                $insertFields = array_map(static fn(string $col): string => "`{$col}`", array_keys($rowData));
                $placeholders = array_fill(0, count($rowData), '?');
                $sql = sprintf(
                    "INSERT INTO `%s` (%s) VALUES (%s)",
                    $tableName,
                    implode(', ', $insertFields),
                    implode(', ', $placeholders)
                );

                $insStmt = $pdo->prepare($sql);
                $insStmt->execute(array_values($rowData));

                $registeredName = $nama;
                $success = 'Akun pelanggan berhasil dibuat! Silakan masuk menggunakan Nama Lengkap Anda.';
                $old = [
                    'nama'             => '',
                    'no_hp'            => '',
                    'panggilan_wanita' => '',
                    'panggilan_pria'   => '',
                    'jenis_acara'      => 'Pernikahan',
                ];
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pelanggan — Lovelya Wedding</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=13">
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
            background-color: #faf6f2;
            color: #261f1c;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
        }
        .page-grid {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Panel Kiri: Kartu Foto Melengkung */
        .left-showcase {
            flex: 0 0 36%;
            max-width: 480px;
            padding: 18px;
            display: flex;
        }
        .showcase-card {
            position: relative;
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(28, 33, 29, 0.12) 0%, rgba(28, 33, 29, 0.45) 48%, rgba(20, 23, 20, 0.92) 100%),
                <?php
                $jawaImg = 'assets/img/pengantin-jawa.jpg';
                foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                    if (file_exists(__DIR__ . '/assets/img/pengantin-jawa.' . $ext)) {
                        $jawaImg = 'assets/img/pengantin-jawa.' . $ext;
                        break;
                    }
                }
                ?>
                url('<?= htmlspecialchars($jawaImg, ENT_QUOTES, 'UTF-8') ?>') center top/cover no-repeat,
                linear-gradient(155deg, #2d2622 0%, #1c211d 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.25rem 2rem;
            color: #ffffff;
            box-shadow: 0 12px 32px rgba(28, 33, 29, 0.12);
        }
        .showcase-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #f3e5ab;
            margin-bottom: 0.65rem;
        }
        .showcase-card h2 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.85rem;
            font-weight: 400;
            line-height: 1.26;
            margin: 0 0 1.25rem 0;
            color: #ffffff;
        }
        .showcase-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.65rem;
        }
        .showcase-list li {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.86rem;
            color: rgba(255, 255, 255, 0.92);
        }
        .check-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Panel Kanan: Topbar + Form Bersih */
        .right-panel {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            padding: 1.4rem 2.5rem 2.5rem;
        }
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            width: 100%;
            margin-bottom: 1.5rem;
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #241d19;
            font-weight: 700;
            font-size: 1rem;
        }
        .brand-mark img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
        }
        .top-login-hint {
            font-size: 0.88rem;
            color: #5e544c;
        }
        .top-login-hint a {
            color: #9e472a;
            font-weight: 700;
            text-decoration: none;
            margin-left: 3px;
        }
        .top-login-hint a:hover {
            text-decoration: underline;
        }

        .form-center {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-wrapper {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e7ddd1;
            border-radius: 18px;
            padding: 2rem 1.85rem;
            box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06);
        }
        .form-wrapper h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.9rem;
            font-weight: 400;
            color: #231c18;
            margin: 0 0 0.4rem 0;
        }
        .form-subtitle {
            font-size: 0.88rem;
            color: #6e645c;
            line-height: 1.5;
            margin: 0 0 1.25rem 0;
        }

        /* Segmented Tab Toggle */
        .segmented-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #efe7df;
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }
        .tab-btn {
            border: none;
            background: transparent;
            padding: 0.58rem 0.75rem;
            border-radius: 9px;
            font-size: 0.86rem;
            font-weight: 600;
            color: #6b6057;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            background: #ffffff;
            color: #231c18;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        /* Alert Pesan */
        .alert-err {
            background: #fdf0ed;
            border: 1px solid #eab8ad;
            color: #8f2d18;
            padding: 0.8rem 0.95rem;
            border-radius: 12px;
            font-size: 0.85rem;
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
            padding: 0.95rem 1rem;
            border-radius: 12px;
            font-size: 0.87rem;
            line-height: 1.5;
            margin-bottom: 1.1rem;
        }
        .cred-badge {
            display: inline-block;
            margin-top: 0.4rem;
            padding: 0.3rem 0.65rem;
            background: #ffffff;
            border: 1px dashed #69b384;
            border-radius: 7px;
            font-weight: 700;
            color: #164b2a;
        }
        .btn-login-now {
            display: inline-block;
            margin-top: 0.65rem;
            padding: 0.55rem 0.95rem;
            background: #1c5e35;
            color: #ffffff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Kolom Form */
        .field {
            margin-bottom: 0.95rem;
        }
        .field label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #332a25;
            margin-bottom: 0.38rem;
        }
        .field input[type="text"],
        .field input[type="password"],
        .field input[type="tel"] {
            width: 100%;
            padding: 0.78rem 0.95rem;
            border: 1px solid #dcd2c6;
            border-radius: 11px;
            background: #ffffff;
            font-size: 16px;
            color: #231c18;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field input::placeholder {
            color: #ada399;
        }
        .field input:focus {
            outline: none;
            border-color: #9e472a;
            box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13);
        }
        .field-helper {
            display: block;
            font-size: 0.77rem;
            color: #7d7268;
            margin-top: 0.35rem;
        }

        .pw-wrap {
            position: relative;
            width: 100%;
        }
        .pw-wrap input {
            padding-right: 2.85rem !important;
        }
        .pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #8c8075;
            cursor: pointer;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }
        .pw-toggle:hover {
            color: #332a25;
        }

        .two-col-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 0.95rem;
        }
        .two-col-fields .field {
            margin-bottom: 0;
        }

        .terms-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin: 0.35rem 0 1.15rem 0;
            font-size: 0.84rem;
            color: #4a4039;
        }
        .terms-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #9e472a;
            cursor: pointer;
            flex-shrink: 0;
        }
        .terms-row span.accent-text {
            color: #9e472a;
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            padding: 0.85rem 1rem;
            background: #9e472a;
            color: #ffffff;
            border: none;
            border-radius: 11px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22);
        }
        .btn-submit:hover {
            background: #853920;
        }
        .btn-submit:active {
            transform: scale(0.99);
        }

        .bottom-note {
            margin-top: 1.15rem;
            text-align: center;
            font-size: 0.84rem;
            color: #6b6057;
        }
        .bottom-note a {
            color: #9e472a;
            font-weight: 700;
            text-decoration: none;
        }
        .bottom-note a:hover {
            text-decoration: underline;
        }

        @media (max-width: 860px) {
            .page-grid {
                flex-direction: column;
            }
            .left-showcase {
                flex: none;
                max-width: 100%;
                padding: 12px 14px 0;
            }
            .showcase-card {
                border-radius: 16px;
                padding: 1.25rem 1.2rem;
                min-height: auto;
            }
            .showcase-card h2 {
                font-size: 1.3rem;
                margin-bottom: 0;
            }
            .showcase-list {
                display: none;
            }
            .right-panel {
                padding: 1rem 1rem 2rem;
            }
            .top-bar {
                margin-bottom: 1rem;
            }
            .form-wrapper {
                padding: 1.5rem 1.25rem;
                border-radius: 16px;
            }
            .form-wrapper h1 {
                font-size: 1.55rem;
            }
            .two-col-fields {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=15">
    <link rel="shortcut icon" href="assets/img/logo.svg?v=15">
    <link rel="apple-touch-icon" href="assets/img/logo.svg?v=15">
</head>
<body>
    <div class="page-grid">
        <div class="left-showcase">
            <div class="showcase-card">
                <div class="showcase-eyebrow">Lovelya Wedding</div>
                <h2>Mulai Rencanakan Hari Bahagia Anda.</h2>
                <ul class="showcase-list">
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Cek jadwal &amp; slot waktu acara secara langsung
                    </li>
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Transparansi paket, DP, dan progres pelunasan
                    </li>
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Koordinasi cepat bersama tim Lovelya Wedding
                    </li>
                </ul>
            </div>
        </div>

        <div class="right-panel">
            <div class="top-bar">
                <a href="index.php" class="brand-mark">
                    <img src="assets/img/logo.svg?v=13" alt="LW">
                    <span>Lovelya Wedding</span>
                </a>
                <div class="top-login-hint">
                    Sudah punya akun? <a href="index.php?page=login">Masuk</a>
                </div>
            </div>

            <div class="form-center">
                <div class="form-wrapper">
                    <h1>Buat akun pelanggan</h1>
                    <p class="form-subtitle">Daftar menggunakan Nama Lengkap Anda sebagai username untuk masuk ke portal Lovelya Wedding.</p>

                    <div class="segmented-tabs" role="tablist">
                        <button type="button" class="tab-btn <?= $old['jenis_acara'] === 'Pernikahan' ? 'active' : '' ?>" data-tab="Pernikahan">Pernikahan</button>
                        <button type="button" class="tab-btn <?= $old['jenis_acara'] === 'Acara lain' ? 'active' : '' ?>" data-tab="Acara lain">Acara lain</button>
                    </div>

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
                            <div class="cred-badge">Nama Masuk: <?= htmlspecialchars($registeredName, ENT_QUOTES, 'UTF-8') ?></div>
                            <br>
                            <a href="index.php?page=login" class="btn-login-now">Masuk ke Akun Sekarang &rarr;</a>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="register.php" autocomplete="off">
                        <input type="hidden" name="jenis_acara" id="jenis_acara" value="<?= htmlspecialchars($old['jenis_acara'], ENT_QUOTES, 'UTF-8') ?>">

                        <div class="field">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" placeholder="Contoh: Nadia Putri" value="<?= htmlspecialchars($old['nama'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="field-helper">Nama lengkap ini sekaligus digunakan sebagai username saat masuk.</span>
                        </div>

                        <div class="field">
                            <label for="password">Password</label>
                            <div class="pw-wrap">
                                <input type="password" id="password" name="password" placeholder="Buat password (minimal 6 karakter)" required>
                                <button type="button" class="pw-toggle" id="togglePw" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="field">
                            <label for="no_hp">Nomor WhatsApp (Opsional)</label>
                            <input type="tel" id="no_hp" name="no_hp" placeholder="6281234567890" value="<?= htmlspecialchars($old['no_hp'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="field-helper">Awalan 0 otomatis diganti 62.</span>
                        </div>

                        <div class="two-col-fields">
                            <div class="field">
                                <label for="panggilan_wanita" id="label_kiri">Nama panggilan wanita</label>
                                <input type="text" id="panggilan_wanita" name="panggilan_wanita" placeholder="Adinda" value="<?= htmlspecialchars($old['panggilan_wanita'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="field">
                                <label for="panggilan_pria" id="label_kanan">Nama panggilan pria</label>
                                <input type="text" id="panggilan_pria" name="panggilan_pria" placeholder="Rizky" value="<?= htmlspecialchars($old['panggilan_pria'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <label class="terms-row">
                            <input type="checkbox" name="setuju" required checked>
                            <span>Saya menyetujui <span class="accent-text">syarat penggunaan</span> layanan</span>
                        </label>

                        <button type="submit" class="btn-submit">Buat akun pelanggan</button>
                    </form>

                    <div class="bottom-note">
                        Staf internal atau admin? <a href="index.php?page=login">Masuk ke Workspace</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var pwInput = document.getElementById('password');
            var togglePw = document.getElementById('togglePw');
            var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

            if (pwInput && togglePw) {
                togglePw.addEventListener('click', function () {
                    var isHidden = pwInput.type === 'password';
                    pwInput.type = isHidden ? 'text' : 'password';
                    togglePw.innerHTML = isHidden ? eyeOff : eyeOpen;
                    togglePw.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            var waInput = document.getElementById('no_hp');
            if (waInput) {
                waInput.addEventListener('input', function () {
                    var val = this.value.replace(/[^0-9]/g, '');
                    if (val.startsWith('0')) {
                        val = '62' + val.substring(1);
                    }
                    this.value = val;
                });
            }

            var tabBtns = document.querySelectorAll('.tab-btn');
            var jenisInput = document.getElementById('jenis_acara');
            var labelKiri = document.getElementById('label_kiri');
            var labelKanan = document.getElementById('label_kanan');
            var inputKiri = document.getElementById('panggilan_wanita');
            var inputKanan = document.getElementById('panggilan_pria');

            tabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    tabBtns.forEach(function (b) { b.classList.remove('active'); });
                    this.classList.add('active');
                    var val = this.getAttribute('data-tab');
                    jenisInput.value = val;

                    if (val === 'Acara lain') {
                        labelKiri.textContent = 'Jenis acara';
                        inputKiri.placeholder = 'Lamaran / Wisuda';
                        labelKanan.textContent = 'Perkiraan lokasi';
                        inputKanan.placeholder = 'Gedung / Rumah';
                    } else {
                        labelKiri.textContent = 'Nama panggilan wanita';
                        inputKiri.placeholder = 'Adinda';
                        labelKanan.textContent = 'Nama panggilan pria';
                        inputKanan.placeholder = 'Rizky';
                    }
                });
            });
        })();
    </script>
<?php require __DIR__ . '/views/layout/whatsapp_float.php'; ?>
</body>
</html>
