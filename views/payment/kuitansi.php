<?php require __DIR__ . '/../layout/header.php'; ?>
<?php
$grandTotal = (float)$kuitansi['total_tagihan'] + (float)$kuitansi['total_denda'];
$sisa = max(0, $grandTotal - (float)$kuitansi['kumulatif_bayar']);
?>
<div class="d-flex justify-content-between align-items-center mb-4 no-print" style="max-width:780px; margin: 0 auto;">
    <a href="index.php?page=pembayaran" class="btn-atelier-outline">&larr; Kembali ke Transaksi</a>
    <button onclick="window.print()" class="btn-atelier-primary">Cetak Kuitansi Resmi (FR-15)</button>
</div>

<div class="kuitansi-paper">
    <div class="d-flex justify-content-between align-items-start pb-4 mb-4" style="border-bottom: 1px solid var(--border-strong);">
        <div class="d-flex align-items-center gap-3">
            <div style="width:46px;height:46px;border:1px solid var(--ink-primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-serif);font-size:19px;font-weight:700;">LW</div>
            <div>
                <h2 class="font-serif-display mb-0" style="font-size:26px; font-weight:700; letter-spacing:0.03em;">LOVELYA WEDDING</h2>
                <div style="font-size:11.5px; text-transform:uppercase; letter-spacing:0.12em; color:var(--ink-secondary);">Wedding Organizer &amp; Bridal Decoration</div>
            </div>
        </div>
        <div class="text-end">
            <div style="font-size:10.5px; text-transform:uppercase; letter-spacing:0.14em; color:var(--ink-muted);">Bukti Pembayaran Resmi</div>
            <div class="font-mono-code fw-bold" style="font-size:16px; color:var(--accent-terracotta);"><?= Security::e($kuitansi['no_kuitansi']) ?></div>
            <div style="font-size:12.5px; color:var(--ink-secondary);">Tanggal: <?= Security::e($kuitansi['tanggal_bayar']) ?></div>
        </div>
    </div>

    <table class="table table-borderless table-sm mb-4" style="font-size:13.5px;">
        <tr>
            <td width="28%" style="color:var(--ink-secondary);">Telah Terima Dari</td>
            <td>: <strong><?= Security::e($kuitansi['nama_klien']) ?></strong> (<?= Security::e($kuitansi['no_telepon']) ?>)</td>
        </tr>
        <tr>
            <td style="color:var(--ink-secondary);">Paket &amp; Jadwal Acara</td>
            <td>: <?= Security::e($kuitansi['nama_paket']) ?> &mdash; <?= Security::tanggalIndo($kuitansi['tanggal_acara']) ?> (<?= Security::e($kuitansi['slot_waktu']) ?>)</td>
        </tr>
        <tr>
            <td style="color:var(--ink-secondary);">Lokasi Pelaksanaan</td>
            <td>: <?= Security::e($kuitansi['lokasi_acara']) ?></td>
        </tr>
        <tr>
            <td style="color:var(--ink-secondary);">Metode &amp; Tahap Bayar</td>
            <td>: <?= Security::e($kuitansi['metode_bayar']) ?> &middot; <strong><?= Security::e($kuitansi['status_pembayaran']) ?></strong></td>
        </tr>
    </table>

    <div class="p-4 mb-4" style="background-color: var(--bg-canvas); border: 1px solid var(--border-hairline);">
        <div class="d-flex justify-content-between align-items-baseline">
            <span style="font-size:13px; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-secondary);">Nominal Diterima</span>
            <span class="font-serif-display fw-bold tabular-nums" style="font-size:32px; color:var(--status-sage-ink);">
                <?= Security::rupiah($kuitansi['nominal']) ?>
            </span>
        </div>
        <hr style="border-color: var(--border-strong); opacity: 1;">
        <div class="d-flex justify-content-between tabular-nums" style="font-size:12.5px; color:var(--ink-secondary);">
            <span>Total Tagihan + Denda: <strong><?= Security::rupiah($grandTotal) ?></strong></span>
            <span>Terbayar s.d. Kuitansi Ini: <strong><?= Security::rupiah($kuitansi['kumulatif_bayar']) ?></strong></span>
            <span>Sisa Tagihan: <strong style="color:var(--accent-terracotta);"><?= Security::rupiah($sisa) ?></strong></span>
        </div>
    </div>

    <div class="row mt-5 pt-2 text-center" style="font-size:13px;">
        <div class="col-6">
            <div style="color:var(--ink-secondary);">Diserahkan oleh Klien,</div>
            <div style="height:64px;"></div>
            <div class="fw-bold">( <?= Security::e($kuitansi['nama_klien']) ?> )</div>
        </div>
        <div class="col-6">
            <div style="color:var(--ink-secondary);">Diterima oleh Admin Lovelya Wedding,</div>
            <div style="height:64px;"></div>
            <div class="fw-bold">( <?= Security::e($_SESSION['user']['nama_lengkap']) ?> )</div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
