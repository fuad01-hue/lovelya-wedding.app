<?php
declare(strict_types=1);

require_once __DIR__ . '/config/AppConfig.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Security.php';
require_once __DIR__ . '/models/MasterModel.php';
require_once __DIR__ . '/models/BookingModel.php';

Security::initSession();
Security::requireRole(['customer']);
$user = $_SESSION['user'] ?? [];

$pageTitle = 'Formulir Pemesanan Paket';
$activePage = 'dashboard';

$paketList = [];
$jadwalTerisi = [];
$rekomendasiSlot = $_SESSION['rekomendasi_slot'] ?? [];
unset($_SESSION['rekomendasi_slot']);

try {
    $masterModel = new MasterModel();
    $paketList = $masterModel->getAllPaket();
    $bookingModel = new BookingModel();
    $jadwalTerisi = $bookingModel->getJadwalTerisiCustomer();
} catch (Throwable $e) {
    // Fallback jika database belum tersedia
}

if (empty($paketList)) {
    $paketList = [
        [
            'id_paket'   => 1,
            'nama_paket' => 'Pelaminan Sedang (Ukuran 5 Meter)',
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

$selectedPaketParam = trim((string)($_GET['paket'] ?? ''));
$selectedPaketId = 0;
if ($selectedPaketParam !== '') {
    foreach ($paketList as $pkg) {
        if ((string)$pkg['id_paket'] === $selectedPaketParam || strcasecmp((string)$pkg['nama_paket'], $selectedPaketParam) === 0) {
            $selectedPaketId = (int)$pkg['id_paket'];
            break;
        }
    }
}

require __DIR__ . '/views/layout/header.php';
?>

<style>
    .btn-wa-official {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: #1F7A46;
        color: #FFFFFF;
        border: 1px solid #1B683B;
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
</style>

<div class="page-header">
    <div>
        <div class="page-kicker">Portal Pelanggan Lovelya Wedding</div>
        <h1 class="page-title">Formulir Pemesanan Paket</h1>
        <p class="page-subtitle">Lengkapi detail acara Anda untuk mengecek ketersediaan tanggal dan menyimpan pesanan.</p>
    </div>
    <a href="index.php?page=dashboard" class="btn-atelier-dark">&larr; Kembali ke Katalog Paket</a>
</div>

<?php if (!empty($_SESSION['booking_success_wa'])): ?>
    <?php
    $waData = $_SESSION['booking_success_wa'];
    unset($_SESSION['booking_success_wa']);
    $waConfirmText = "Halo Admin Lovelya Wedding, saya *" . ($user['nama_lengkap'] ?? 'Pelanggan') . "* baru saja mengirim pemesanan:\n"
        . "- Paket: " . ($waData['nama_paket'] ?? '-') . "\n"
        . "- Tanggal Acara: " . Security::tanggalIndo($waData['tanggal_acara'] ?? date('Y-m-d')) . "\n"
        . "- Slot Waktu: " . ($waData['slot_waktu'] ?? '-') . "\n"
        . "- Lokasi: " . ($waData['lokasi_acara'] ?? '-') . "\n\n"
        . "Mohon konfirmasi ketersediaan dan instruksi pembayaran DP-nya. Terima kasih.";
    $waConfirmUrl = AppConfig::whatsappUrl($waConfirmText);
    ?>
    <div class="atelier-alert success mb-4" style="display:block;">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="fw-bold mb-1">Pesanan Anda berhasil dicatat!</div>
                <div style="font-size: 13px;">Silakan lanjutkan konfirmasi jadwal &amp; DP ke WhatsApp resmi Admin agar tanggal Anda segera dikunci.</div>
            </div>
            <a href="<?= Security::e($waConfirmUrl) ?>" target="_blank" rel="noopener" class="btn-wa-official">
                <span>Konfirmasi ke WhatsApp Admin (<?= Security::e(AppConfig::WHATSAPP_DISPLAY) ?>)</span>
            </a>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-7" id="form-pemesanan">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">Detail Pemesanan</h2>
                <span class="panel-badge">Cek Slot Otomatis</span>
            </div>

            <?php if (!empty($rekomendasiSlot)): ?>
                <div class="atelier-alert info mb-3" style="display:block;">
                    <div class="fw-semibold mb-2">Rekomendasi Tanggal &amp; Slot Kosong Terdekat:</div>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($rekomendasiSlot as $rek): ?>
                            <button type="button" class="slot-chip" onclick="pilihSlotAlternatif('<?= Security::e($rek['tanggal']) ?>', '<?= Security::e($rek['slot']) ?>')">
                                <span class="font-mono-code"><?= Security::tanggalIndo($rek['tanggal']) ?></span>
                                <span>&middot;</span>
                                <span><?= Security::e($rek['slot']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=customer_pesan_simpan" id="customerBookingForm">
                <?= Security::csrfField() ?>

                <div class="mb-3">
                    <label class="form-label-atelier" for="custPaketSelect">1. Paket Pernikahan</label>
                    <select name="id_paket" id="custPaketSelect" class="form-select-atelier" required onchange="updateRingkasanPaket()">
                        <option value="" data-harga="0" data-kategori="">-- Pilih Paket Layanan --</option>
                        <?php foreach ($paketByKategori as $kategoriNama => $items): ?>
                            <?php if (empty($items)) continue; ?>
                            <optgroup label="<?= Security::e($kategoriNama) ?>">
                                <?php foreach ($items as $p): ?>
                                    <?php $hargaLabel = $formatHargaPaket($p); ?>
                                    <option value="<?= (int)$p['id_paket'] ?>"
                                            data-harga="<?= (float)$p['harga'] ?>"
                                            data-kategori="<?= Security::e($kategoriNama) ?>"
                                            data-harga-label="<?= Security::e($hargaLabel) ?>"
                                            data-nama="<?= Security::e($p['nama_paket']) ?> (<?= Security::e($hargaLabel) ?>)"
                                            <?= ((int)$p['id_paket'] === $selectedPaketId) ? 'selected' : '' ?>>
                                        <?= Security::e($p['nama_paket']) ?> &mdash; <?= Security::e($hargaLabel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                    <div id="custPaketHint" class="mt-2 p-2 rounded" style="font-size: 12.5px; background: var(--bg-subtle); border: 1px solid var(--border-hairline); color: var(--ink-primary); display: none;"></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label-atelier" for="custTanggal">2. Tanggal Acara</label>
                        <input type="date" id="custTanggal" name="tanggal_acara" class="form-control-atelier" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label-atelier" for="custSlot">3. Slot Waktu</label>
                        <select id="custSlot" name="slot_waktu" class="form-select-atelier" required>
                            <option value="Pagi (08:00 - 13:00)">Pagi (08:00 - 13:00)</option>
                            <option value="Siang/Sore (14:00 - 19:00)">Siang/Sore (14:00 - 19:00)</option>
                            <option value="Full Day (08:00 - 21:00)">Full Day (08:00 - 21:00)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-atelier" for="custLokasi">4. Lokasi / Gedung Acara</label>
                    <input type="text" id="custLokasi" name="lokasi_acara" class="form-control-atelier" required placeholder="Contoh: Gedung Serbaguna / Alamat Rumah">
                </div>

                <div class="mb-3">
                    <label class="form-label-atelier" for="custWa">5. Nomor WhatsApp Aktif</label>
                    <input type="tel" id="custWa" name="no_telepon" class="form-control-atelier" required placeholder="081234567890">
                </div>

                <div class="mb-4">
                    <label class="form-label-atelier" for="custCatatan">6. Catatan Konsep / Dekorasi (Opsional)</label>
                    <textarea id="custCatatan" name="catatan_dekorasi" class="form-control-atelier" rows="3" placeholder="Tema warna pelaminan, adat, atau permintaan khusus..."></textarea>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="submit" class="btn-atelier-primary flex-grow-1 py-2">Cek Ketersediaan &amp; Simpan Pesanan</button>
                    <button type="button" class="btn-wa-official" onclick="kirimTanyaWa()">
                        <span>Tanya via WhatsApp</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">Referensi Tanggal &amp; Sesi Sudah Terisi</h2>
                <span class="panel-badge"><?= count($jadwalTerisi) ?> Sesi</span>
            </div>
            <p style="font-size: 12.5px; color: var(--ink-secondary); margin-bottom: 1rem;">
                Berikut daftar tanggal dan sesi waktu yang sudah dipesan. Tanggal di luar daftar ini masih tersedia untuk Anda pilih.
            </p>
            <div class="table-responsive">
                <table class="table-atelier">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Sesi Waktu</th>
                            <th>Ketersediaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jadwalTerisi)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Semua tanggal &amp; sesi mendatang masih tersedia.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jadwalTerisi as $slotRow): ?>
                                <tr>
                                    <td class="font-mono-code fw-semibold"><?= Security::tanggalIndo($slotRow['tanggal_acara']) ?></td>
                                    <td><?= Security::e($slotRow['slot_waktu']) ?></td>
                                    <td><span class="pill-status pill-amber">Sudah Terisi</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function pilihSlotAlternatif(tanggal, slot) {
    var tglEl = document.getElementById('custTanggal');
    var slotEl = document.getElementById('custSlot');
    if (tglEl) tglEl.value = tanggal;
    if (slotEl) slotEl.value = slot;
}

function updateRingkasanPaket() {
    var sel = document.getElementById('custPaketSelect');
    var hint = document.getElementById('custPaketHint');
    if (!sel || !hint) return;
    var opt = sel.options[sel.selectedIndex];
    var harga = parseFloat(opt ? (opt.getAttribute('data-harga') || '0') : '0');
    var kategori = opt ? (opt.getAttribute('data-kategori') || '') : '';
    var hargaLabel = opt ? (opt.getAttribute('data-harga-label') || '') : '';
    if (harga > 0) {
        var dp = harga * 0.30;
        hint.style.display = 'block';
        hint.innerHTML = '<div><strong>Kategori:</strong> ' + kategori + ' &middot; <strong>Harga:</strong> ' + hargaLabel + '</div>' +
            '<div style="color: var(--accent-terracotta); margin-top: 2px;">Estimasi DP minimal 30%: <strong class="font-mono-code">Rp ' + dp.toLocaleString('id-ID') + '</strong></div>';
    } else {
        hint.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateRingkasanPaket();
});

var waField = document.getElementById('custWa');
if (waField) {
    waField.addEventListener('input', function () {
        var val = this.value.replace(/[^0-9]/g, '');
        if (val.startsWith('0')) {
            val = '62' + val.substring(1);
        }
        this.value = val;
    });
}

function kirimTanyaWa() {
    var sel = document.getElementById('custPaketSelect');
    var opt = sel && sel.selectedIndex >= 0 ? sel.options[sel.selectedIndex] : null;
    var paketNama = (opt && opt.value) ? (opt.getAttribute('data-nama') || opt.text) : 'Belum dipilih';
    var tgl = document.getElementById('custTanggal')?.value || 'Belum ditentukan';
    var slot = document.getElementById('custSlot')?.value || '';
    var lokasi = document.getElementById('custLokasi')?.value || '-';
    var catatan = document.getElementById('custCatatan')?.value || '-';

    var pesan = "Halo Admin Lovelya Wedding,\n" +
        "Saya <?= addslashes((string)($user['nama_lengkap'] ?? 'Pelanggan')) ?> ingin menanyakan ketersediaan jadwal:\n" +
        "- Paket: " + paketNama + "\n" +
        "- Tanggal: " + tgl + "\n" +
        "- Slot: " + slot + "\n" +
        "- Lokasi: " + lokasi + "\n" +
        "- Catatan: " + catatan;

    var url = "https://wa.me/<?= Security::e(AppConfig::WHATSAPP_ADMIN) ?>?text=" + encodeURIComponent(pesan);
    window.open(url, '_blank', 'noopener');
}
</script>

<?php require __DIR__ . '/views/layout/whatsapp_float.php'; ?>
<?php require __DIR__ . '/views/layout/footer.php'; ?>
