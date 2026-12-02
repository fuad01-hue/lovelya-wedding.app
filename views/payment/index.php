<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Modul Keuangan &amp; Bukti Bayar</div>
        <h1 class="page-title">Transaksi DP, Pelunasan &amp; Kuitansi</h1>
        <p class="page-subtitle">Perhitungan otomatis sisa tagihan dan penerbitan nomor kuitansi unik (FR-11 s.d. FR-15, BR-01).</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Catat Pembayaran</h2>
                <span class="panel-badge">DP Min. 30%</span>
            </div>
            <form method="POST" action="index.php?page=pembayaran_simpan">
                <?= Security::csrfField() ?>
                <div class="mb-3">
                    <label class="form-label-atelier">Pilih Pesanan Belum Lunas</label>
                    <select name="id_pesanan" id="selectPesananBayar" class="form-select-atelier" required onchange="hitungSaranDp()">
                        <option value="" data-total="0" data-bayar="0">-- Pilih Pesanan Klien --</option>
                        <?php foreach ($pesananList as $p): ?>
                            <?php if ($p['status_pesanan'] !== 'Dibatalkan' && $p['status_pembayaran'] !== 'Lunas'): ?>
                                <?php
                                $gt = (float)$p['total_tagihan'] + (float)$p['total_denda'];
                                $sisa = $gt - (float)$p['total_terbayar'];
                                ?>
                                <option value="<?= $p['id_pesanan'] ?>" data-total="<?= $gt ?>" data-bayar="<?= $p['total_terbayar'] ?>">
                                    #<?= $p['id_pesanan'] ?> <?= Security::e($p['nama_klien']) ?> — Sisa: <?= Security::rupiah($sisa) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <div id="infoBayarBox" class="mt-2 p-2 rounded" style="display:none; background: var(--bg-subtle); font-size: 12px; color: var(--ink-secondary);"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Tanggal &amp; Waktu Pembayaran</label>
                    <input type="datetime-local" name="tanggal_bayar" class="form-control-atelier" value="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Nominal Pembayaran (Rp)</label>
                    <input type="number" id="inputNominalBayar" name="nominal" class="form-control-atelier font-mono-code" min="1000" step="1000" required placeholder="Masukkan nominal dalam Rupiah">
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Metode Pembayaran</label>
                    <select name="metode_bayar" class="form-select-atelier" required>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label-atelier">Keterangan Transaksi</label>
                    <input type="text" name="keterangan" class="form-control-atelier" placeholder="Contoh: DP Tahap 1 / Pelunasan H-2">
                </div>
                <button type="submit" class="btn-atelier-primary w-100">Simpan &amp; Terbitkan Kuitansi</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Riwayat Pembayaran &amp; Kuitansi</h2>
                <span class="panel-badge"><?= count($pembayaranList) ?> Transaksi</span>
            </div>
            <div class="table-responsive">
                <table class="table-atelier">
                    <thead>
                        <tr>
                            <th>No. Kuitansi</th>
                            <th>Waktu Bayar</th>
                            <th>Klien &amp; Metode</th>
                            <th>Nominal</th>
                            <th>Jenis</th>
                            <th>Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pembayaranList as $pb): ?>
                        <tr>
                            <td class="font-mono-code fw-semibold"><?= Security::e($pb['no_kuitansi']) ?></td>
                            <td class="font-mono-code" style="font-size:12.5px;"><?= Security::e($pb['tanggal_bayar']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= Security::e($pb['nama_klien']) ?></div>
                                <div style="font-size:12px; color: var(--ink-secondary);"><?= Security::e($pb['metode_bayar']) ?></div>
                            </td>
                            <td class="tabular-nums fw-bold" style="color: var(--status-sage-ink);"><?= Security::rupiah($pb['nominal']) ?></td>
                            <td>
                                <span class="pill-status <?= $pb['status_pembayaran'] === 'Pelunasan' ? 'pill-sage' : 'pill-amber' ?>">
                                    <?= Security::e($pb['status_pembayaran']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?page=kuitansi&id=<?= $pb['id_pembayaran'] ?>" class="btn-atelier-outline">Kuitansi</a>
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
function hitungSaranDp() {
    const sel = document.getElementById('selectPesananBayar');
    const opt = sel.options[sel.selectedIndex];
    const total = parseFloat(opt.getAttribute('data-total') || '0');
    const bayar = parseFloat(opt.getAttribute('data-bayar') || '0');
    const box = document.getElementById('infoBayarBox');
    if (total > 0) {
        const sisa = total - bayar;
        const minDp = total * 0.30;
        box.style.display = 'block';
        if (bayar === 0) {
            box.innerHTML = 'Pembayaran pertama wajib <strong>DP minimal 30%</strong>: <span class="font-mono-code">Rp ' + minDp.toLocaleString('id-ID') + '</span> &middot; Sisa penuh: <span class="font-mono-code">Rp ' + sisa.toLocaleString('id-ID') + '</span>';
        } else {
            box.innerHTML = 'Sudah terbayar: <span class="font-mono-code">Rp ' + bayar.toLocaleString('id-ID') + '</span> &middot; Sisa pelunasan: <strong class="font-mono-code">Rp ' + sisa.toLocaleString('id-ID') + '</strong>';
        }
    } else {
        box.style.display = 'none';
    }
}
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>
