<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Modul Logistik Dekorasi &amp; Perlengkapan</div>
        <h1 class="page-title">Inventaris Barang, Sirkulasi &amp; Denda</h1>
        <p class="page-subtitle">Pelacakan stok otomatis saat barang keluar-masuk acara serta pencatatan denda kerusakan/kehilangan (FR-16 s.d. FR-20).</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- 1. Tambah Master Barang -->
    <div class="col-md-4">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">1. Barang Baru</h2>
                <span class="panel-badge">FR-16</span>
            </div>
            <form method="POST" action="index.php?page=inventaris_simpan_barang">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control-atelier font-mono-code" placeholder="INV-006" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Nama Perlengkapan</label>
                    <input type="text" name="nama_barang" class="form-control-atelier" placeholder="Nama barang dekorasi" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Kategori</label>
                    <input type="text" name="kategori" class="form-control-atelier" placeholder="Furnitur / Pencahayaan / Aksesori" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label-atelier">Stok Awal</label>
                        <input type="number" name="jumlah_stok" class="form-control-atelier" min="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label-atelier">Kondisi</label>
                        <select name="kondisi" class="form-select-atelier">
                            <option value="Baik">Baik</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-atelier-dark w-100">Simpan ke Master</button>
            </form>
        </div>
    </div>

    <!-- 2. Catat Barang Keluar -->
    <div class="col-md-4">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">2. Barang Keluar</h2>
                <span class="panel-badge">FR-17, FR-18</span>
            </div>
            <form method="POST" action="index.php?page=inventaris_keluar">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Untuk Acara Klien</label>
                    <select name="id_pesanan" class="form-select-atelier" required>
                        <option value="">-- Pilih Jadwal Acara --</option>
                        <?php foreach ($pesananList as $p): ?>
                            <option value="<?= $p['id_pesanan'] ?>">#<?= $p['id_pesanan'] ?> <?= Security::e($p['nama_klien']) ?> (<?= Security::tanggalIndo($p['tanggal_acara']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Pilih Barang</label>
                    <select name="id_barang" class="form-select-atelier" required>
                        <option value="">-- Pilih Barang Tersedia --</option>
                        <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id_barang'] ?>"><?= Security::e($b['kode_barang']) ?> &middot; <?= Security::e($b['nama_barang']) ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Jumlah Unit Keluar</label>
                    <input type="number" name="jumlah" class="form-control-atelier" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-atelier">Catatan Checklist</label>
                    <input type="text" name="catatan" class="form-control-atelier" placeholder="Dibawa tim dekorasi">
                </div>
                <button type="submit" class="btn-atelier-primary w-100">Catat Keluar &amp; Kurangi Stok</button>
            </form>
        </div>
    </div>

    <!-- 3. Pengembalian & Denda -->
    <div class="col-md-4">
        <div class="atelier-panel h-100 mb-0">
            <div class="panel-header">
                <h2 class="panel-title">3. Kembali &amp; Denda</h2>
                <span class="panel-badge">FR-19, FR-20</span>
            </div>
            <form method="POST" action="index.php?page=inventaris_kembali">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Acara Selesai</label>
                    <select name="id_pesanan" class="form-select-atelier" required>
                        <option value="">-- Pilih Acara --</option>
                        <?php foreach ($pesananList as $p): ?>
                            <option value="<?= $p['id_pesanan'] ?>">#<?= $p['id_pesanan'] ?> <?= Security::e($p['nama_klien']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Barang Dikembalikan</label>
                    <select name="id_barang" class="form-select-atelier" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id_barang'] ?>"><?= Security::e($b['kode_barang']) ?> &middot; <?= Security::e($b['nama_barang']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label-atelier">Unit Baik (+Stok)</label>
                        <input type="number" name="jumlah_baik" class="form-control-atelier" min="0" value="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label-atelier">Unit Rusak/Hilang</label>
                        <input type="number" name="jumlah_bermasalah" class="form-control-atelier" min="0" value="0">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-5">
                        <label class="form-label-atelier">Jenis</label>
                        <select name="jenis_masalah" class="form-select-atelier">
                            <option value="Rusak">Rusak</option>
                            <option value="Hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="col-7">
                        <label class="form-label-atelier">Denda / Unit (Rp)</label>
                        <input type="number" name="tarif_denda" class="form-control-atelier font-mono-code" min="0" step="1000" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text" name="catatan" class="form-control-atelier" placeholder="Keterangan kondisi barang">
                </div>
                <button type="submit" class="btn-atelier-dark w-100">Simpan Pengembalian</button>
            </form>
        </div>
    </div>
</div>

<div class="atelier-panel">
    <div class="panel-header">
        <h2 class="panel-title">Stok Barang Inventaris Saat Ini</h2>
        <span class="panel-badge"><?= count($barangList) ?> Item Terdaftar</span>
    </div>
    <table class="table-atelier">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok Tersedia</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($barangList as $b): ?>
            <tr>
                <td class="font-mono-code fw-semibold"><?= Security::e($b['kode_barang']) ?></td>
                <td class="fw-semibold"><?= Security::e($b['nama_barang']) ?></td>
                <td><?= Security::e($b['kategori']) ?></td>
                <td>
                    <span class="pill-status <?= $b['jumlah_stok'] > 2 ? 'pill-sage' : 'pill-crimson' ?>">
                        <?= $b['jumlah_stok'] ?> Unit
                    </span>
                </td>
                <td><?= Security::e($b['kondisi']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Log Sirkulasi Barang</h2>
            </div>
            <table class="table-atelier">
                <thead><tr><th>Waktu</th><th>Barang</th><th>Acara</th><th>Arus</th><th>Jml</th></tr></thead>
                <tbody>
                    <?php foreach ($pergerakanList as $pg): ?>
                    <tr>
                        <td class="font-mono-code" style="font-size:12px;"><?= Security::e($pg['tanggal']) ?></td>
                        <td><?= Security::e($pg['nama_barang']) ?></td>
                        <td><?= Security::e($pg['nama_klien']) ?></td>
                        <td>
                            <span class="pill-status <?= $pg['jenis_pergerakan'] === 'Keluar' ? 'pill-amber' : 'pill-sage' ?>">
                                <?= Security::e($pg['jenis_pergerakan']) ?> (<?= Security::e($pg['kondisi_kembali']) ?>)
                            </span>
                        </td>
                        <td class="font-mono-code fw-semibold"><?= $pg['jumlah'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Daftar Denda Tertaut Pesanan</h2>
            </div>
            <table class="table-atelier">
                <thead><tr><th>Acara Klien</th><th>Barang</th><th>Jenis</th><th>Unit</th><th>Total Denda</th></tr></thead>
                <tbody>
                    <?php if (empty($dendaList)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada catatan denda kerusakan atau kehilangan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($dendaList as $d): ?>
                        <tr>
                            <td><?= Security::e($d['nama_klien']) ?></td>
                            <td><?= Security::e($d['nama_barang']) ?></td>
                            <td><span class="pill-status pill-crimson"><?= Security::e($d['jenis_denda']) ?></span></td>
                            <td class="font-mono-code"><?= $d['jumlah_unit'] ?></td>
                            <td class="tabular-nums fw-bold" style="color: var(--status-crimson-ink);"><?= Security::rupiah($d['nominal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
