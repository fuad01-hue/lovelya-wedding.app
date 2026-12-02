<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <div>
        <div class="page-kicker">Modul Penjadwalan &amp; Validasi Bentrok</div>
        <h1 class="page-title">Pemesanan Layanan Acara</h1>
        <p class="page-subtitle">Pengecekan otomatis ketersediaan slot waktu dengan penguncian transaksi (FR-07, NFR-09).</p>
    </div>
</div>

<?php if (!empty($rekomendasiSlot)): ?>
<div class="atelier-alert info" style="display:block;">
    <div class="fw-semibold mb-2">Rekomendasi Slot Waktu Kosong Terdekat (Klik untuk menerapkan ke formulir):</div>
    <div class="d-flex gap-2 flex-wrap">
        <?php foreach ($rekomendasiSlot as $rek): ?>
            <button type="button" class="slot-chip" onclick="pilihAlternatif('<?= Security::e($rek['tanggal']) ?>', '<?= Security::e($rek['slot']) ?>')">
                <span class="font-mono-code"><?= Security::tanggalIndo($rek['tanggal']) ?></span>
                <span>&middot;</span>
                <span><?= Security::e($rek['slot']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Buat Pesanan Baru</h2>
                <span class="panel-badge">5 Langkah (NFR-11)</span>
            </div>
            <form method="POST" action="index.php?page=pesanan_simpan">
                <?= Security::csrfField() ?>
                <div class="mb-3">
                    <label class="form-label-atelier">1. Pilih Klien</label>
                    <select name="id_klien" class="form-select-atelier" required>
                        <option value="">-- Pilih Data Klien --</option>
                        <?php foreach ($klienList as $k): ?>
                            <option value="<?= $k['id_klien'] ?>"><?= Security::e($k['nama_klien']) ?> (<?= Security::e($k['no_telepon']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">2. Pilih Paket Layanan</label>
                    <select name="id_paket" id="selectPaket" class="form-select-atelier" required onchange="updatePreviewPaket()">
                        <option value="" data-harga="0">-- Pilih Paket Pernikahan --</option>
                        <?php foreach ($paketList as $p): ?>
                            <option value="<?= $p['id_paket'] ?>" data-harga="<?= $p['harga'] ?>">
                                <?= Security::e($p['nama_paket']) ?> — <?= Security::rupiah($p['harga']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="dpPreviewHint" class="mt-1" style="font-size:12px; color: var(--accent-terracotta); display:none;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">3. Tanggal Acara</label>
                    <input type="date" id="inputTanggal" name="tanggal_acara" class="form-control-atelier" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">4. Slot Waktu Pelaksanaan</label>
                    <select id="inputSlot" name="slot_waktu" class="form-select-atelier" required>
                        <option value="Pagi (08:00 - 13:00)">Pagi (08:00 - 13:00)</option>
                        <option value="Siang/Sore (14:00 - 19:00)">Siang/Sore (14:00 - 19:00)</option>
                        <option value="Full Day (08:00 - 21:00)">Full Day (08:00 - 21:00)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">5. Lokasi / Gedung Acara</label>
                    <input type="text" name="lokasi_acara" class="form-control-atelier" required placeholder="Contoh: Gedung Islamic Center">
                </div>
                <div class="mb-4">
                    <label class="form-label-atelier">Catatan Hasil Konsultasi Dekorasi &amp; Busana</label>
                    <textarea name="catatan_dekorasi" class="form-control-atelier" rows="2" placeholder="Tema warna pelaminan, busana akad/resepsi..."></textarea>
                </div>
                <button type="submit" class="btn-atelier-primary w-100">Cek Slot &amp; Simpan Pesanan</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Daftar Pesanan Terdaftar</h2>
                <span class="panel-badge"><?= count($pesananList) ?> Pesanan</span>
            </div>
            <div class="table-responsive">
                <table class="table-atelier">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal &amp; Slot</th>
                            <th>Klien &amp; Paket</th>
                            <th>Tagihan &amp; Terbayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesananList as $ps): ?>
                        <?php $grandTotal = (float)$ps['total_tagihan'] + (float)$ps['total_denda']; ?>
                        <tr>
                            <td class="font-mono-code">#<?= str_pad((string)$ps['id_pesanan'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="font-mono-code fw-semibold"><?= Security::tanggalIndo($ps['tanggal_acara']) ?></div>
                                <div style="font-size:12px; color: var(--ink-secondary);"><?= Security::e($ps['slot_waktu']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= Security::e($ps['nama_klien']) ?></div>
                                <div style="font-size:12px; color: var(--ink-secondary);"><?= Security::e($ps['nama_paket']) ?></div>
                            </td>
                            <td class="tabular-nums">
                                <div class="fw-semibold"><?= Security::rupiah($grandTotal) ?></div>
                                <div style="font-size:12px; color: var(--status-sage-ink);">Masuk: <?= Security::rupiah($ps['total_terbayar']) ?></div>
                            </td>
                            <td>
                                <?php
                                $stAcara = $ps['status_pesanan'] === 'Booked' ? 'pill-amber' : ($ps['status_pesanan'] === 'Selesai' ? 'pill-sage' : 'pill-stone');
                                $stBayar = $ps['status_pembayaran'] === 'Lunas' ? 'pill-sage' : ($ps['status_pembayaran'] === 'DP' ? 'pill-amber' : 'pill-crimson');
                                ?>
                                <div class="mb-1"><span class="pill-status <?= $stAcara ?>"><?= Security::e($ps['status_pesanan']) ?></span></div>
                                <div><span class="pill-status <?= $stBayar ?>"><?= Security::e($ps['status_pembayaran']) ?></span></div>
                            </td>
                            <td>
                                <a href="index.php?page=pesanan_detail&id=<?= $ps['id_pesanan'] ?>" class="btn-atelier-outline">Detail &amp; Tim</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
function pilihAlternatif(tgl, slot) {
    document.getElementById('inputTanggal').value = tgl;
    document.getElementById('inputSlot').value = slot;
}
function updatePreviewPaket() {
    const sel = document.getElementById('selectPaket');
    const harga = parseFloat(sel.options[sel.selectedIndex].getAttribute('data-harga') || '0');
    const hint = document.getElementById('dpPreviewHint');
    if (harga > 0) {
        const minDp = harga * 0.30;
        hint.style.display = 'block';
        hint.textContent = 'Ketentuan BR-01: Minimal DP 30% = Rp ' + minDp.toLocaleString('id-ID');
    } else {
        hint.style.display = 'none';
    }
}
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>
