<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Portal Tim Lapangan (MUA &amp; Dekorasi)</div>
        <h1 class="page-title">Jadwal Penugasan Acara Saya</h1>
        <p class="page-subtitle">Tampilan khusus baca (read-only) untuk acara pernikahan yang ditugaskan kepada Anda (FR-09).</p>
    </div>
</div>

<div class="atelier-panel">
    <div class="table-responsive">
        <table class="table-atelier">
            <thead>
                <tr>
                    <th>Tanggal Acara</th>
                    <th>Slot Waktu</th>
                    <th>Klien</th>
                    <th>Lokasi Acara</th>
                    <th>Peran Tugas Anda</th>
                    <th>Catatan Dekorasi &amp; Busana</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jadwalList)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal acara yang ditugaskan kepada Anda.</td></tr>
                <?php else: ?>
                    <?php foreach ($jadwalList as $j): ?>
                    <tr>
                        <td class="font-mono-code fw-semibold"><?= Security::tanggalIndo($j['tanggal_acara']) ?></td>
                        <td><?= Security::e($j['slot_waktu']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= Security::e($j['nama_klien']) ?></div>
                            <div style="font-size:12px; color: var(--ink-secondary);"><?= Security::e($j['no_telepon']) ?></div>
                        </td>
                        <td><?= Security::e($j['lokasi_acara']) ?></td>
                        <td><span class="pill-status pill-amber"><?= Security::e($j['peran_penugasan']) ?></span></td>
                        <td><?= Security::e($j['catatan_dekorasi'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
