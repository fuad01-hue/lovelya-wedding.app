<?php require __DIR__ . '/../layout/header.php'; ?>
<style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="login-split">
    <!-- Left Editorial Showcase -->
    <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="login-showcase">
        <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="d-flex align-items-center gap-3">
            <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="rail-monogram" style="width:44px;height:44px;font-size:19px;">LW</div>
            <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div>
                <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="rail-brand-title" style="font-size:23px;">Lovelya Wedding</div>
                <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="rail-brand-sub">Wedding Organizer & Bridal Atelier</div>
            </div>
        </div>

        <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div style="max-width: 500px; position: relative; z-index: 2;">
            <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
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

        <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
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
    <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="login-form-pane">
        <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="login-box">
            <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="page-kicker">PORTAL AKSES LOVELYA WEDDING</div>
            <h2 class="font-serif-display" style="font-size: 34px; font-weight: 600; margin-bottom: 6px;">Masuk ke Akun Anda</h2>
            <p style="color: var(--ink-secondary); font-size: 13.5px; margin-bottom: 26px;">
                Gunakan Nama Lengkap (Pelanggan) atau Username Staf untuk melanjutkan.
            </p>

            <form method="POST" action="index.php?page=login" id="loginForm">
                <?= Security::csrfField() ?>
                <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="mb-3">
                    <label class="form-label-atelier" for="usernameInput">Username / Nama Lengkap</label>
                    <input type="text" id="usernameInput" name="username" class="form-control-atelier" required autofocus placeholder="Contoh: Nadia Putri atau admin">
                </div>
                <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="mb-4">
                    <label class="form-label-atelier" for="passwordInput">Kata Sandi</label>
                    <input type="password" id="passwordInput" name="password" class="form-control-atelier" required placeholder="Masukkan kata sandi">
                </div>
                <button type="submit" class="btn-atelier-primary w-100 py-2">Masuk ke Sistem</button>
            </form>

                <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="lw-register-cta">
                    <style id="lovelya-login-v4">
    *, *::before, *::after {
        box-sizing: border-box !important;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100vw !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
        background-color: #faf6f2 !important;
        -webkit-text-size-adjust: 100% !important;
    }

    /* Kontainer split-screen utama */
    body > div:first-of-type {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    /* Panel kiri (brand gelap) */
    body > div:first-of-type > div:first-child {
        position: relative !important;
        overflow: hidden !important;
        min-width: 0 !important;
    }

    /* Panel kanan (area form) */
    body > div:first-of-type > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2.25rem 1.5rem !important;
        background-color: #faf6f2 !important;
        min-width: 0 !important;
    }

    /* Kartu putih berbingkai elegan pembungkus form */
    body > div:first-of-type > div:last-child > div:has(form) {
        background: #ffffff !important;
        border: 1px solid #e7ddd1 !important;
        border-radius: 18px !important;
        padding: 2.25rem 2rem !important;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06) !important;
        width: 100% !important;
        max-width: 430px !important;
        min-width: 0 !important;
    }

    /* Kolom input */
    body form input[type="text"],
    body form input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0.78rem 0.95rem !important;
        border: 1px solid #dcd2c6 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        font-size: 16px !important;
        color: #231c18 !important;
    }

    body form input[type="text"]:focus,
    body form input[type="password"]:focus {
        outline: none !important;
        border-color: #9e472a !important;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13) !important;
    }

    /* Posisi ikon mata di dalam kolom Kata Sandi */
    .lw-pw-wrap {
        position: relative !important;
        width: 100% !important;
        display: block !important;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute !important;
        right: 12px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: transparent !important;
        border: none !important;
        color: #8c8075 !important;
        cursor: pointer !important;
        padding: 4px !important;
        margin: 0 !important;
        width: auto !important;
        height: auto !important;
        box-shadow: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
    }

    .lw-pw-eye:hover {
        color: #231c18 !important;
    }

    /* Tombol Masuk ke Sistem */
    body form button[type="submit"] {
        width: 100% !important;
        padding: 0.84rem 1rem !important;
        background: #9e472a !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22) !important;
    }

    /* Bagian Pelanggan Baru & tombol daftar berbingkai */
    .lw-register-cta {
        margin-top: 1.45rem !important;
        text-align: center !important;
    }

    .lw-register-divider {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        color: #8c8075 !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.9px !important;
        margin-bottom: 0.6rem !important;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "" !important;
        flex: 1 !important;
        height: 1px !important;
        background: #e6ddd2 !important;
    }

    .lw-register-hint {
        margin: 0 0 0.75rem 0 !important;
        font-size: 0.84rem !important;
        color: #6b6057 !important;
        line-height: 1.45 !important;
    }

    .lw-btn-register {
        display: block !important;
        width: 100% !important;
        padding: 0.74rem 1rem !important;
        border: 1.5px solid #9e472a !important;
        border-radius: 11px !important;
        background: #fff9f6 !important;
        color: #9e472a !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        text-align: center !important;
    }

    .lw-btn-register:hover {
        background: #9e472a !important;
        color: #ffffff !important;
    }

    /* =====================================================
       KHUSUS LAYAR HP & TABLET (<= 860px)
       ===================================================== */
    @media (max-width: 860px) {
        body > div:first-of-type {
            flex-direction: column !important;
            grid-template-columns: 1fr !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* Header gelap ringkas di bagian atas */
        body > div:first-of-type > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            height: auto !important;
            padding: 1.4rem 1.2rem !important;
            gap: 0.85rem !important;
        }

        body > div:first-of-type > div:first-child h1,
        body > div:first-of-type > div:first-child h2 {
            font-size: 1.38rem !important;
            line-height: 1.3 !important;
            margin: 0.3rem 0 0.45rem 0 !important;
            word-break: break-word !important;
        }

        body > div:first-of-type > div:first-child p {
            font-size: 0.83rem !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }

        /* Sembunyikan globe & teks footer sponsor di layar HP */
        body > div:first-of-type > div:first-child svg:not(:first-of-type),
        body > div:first-of-type > div:first-child > div:last-child:not(:has(h1)):not(:has(h2)) {
            display: none !important;
        }

        /* Kartu form login di bawah header gelap */
        body > div:first-of-type > div:last-child {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            min-height: auto !important;
            padding: 1.1rem 0.95rem 2.25rem 0.95rem !important;
        }

        body > div:first-of-type > div:last-child > div:has(form) {
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem 1.15rem !important;
            border-radius: 15px !important;
        }

        body > div:first-of-type > div:last-child h1,
        body > div:first-of-type > div:last-child h2 {
            font-size: 1.42rem !important;
            line-height: 1.25 !important;
        }
    }
