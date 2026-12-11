<?php
// Konfigurasi Kontak Resmi Lovelya Wedding
$lwWhatsappNumber  = '6281234567890';
$lwWhatsappDisplay = '+62 812-3456-7890';
$lwInstagramUser   = 'lovelya_rias_pengantin';
$lwInstagramUrl    = 'https://instagram.com/' . $lwInstagramUser;

$customerName = trim($_SESSION['nama'] ?? $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'Pelanggan');
$customerId   = $_SESSION['user_id'] ?? $_SESSION['id'] ?? null;

// Ambil koneksi PDO
$pdo = null;
if (isset($conn) && $conn instanceof PDO) {
    $pdo = $conn;
} elseif (isset($db) && $db instanceof PDO) {
    $pdo = $db;
} elseif (file_exists(__DIR__ . '/../config/Database.php')) {
    require_once __DIR__ . '/../config/Database.php';
    if (isset($conn) && $conn instanceof PDO) {
        $pdo = $conn;
    } elseif (class_exists('Database')) {
        $dbObj = new Database();
        if (method_exists($dbObj, 'getConnection')) {
            $pdo = $dbObj->getConnection();
        } elseif (method_exists($dbObj, 'connect')) {
            $pdo = $dbObj->connect();
        }
    }
}

// Katalog Resmi Lovelya Wedding (7 Layanan dalam 3 Kategori)
$officialCatalog = [
    [
        'kategori'    => 'Pelaminan',
        'slug'        => 'pelaminan',
        'badge'       => 'Paket Pelaminan',
        'nama'        => 'Pelaminan Sedang (Ukuran 5 Meter)',
        'harga'       => 10000000,
        'harga_label' => 'Rp 10.000.000',
        'deskripsi'   => 'Dekorasi pelaminan ukuran 5 meter lengkap dengan backdrop elegan, rangkaian bunga, dan pencahayaan.',
        'featured'    => false,
    ],
    [
        'kategori'    => 'Pelaminan',
        'slug'        => 'pelaminan',
        'badge'       => 'Eksklusif Gedung',
        'nama'        => 'Pelaminan Tinggi',
        'harga'       => 25000000,
        'harga_label' => 'Rp 25.000.000 – Rp 30.000.000',
        'deskripsi'   => 'Dekorasi pelaminan megah berstruktur tinggi untuk gedung atau ballroom dengan tata bunga & lighting penuh.',
        'featured'    => true,
    ],
    [
        'kategori'    => 'Rias & Makeup',
        'slug'        => 'rias',
        'badge'       => 'Rias Pengantin',
        'nama'        => 'Rias Wedding',
        'harga'       => 3500000,
        'harga_label' => 'Rp 3.500.000',
        'deskripsi'   => 'Paket tata rias pengantin untuk hari pernikahan utama dengan hasil riasan tahan lama dan elegan.',
        'featured'    => true,
    ],
    [
        'kategori'    => 'Rias & Makeup',
        'slug'        => 'rias',
        'badge'       => 'Acara Keluarga',
        'nama'        => 'Rias Unduh Mantu',
        'harga'       => 3000000,
        'harga_label' => 'Rp 3.000.000',
        'deskripsi'   => 'Tata rias dan penampilan anggun khusus untuk acara prosesi unduh mantu.',
        'featured'    => false,
    ],
    [
        'kategori'    => 'Rias & Makeup',
        'slug'        => 'rias',
        'badge'       => 'Akad Nikah',
        'nama'        => 'Rias Akad Nikah',
        'harga'       => 2000000,
        'harga_label' => 'Rp 2.000.000',
        'deskripsi'   => 'Riasan lembut, rapi, dan natural untuk momen sakral prosesi akad nikah.',
        'featured'    => false,
    ],
    [
        'kategori'    => 'Rias & Makeup',
        'slug'        => 'rias',
        'badge'       => 'Spesial Wisuda',
        'nama'        => 'Makeup Wisuda',
        'harga'       => 300000,
        'harga_label' => 'Rp 300.000',
        'deskripsi'   => 'Layanan makeup wisuda segar dan flawless untuk momen kelulusan spesial.',
        'featured'    => false,
    ],
    [
        'kategori'    => 'Dekorasi Tambahan',
        'slug'        => 'dekorasi',
        'badge'       => 'Spot Foto Tamu',
        'nama'        => 'Dekor Photobooth Wedding & Tunangan',
        'harga'       => 1000000,
        'harga_label' => 'Rp 1.000.000',
        'deskripsi'   => 'Dekorasi sudut photobooth estetik untuk acara pernikahan maupun pertunangan.',
        'featured'    => false,
    ],
];

