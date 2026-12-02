<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="login-split">
    <!-- Left Editorial Showcase -->
    <div class="login-showcase">
        <div class="d-flex align-items-center gap-3">
            <div class="rail-monogram" style="width:44px;height:44px;font-size:19px;">LW</div>
            <div>
                <div class="rail-brand-title" style="font-size:23px;">Lovelya Wedding</div>
                <div class="rail-brand-sub">Wedding Organizer & Bridal Atelier</div>
            </div>
        </div>

        <div style="max-width: 500px; position: relative; z-index: 2;">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.16em; color: #D8B47C; margin-bottom: 14px;">
                Sistem Informasi Manajemen Terpadu
            </div>
            <h1 class="font-serif-display" style="font-size: 46px; font-weight: 600; line-height: 1.12; color: #FAF6EE; margin-bottom: 18px;">
                Presisi jadwal, kejelasan transaksi, dan kendali penuh inventaris acara.
            </h1>
            <p style="color: #B9B3A8; font-size: 14.5px; line-height: 1.65; margin-bottom: 0;">
                Dirancang khusus untuk operasional internal Lovelya Wedding—menghubungkan Admin, Tim MUA &amp; Dekorasi, serta laporan eksekutif Owner dalam satu alur kerja tanpa bentrok.
            </p>
        </div>

        <div style="font-size: 12px; color: #8B857B; border-top: 1px solid rgba(255,255,255,0.09); padding-top: 16px;">
            Sponsor Proyek: Bapak Zulfikar &middot; Arsitektur 3 Lapis (PHP PDO &amp; MySQL)
        </div>

        <!-- Subtle Architectural Botanical Line Motif -->
        <svg class="login-showcase-art" viewBox="0 0 200 200" fill="none" stroke="#E5C185" stroke-width="1">
            <circle cx="100" cy="100" r="88"/>
            <circle cx="100" cy="100" r="68"/>
            <path d="M100 12 C125 55, 125 145, 100 188"/>
            <path d="M100 12 C75 55, 75 145, 100 188"/>
            <path d="M12 100 C55 75, 145 75, 188 100"/>
            <path d="M12 100 C55 125, 145 125, 188 100"/>
        </svg>
    </div>

    <!-- Right Clean Authentication Form -->
    <div class="login-form-pane">
        <div class="login-box">
            <div class="page-kicker">Otorisasi Staf Internal</div>
            <h2 class="font-serif-display" style="font-size: 34px; font-weight: 600; margin-bottom: 6px;">Masuk ke Workspace</h2>
            <p style="color: var(--ink-secondary); font-size: 13.5px; margin-bottom: 26px;">
                Gunakan kredensial akun Anda sesuai peran (Owner, Admin, atau Tim Lapangan).
            </p>

            <form method="POST" action="index.php?page=login" id="loginForm">
                <?= Security::csrfField() ?>
                <div class="mb-3">
                    <label class="form-label-atelier" for="usernameInput">Username</label>
                    <input type="text" id="usernameInput" name="username" class="form-control-atelier" required autofocus placeholder="Contoh: admin">
                </div>
                <div class="mb-4">
                    <label class="form-label-atelier" for="passwordInput">Kata Sandi</label>
                    <input type="password" id="passwordInput" name="password" class="form-control-atelier" required placeholder="Masukkan kata sandi">
                </div>
                <button type="submit" class="btn-atelier-primary w-100 py-2">Masuk ke Sistem</button>
            </form>

            <div class="mt-4 pt-3" style="border-top: 1px solid var(--border-hairline);">
                <div style="font-size: 11.5px; font-weight: 600; color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
                    Isi Cepat Akun Demo (Sandi: <code class="font-mono-code">password123</code>)
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="demo-pill-btn" onclick="fillDemo('owner')">Owner (Zulfikar)</button>
                    <button type="button" class="demo-pill-btn" onclick="fillDemo('admin')">Admin</button>
                    <button type="button" class="demo-pill-btn" onclick="fillDemo('mua_rina')">MUA (Rina)</button>
                    <button type="button" class="demo-pill-btn" onclick="fillDemo('dekor_andi')">Dekorasi (Andi)</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function fillDemo(user) {
    document.getElementById('usernameInput').value = user;
    document.getElementById('passwordInput').value = 'password123';
}
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>