</style>

<script id="lovelya-login-js-v4">
(function () {
    // Pastikan meta viewport selalu ada di <head> halaman mana pun
    if (!document.querySelector('meta[name="viewport"]')) {
        var meta = document.createElement("meta");
        meta.name = "viewport";
        meta.content = "width=device-width, initial-scale=1.0, maximum-scale=5.0";
        document.head.appendChild(meta);
    }

    function initLoginEye() {
        var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

        var pwInput = document.querySelector('form input[type="password"]');
        if (pwInput && !pwInput.parentElement.classList.contains("lw-pw-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "lw-pw-wrap";
            pwInput.parentNode.insertBefore(wrap, pwInput);
            wrap.appendChild(pwInput);

            var toggle = document.createElement("button");
            toggle.type = "button";
            toggle.className = "lw-pw-eye";
            toggle.setAttribute("aria-label", "Tampilkan kata sandi");
            toggle.innerHTML = eyeOpen;

            toggle.addEventListener("click", function () {
                var isHidden = pwInput.type === "password";
                pwInput.type = isHidden ? "text" : "password";
                toggle.innerHTML = isHidden ? eyeOff : eyeOpen;
            });

            wrap.appendChild(toggle);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLoginEye);
    } else {
        initLoginEye();
    }
})();
</script>
<div class="lw-register-divider"><span>Pelanggan Baru?</span></div>
                    <p class="lw-register-hint">Belum punya akun untuk memesan paket pernikahan?</p>
                    <a href="register.php" class="lw-btn-register">Daftar Akun Pelanggan Baru &rarr;</a>
                </div>

                </div>
    </div>
</div>
<script>

</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>


