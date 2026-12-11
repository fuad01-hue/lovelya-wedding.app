<?php
$waCustomerName = trim(
    $_SESSION['nama']
    ?? $_SESSION['nama_lengkap']
    ?? $_SESSION['user']['nama']
    ?? $_SESSION['user']['nama_lengkap']
    ?? $_SESSION['username']
    ?? $_SESSION['user']['username']
    ?? ''
);

$waMessage = $waCustomerName !== ''
    ? "Halo Lovelya Wedding, saya {$waCustomerName} ingin bertanya seputar paket & jadwal acara."
    : "Halo Lovelya Wedding, saya ingin bertanya seputar paket & jadwal acara.";

$waUrl = 'https://wa.me/6285178026366?text=' . rawurlencode($waMessage);
?>
<style>
.lw-wa-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 6px 18px 6px 7px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #f2e4e4;
    box-shadow: 0 6px 20px rgba(28, 33, 29, 0.12);
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.lw-wa-float:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(28, 33, 29, 0.16);
}
.lw-wa-float__icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #25D366;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.lw-wa-float__text {
    color: #1f1916;
    font-weight: 600;
    font-size: 14.5px;
    line-height: 1;
    white-space: nowrap;
}
@media (max-width: 768px) {
    body {
        padding-bottom: 84px;
    }
    .lw-wa-float {
        bottom: 12px;
        right: 12px;
        padding: 4px 12px 4px 5px;
        gap: 8px;
    }
    .lw-wa-float__icon {
        width: 30px;
        height: 30px;
    }
    .lw-wa-float__icon svg {
        width: 16px;
        height: 16px;
    }
    .lw-wa-float__text {
        font-size: 12.5px;
    }
}
</style>
<a href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>"
   class="lw-wa-float"
   target="_blank"
   rel="noopener"
   aria-label="Tanya kami melalui WhatsApp">
    <span class="lw-wa-float__icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.31 20.62C8.76 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM17.46 16.06C17.23 16.71 16.12 17.3 15.58 17.38C15.09 17.45 14.48 17.48 13.81 17.27C13.4 17.14 12.87 16.96 12.19 16.67C9.35 15.44 7.5 12.57 7.36 12.38C7.22 12.19 6.21 10.85 6.21 9.46C6.21 8.07 6.94 7.39 7.2 7.11C7.46 6.83 7.77 6.76 7.96 6.76C8.15 6.76 8.34 6.76 8.5 6.77C8.67 6.78 8.9 6.71 9.13 7.26C9.36 7.82 9.91 9.21 9.98 9.35C10.05 9.49 10.1 9.66 10 9.85C9.91 10.04 9.86 10.16 9.72 10.32C9.58 10.48 9.42 10.68 9.29 10.81C9.15 10.95 9 11.11 9.16 11.39C9.32 11.67 9.88 12.58 10.7 13.31C11.76 14.25 12.65 14.55 12.93 14.69C13.21 14.83 13.38 14.81 13.55 14.62C13.72 14.43 14.27 13.78 14.46 13.5C14.65 13.22 14.84 13.27 15.1 13.36C15.36 13.45 16.75 14.14 17.03 14.28C17.31 14.42 17.5 14.49 17.57 14.61C17.64 14.73 17.64 15.41 17.46 16.06Z"/>
        </svg>
    </span>
    <span class="lw-wa-float__text">Tanya kami</span>
</a>
