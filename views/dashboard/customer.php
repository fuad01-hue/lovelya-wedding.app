<?php require __DIR__ . '/../layout/header.php'; ?>
<?php
// Gunakan katalog 7 layanan resmi jika tabel paket_layanan kosong atau masih berisi paket lama (Silver/Gold/Platinum)
$isLegacyCatalog = !empty($paketList) && stripos((string)($paketList[0]['nama_paket'] ?? ''), 'Silver') !== false;
if (empty($paketList) || $isLegacyCatalog) {
    $paketList = [
        [
            'id_paket'   => 1,
            'nama_paket' => 'Pelaminan Sedang (Ukuran 5 meter)',
            'deskripsi'  => 'Kategori Pelaminan - Dekorasi pelaminan ukuran 5 meter dengan rangkaian bunga elegan dan pencahayaan.',
            'harga'      => 10000000,
        ],
        [
            'id_paket'   => 2,
            'nama_paket' => 'Pelaminan Tinggi',
            'deskripsi'  => 'Kategori Pelaminan - Dekorasi pelaminan megah (Rp 25.000.000 – Rp 30.000.000 sesuai desain & kebutuhan acara).',
            'harga'      => 25000000,
        ],
        [
            'id_paket'   => 3,
            'nama_paket' => 'Rias Wedding',
            'deskripsi'  => 'Kategori Rias & Makeup - Rias pengantin lengkap untuk acara resepsi pernikahan.',
            'harga'      => 3500000,
        ],
        [
            'id_paket'   => 4,
            'nama_paket' => 'Rias Unduh Mantu',
            'deskripsi'  => 'Kategori Rias & Makeup - Rias pengantin lengkap untuk acara ngunduh mantu.',
            'harga'      => 3000000,
        ],
        [
            'id_paket'   => 5,
            'nama_paket' => 'Rias Akad Nikah',
            'deskripsi'  => 'Kategori Rias & Makeup - Rias pengantin khidmat khusus prosesi akad nikah.',
            'harga'      => 2000000,
        ],
        [
            'id_paket'   => 6,
            'nama_paket' => 'Makeup Wisuda',
            'deskripsi'  => 'Kategori Rias & Makeup - Makeup flawless dan tahan lama untuk acara wisuda.',
            'harga'      => 300000,
        ],
        [
            'id_paket'   => 7,
            'nama_paket' => 'Dekor Photobooth Wedding & Tunangan',
            'deskripsi'  => 'Kategori Dekorasi Tambahan - Dekorasi sudut photobooth estetik untuk acara wedding maupun tunangan.',
            'harga'      => 1000000,
        ],
    ];
}

// Kelompokkan paket per kategori secara rapi
$paketByKategori = [
    'Pelaminan' => [],
    'Rias & Makeup' => [],
    'Dekorasi Tambahan' => [],
];
foreach ($paketList as $pkg) {
    $namaLower = mb_strtolower((string)($pkg['nama_paket'] ?? ''), 'UTF-8');
    if (strpos($namaLower, 'pelaminan') !== false) {
        $paketByKategori['Pelaminan'][] = $pkg;
    } elseif (strpos($namaLower, 'rias') !== false || strpos($namaLower, 'makeup') !== false) {
        $paketByKategori['Rias & Makeup'][] = $pkg;
    } else {
        $paketByKategori['Dekorasi Tambahan'][] = $pkg;
    }
}

$formatHargaPaket = static function (array $pkg): string {
    $namaLower = mb_strtolower((string)($pkg['nama_paket'] ?? ''), 'UTF-8');
    if (strpos($namaLower, 'pelaminan tinggi') !== false) {
        return 'Rp 25.000.000 – Rp 30.000.000';
    }
    return Security::rupiah($pkg['harga'] ?? 0);
};

$waBaseUrl = AppConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya ' . ($user['nama_lengkap'] ?? 'Calon Pengantin') . ' ingin berkonsultasi mengenai paket pernikahan.');

