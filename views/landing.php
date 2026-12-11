<?php
$services = [
    [
        'kategori' => 'Pelaminan',
        'nama' => 'Pelaminan Sedang (Ukuran 5 Meter)',
        'harga' => 'Rp 10.000.000',
        'deskripsi' => 'Dekorasi pelaminan ukuran 5 meter dengan tata bunga dan pencahayaan rapi untuk gedung maupun rumah.',
        'foto' => '',
    ],
    [
        'kategori' => 'Pelaminan',
        'nama' => 'Pelaminan Tinggi',
        'harga' => 'Rp 25.000.000 – Rp 30.000.000',
        'deskripsi' => 'Pelaminan megah berstruktur tinggi dengan detail dekorasi eksklusif untuk resepsi skala besar.',
        'foto' => '',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Wedding',
        'harga' => 'Rp 3.500.000',
        'deskripsi' => 'Tata rias dan busana pengantin lengkap untuk hari resepsi dengan sentuhan adat maupun modern.',
        'foto' => 'assets/img/pengantin-minang.jpg',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Unduh Mantu',
        'harga' => 'Rp 3.000.000',
        'deskripsi' => 'Paket rias dan busana pengantin untuk acara ngunduh mantu yang tetap anggun dan tahan lama.',
        'foto' => '',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Akad Nikah',
        'harga' => 'Rp 2.000.000',
        'deskripsi' => 'Rias pengantin khusus prosesi akad nikah yang lembut, rapi, dan nyaman sepanjang acara.',
        'foto' => 'assets/img/pengantin-jawa.jpg',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Makeup Wisuda',
        'harga' => 'Rp 300.000',
        'deskripsi' => 'Makeup wisuda natural hingga glam ringan yang tahan lama untuk momen kelulusan.',
        'foto' => '',
    ],
    [
        'kategori' => 'Dekorasi Tambahan',
        'nama' => 'Dekor Photobooth Wedding & Tunangan',
        'harga' => 'Rp 1.000.000',
        'deskripsi' => 'Area photobooth tematik untuk tamu undangan di acara pernikahan maupun pertunangan.',
        'foto' => '',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=15">
    <link rel="shortcut icon" href="assets/img/logo.svg?v=15">
    <link rel="apple-touch-icon" href="assets/img/logo.svg?v=15">
    <title>Lovelya Wedding — Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #faf6f2;
            --bg-surface: #ffffff;
            --ink-dark: #1c211d;
            --ink-muted: #5a554f;
            --terracotta: #9e472a;
            --terracotta-dark: #843920;
            --gold: #d6ae66;
            --border-soft: #eadfd5;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
        }
        body {
            margin: 0;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-cream);
            color: var(--ink-dark);
            line-height: 1.6;
        }
        a {
            color: inherit;
        }
        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(250, 246, 242, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e7ddd1;
        }
        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 72px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            color: var(--ink-dark);
            white-space: nowrap;
        }
        .brand img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--gold);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-dark);
            transition: color 0.2s ease;
        }
        .nav-links a:hover {
            color: var(--terracotta);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .nav-actions .btn {
            white-space: nowrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .btn-outline {
            background: transparent;
            border-color: var(--ink-dark);
            color: var(--ink-dark);
        }
        .btn-outline:hover {
            background: var(--ink-dark);
            color: #ffffff;
        }
        .btn-primary {
            background: var(--terracotta);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: var(--terracotta-dark);
        }
        .btn-gold {
            background: var(--gold);
            color: var(--ink-dark);
        }
        .btn-gold:hover {
            filter: brightness(0.95);
        }

        /* Hero */
        .hero {
            padding: 56px 0 64px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: center;
        }
        .hero-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(214, 174, 102, 0.2);
            border: 1px solid var(--gold);
            color: var(--ink-dark);
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .hero h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(34px, 4.5vw, 54px);
            line-height: 1.12;
            margin: 0 0 16px;
            color: var(--ink-dark);
        }
        .hero p {
            font-size: 16px;
            color: var(--ink-muted);
            margin: 0 0 28px;
            max-width: 540px;
        }
        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .hero-frame {
            position: relative;
            padding: 12px;
            background: var(--bg-surface);
            border-radius: 24px;
            border: 2px solid var(--gold);
            box-shadow: 0 20px 44px rgba(28, 33, 29, 0.12);
        }
        .hero-frame img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center top;
            border-radius: 16px;
        }

        /* Section Common */
        .section {
            padding: 64px 0;
        }
        .section-alt {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
        }
        .section-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 36px;
        }
        .section-header h2 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(28px, 3.5vw, 40px);
            margin: 0 0 10px;
            color: var(--ink-dark);
        }
        .section-header p {
            margin: 0;
            color: var(--ink-muted);
            font-size: 15px;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .filter-btn {
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: var(--bg-surface);
            color: var(--ink-dark);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-btn.active,
        .filter-btn:hover {
            background: var(--terracotta);
            border-color: var(--terracotta);
            color: #ffffff;
        }

        /* Service Cards */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .service-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px rgba(28, 33, 29, 0.05);
        }
        .service-card.is-hidden {
            display: none;
        }
        .service-thumb {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center top;
            display: block;
        }
        .service-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .service-cat {
            display: inline-block;
            align-self: flex-start;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--terracotta);
            background: rgba(158, 71, 42, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .service-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 6px;
            color: var(--ink-dark);
        }
        .service-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--terracotta);
            margin-bottom: 10px;
        }
        .service-desc {
            font-size: 14px;
            color: var(--ink-muted);
            margin: 0 0 18px;
            flex: 1;
        }
        .service-actions {
            display: flex;
            gap: 8px;
        }
        .service-actions .btn {
            flex: 1;
            padding: 9px 12px;
            font-size: 13px;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }
        .gallery-card {
            background: var(--bg-cream);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            overflow: hidden;
        }
        .gallery-card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center top;
            display: block;
        }
        .gallery-caption {
            padding: 16px 20px;
        }
        .gallery-caption h3 {
            margin: 0 0 4px;
            font-size: 17px;
        }
        .gallery-caption p {
            margin: 0;
            font-size: 14px;
            color: var(--ink-muted);
        }
        .gallery-cta {
            text-align: center;
            margin-top: 28px;
        }

        /* Steps */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .step-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 24px;
        }
        .step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--ink-dark);
            color: var(--gold);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .step-card h3 {
            margin: 0 0 8px;
            font-size: 17px;
        }
        .step-card p {
            margin: 0;
            font-size: 14px;
            color: var(--ink-muted);
        }

        /* Footer */
        .footer {
            background: var(--ink-dark);
            color: #f5efe8;
            padding: 44px 0 2.75rem;
        }
        .footer-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 24px;
            align-items: center;
        }
        .footer h3 {
            margin: 0 0 6px;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 26px;
            color: var(--gold);
        }
        .footer p {
            margin: 0;
            color: #d6cec4;
            font-size: 14px;
        }
        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 14px;
        }
        .footer-links a {
            color: #ffffff;
            text-decoration: none;
            border-bottom: 1px solid rgba(214, 174, 102, 0.45);
            padding-bottom: 2px;
        }
        .footer-copy {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 13px;
            color: #b7afa5;
        }

        @media (max-width: 960px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .navbar-inner {
                min-height: auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem;
                padding: 0.65rem 0.9rem;
            }
            .brand {
                gap: 0.45rem;
                font-size: 0.98rem;
                white-space: nowrap;
            }
            .brand img {
                width: 36px;
                height: 36px;
            }
            .nav-actions {
                gap: 0.35rem;
                flex-shrink: 0;
            }
            .nav-actions .btn {
                white-space: nowrap !important;
                padding: 0.42rem 0.72rem;
                font-size: 0.78rem;
                border-radius: 999px;
                gap: 0.35rem;
            }
            .hero {
                padding: 1.35rem 1rem 1.75rem 1rem;
            }
            .hero .container {
                padding: 0;
            }
            .hero-badge {
                font-size: 0.66rem;
                padding: 0.35rem 0.75rem;
                margin-bottom: 12px;
            }
            .hero h1 {
                font-size: 1.65rem;
                line-height: 1.25;
            }
            .hero-frame {
                padding: 6px;
            }
            .hero-frame img {
                width: 100%;
                aspect-ratio: 4 / 3;
                object-fit: cover;
                object-position: center 15%;
            }
            .section {
                padding: 44px 0;
            }
            .filter-tabs {
                justify-content: flex-start;
                flex-wrap: nowrap;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 4px;
            }
            .filter-tabs::-webkit-scrollbar {
                display: none;
            }
            .filter-btn {
                white-space: nowrap;
                flex-shrink: 0;
            }
            .services-grid,
            .gallery-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }
            .footer {
                padding-bottom: 4.5rem;
            }
        }
        @media (max-width: 480px) {
            .hero-cta {
                display: grid;
                grid-template-columns: 1fr;
                gap: 0.6rem;
                width: 100%;
            }
            .hero-cta .btn {
                width: 100%;
            }
        }
        @media (max-width: 420px) {
            .brand {
                font-size: 0.92rem;
            }
            .nav-actions .btn {
                padding: 0.38rem 0.62rem;
                font-size: 0.74rem;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="brand">
                <img src="assets/img/logo.svg" alt="Logo Lovelya Wedding">
                <span>Lovelya Wedding</span>
            </a>
            <ul class="nav-links">
                <li><a href="#layanan">Layanan &amp; Harga</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#alur">Alur Booking</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
            <div class="nav-actions">
                <a href="index.php?page=login" class="btn btn-outline">Masuk</a>
                <a href="register.php" class="btn btn-primary">Daftar Akun</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <h1>Wujudkan Hari Bahagia yang Anggun &amp; Tertata</h1>
                    <p>Lovelya Wedding melayani Wedding Organizer, Rias Pengantin adat maupun modern, serta Dekorasi Pelaminan dengan jadwal terkelola dan harga transparan.</p>
                    <div class="hero-cta">
                        <a href="#layanan" class="btn btn-primary">Lihat Paket &amp; Harga</a>
                        <a href="register.php" class="btn btn-gold">Booking Sekarang</a>
                    </div>
                </div>
                <div class="hero-frame">
                    <img src="assets/img/pengantin-minang.jpg" alt="Rias Pengantin Adat Minang Lovelya Wedding">
                </div>
            </div>
        </section>

        <section id="layanan" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <h2>Katalog Layanan &amp; Harga Resmi</h2>
                    <p>Pilih paket pelaminan, rias pengantin, atau dekorasi tambahan sesuai kebutuhan acara Anda.</p>
                </div>

                <div class="filter-tabs" role="tablist" aria-label="Filter kategori layanan">
                    <button type="button" class="filter-btn active" data-filter="Semua">Semua</button>
                    <button type="button" class="filter-btn" data-filter="Pelaminan">Pelaminan</button>
                    <button type="button" class="filter-btn" data-filter="Rias &amp; Makeup">Rias &amp; Makeup</button>
                    <button type="button" class="filter-btn" data-filter="Dekorasi Tambahan">Dekorasi Tambahan</button>
                </div>

                <div class="services-grid">
                    <?php foreach ($services as $item): ?>
                        <article class="service-card" data-category="<?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php if ($item['foto'] !== ''): ?>
                                <img class="service-thumb" src="<?= htmlspecialchars($item['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php endif; ?>
                            <div class="service-body">
                                <span class="service-cat"><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                                <h3 class="service-title"><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <div class="service-price"><?= htmlspecialchars($item['harga'], ENT_QUOTES, 'UTF-8') ?></div>
                                <p class="service-desc"><?= htmlspecialchars($item['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                                <div class="service-actions">
                                    <a href="index.php?page=login" class="btn btn-primary">Pesan Layanan</a>
                                    <a href="https://wa.me/6285178026366?text=<?= rawurlencode('Halo Lovelya Wedding, saya ingin bertanya tentang ' . $item['nama'] . '.') ?>" class="btn btn-outline" target="_blank" rel="noopener">Tanya WA</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="galeri" class="section">
            <div class="container">
                <div class="section-header">
                    <h2>Galeri Portofolio Rias &amp; Busana</h2>
                    <p>Cuplikan hasil rias dan busana pengantin adat oleh tim Lovelya Wedding.</p>
                </div>

                <div class="gallery-grid">
                    <div class="gallery-card">
                        <img src="assets/img/pengantin-minang.jpg" alt="Portofolio Rias Pengantin Adat Minang">
                        <div class="gallery-caption">
                            <h3>Adat Minang — Rias Wedding</h3>
                            <p>Busana dan suntiang adat Minang dengan tata rias pengantin yang tegas dan elegan.</p>
                        </div>
                    </div>
                    <div class="gallery-card">
                        <img src="assets/img/pengantin-jawa.jpg" alt="Portofolio Rias Pengantin Adat Jawa">
                        <div class="gallery-caption">
                            <h3>Adat Jawa — Rias Akad Nikah</h3>
                            <p>Rias pengantin adat Jawa yang lembut dan sakral untuk prosesi akad nikah.</p>
                        </div>
                    </div>
                </div>

                <div class="gallery-cta">
                    <a href="https://instagram.com/lovelya_rias_pengantin" target="_blank" rel="noopener" class="btn btn-outline">Lihat Portofolio di Instagram @lovelya_rias_pengantin</a>
                </div>
            </div>
        </section>

        <section id="alur" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <h2>Alur Pemesanan Singkat</h2>
                    <p>Tiga langkah mudah untuk mengunci jadwal acara Anda bersama Lovelya Wedding.</p>
                </div>
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h3>Daftar / Masuk Akun</h3>
                        <p>Buat akun pelanggan baru atau masuk ke akun Anda untuk mulai memesan layanan.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h3>Pilih Paket &amp; Cek Tanggal</h3>
                        <p>Tentukan paket pelaminan atau rias yang diinginkan lalu periksa ketersediaan tanggal acara.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h3>Konfirmasi &amp; Kunci Jadwal</h3>
                        <p>Kirim pesanan dan lakukan konfirmasi agar jadwal acara Anda resmi terkunci di sistem.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>Lovelya Wedding</h3>
                    <p>Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</p>
                </div>
                <div class="footer-links">
                    <a href="https://wa.me/6285178026366" target="_blank" rel="noopener">WhatsApp: +62 851-7802-6366</a>
                    <a href="https://instagram.com/lovelya_rias_pengantin" target="_blank" rel="noopener">Instagram: @lovelya_rias_pengantin</a>
                </div>
            </div>
            <div class="footer-copy">
                &copy; <?= date('Y') ?> Lovelya Wedding. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var buttons = document.querySelectorAll('.filter-btn');
            var cards = document.querySelectorAll('.service-card');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.getAttribute('data-filter');
                    buttons.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    cards.forEach(function (card) {
                        var cat = card.getAttribute('data-category');
                        if (filter === 'Semua' || cat === filter) {
                            card.classList.remove('is-hidden');
                        } else {
                            card.classList.add('is-hidden');
                        }
                    });
                });
            });
        })();
    </script>

    <?php require __DIR__ . '/layout/whatsapp_float.php'; ?>
</body>
</html>
