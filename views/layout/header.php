<?php
$user = $_SESSION['user'] ?? null;
$flash = Security::getFlash();
$currentPage = $_GET['page'] ?? 'dashboard';

$pageLabels = [
    'dashboard' => 'Dasbor & Kalender Ketersediaan',
    'pesanan' => 'Pemesanan & Penjadwalan Acara',
    'pesanan_detail' => 'Rincian Pesanan & Penugasan Tim',
    'pembayaran' => 'Transaksi DP, Pelunasan & Kuitansi',
    'kuitansi' => 'Kuitansi Resmi Pembayaran',
    'inventaris' => 'Inventaris Dekorasi & Denda',
    'master' => 'Data Master Klien & Paket',
    'jadwal_tim' => 'Jadwal Tugas Lapangan',
    'laporan' => 'Laporan Operasional & Keuangan Owner',
    'pengguna' => 'Manajemen Hak Akses Pengguna',
];
$breadcrumbTitle = $pageLabels[$currentPage] ?? 'Workspace';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=13">
    <title>Lovelya Wedding — <?= Security::e($breadcrumbTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/atelier.css?v=13" rel="stylesheet">
    <link href="assets/css/responsive.css?v=13" rel="stylesheet">
    <style>
        /* Top Navigation Pill Bar for All Users */
        .atelier-shell {
            display: flex !important;
            flex-direction: column !important;
            min-height: 100vh;
        }
        .atelier-rail {
            position: sticky !important;
            top: 12px;
            z-index: 1030;
            width: calc(100% - 24px) !important;
            max-width: 1340px;
            margin: 12px auto 0 !important;
            height: auto !important;
            min-height: 0 !important;
            flex-direction: row !important;
            flex-wrap: nowrap;
            align-items: center !important;
            justify-content: space-between;
            padding: 6px 12px 6px 16px !important;
            gap: 0.65rem;
            background: #FFFFFF !important;
            color: #1C201E !important;
            border: 1px solid #EAE2D7 !important;
            border-radius: 999px !important;
            box-shadow: 0 8px 24px rgba(28, 32, 30, 0.06) !important;
        }
        .atelier-rail .rail-brand-row {
            margin: 0 !important;
            padding: 0 !important;
            border-bottom: none !important;
            width: auto !important;
            display: flex !important;
            align-items: center !important;
            flex-shrink: 0;
        }
        .atelier-rail .rail-brand {
            display: flex !important;
            align-items: center !important;
            gap: 10px;
            margin: 0 !important;
            padding: 0 !important;
        }
        .atelier-rail .rail-monogram {
            background-color: #1C201E !important;
            color: #E8C988 !important;
            border-color: #B88E4A !important;
        }
        .atelier-rail .rail-brand-title {
            color: #1C201E !important;
        }
        .atelier-rail .rail-brand-sub {
            color: #6B655D !important;
        }
        .atelier-rail #lwSidebarCloseBtn,
        .atelier-rail .rail-section-label,
        .atelier-topbar {
            display: none !important;
        }
        .atelier-rail .rail-nav {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center;
            gap: 0.2rem;
            flex: 1 1 auto;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: auto !important;
            scrollbar-width: none;
        }
        .atelier-rail .rail-nav::-webkit-scrollbar {
            display: none;
        }
        .atelier-rail .rail-link {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px;
            padding: 0.42rem 0.72rem !important;
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 500;
            line-height: 1.2 !important;
            color: #4E524F !important;
            border: none !important;
            border-left: none !important;
            border-radius: 999px !important;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .atelier-rail .rail-link svg {
            stroke: currentColor !important;
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }
        .atelier-rail .rail-link:hover {
            background: #F6F1EB !important;
            color: #1C201E !important;
        }
        .atelier-rail .rail-link.active {
            background: #F7ECE8 !important;
            color: #9B4631 !important;
            font-weight: 600 !important;
            border: none !important;
            border-left: none !important;
        }
        .atelier-rail .rail-footer {
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            gap: 0.65rem;
            margin-top: 0 !important;
            padding: 0 !important;
            border-top: none !important;
            background: transparent !important;
        }
        .atelier-rail .rail-user-role {
            display: none;
        }
        .atelier-rail .rail-user-name {
            margin-bottom: 0 !important;
            font-size: 12.5px !important;
            font-weight: 600;
            color: #1C201E !important;
            background: #F6F1EB !important;
            padding: 0.4rem 0.8rem !important;
            border-radius: 999px !important;
            border: 1px solid #EAE2D7 !important;
            white-space: nowrap !important;
            flex-shrink: 0;
        }
        .atelier-rail .btn-rail-logout {
            padding: 0.42rem 0.9rem !important;
            width: auto !important;
            background: #9B4631 !important;
            color: #FFFFFF !important;
            border: none !important;
            border-radius: 999px !important;
            font-size: 12.5px !important;
            font-weight: 600;
            white-space: nowrap !important;
            flex-shrink: 0;
        }
        .atelier-rail .btn-rail-logout:hover {
            background: #823826 !important;
            color: #FFFFFF !important;
        }
        .atelier-main {
            margin-left: 0 !important;
            width: 100% !important;
            flex: 1 1 auto;
        }
        @media (max-width: 860px) {
            .atelier-rail {
                flex-wrap: wrap;
                width: calc(100% - 20px) !important;
                border-radius: 20px !important;
                padding: 10px 14px !important;
            }
            .atelier-rail .rail-nav {
                order: 3;
                width: 100%;
                padding-top: 0.5rem !important;
                border-top: 1px solid #EFE8DF;
            }
        }
    </style>
    <script defer src="assets/js/responsive.js?v=13"></script>
</head>
<body>
<?php if ($user): ?>
<script>
    try {
        if (window.innerWidth > 860 && localStorage.getItem('lw_sidebar_collapsed') === '1') {
            document.body.classList.add('lw-sidebar-collapsed');
        }
    } catch (e) {}
</script>
<div class="atelier-shell" data-lw-shell="true">
    <!-- ARCHITECTURAL SIDEBAR RAIL -->
    <aside class="atelier-rail no-print" data-lw-sidebar="true">
        <div class="rail-brand-row">
            <a href="index.php?page=dashboard" class="rail-brand">
                <div class="rail-monogram">LW</div>
                <div>
                    <div class="rail-brand-title">Lovelya Wedding</div>
                    <div class="rail-brand-sub">Atelier Management</div>
                </div>
            </a>
            <button type="button" id="lwSidebarCloseBtn" title="Tutup Sidebar" aria-label="Tutup Sidebar">&#10005;</button>
        </div>

        <nav class="rail-nav">
            <div class="rail-section-label">Ringkasan</div>
            <a class="rail-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>Dasbor &amp; Kalender</span>
            </a>

            <?php if (in_array($user['peran'], ['Admin', 'Owner'], true)): ?>
                <div class="rail-section-label">Operasional Acara</div>
                <a class="rail-link <?= str_starts_with($currentPage, 'pesanan') ? 'active' : '' ?>" href="index.php?page=pesanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Pemesanan &amp; Jadwal</span>
                </a>
                <a class="rail-link <?= in_array($currentPage, ['pembayaran', 'kuitansi']) ? 'active' : '' ?>" href="index.php?page=pembayaran">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span>Transaksi &amp; Kuitansi</span>
                </a>

                <div class="rail-section-label">Logistik &amp; Master</div>
                <a class="rail-link <?= $currentPage === 'inventaris' ? 'active' : '' ?>" href="index.php?page=inventaris">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>Inventaris &amp; Denda</span>
                </a>
                <a class="rail-link <?= $currentPage === 'master' ? 'active' : '' ?>" href="index.php?page=master">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Klien &amp; Paket Layanan</span>
                </a>
            <?php endif; ?>

            <?php if ($user['peran'] === 'Tim Lapangan'): ?>
                <div class="rail-section-label">Penugasan Lapangan</div>
                <a class="rail-link <?= $currentPage === 'jadwal_tim' ? 'active' : '' ?>" href="index.php?page=jadwal_tim">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Jadwal Tugas Saya</span>
                </a>
            <?php endif; ?>

            <?php if ($user['peran'] === 'Owner'): ?>
                <div class="rail-section-label">Eksekutif Owner</div>
                <a class="rail-link <?= $currentPage === 'laporan' ? 'active' : '' ?>" href="index.php?page=laporan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <span>Laporan Periode</span>
                </a>
                <a class="rail-link <?= $currentPage === 'pengguna' ? 'active' : '' ?>" href="index.php?page=pengguna">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Hak Akses Pengguna</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="rail-footer">
            <div class="rail-user-role">
                <?= Security::e($user['peran']) ?><?= $user['sub_peran'] ? ' &middot; ' . Security::e($user['sub_peran']) : '' ?>
            </div>
            <div class="rail-user-name"><?= Security::e($user['nama_lengkap']) ?></div>
            <a href="index.php?page=logout" class="btn-rail-logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Keluar Sesi</span>
            </a>
        </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="atelier-main" data-lw-main="true">
        <header class="atelier-topbar no-print" data-lw-topbar="true">
            <div class="topbar-left">
                <button type="button" id="lwSidebarToggle" title="Buka / Tutup Menu Samping" aria-label="Toggle Sidebar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="3" ry="3"></rect>
                        <line x1="9" y1="3" x2="9" y2="21"></line>
                    </svg>
                    <span>Menu</span>
                </button>
                <div class="topbar-breadcrumb">
                    <span class="topbar-brand-label">Lovelya Wedding</span>
                    <span class="topbar-sep">/</span>
                    <strong><?= Security::e($breadcrumbTitle) ?></strong>
                </div>
            </div>
            <div class="topbar-meta">
                <span class="topbar-date"><?= Security::tanggalIndo(date('Y-m-d')) ?></span>
                <span class="session-pill" title="Sesi otomatis berakhir setelah 30 menit tidak aktif (NFR-08)">
                    <span class="session-dot"></span>
                    <span>Sesi Aktif (30m)</span>
                </span>
            </div>
        </header>

        <main class="atelier-content">
            <?php if ($flash): ?>
                <div class="atelier-alert <?= Security::e($flash['type']) ?> no-print" role="alert">
                    <div><?= Security::e($flash['message']) ?></div>
                    <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
                </div>
            <?php endif; ?>
<?php else: ?>
    <?php if ($flash): ?>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080; max-width: 440px;">
            <div class="atelier-alert <?= Security::e($flash['type']) ?> shadow-sm" role="alert">
                <div class="me-3"><?= Security::e($flash['message']) ?></div>
                <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