$resolveLocalImg = static function (string $baseName): string {
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $rel = 'assets/img/' . $baseName . '.' . $ext;
        if (file_exists(__DIR__ . '/../../' . $rel)) {
            return $rel;
        }
    }
    return 'assets/img/' . $baseName . '.jpg';
};
$jawaImg = $resolveLocalImg('pengantin-jawa');
$minangImg = $resolveLocalImg('pengantin-minang');
$unduhMantuImg = $resolveLocalImg('unduh-mantu');
?>

<style>
    .cust-package-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.15rem;
        margin-bottom: 1.75rem;
    }

    .cust-pkg-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: var(--radius-md);
        padding: 1.4rem 1.35rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
    }

    .cust-pkg-card:hover {
        border-color: var(--accent-brass);
        box-shadow: 0 10px 24px rgba(28, 32, 30, 0.06);
        transform: translateY(-2px);
    }

    .cust-pkg-card.featured {
        border-color: var(--accent-terracotta);
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFBF8 100%);
    }

    .cust-pkg-tier {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--accent-terracotta);
        margin-bottom: 0.35rem;
    }

    .cust-pkg-name {
        font-family: var(--font-serif);
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--ink-primary);
        line-height: 1.2;
        margin-bottom: 0.5rem;
    }

    .cust-pkg-price {
        font-family: var(--font-serif);
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--status-sage-ink);
        font-variant-numeric: tabular-nums;
        margin-bottom: 0.85rem;
    }

    .cust-pkg-desc {
        font-size: 13px;
        color: var(--ink-secondary);
        line-height: 1.6;
        margin-bottom: 1.15rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--bg-subtle);
    }

    .cust-contact-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .cust-contact-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: var(--radius-md);
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        text-decoration: none;
        color: var(--ink-primary);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cust-contact-card:hover {
        border-color: var(--accent-brass);
        box-shadow: 0 8px 20px rgba(28, 32, 30, 0.05);
        color: var(--ink-primary);
    }

    .cust-contact-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cust-contact-icon.wa {
        background: #EAF6EE;
        color: #1B7A43;
    }

    .cust-contact-icon.ig {
        background: #FDF0F3;
        color: #B93160;
    }

    .btn-wa-official {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        gap: 8px;
        background-color: #1E7E48;
        color: #FFFFFF;
        border: 1px solid #1E7E48;
        padding: 9px 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }

    .btn-wa-official:hover {
        background-color: #166137;
        color: #FFFFFF;
    }

    .btn-ig-official {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        gap: 8px;
        background-color: #FFFFFF;
        color: #A62B54;
        border: 1px solid #E4B8C7;
        padding: 9px 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .btn-ig-official:hover {
        background-color: #FDF0F4;
        border-color: #A62B54;
        color: #8A2044;
    }

    .cust-filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .cust-filter-tab {
        background: var(--bg-subtle);
        color: var(--ink-secondary);
        border: 1px solid var(--border-hairline);
        border-radius: 999px;
        padding: 0.45rem 0.95rem;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .cust-filter-tab:hover {
        border-color: var(--accent-terracotta);
        color: var(--ink-primary);
    }

    .cust-filter-tab.active {
        background: var(--accent-terracotta);
        color: #FFFFFF;
        border-color: var(--accent-terracotta);
    }

    .cust-category-group {
        margin-bottom: 1.75rem;
    }

    .cust-category-group:last-child {
        margin-bottom: 0;
    }

    .cust-category-title {
        font-family: var(--font-serif);
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--ink-primary);
        margin-bottom: 0.85rem;
        padding-bottom: 0.45rem;
        border-bottom: 1px solid var(--border-hairline);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .cust-schedule-box {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-left: 4px solid var(--accent-terracotta);
        border-radius: var(--radius-md);
        padding: 1.25rem 1.35rem;
        margin-bottom: 1.5rem;
    }

    .cust-schedule-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin-top: 0.85rem;
    }

    .cust-schedule-item {
        background: var(--bg-subtle);
        border: 1px solid var(--border-hairline);
        border-radius: var(--radius-sm);
        padding: 0.85rem 1rem;
    }

    .cust-schedule-label {
        font-size: 12px;
        color: var(--ink-secondary);
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .cust-schedule-date {
        font-family: var(--font-serif);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--accent-terracotta);
    }

    .cust-pkg-thumb {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: center top;
        border-radius: var(--radius-sm);
        margin-bottom: 0.85rem;
        border: 1px solid var(--border-hairline);
        display: block;
    }

    .cust-gallery-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.15rem;
    }

    .cust-gallery-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-hairline);
        border-radius: var(--radius-md);
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        box-shadow: 0 1px 2px rgba(28, 32, 30, 0.03);
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .cust-gallery-card:hover {
        border-color: var(--border-strong);
        box-shadow: 0 4px 14px rgba(28, 32, 30, 0.05);
    }

    .cust-gallery-img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: center top;
        border-radius: var(--radius-sm);
        display: block;
    }

    .cust-gallery-caption {
        font-family: var(--font-serif);
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--ink-primary);
    }

    @media (max-width: 860px) {
        .cust-package-grid,
        .cust-contact-grid,
        .cust-schedule-grid,
        .cust-gallery-grid {
            grid-template-columns: 1fr;
        }

        #galeri-portofolio .btn-ig-official {
            white-space: normal !important;
            max-width: 100%;
            text-align: center;
            line-height: 1.35;
        }
    }
