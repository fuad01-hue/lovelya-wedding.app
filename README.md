# Lovelya Wedding — Sistem Informasi Manajemen Pemesanan, Transaksi & Inventaris (v2.0)

## Pembaruan Versi 2.0 (Editorial Bridal Atelier UI & Credential Fix)
1. **Sistem Desain Baru (`assets/css/atelier.css`):** Mengganti tampilan standar menjadi antarmuka editorial *Bridal Atelier* dengan palet Silk Ivory (`#FAF7F2`), Deep Botanical Charcoal (`#191F1C`), dan Terracotta (`#9B4631`), dipadukan tipografi `Cormorant Garamond`, `Plus Jakarta Sans`, dan `JetBrains Mono`.
2. **Perbaikan Kredensial Database (`database/lovelya_wedding.sql`):** Hash bcrypt pada seluruh akun demo telah diverifikasi untuk kata sandi **`password123`**.

## Langkah Instalasi Ulang di XAMPP
1. Timpa folder `C:\xampp\htdocs\lovelya-wedding` dengan isi arsip ini.
2. Buka `http://localhost/phpmyadmin`, pilih database `lovelya_wedding`, lalu impor ulang `database/lovelya_wedding.sql` agar tabel `pengguna` terisi hash `password123` yang baru.
3. Buka `http://localhost/lovelya-wedding/` dan klik tombol isi cepat akun demo (`owner`, `admin`, `mua_rina`, atau `dekor_andi`).
