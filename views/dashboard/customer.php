<?php require __DIR__ . '/../layout/header.php'; ?>
<?php
// Fallback katalog jika tabel paket_layanan kosong
if (empty($paketList)) {
    $paketList = [
        [
            'id_paket'   => 1,
            'nama_paket' => 'Paket Silver Intimate',
            'deskripsi'  => 'Dekorasi pelaminan standar 4m, rias akad + 1 baju resepsi, dokumentasi dasar.',
            'harga'      => 12000000,
        ],
        [
            'id_paket'   => 2,
            'nama_paket' => 'Paket Gold Royal',
            'deskripsi'  => 'Dekorasi pelaminan 6m + bunga segar, rias akad & 2 baju resepsi, tenda tamu, foto & video.',
            'harga'      => 22500000,
        ],
        [
            'id_paket'   => 3,
            'nama_paket' => 'Paket Platinum Grand',
            'deskripsi'  => 'Dekorasi full gedung/ballroom 8m, rias lengkap keluarga & pengantin, MC, hiburan, album eksklusif.',
            'harga'      => 35000000,
        ],
    ];
}

$waBaseUrl = AppConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya ' . ($user['nama_lengkap'] ?? 'Calon Pengantin') . ' ingin berkonsultasi mengenai paket pernikahan.');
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

    @media (max-width: 860px) {
        .cust-package-grid,
        .cust-contact-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <div class="page-kicker">Portal Pelanggan Lovelya Wedding</div>
        <h1 class="page-title">Selamat Datang, <?= Security::e($user['nama_lengkap']) ?></h1>
        <p class="page-subtitle">Pilih paket pernikahan impian Anda, cek tanggal yang masih tersedia, dan kirim pemesanan langsung ke tim kami.</p>
    </div>
    <a href="#form-pemesanan" class="btn-atelier-primary">Buat Pemesanan Sekarang</a>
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
        <h2 class="panel-title">Katalog Pilihan Paket Pernikahan</h2>
        <span class="panel-badge"><?= count($paketList) ?> Paket Tersedia</span>
    </div>
    <div class="cust-package-grid mb-0">
        <?php foreach ($paketList as $idx => $pkg): ?>
            <?php $isFeatured = ($idx === 1); ?>
            <div class="cust-pkg-card <?= $isFeatured ? 'featured' : '' ?>">
                <div>
                    <div class="cust-pkg-tier"><?= $isFeatured ? 'Paling Diminati' : 'Paket Layanan' ?></div>
                    <div class="cust-pkg-name"><?= Security::e($pkg['nama_paket']) ?></div>
                    <div class="cust-pkg-price"><?= Security::rupiah($pkg['harga']) ?></div>
                    <div class="cust-pkg-desc"><?= nl2br(Security::e($pkg['deskripsi'])) ?></div>
                </div>
                <button type="button"
                        class="<?= $isFeatured ? 'btn-atelier-primary' : 'btn-atelier-dark' ?> w-100"
                        onclick="pilihPaket(<?= (int)$pkg['id_paket'] ?>)">
                    Pilih Paket Ini
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 2. FORMULIR PEMESANAN & JADWAL TERISI -->
<div class="row g-4">
    <div class="col-md-7" id="form-pemesanan">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">Formulir Pemesanan Paket</h2>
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
                        <option value="" data-harga="0">-- Pilih Paket Pernikahan --</option>
                        <?php foreach ($paketList as $p): ?>
                            <option value="<?= (int)$p['id_paket'] ?>" data-harga="<?= (float)$p['harga'] ?>" data-nama="<?= Security::e($p['nama_paket']) ?>">
                                <?= Security::e($p['nama_paket']) ?> &mdash; <?= Security::rupiah($p['harga']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="custPaketHint" class="mt-1" style="font-size: 12px; color: var(--accent-terracotta); display: none;"></div>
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

    <!-- 3. DAFTAR TANGGAL & SESI YANG SUDAH TERISI (TANPA NAMA KLIEN LAIN) -->
    <div class="col-md-5">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">Jadwal yang Sudah Terisi</h2>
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
function pilihPaket(idPaket) {
    var sel = document.getElementById('custPaketSelect');
    if (sel) {
        sel.value = String(idPaket);
        updateRingkasanPaket();
    }
    var formEl = document.getElementById('form-pemesanan');
    if (formEl) {
        formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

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
    if (harga > 0) {
        var dp = harga * 0.30;
        hint.style.display = 'block';
        hint.innerHTML = 'Estimasi DP minimal 30%: <strong class="font-mono-code">Rp ' + dp.toLocaleString('id-ID') + '</strong>';
    } else {
        hint.style.display = 'none';
    }
}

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

<?php require __DIR__ . '/../layout/footer.php'; ?>