// Sinkronisasi otomatis katalog baru ke tabel database jika masih berisi data lama (Silver/Gold/Platinum)
if ($pdo instanceof PDO) {
    try {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $pkgTable = null;
        foreach (['paket_layanan', 'paket', 'packages'] as $cand) {
            if (in_array($cand, $tables, true)) {
                $pkgTable = $cand;
                break;
            }
        }

        if ($pkgTable !== null) {
            $cols = $pdo->query("SHOW COLUMNS FROM `$pkgTable`")->fetchAll(PDO::FETCH_ASSOC);
            $colNames = array_column($cols, 'Field');

            $nameCol = null;
            foreach (['nama_paket', 'nama', 'name'] as $c) {
                if (in_array($c, $colNames, true)) { $nameCol = $c; break; }
            }
            $priceCol = null;
            foreach (['harga', 'price', 'biaya'] as $c) {
                if (in_array($c, $colNames, true)) { $priceCol = $c; break; }
            }
            $descCol = null;
            foreach (['deskripsi', 'keterangan', 'fasilitas'] as $c) {
                if (in_array($c, $colNames, true)) { $descCol = $c; break; }
            }
            $catCol = null;
            foreach (['kategori', 'category', 'jenis'] as $c) {
                if (in_array($c, $colNames, true)) { $catCol = $c; break; }
            }

            if ($nameCol !== null && $priceCol !== null) {
                $existingRows = $pdo->query("SELECT * FROM `$pkgTable`")->fetchAll(PDO::FETCH_ASSOC);
                $hasLegacy = false;
                foreach ($existingRows as $er) {
                    if (stripos((string)($er[$nameCol] ?? ''), 'Silver Intimate') !== false ||
                        stripos((string)($er[$nameCol] ?? ''), 'Gold Royal') !== false) {
                        $hasLegacy = true;
                        break;
                    }
                }

                if ($hasLegacy || count($existingRows) === 0) {
                    // Perbarui baris yang ada agar tidak merusak relasi foreign key, lalu tambahkan sisanya
                    foreach ($officialCatalog as $i => $item) {
                        $setParts = ["`$nameCol` = ?", "`$priceCol` = ?"];
                        $params   = [$item['nama'], $item['harga']];

                        if ($descCol !== null) {
                            $setParts[] = "`$descCol` = ?";
                            $params[]   = $item['deskripsi'] . ' (' . $item['harga_label'] . ')';
                        }
                        if ($catCol !== null) {
                            $setParts[] = "`$catCol` = ?";
                            $params[]   = $item['kategori'];
                        }

                        if (isset($existingRows[$i]['id'])) {
                            $params[] = $existingRows[$i]['id'];
                            $sql = "UPDATE `$pkgTable` SET " . implode(', ', $setParts) . " WHERE `id` = ?";
                            $pdo->prepare($sql)->execute($params);
                        } else {
                            $insCols = [$nameCol, $priceCol];
                            $insVals = [$item['nama'], $item['harga']];
                            if ($descCol !== null) {
                                $insCols[] = $descCol;
                                $insVals[] = $item['deskripsi'] . ' (' . $item['harga_label'] . ')';
                            }
                            if ($catCol !== null) {
                                $insCols[] = $catCol;
                                $insVals[] = $item['kategori'];
                            }
                            $sql = "INSERT INTO `$pkgTable` (`" . implode('`,`', $insCols) . "`) VALUES (" . implode(',', array_fill(0, count($insVals), '?')) . ")";
                            $pdo->prepare($sql)->execute($insVals);
                        }
                    }
                }
            }
        }
    } catch (Throwable $e) {
        // Abaikan jika skema tabel berbeda; katalog tetap tampil penuh dari $officialCatalog
    }
}