</style>

<div class="page-header">
    <div>
        <div class="page-kicker">Portal Pelanggan Lovelya Wedding</div>
        <h1 class="page-title">Selamat Datang, <?= Security::e($user['nama_lengkap']) ?></h1>
        <p class="page-subtitle">Pilih paket pernikahan impian Anda, cek tanggal yang masih tersedia, dan kirim pemesanan langsung ke tim kami.</p>
    </div>
    <a href="order_customer.php" class="btn-atelier-primary">Buat Pemesanan Sekarang</a>
</div>

<?php if (!empty($customerBookingSuccess)): ?>
    <?php
    $waConfirmText = sprintf(
        "Halo Admin Lovelya Wedding,\nSaya %s telah membuat pemesanan #%s:\n- Paket: %s (%s)\n- Tanggal: %s\n- Slot Waktu: %s\n- Lokasi: %s\n- No. WA: %s%s\nMohon konfirmasi ketersediaan & langkah DP selanjutnya. Terima kasih!",
        $customerBookingSuccess['nama_pelanggan'],
        str_pad((string)$customerBookingSuccess['id_pesanan'], 3, '0', STR_PAD_LEFT),
        $customerBookingSuccess['nama_paket'],
        Security::rupiah($customerBookingSuccess['harga']),
        Security::tanggalIndo($customerBookingSuccess['tanggal_acara']),
        $customerBookingSuccess['slot_waktu'],
        $customerBookingSuccess['lokasi_acara'],
        $customerBookingSuccess['no_telepon'],
        $customerBookingSuccess['catatan_dekorasi'] !== '' ? "\n- Catatan: " . $customerBookingSuccess['catatan_dekorasi'] : ''
    );
    $waConfirmUrl = AppConfig::whatsappUrl($waConfirmText);
    ?>
    <div id="konfirmasi-pesanan" class="atelier-panel" style="border-left: 4px solid #1E7E48; background: #F5FBF7;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="page-kicker" style="color: #1E7E48;">Pemesanan Berhasil Dicatat (#<?= str_pad((string)$customerBookingSuccess['id_pesanan'], 3, '0', STR_PAD_LEFT) ?>)</div>
                <h2 class="panel-title mb-1"><?= Security::e($customerBookingSuccess['nama_paket']) ?> &mdash; <?= Security::rupiah($customerBookingSuccess['harga']) ?></h2>
                <div style="font-size: 13px; color: var(--ink-secondary);">
                    Jadwal: <strong><?= Security::tanggalIndo($customerBookingSuccess['tanggal_acara']) ?></strong> &middot;
                    <?= Security::e($customerBookingSuccess['slot_waktu']) ?> &middot;
                    Lokasi: <?= Security::e($customerBookingSuccess['lokasi_acara']) ?>
                </div>
            </div>
            <a href="<?= Security::e($waConfirmUrl) ?>" target="_blank" rel="noopener" class="btn-wa-official">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                <span>Konfirmasi ke WhatsApp Admin</span>
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- KARTU KONTAK RESMI -->
<div class="cust-contact-grid">
    <a href="<?= Security::e($waBaseUrl) ?>" target="_blank" rel="noopener" class="cust-contact-card">
        <div class="d-flex align-items-center gap-3">
            <span class="cust-contact-icon wa">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </span>
            <div>
                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--ink-muted); font-weight: 700;">WhatsApp Resmi Admin</div>
                <div style="font-weight: 700; font-size: 14.5px;"><?= Security::e(AppConfig::WHATSAPP_DISPLAY) ?></div>
            </div>
        </div>
        <span class="btn-wa-official">Chat WA</span>
    </a>

    <a href="<?= Security::e(AppConfig::INSTAGRAM_URL) ?>" target="_blank" rel="noopener" class="cust-contact-card">
        <div class="d-flex align-items-center gap-3">
            <span class="cust-contact-icon ig">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </span>
            <div>
                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--ink-muted); font-weight: 700;">Instagram Portofolio</div>
                <div style="font-weight: 700; font-size: 14.5px;">@<?= Security::e(AppConfig::INSTAGRAM_HANDLE) ?></div>
            </div>
        </div>
        <span class="btn-ig-official">Buka IG</span>
    </a>
