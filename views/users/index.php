<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-header">
    <div>
        <div class="page-kicker">Otoritas Eksekutif Owner</div>
        <h1 class="page-title">Manajemen Akun &amp; Hak Akses</h1>
        <p class="page-subtitle">Pengaturan akun staf internal Owner, Admin, dan Tim Lapangan (FR-03).</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Buat Akun Baru</h2>
            </div>
            <form method="POST" action="index.php?page=pengguna_simpan">
                <?= Security::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label-atelier">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control-atelier" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Username Login</label>
                    <input type="text" name="username" class="form-control-atelier font-mono-code" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Kata Sandi</label>
                    <input type="password" name="password" class="form-control-atelier" required>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Peran Sistem (RBAC)</label>
                    <select name="peran" class="form-select-atelier" required>
                        <option value="Admin">Admin</option>
                        <option value="Tim Lapangan">Tim Lapangan</option>
                        <option value="Owner">Owner</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label-atelier">Divisi / Sub-Peran</label>
                    <input type="text" name="sub_peran" class="form-control-atelier" placeholder="MUA / Dekorasi / Administrasi">
                </div>
                <div class="mb-4">
                    <label class="form-label-atelier">Status Akun</label>
                    <select name="status_aktif" class="form-select-atelier">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-atelier-primary w-100">Simpan Akun Pengguna</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="atelier-panel">
            <div class="panel-header">
                <h2 class="panel-title">Daftar Pengguna Terdaftar</h2>
            </div>
            <table class="table-atelier">
                <thead><tr><th>Nama Lengkap</th><th>Username</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= Security::e($u['nama_lengkap']) ?></td>
                        <td class="font-mono-code"><?= Security::e($u['username']) ?></td>
                        <td><?= Security::e($u['peran']) ?> <?= $u['sub_peran'] ? '&middot; ' . Security::e($u['sub_peran']) : '' ?></td>
                        <td>
                            <span class="pill-status <?= $u['status_aktif'] ? 'pill-sage' : 'pill-stone' ?>">
                                <?= $u['status_aktif'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="index.php?page=pengguna_toggle" class="d-inline">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                                <button type="submit" class="btn-atelier-outline">Ubah Status</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
