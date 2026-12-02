<?php require __DIR__ . '/../layout/header.php'; ?>
<?php
$grandTotal = (float)$pesanan['total_tagihan'] + (float)$pesanan['total_denda'];
$sisa = max(0, $grandTotal - (float)$pesanan['total_terbayar']);
?>
<div class="page-header">
    <div>
        <div class="page-kicker">Rincian Pesanan #<?= str_pad((string)$pesanan['id_pesanan'], 3, '0', STR_PAD_LEFT) ?></div>
        <h1 class="page-title"><?= Security::e($pesanan['nama_klien']) ?></h1>
        <p class="page-subtitle"><?= Security::e($pesanan['nama_paket']) ?> &middot; <?= Security::tanggalIndo($pesanan['tanggal_acara']) ?> (<?= Security::e($pesanan['slot_waktu']) ?>)</p>
    </div>
    <a href="index.php?page=pesanan" class="btn-atelier-outline">&larr; Kembali ke Daftar Pesanan</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Edit Jadwal &amp; Informasi Acara</h2>
                <span class="panel-badge">FR-08</span>
            </div>
            <form method="POST" action="index.php?page=pesanan_update">
                <?= Security::csrfField() ?>
                <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">
                <div class="mb-3">
                    <label class="form-label-atelier">Klien</label>
                    <select name="id_klien" class="form-select-atelier">
                        <?php foreach ($klienList as $k): ?>
                            <option value="<?= $k['id_klien'] ?>" <?= $k['id_klien'] == $pesanan['id_klien'] ? 'selected' : '' ?>><?= Security::e($k['nama_klien']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Paket Layanan</label>
                    <select name="id_paket" class="form-select-atelier">
                        <?php foreach ($paketList as $p): ?>
                            <option value="<?= $p['id_paket'] ?>" <?= $p['id_paket'] == $pesanan['id_paket'] ? 'selected' : '' ?>><?= Security::e($p['nama_paket']) ?> (<?= Security::rupiah($p['harga']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-atelier">Tanggal Acara</label>
                        <input type="date" name="tanggal_acara" class="form-control-atelier" value="<?= Security::e($pesanan['tanggal_acara']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-atelier">Slot Waktu</label>
                        <select name="slot_waktu" class="form-select-atelier">
                            <?php foreach (['Pagi (08:00 - 13:00)', 'Siang/Sore (14:00 - 19:00)', 'Full Day (08:00 - 21:00)'] as $sl): ?>
                                <option value="<?= $sl ?>" <?= $sl === $pesanan['slot_waktu'] ? 'selected' : '' ?>><?= $sl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Lokasi Acara</label>
                    <input type="text" name="lokasi_acara" class="form-control-atelier" value="<?= Security::e($pesanan['lokasi_acara']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Catatan Dekorasi &amp; Busana</label>
                    <textarea name="catatan_dekorasi" class="form-control-atelier" rows="2"><?= Security::e($pesanan['catatan_dekorasi']) ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label-atelier">Status Pesanan</label>
                    <select name="status_pesanan" class="form-select-atelier">
                        <option value="Booked" <?= $pesanan['status_pesanan'] === 'Booked' ? 'selected' : '' ?>>Booked</option>
                        <option value="Selesai" <?= $pesanan['status_pesanan'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn-atelier-primary">Simpan Perubahan</button>
                </div>
            </form>

            <?php if ($pesanan['status_pesanan'] !== 'Dibatalkan'): ?>
            <div class="mt-4 pt-3" style="border-top: 1px solid var(--border-hairline);">
                <form method="POST" action="index.php?page=pesanan_batalkan" onsubmit="return confirm('Batalkan pesanan ini? Sistem akan menolak pembatalan jika pembayaran DP sudah diterima (BR-03).');">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">
                    <button type="submit" class="btn-atelier-danger">Batalkan Pesanan Ini</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Ikhtisar Tagihan &amp; Pembayaran</h2>
                <a href="index.php?page=pembayaran" class="btn-atelier-outline">Input Bayar &rarr;</a>
            </div>
            <table class="table-atelier tabular-nums">
                <tr>
                    <td>Harga Paket Layanan</td>
                    <td class="text-end fw-semibold"><?= Security::rupiah($pesanan['total_tagihan']) ?></td>
                </tr>
                <tr>
                    <td>Denda Kerusakan / Kehilangan Inventaris</td>
                    <td class="text-end" style="color: var(--status-crimson-ink);"><?= Security::rupiah($pesanan['total_denda']) ?></td>
                </tr>
                <tr style="background: var(--bg-subtle);">
                    <td class="fw-bold">Total Kewajiban Klien</td>
                    <td class="text-end fw-bold"><?= Security::rupiah($grandTotal) ?></td>
                </tr>
                <tr>
                    <td>Total Sudah Dibayar</td>
                    <td class="text-end fw-semibold" style="color: var(--status-sage-ink);"><?= Security::rupiah($pesanan['total_terbayar']) ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Sisa Tagihan Belum Lunas</td>
                    <td class="text-end fw-bold" style="font-size: 16px; color: var(--accent-terracotta);"><?= Security::rupiah($sisa) ?></td>
                </tr>
            </table>
        </div>

        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Penugasan Tim Lapangan</h2>
                <span class="panel-badge">FR-10 &middot; MUA &amp; Dekorasi</span>
            </div>
            <form method="POST" action="index.php?page=pesanan_assign_tim" class="row g-2 mb-3">
                <?= Security::csrfField() ?>
                <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan'] ?>">
                <div class="col-md-5">
                    <select name="id_user" class="form-select-atelier" required>
                        <option value="">-- Pilih Petugas --</option>
                        <?php foreach ($timLapanganList as $t): ?>
                            <option value="<?= $t['id_user'] ?>"><?= Security::e($t['nama_lengkap']) ?> (<?= Security::e($t['sub_peran']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="peran_penugasan" class="form-control-atelier" placeholder="Peran (misal: MUA Pengantin)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-atelier-dark w-100">Tugas</button>
                </div>
            </form>
            <table class="table-atelier">
                <thead>
                    <tr>
                        <th>Nama Petugas</th>
                        <th>Divisi</th>
                        <th>Peran Penugasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penugasanList)): ?>
                        <tr><td colspan="3" class="text-muted text-center">Belum ada tim lapangan yang ditugaskan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($penugasanList as $pt): ?>
                            <tr>
                                <td class="fw-semibold"><?= Security::e($pt['nama_lengkap']) ?></td>
                                <td><span class="pill-status pill-stone"><?= Security::e($pt['sub_peran']) ?></span></td>
                                <td><?= Security::e($pt['peran_penugasan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