</div>

<!-- 1. KATALOG PILIHAN PAKET PERNIKAHAN -->
<div class="atelier-panel" id="katalog-paket">
    <div class="panel-header">
        <h2 class="panel-title">Katalog Harga Layanan Resmi</h2>
        <span class="panel-badge"><?= count($paketList) ?> Layanan Tersedia</span>
    </div>
    <div class="cust-filter-tabs" role="tablist" aria-label="Filter kategori layanan">
        <button type="button" class="cust-filter-tab active" data-filter="all" onclick="filterKategoriPaket('all', this)">Semua (<?= count($paketList) ?>)</button>
        <?php foreach ($paketByKategori as $kategoriNama => $items): ?>
            <?php if (empty($items)) continue; ?>
            <button type="button" class="cust-filter-tab" data-filter="<?= Security::e($kategoriNama) ?>" onclick="filterKategoriPaket('<?= Security::e($kategoriNama) ?>', this)">
                <?= Security::e($kategoriNama) ?> (<?= count($items) ?>)
            </button>
        <?php endforeach; ?>
    </div>
    <?php foreach ($paketByKategori as $kategoriNama => $items): ?>
        <?php if (empty($items)) continue; ?>
        <div class="cust-category-group" data-category="<?= Security::e($kategoriNama) ?>">
            <div class="cust-category-title">
                <span>Kategori <?= Security::e($kategoriNama) ?></span>
                <span class="panel-badge"><?= count($items) ?> Pilihan</span>
            </div>
            <div class="cust-package-grid mb-0">
                <?php foreach ($items as $pkg): ?>
                    <?php
                    $isFeatured = (stripos((string)$pkg['nama_paket'], 'Pelaminan Tinggi') !== false);
                    $pkgThumb = '';
                    if (stripos((string)$pkg['nama_paket'], 'Rias Wedding') !== false) {
                        $pkgThumb = $minangImg;
                    } elseif (stripos((string)$pkg['nama_paket'], 'Rias Unduh Mantu') !== false) {
                        $pkgThumb = $unduhMantuImg;
                    } elseif (stripos((string)$pkg['nama_paket'], 'Rias Akad Nikah') !== false) {
                        $pkgThumb = $jawaImg;
                    }
                    ?>
                    <div class="cust-pkg-card <?= $isFeatured ? 'featured' : '' ?>">
                        <div>
                            <?php if ($pkgThumb !== ''): ?>
                                <img src="<?= Security::e($pkgThumb) ?>" alt="<?= Security::e($pkg['nama_paket']) ?>" class="cust-pkg-thumb" loading="lazy">
                            <?php endif; ?>
                            <div class="cust-pkg-tier"><?= Security::e($kategoriNama) ?></div>
                            <div class="cust-pkg-name"><?= Security::e($pkg['nama_paket']) ?></div>
                            <div class="cust-pkg-price"><?= Security::e($formatHargaPaket($pkg)) ?></div>
                            <div class="cust-pkg-desc"><?= nl2br(Security::e($pkg['deskripsi'])) ?></div>
                        </div>
                        <a href="order_customer.php?paket=<?= urlencode((string)$pkg['nama_paket']) ?>"
                           class="<?= $isFeatured ? 'btn-atelier-primary' : 'btn-atelier-dark' ?> w-100 text-center text-decoration-none">
                            Pilih Paket Ini
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- GALERI PORTOFOLIO RIAS & BUSANA -->
<div class="atelier-panel mb-4" id="galeri-portofolio">
    <div class="panel-header">
        <h2 class="panel-title">Galeri Portofolio Rias &amp; Busana</h2>
        <span class="panel-badge">Koleksi Adat</span>
    </div>
    <div class="cust-gallery-grid mb-3">
        <div class="cust-gallery-card">
            <img src="<?= Security::e($minangImg) ?>" alt="Rias Pengantin Adat Minang" class="cust-gallery-img" loading="lazy">
            <div class="cust-gallery-caption">Rias Pengantin Adat Minang</div>
        </div>
        <div class="cust-gallery-card">
            <img src="<?= Security::e($jawaImg) ?>" alt="Rias Akad Adat Jawa" class="cust-gallery-img" loading="lazy">
            <div class="cust-gallery-caption">Rias Akad Adat Jawa</div>
        </div>
    </div>
    <div class="text-center">
        <a href="<?= Security::e(AppConfig::INSTAGRAM_URL) ?>" target="_blank" rel="noopener" class="btn-ig-official">
            <span>Lihat Portofolio Lainnya di Instagram (@<?= Security::e(AppConfig::INSTAGRAM_HANDLE) ?>)</span>
        </a>
    </div>
