<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <div>
        <div class="page-kicker">Ikhtisar Operasional &amp; Jadwal</div>
        <h1 class="page-title">Dasbor Lovelya Wedding</h1>
        <p class="page-subtitle">Pantauan ketersediaan tanggal acara, progres pembayaran DP/pelunasan, dan kesiapan logistik.</p>
    </div>
    <?php if (in_array($user['peran'], ['Admin', 'Owner'], true)): ?>
        <a href="index.php?page=pesanan" class="btn-atelier-primary">+ Buat Pesanan Baru</a>
    <?php endif; ?>
</div>

<?php if ($user['peran'] !== 'Tim Lapangan'): ?>
<!-- Architectural Horizontal Ledger Strip -->
<div class="ledger-strip">
    <div class="ledger-cell">
        <div class="ledger-label">Pesanan Aktif</div>
        <div class="ledger-value"><?= $ringkasan['total_pesanan'] ?> Acara</div>
        <div class="ledger-foot">Status Booked &amp; Selesai</div>
    </div>
    <div class="ledger-cell">
        <div class="ledger-label">Pembayaran Masuk</div>
        <div class="ledger-value sage"><?= Security::rupiah($ringkasan['total_masuk']) ?></div>
        <div class="ledger-foot">Akumulasi DP &amp; Pelunasan</div>
    </div>
    <div class="ledger-cell">
        <div class="ledger-label">Sisa Piutang Klien</div>
        <div class="ledger-value amber"><?= Security::rupiah($ringkasan['sisa_piutang']) ?></div>
        <div class="ledger-foot">Tagihan paket + denda tertaut</div>
    </div>
    <div class="ledger-cell">
        <div class="ledger-label">Denda &amp; Stok Kritis</div>
        <div class="ledger-value crimson"><?= Security::rupiah($ringkasan['total_denda']) ?></div>
        <div class="ledger-foot"><?= $ringkasan['stok_kritis'] ?> item inventaris stok &le; 2</div>
    </div>
</div>

<?php if (!empty($ringkasan['pengingat_h2'])): ?>
<div class="atelier-alert warning" style="display:block;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong style="color: var(--status-amber-ink);">Pengingat Pelunasan Mendekati Batas H-2 (Aturan Bisnis BR-02)</strong>
        <a href="index.php?page=pembayaran" class="btn-atelier-outline btn-sm">Catat Pelunasan &rarr;</a>
    </div>
    <ul class="mb-0 ps-3" style="font-size: 13px;">
        <?php foreach ($ringkasan['pengingat_h2'] as $rem): ?>
            <?php $sisaRem = ((float)$rem['total_tagihan'] + (float)$rem['denda_pesanan']) - (float)$rem['sudah_bayar']; ?>
            <li class="mb-1">
                <strong><?= Security::e($rem['nama_klien']) ?></strong> (Telp: <?= Security::e($rem['no_telepon']) ?>) —
                Jadwal: <span class="font-mono-code"><?= Security::tanggalIndo($rem['tanggal_acara']) ?></span> &middot;
                Status: <span class="pill-status pill-amber"><?= Security::e($rem['status_pembayaran']) ?></span> &middot;
                Sisa Tagihan: <strong class="tabular-nums"><?= Security::rupiah($sisaRem) ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
<?php endif; ?>

<div class="atelier-panel">
    <div class="panel-header">
        <h2 class="panel-title">Kalender Ketersediaan Tanggal &amp; Slot Waktu</h2>
        <span class="panel-badge">FR-06 &middot; Anti-Bentrok Slot</span>
    </div>
    <div class="table-responsive">
        <table class="table-atelier">
            <thead>
                <tr>
                    <th>Tanggal Acara</th>
                    <th>Slot Waktu</th>
                    <th>Klien</th>
                    <th>Paket Layanan</th>
                    <th>Lokasi</th>
                    <th>Status Acara</th>
                    <th>Pembayaran</th>
                    <?php if (in_array($user['peran'], ['Admin', 'Owner'], true)): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jadwalSemua)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada jadwal acara terdaftar.</td></tr>
                <?php else: ?>
                    <?php foreach ($jadwalSemua as $row): ?>
                    <tr>
                        <td class="font-mono-code fw-semibold"><?= Security::tanggalIndo($row['tanggal_acara']) ?></td>
                        <td><?= Security::e($row['slot_waktu']) ?></td>
                        <td class="fw-semibold"><?= Security::e($row['nama_klien']) ?></td>
                        <td><?= Security::e($row['nama_paket']) ?></td>
                        <td style="color: var(--ink-secondary);"><?= Security::e($row['lokasi_acara']) ?></td>
                        <td>
                            <?php $stClass = $row['status_pesanan'] === 'Booked' ? 'pill-amber' : ($row['status_pesanan'] === 'Selesai' ? 'pill-sage' : 'pill-stone'); ?>
                            <span class="pill-status <?= $stClass ?>"><?= Security::e($row['status_pesanan']) ?></span>
                        </td>
                        <td>
                            <?php $byrClass = $row['status_pembayaran'] === 'Lunas' ? 'pill-sage' : ($row['status_pembayaran'] === 'DP' ? 'pill-amber' : 'pill-crimson'); ?>
                            <span class="pill-status <?= $byrClass ?>"><?= Security::e($row['status_pembayaran']) ?></span>
                        </td>
                        <?php if (in_array($user['peran'], ['Admin', 'Owner'], true)): ?>
                            <td>
                                <a href="index.php?page=pesanan_detail&id=<?= $row['id_pesanan'] ?>" class="btn-atelier-outline">Detail</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
