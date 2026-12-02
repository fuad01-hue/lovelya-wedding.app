<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Referensi Operasional</div>
        <h1 class="page-title">Data Master Klien &amp; Paket Layanan</h1>
        <p class="page-subtitle">Pengelolaan direktori calon pengantin serta katalog paket pernikahan Lovelya Wedding (FR-04, FR-05).</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Tambah Klien Baru</h2>
                <span class="panel-badge">FR-04</span>
            </div>
            <form method="POST" action="index.php?page=master_simpan_klien">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Nama Pasangan / Klien</label>
                    <input type="text" name="nama_klien" class="form-control-atelier" placeholder="Contoh: Rina & Budi" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" class="form-control-atelier" placeholder="0812..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control-atelier" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn-atelier-primary">Simpan Data Klien</button>
            </form>
        </div>

        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Direktori Klien</h2>
            </div>
            <table class="table-atelier">
                <thead><tr><th>Nama Klien</th><th>Kontak</th><th>Alamat</th></tr></thead>
                <tbody>
                    <?php foreach ($klienList as $k): ?>
                    <tr>
                        <td class="fw-semibold"><?= Security::e($k['nama_klien']) ?></td>
                        <td class="font-mono-code"><?= Security::e($k['no_telepon']) ?></td>
                        <td style="color: var(--ink-secondary);"><?= Security::e($k['alamat']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Tambah Paket Layanan</h2>
                <span class="panel-badge">FR-05</span>
            </div>
            <form method="POST" action="index.php?page=master_simpan_paket">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Nama Paket</label>
                    <input type="text" name="nama_paket" class="form-control-atelier" placeholder="Contoh: Paket Diamond Grand" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Rincian Fasilitas Paket</label>
                    <textarea name="deskripsi" class="form-control-atelier" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Harga Paket (Rp)</label>
                    <input type="number" name="harga" class="form-control-atelier font-mono-code" min="0" step="100000" required>
                </div>
                <button type="submit" class="btn-atelier-primary">Simpan Paket Layanan</button>
            </form>
        </div>

        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Katalog Paket Pernikahan</h2>
            </div>
            <table class="table-atelier">
                <thead><tr><th>Paket</th><th>Rincian</th><th>Harga</th></tr></thead>
                <tbody>
                    <?php foreach ($paketList as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= Security::e($p['nama_paket']) ?></td>
                        <td style="font-size:12.5px; color: var(--ink-secondary);"><?= Security::e($p['deskripsi']) ?></td>
                        <td class="tabular-nums fw-bold"><?= Security::rupiah($p['harga']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