// Proses Pengajuan Pemesanan Paket oleh Customer
$bookingSuccess = '';
$bookingError   = '';
$waOrderLink    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lw_customer_order'])) {
    $pilihPaket   = trim($_POST['paket_layanan'] ?? '');
    $tanggalAcara = trim($_POST['tanggal_acara'] ?? '');
    $slotWaktu    = trim($_POST['slot_waktu'] ?? '');
    $lokasiAcara  = trim($_POST['lokasi_acara'] ?? '');
    $noWaPemesan  = trim($_POST['no_wa'] ?? '');
    $catatan      = trim($_POST['catatan'] ?? '');

    if ($pilihPaket === '' || $tanggalAcara === '' || $slotWaktu === '' || $lokasiAcara === '') {
        $bookingError = 'Mohon lengkapi pilihan layanan, tanggal acara, sesi waktu, dan lokasi acara.';
    } else {
        $savedToDb = false;
        $hargaPaket = 0;
        $hargaLabel = '';
        foreach ($officialCatalog as $p) {
            if ($p['nama'] === $pilihPaket) {
                $hargaPaket = $p['harga'];
                $hargaLabel = $p['harga_label'];
                break;
            }
        }

        if ($pdo instanceof PDO) {
            try {
                $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                $orderTable = null;
                foreach (['pesanan', 'pemesanan', 'bookings', 'jadwal_acara'] as $cand) {
                    if (in_array($cand, $tables, true)) {
                        $orderTable = $cand;
                        break;
                    }
                }

                if ($orderTable !== null) {
                    $cols = $pdo->query("SHOW COLUMNS FROM `$orderTable`")->fetchAll(PDO::FETCH_ASSOC);
                    $colNames = array_column($cols, 'Field');

                    if (in_array('tanggal_acara', $colNames, true) && in_array('slot_waktu', $colNames, true)) {
                        $cek = $pdo->prepare("SELECT COUNT(*) FROM `$orderTable` WHERE `tanggal_acara` = ? AND `slot_waktu` = ?");
                        $cek->execute([$tanggalAcara, $slotWaktu]);
                        if ((int)$cek->fetchColumn() > 0) {
                            $bookingError = 'Maaf, tanggal dan sesi waktu tersebut sudah terisi. Silakan pilih tanggal atau sesi lain.';
                        }
                    }

                    if ($bookingError === '') {
                        $klienId = null;
                        if (in_array('klien_id', $colNames, true) && in_array('klien', $tables, true)) {
                            $kCols = array_column($pdo->query("SHOW COLUMNS FROM `klien`")->fetchAll(PDO::FETCH_ASSOC), 'Field');
                            $kNameCol = in_array('nama_pasangan', $kCols, true) ? 'nama_pasangan' : (in_array('nama', $kCols, true) ? 'nama' : null);
                            if ($kNameCol !== null) {
                                $findK = $pdo->prepare("SELECT id FROM `klien` WHERE `$kNameCol` = ? LIMIT 1");
                                $findK->execute([$customerName]);
                                $klienId = $findK->fetchColumn();
                                if (!$klienId) {
                                    $kFields = [$kNameCol];
                                    $kVals   = [$customerName];
                                    foreach (['no_hp', 'no_wa', 'telepon'] as $ph) {
                                        if (in_array($ph, $kCols, true)) {
                                            $kFields[] = $ph;
                                            $kVals[]   = $noWaPemesan;
                                            break;
                                        }
                                    }
                                    $kSql = "INSERT INTO `klien` (`" . implode('`,`', $kFields) . "`) VALUES (" . implode(',', array_fill(0, count($kVals), '?')) . ")";
                                    $pdo->prepare($kSql)->execute($kVals);
                                    $klienId = $pdo->lastInsertId();
                                }
                            }
                        }

                        $insFields = [];
                        $insVals   = [];
                        foreach ($cols as $c) {
                            $f = $c['Field'];
                            $extra = strtolower($c['Extra'] ?? '');
                            if (strpos($extra, 'auto_increment') !== false) continue;

                            if ($f === 'klien_id' && $klienId) {
                                $insFields[] = $f; $insVals[] = $klienId;
                            } elseif ($f === 'user_id' && $customerId) {
                                $insFields[] = $f; $insVals[] = $customerId;
                            } elseif (in_array($f, ['nama_klien', 'nama_pemesan', 'klien', 'customer_name'], true)) {
                                $insFields[] = $f; $insVals[] = $customerName;
                            } elseif (in_array($f, ['paket_layanan', 'nama_paket', 'paket'], true)) {
                                $insFields[] = $f; $insVals[] = $pilihPaket;
                            } elseif ($f === 'tanggal_acara') {
                                $insFields[] = $f; $insVals[] = $tanggalAcara;
                            } elseif ($f === 'slot_waktu') {
                                $insFields[] = $f; $insVals[] = $slotWaktu;
                            } elseif (in_array($f, ['lokasi', 'lokasi_acara', 'tempat'], true)) {
                                $insFields[] = $f; $insVals[] = $lokasiAcara;
                            } elseif (in_array($f, ['total_harga', 'total_tagihan', 'harga'], true)) {
                                $insFields[] = $f; $insVals[] = $hargaPaket;
                            } elseif ($f === 'status_acara') {
                                $insFields[] = $f; $insVals[] = 'Pending';
                            } elseif ($f === 'status_pembayaran') {
                                $insFields[] = $f; $insVals[] = 'Belum Bayar';
                            } elseif (in_array($f, ['catatan', 'keterangan'], true)) {
                                $insFields[] = $f; $insVals[] = trim($catatan . ($noWaPemesan ? " (WA: $noWaPemesan)" : ''));
                            }
                        }

                        if (!empty($insFields)) {
                            $sql = "INSERT INTO `$orderTable` (`" . implode('`,`', $insFields) . "`) VALUES (" . implode(',', array_fill(0, count($insVals), '?')) . ")";
                            $pdo->prepare($sql)->execute($insVals);
                            $savedToDb = true;
                        }
                    }
                }
            } catch (Throwable $e) {}
        }

        if ($bookingError === '') {
            $pesanWa = "Halo Lovelya Wedding, saya *{$customerName}* ingin memesan layanan:\n"
                     . "• Layanan: *{$pilihPaket}*" . ($hargaLabel ? " ({$hargaLabel})" : '') . "\n"
                     . "• Tanggal Acara: *{$tanggalAcara}*\n"
                     . "• Sesi Waktu: *{$slotWaktu}*\n"
                     . "• Lokasi: *{$lokasiAcara}*\n"
                     . ($noWaPemesan !== '' ? "• No. WA: {$noWaPemesan}\n" : '')
                     . ($catatan !== '' ? "• Catatan: {$catatan}\n" : '')
                     . "Mohon informasi langkah selanjutnya untuk booking tanggal. Terima kasih!";
            $waOrderLink = "https://wa.me/{$lwWhatsappNumber}?text=" . rawurlencode($pesanWa);

            $bookingSuccess = $savedToDb
                ? "Pengajuan pesanan untuk {$pilihPaket} pada tanggal {$tanggalAcara} berhasil dicatat! Silakan lanjutkan konfirmasi via WhatsApp di bawah ini."
                : "Rincian pesanan untuk {$pilihPaket} pada tanggal {$tanggalAcara} sudah siap! Klik tombol di bawah untuk mengirim ke WhatsApp Admin.";
        }
    }
}

