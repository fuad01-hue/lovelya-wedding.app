<?php
/**
 * Konfigurasi Kontak Resmi Lovelya Wedding
 * Ubah nilai di bawah ini sesuai akun WhatsApp Admin & Instagram resmi.
 */
class AppConfig {
    // Format internasional tanpa '+' atau spasi, contoh: 6281234567890
    public const WHATSAPP_ADMIN = '6285178026366';
    public const WHATSAPP_DISPLAY = '+62 851-7802-6366';

    // Username Instagram tanpa '@'
    public const INSTAGRAM_HANDLE = 'lovelya_rias_pengantin';
    public const INSTAGRAM_URL = 'https://www.instagram.com/lovelya_rias_pengantin?knvt=MTFka2thYXk5dGt6NQ==';

    public static function whatsappUrl(string $message = ''): string {
        $base = 'https://wa.me/' . self::WHATSAPP_ADMIN;
        if ($message !== '') {
            return $base . '?text=' . rawurlencode($message);
        }
        return $base;
    }
}
