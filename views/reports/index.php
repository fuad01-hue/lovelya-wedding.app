<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Pelaporan Eksekutif Owner (Bapak Zulfikar)</div>
        <h1 class="page-title">Laporan Operasional, Keuangan &amp; Inventaris</h1>
        <p class="page-subtitle">Rekapitulasi periodik tanpa penyusunan manual (FR-21 s.d. FR-24).</p>
    </div>
    <button onclick="window.print()" class="btn-atelier-dark no-print">Cetak Laporan (FR-24)</button>
</div>

<form method="GET" action="index.php" class="atelier-panel no-print">
    <input type="hidden" name="page" value="laporan">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label-atelier">Periode Dari Tanggal</label>
            <input type="date" name="tgl_mulai" class="form-control-atelier" value="<?= Security::e($tglMulai) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label-atelier">Sampai Tanggal</label>
            <input type="date" name="tgl_selesai" class="form-control-atelier" value="<?= Security::e($tglSelesai) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-atelier-primary w-100">Tampilkan Data</button>
        </div>
    </div>
</form>

<div class="atelier-panel">
    <div class="panel-header">
        <h2 class="panel-title">1. Laporan Pesanan Acara</h2>
        <span class="panel-badge">FR-21</span>
    </div>
    <table class="table-atelier tabular-nums">
        <thead><tr><th>Tanggal</th><th>Klien</th><th>Paket</th><th>Total Kewajiban</th><th>Terbayar</th><th>Sisa</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($lapPesanan as $lp): ?>
            <?php $gt = (float)$lp['total_tagihan'] + (float)$lp['denda']; $sisa = max(0, $gt - (float)$lp['terbayar']); ?>
            <tr>
                <td class="font-mono-code"><?= Security::tanggalIndo($lp['tanggal_acara']) ?></td>
                <td class="fw-semibold"><?= Security::e($lp['nama_klien']) ?></td>
                <td><?= Security::e($lp['nama_paket']) ?></td>
                <td><?= Security::rupiah($gt) ?></td>
                <td style="color: var(--status-sage-ink);"><?= Security::rupiah($lp['terbayar']) ?></td>
                <td style="color: var(--accent-terracotta);"><?= Security::rupiah($sisa) ?></td>
                <td><?= Security::e($lp['status_pesanan']) ?> (<?= Security::e($lp['status_pembayaran']) ?>)</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="atelier-panel">
    <div class="panel-header">
        <h2 class="panel-title">2. Laporan Keuangan / Pembayaran Masuk</h2>
        <span class="panel-badge">FR-22</span>
    </div>
    <table class="table-atelier tabular-nums">
        <thead><tr><th>Waktu Bayar</th><th>No. Kuitansi</th><th>Klien</th><th>Metode</th><th>Jenis</th><th>Nominal</th></tr></thead>
        <tbody>
            <?php $sumMasuk = 0; foreach ($lapKeuangan as $lk): $sumMasuk += (float)$lk['nominal']; ?>
            <tr>
                <td class="font-mono-code"><?= Security::e($lk['tanggal_bayar']) ?></td>
                <td class="font-mono-code fw-semibold"><?= Security::e($lk['no_kuitansi']) ?></td>
                <td><?= Security::e($lk['nama_klien']) ?></td>
                <td><?= Security::e($lk['metode_bayar']) ?></td>
                <td><?= Security::e($lk['status_pembayaran']) ?></td>
                <td class="fw-bold"><?= Security::rupiah($lk['nominal']) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background: var(--status-sage-bg); color: var(--status-sage-ink);">
                <td colspan="5" class="fw-bold">Total Penerimaan Kas Periode Ini</td>
                <td class="fw-bold"><?= Security::rupiah($sumMasuk) ?></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="atelier-panel">
    <div class="panel-header">
        <h2 class="panel-title">3. Laporan Denda &amp; Kerusakan Inventaris</h2>
        <span class="panel-badge">FR-23</span>
    </div>
    <table class="table-atelier tabular-nums">
        <thead><tr><th>Barang</th><th>Acara Klien</th><th>Jenis</th><th>Unit</th><th>Nominal Denda</th></tr></thead>
        <tbody>
            <?php $sumDenda = 0; foreach ($lapInventaris as $li): $sumDenda += (float)$li['nominal']; ?>
            <tr>
                <td><span class="font-mono-code"><?= Security::e($li['kode_barang']) ?></span> &middot; <?= Security::e($li['nama_barang']) ?></td>
                <td><?= Security::e($li['nama_klien']) ?></td>
                <td><span class="pill-status pill-crimson"><?= Security::e($li['jenis_denda']) ?></span></td>
                <td class="font-mono-code"><?= $li['jumlah_unit'] ?></td>
                <td class="fw-bold" style="color: var(--status-crimson-ink);"><?= Security::rupiah($li['nominal']) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background: var(--status-crimson-bg); color: var(--status-crimson-ink);">
                <td colspan="4" class="fw-bold">Total Denda Kerusakan/Kehilangan Periode Ini</td>
                <td class="fw-bold"><?= Security::rupiah($sumDenda) ?></td>
            </tr>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