// Ambil Jadwal Terisi (Hanya Tanggal & Sesi — Privasi Klien Lain Terjaga)
$bookedSlots = [];
if ($pdo instanceof PDO) {
    try {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        foreach (['pesanan', 'pemesanan', 'bookings', 'jadwal_acara'] as $cand) {
            if (in_array($cand, $tables, true)) {
                $stmt = $pdo->query("SELECT tanggal_acara, slot_waktu FROM `$cand` WHERE tanggal_acara >= CURDATE() ORDER BY tanggal_acara ASC LIMIT 10");
                $bookedSlots = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            }
        }
    } catch (Throwable $e) {}
}

$groupedCatalog = [];
foreach ($officialCatalog as $item) {
    $groupedCatalog[$item['kategori']][] = $item;
}
?>

<style>
    .lw-cust-wrap {
        padding: 1.25rem 1.5rem 2.75rem 1.5rem;
        max-width: 1260px;
        margin: 0 auto;
    }

    /* Header Sambutan */
    .lw-cust-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .lw-cust-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #9e472a;
        margin-bottom: 0.3rem;
    }

    .lw-cust-header h1 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.85rem;
        font-weight: 400;
        color: #1f1916;
        margin: 0 0 0.3rem 0;
    }

    .lw-cust-header p {
        margin: 0;
        font-size: 0.9rem;
        color: #6b6057;
    }

    .lw-btn-cta-top {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1.25rem;
        background: #9e472a;
        color: #ffffff !important;
        border-radius: 11px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.2);
    }

    .lw-btn-cta-top:hover {
        background: #843920;
    }

    /* Baris Kartu Kontak WA & IG */
    .lw-social-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.35rem;
    }

    .lw-social-card {
        background: #ffffff;
        border: 1px solid #e7ddd1;
        border-radius: 14px;
        padding: 1rem 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        box-shadow: 0 4px 16px rgba(28, 33, 29, 0.03);
    }

    .lw-social-left {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-width: 0;
    }

    .lw-social-left > div {
        min-width: 0;
    }

    .lw-social-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lw-social-icon.wa {
        background: #eaf9f0;
        color: #16a34a;
    }

    .lw-social-icon.ig {
        background: #fdf0f5;
        color: #db2777;
    }

    .lw-social-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: #7d7268;
    }

    .lw-social-value {
        font-size: 0.94rem;
        font-weight: 700;
        color: #1f1916;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .lw-btn-wa-pill {
        padding: 0.55rem 1rem;
        background: #1f8a4c;
        color: #ffffff !important;
        border-radius: 9px;
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }

    .lw-btn-ig-pill {
        padding: 0.55rem 1rem;
        background: #ffffff;
        color: #231c18 !important;
        border: 1px solid #d8cec2;
        border-radius: 9px;
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }

    .lw-btn-ig-pill:hover {
        background: #faf6f2;
    }

    /* Kontainer Katalog Layanan Resmi */
    .lw-catalog-box {
        background: #ffffff;
        border: 1px solid #e7ddd1;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.35rem;
        box-shadow: 0 6px 22px rgba(28, 33, 29, 0.03);
    }

    .lw-catalog-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #efe7dd;
        margin-bottom: 1.15rem;
    }

    .lw-catalog-top h2 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.35rem;
        font-weight: 400;
        color: #1f1916;
        margin: 0;
    }

    .lw-count-pill {
        font-size: 0.78rem;
        font-weight: 600;
        color: #6b6057;
        background: #faf6f2;
        border: 1px solid #e6ddd2;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
    }

    /* Filter Tab Kategori */
    .lw-cat-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .lw-cat-tab {
        padding: 0.48rem 0.95rem;
        border-radius: 999px;
        border: 1px solid #dfd5c9;
        background: #faf6f2;
        color: #5c5248;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .lw-cat-tab.active,
    .lw-cat-tab:hover {
        background: #1c211d;
        color: #f3e5ab;
        border-color: #1c211d;
    }

    /* Grup Kategori */
    .lw-cat-section {
        margin-bottom: 1.5rem;
    }

    .lw-cat-section:last-child {
        margin-bottom: 0;
    }

    .lw-cat-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.85rem;
    }

    .lw-cat-title-row h3 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.1rem;
        font-weight: 400;
        color: #2c241f;
        margin: 0;
    }

    .lw-cat-subpill {
        font-size: 0.75rem;
        color: #7d7268;
        background: #f6f1eb;
        padding: 0.2rem 0.65rem;
        border-radius: 999px;
    }

    /* Grid Kartu Harga */
    .lw-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(275px, 1fr));
        gap: 1rem;
    }

    .lw-service-card {
        background: #ffffff;
        border: 1px solid #e8dfd4;
        border-radius: 14px;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.2s, transform 0.15s, box-shadow 0.2s;
    }

    .lw-service-card:hover {
        border-color: #c89d54;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(28, 33, 29, 0.06);
    }

    .lw-service-card.is-featured {
        border-color: #d6ae66;
        background: #fffdf9;
    }

    .lw-card-kicker {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 1.1px;
        text-transform: uppercase;
        color: #9e472a;
        margin-bottom: 0.35rem;
    }

    .lw-card-name {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.15rem;
        font-weight: 400;
        color: #1f1916;
        margin: 0 0 0.45rem 0;
        line-height: 1.32;
    }

    .lw-card-price {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.32rem;
        font-weight: 700;
        color: #1f6e43;
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #f0e8de;
    }

    .lw-card-desc {
        font-size: 0.83rem;
        color: #6b6057;
        line-height: 1.5;
        margin: 0 0 1.1rem 0;
    }

    .lw-card-actions {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 0.5rem;
    }

    .lw-btn-pick {
        padding: 0.68rem 0.9rem;
        background: #1c211d;
        color: #ffffff;
        border: none;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .lw-btn-pick:hover {
        background: #9e472a;
    }

    .lw-btn-ask-wa {
        padding: 0.68rem 0.75rem;
        background: #eefaf2;
        color: #166534 !important;
        border: 1px solid #bce3c8;
        border-radius: 9px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Kotak Jadwal Pemasangan & Pembongkaran */
    .lw-ops-box {
        background: #ffffff;
        border: 1px solid #e7ddd1;
        border-left: 4px solid #9e472a;
        border-radius: 16px;
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.35rem;
        box-shadow: 0 6px 22px rgba(28, 33, 29, 0.03);
    }

    .lw-ops-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
    }

    .lw-ops-top h3 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.2rem;
        font-weight: 400;
        color: #1f1916;
        margin: 0.2rem 0 0 0;
    }

    .lw-ops-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
    }

    .lw-ops-item {
        background: #faf6f2;
        border: 1px solid #ebe2d7;
        border-radius: 12px;
        padding: 0.95rem 1.1rem;
    }

    .lw-ops-item span {
        display: block;
        font-size: 0.8rem;
        color: #6b6057;
        margin-bottom: 0.3rem;
    }

    .lw-ops-item strong {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.05rem;
        color: #9e472a;
    }

    /* Bagian Bawah: Form Pemesanan + Jadwal Terisi */
    .lw-order-grid {
        display: grid;
        grid-template-columns: 1.35fr 0.85fr;
        gap: 1.15rem;
        align-items: start;
    }

    .lw-panel {
        background: #ffffff;
        border: 1px solid #e7ddd1;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 6px 22px rgba(28, 33, 29, 0.03);
    }

    .lw-panel h3 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.22rem;
        font-weight: 400;
        margin: 0 0 0.35rem 0;
        color: #1f1916;
    }

    .lw-panel-desc {
        font-size: 0.85rem;
        color: #6b6057;
        margin: 0 0 1.15rem 0;
    }

    .lw-form-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
    }

    .lw-fgroup {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .lw-fgroup.full {
        grid-column: 1 / -1;
    }

    .lw-fgroup label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #362d27;
    }

    .lw-fgroup input,
    .lw-fgroup select,
    .lw-fgroup textarea {
        width: 100%;
        padding: 0.72rem 0.85rem;
        border: 1px solid #dcd2c6;
        border-radius: 10px;
        font-size: 16px;
        background: #ffffff;
        color: #231c18;
    }

    .lw-btn-submit-order {
        margin-top: 1rem;
        width: 100%;
        padding: 0.85rem 1rem;
        background: #9e472a;
        color: #ffffff;
        border: none;
        border-radius: 11px;
        font-size: 0.94rem;
        font-weight: 600;
        cursor: pointer;
    }

    .lw-btn-submit-order:hover {
        background: #843920;
    }

    .lw-alert-ok {
        background: #eef8f1;
        border: 1px solid #b5dfc2;
        color: #1c5e35;
        padding: 0.95rem 1rem;
        border-radius: 11px;
        font-size: 0.86rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .lw-alert-err {
        background: #fdf0ed;
        border: 1px solid #eab8ad;
        color: #8f2d18;
        padding: 0.85rem 1rem;
        border-radius: 11px;
        font-size: 0.86rem;
        margin-bottom: 1rem;
    }

    .lw-booked-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.5rem;
    }

    .lw-booked-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.6rem 0.8rem;
        background: #faf6f2;
        border: 1px solid #ebe2d7;
        border-radius: 9px;
        font-size: 0.83rem;
    }

    .lw-pill-full {
        background: #fde8e8;
        color: #9b1c1c;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
    }

    @media (max-width: 900px) {
        .lw-social-grid,
        .lw-ops-grid,
        .lw-order-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .lw-cust-wrap {
            padding: 0.9rem 0.85rem 2.25rem 0.85rem;
        }
        .lw-cust-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .lw-cust-header h1 {
            font-size: 1.45rem;
        }
        .lw-btn-cta-top {
            width: 100%;
        }
        .lw-catalog-box,
        .lw-ops-box,
        .lw-panel {
            padding: 1.15rem;
        }
        .lw-form-fields {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="lw-cust-wrap">
    <!-- Header Sambutan -->
    <div class="lw-cust-header">
        <div>
            <div class="lw-cust-eyebrow">Portal Pelanggan Lovelya Wedding</div>
            <h1>Selamat Datang, <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Pilih paket pernikahan, rias, atau dekorasi impian Anda, cek jadwal tersedia, dan kirim pemesanan langsung ke tim kami.</p>
        </div>
        <a href="#formPemesananCustomer" class="lw-btn-cta-top">Buat Pemesanan Sekarang</a>
    </div>

    <!-- Kontak Resmi WhatsApp & Instagram -->
    <div class="lw-social-grid">
        <div class="lw-social-card">
            <div class="lw-social-left">
                <span class="lw-social-icon wa">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                </span>
                <div>
                    <div class="lw-social-label">WhatsApp Resmi Admin</div>
                    <div class="lw-social-value"><?= htmlspecialchars($lwWhatsappDisplay, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <a href="https://wa.me/<?= $lwWhatsappNumber ?>?text=<?= rawurlencode("Halo Lovelya Wedding, saya {$customerName} ingin konsultasi paket & harga layanan.") ?>" target="_blank" rel="noopener" class="lw-btn-wa-pill">Chat WA</a>
        </div>

        <div class="lw-social-card">
            <div class="lw-social-left">
                <span class="lw-social-icon ig">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </span>
                <div>
                    <div class="lw-social-label">Instagram Portofolio</div>
                    <div class="lw-social-value">@<?= htmlspecialchars($lwInstagramUser, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <a href="<?= htmlspecialchars($lwInstagramUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="lw-btn-ig-pill">Buka IG</a>
        </div>
    </div>

    <!-- Katalog Harga Layanan Resmi (7 Layanan dalam 3 Kategori) -->
    <div class="lw-catalog-box">
        <div class="lw-catalog-top">
            <h2>Katalog Harga Layanan Resmi</h2>
            <span class="lw-count-pill"><?= count($officialCatalog) ?> Layanan Tersedia</span>
        </div>

        <div class="lw-cat-tabs" role="tablist">
            <button type="button" class="lw-cat-tab active" data-filter="all">Semua Layanan (<?= count($officialCatalog) ?>)</button>
            <button type="button" class="lw-cat-tab" data-filter="pelaminan">Pelaminan (2)</button>
            <button type="button" class="lw-cat-tab" data-filter="rias">Rias &amp; Makeup (4)</button>
            <button type="button" class="lw-cat-tab" data-filter="dekorasi">Dekorasi Tambahan (1)</button>
        </div>

        <?php foreach ($groupedCatalog as $catName => $items):
            $slug = $items[0]['slug'];
        ?>
            <div class="lw-cat-section" data-cat-group="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
                <div class="lw-cat-title-row">
                    <h3>Kategori <?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?></h3>
                    <span class="lw-cat-subpill"><?= count($items) ?> Pilihan</span>
                </div>

                <div class="lw-cards-grid">
                    <?php foreach ($items as $srv):
                        $waAsk = "Halo Lovelya Wedding, saya {$customerName} ingin menanyakan ketersediaan layanan *{$srv['nama']}* ({$srv['harga_label']}).";
                    ?>
                        <div class="lw-service-card <?= $srv['featured'] ? 'is-featured' : '' ?>">
                            <div>
                                <div class="lw-card-kicker"><?= htmlspecialchars($srv['badge'], ENT_QUOTES, 'UTF-8') ?></div>
                                <h4 class="lw-card-name"><?= htmlspecialchars($srv['nama'], ENT_QUOTES, 'UTF-8') ?></h4>
                                <div class="lw-card-price"><?= htmlspecialchars($srv['harga_label'], ENT_QUOTES, 'UTF-8') ?></div>
                                <p class="lw-card-desc"><?= htmlspecialchars($srv['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="lw-card-actions">
                                <button type="button" class="lw-btn-pick" data-paket="<?= htmlspecialchars($srv['nama'], ENT_QUOTES, 'UTF-8') ?>">
                                    Pilih Paket Ini
                                </button>
                                <a href="https://wa.me/<?= $lwWhatsappNumber ?>?text=<?= rawurlencode($waAsk) ?>" target="_blank" rel="noopener" class="lw-btn-ask-wa">
                                    Tanya WA
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Jadwal Pemasangan & Pembongkaran Dekorasi -->
    <div class="lw-ops-box">
        <div class="lw-ops-top">
            <div>
                <div class="lw-cust-eyebrow" style="margin-bottom:0;">Informasi Operasional Tim</div>
                <h3>Jadwal Pemasangan &amp; Pembongkaran Dekorasi</h3>
            </div>
            <span class="lw-count-pill">Jadwal Resmi</span>
        </div>

        <div class="lw-ops-grid">
            <div class="lw-ops-item">
                <span>Pemasangan Pelaminan Tinggi</span>
                <strong>Tanggal 18</strong>
            </div>
            <div class="lw-ops-item">
                <span>Pemasangan Pelaminan Sedang</span>
                <strong>Tanggal 19</strong>
            </div>
            <div class="lw-ops-item">
                <span>Pembongkaran Dekorasi</span>
                <strong>Tanggal 21 sore</strong>
            </div>
        </div>
    </div>

    <!-- Form Pemesanan + Tanggal Sudah Terisi -->
    <div class="lw-order-grid" id="formPemesananCustomer">
        <div class="lw-panel">
            <h3>Formulir Pemesanan Layanan</h3>
            <p class="lw-panel-desc">Pilih layanan di atas atau isi langsung detail rencana acara Anda di bawah ini.</p>

            <?php if ($bookingError !== ''): ?>
                <div class="lw-alert-err"><?= htmlspecialchars($bookingError, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($bookingSuccess !== ''): ?>
                <div class="lw-alert-ok">
                    <div><?= htmlspecialchars($bookingSuccess, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php if ($waOrderLink !== ''): ?>
                        <a href="<?= htmlspecialchars($waOrderLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="lw-btn-wa-pill" style="display:inline-block; margin-top:0.65rem;">
                            Kirim Konfirmasi ke WhatsApp Admin &rarr;
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="lw_customer_order" value="1">
                <div class="lw-form-fields">
                    <div class="lw-fgroup full">
                        <label for="cust_paket">Pilih Layanan / Paket</label>
                        <select id="cust_paket" name="paket_layanan" required>
                            <option value="">-- Pilih Paket / Layanan --</option>
                            <?php foreach ($groupedCatalog as $catName => $items): ?>
                                <optgroup label="<?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>">
                                    <?php foreach ($items as $srv): ?>
                                        <option value="<?= htmlspecialchars($srv['nama'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($srv['nama'] . ' — ' . $srv['harga_label'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="lw-fgroup">
                        <label for="cust_tanggal">Rencana Tanggal Acara</label>
                        <input type="date" id="cust_tanggal" name="tanggal_acara" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="lw-fgroup">
                        <label for="cust_slot">Sesi / Slot Waktu</label>
                        <select id="cust_slot" name="slot_waktu" required>
                            <option value="Pagi (08:00 - 13:00)">Pagi (08:00 - 13:00)</option>
                            <option value="Siang/Sore (14:00 - 19:00)">Siang/Sore (14:00 - 19:00)</option>
                            <option value="Full Day (08:00 - 19:00)">Full Day (08:00 - 19:00)</option>
                        </select>
                    </div>

                    <div class="lw-fgroup">
                        <label for="cust_lokasi">Lokasi / Gedung Acara</label>
                        <input type="text" id="cust_lokasi" name="lokasi_acara" placeholder="Contoh: Gedung Islamic Center / Rumah" required>
                    </div>

                    <div class="lw-fgroup">
                        <label for="cust_wa">Nomor WhatsApp Aktif</label>
                        <input type="tel" id="cust_wa" name="no_wa" placeholder="Contoh: 081234567890" required>
                    </div>

                    <div class="lw-fgroup full">
                        <label for="cust_catatan">Catatan Tambahan (Opsional)</label>
                        <textarea id="cust_catatan" name="catatan" rows="2" placeholder="Contoh: Kombinasi paket pelaminan + rias, warna tema, atau request khusus"></textarea>
                    </div>
                </div>

                <button type="submit" class="lw-btn-submit-order">Ajukan Pemesanan Layanan</button>
            </form>
        </div>

        <div class="lw-panel">
            <h3>Tanggal &amp; Sesi Sudah Terisi</h3>
            <p class="lw-panel-desc">Referensi jadwal mendatang agar Anda mudah memilih tanggal kosong.</p>

            <?php if (empty($bookedSlots)): ?>
                <p style="font-size: 0.85rem; color: #1c5e35; margin: 0;">Seluruh tanggal terdekat masih tersedia untuk pemesanan.</p>
            <?php else: ?>
                <ul class="lw-booked-list">
                    <?php foreach ($bookedSlots as $slot): ?>
                        <li>
                            <span>
                                <strong><?= htmlspecialchars(date('d M Y', strtotime($slot['tanggal_acara'])), ENT_QUOTES, 'UTF-8') ?></strong>
                                &middot; <?= htmlspecialchars($slot['slot_waktu'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="lw-pill-full">Terisi</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// 1. Pilih layanan dari kartu langsung masuk ke dropdown formulir pemesanan
document.querySelectorAll('.lw-btn-pick').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var paketName = btn.getAttribute('data-paket');
        var selectEl  = document.getElementById('cust_paket');
        var formBox   = document.getElementById('formPemesananCustomer');
        if (selectEl) {
            selectEl.value = paketName;
        }
        if (formBox) {
            formBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// 2. Filter tab kategori (Semua / Pelaminan / Rias & Makeup / Dekorasi Tambahan)
document.querySelectorAll('.lw-cat-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.lw-cat-tab').forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
        var filter = tab.getAttribute('data-filter');

        document.querySelectorAll('.lw-cat-section').forEach(function (sec) {
            if (filter === 'all' || sec.getAttribute('data-cat-group') === filter) {
                sec.style.display = '';
            } else {
                sec.style.display = 'none';
            }
        });
    });
});
</script>
<?php require __DIR__ . '/layout/whatsapp_float.php'; ?>