</div>

<!-- ALUR & KETENTUAN PEMESANAN PELANGGAN -->
<div class="cust-schedule-box" id="alur-pemesanan">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent-terracotta); font-weight: 700;">Panduan Layanan</div>
            <h2 class="panel-title mb-0" style="font-size: 1.25rem;">Alur &amp; Ketentuan Pemesanan Pelanggan</h2>
        </div>
        <span class="panel-badge">Informasi Resmi</span>
    </div>
    <div class="cust-schedule-grid">
        <div class="cust-schedule-item">
            <div class="cust-schedule-date" style="font-size: 1.05rem; margin-bottom: 0.35rem;">Booking &amp; Kunci Tanggal</div>
            <div class="cust-schedule-label" style="margin-bottom: 0; line-height: 1.55;">Pilih layanan dan ajukan jadwal acara minimal H-14 sebelum hari-H.</div>
        </div>
        <div class="cust-schedule-item">
            <div class="cust-schedule-date" style="font-size: 1.05rem; margin-bottom: 0.35rem;">Pemasangan Dekorasi</div>
            <div class="cust-schedule-label" style="margin-bottom: 0; line-height: 1.55;">Pelaminan Tinggi dipasang H-2 sebelum acara, sedangkan Pelaminan Sedang dipasang H-1 sebelum acara.</div>
        </div>
        <div class="cust-schedule-item">
            <div class="cust-schedule-date" style="font-size: 1.05rem; margin-bottom: 0.35rem;">Pembongkaran Dekorasi</div>
            <div class="cust-schedule-label" style="margin-bottom: 0; line-height: 1.55;">Dilakukan pada H+1 sore setelah seluruh rangkaian acara selesai.</div>
        </div>
    </div>
</div>

<script>
function filterKategoriPaket(kategori, btnEl) {
    document.querySelectorAll('.cust-filter-tab').forEach(function (tab) {
        tab.classList.remove('active');
    });
    if (btnEl) {
        btnEl.classList.add('active');
    }
    document.querySelectorAll('.cust-category-group').forEach(function (grp) {
        if (kategori === 'all' || grp.getAttribute('data-category') === kategori) {
            grp.style.display = '';
        } else {
            grp.style.display = 'none';
        }
    });
}
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
