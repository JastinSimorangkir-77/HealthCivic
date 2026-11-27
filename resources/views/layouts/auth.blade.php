<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a3330">
    <meta name="description" content="@yield('description', 'Akses portal layanan pasien RS Sehat Sentosa.')">
    <title>@yield('title') · RS Sehat Sentosa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:none">
    <symbol id="ic-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"/>
    </symbol>
    <symbol id="ic-warn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
    </symbol>
    <symbol id="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14m-6-6 6 6-6 6"/>
    </symbol>
    <symbol id="ic-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
        <polyline points="9 12 11 14 15 10"/>
    </symbol>
    <symbol id="ic-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
    </symbol>
    <symbol id="ic-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
    </symbol>
</svg>

<main class="auth-root">
    {{-- Story / Left Panel --}}
    <section class="auth-story">
        <span class="auth-deco-circle auth-deco-1"></span>
        <span class="auth-deco-circle auth-deco-2"></span>
        <span class="auth-deco-circle auth-deco-3"></span>
        <span class="auth-deco-cross">+</span>

        <div class="auth-story-brand">
            <div class="auth-story-brand-mark">+</div>
            <div>
                <div class="auth-story-brand-name">Sehat<span>Sentosa</span></div>
                <span class="auth-story-brand-sub">Rumah Sakit</span>
            </div>
        </div>

        <div class="auth-story-body">
            <span class="auth-story-kicker">Pusat Layanan Pasien</span>
            <h1 class="auth-story-title">
                Kesehatan Anda,<br>
                <em>dalam kendali Anda.</em>
            </h1>
            <p class="auth-story-desc">
                Kelola kunjungan, pantau permohonan, dan akses layanan farmasi RS Sehat Sentosa — kapan saja, dari mana saja.
            </p>
            <div class="auth-benefits">
                <div class="auth-benefit">
                    <span class="auth-benefit-check">
                        <svg><use href="#ic-shield"/></svg>
                    </span>
                    <span>Data pribadi tersimpan terenkripsi</span>
                </div>
                <div class="auth-benefit">
                    <span class="auth-benefit-check">
                        <svg><use href="#ic-clock"/></svg>
                    </span>
                    <span>Akses layanan 24 jam melalui portal</span>
                </div>
                <div class="auth-benefit">
                    <span class="auth-benefit-check">
                        <svg><use href="#ic-check"/></svg>
                    </span>
                    <span>Satu akun untuk seluruh layanan pasien</span>
                </div>
            </div>
        </div>

        <div class="auth-story-footer">RS SEHAT SENTOSA · LAYANAN KESEHATAN TERPERCAYA</div>
    </section>

    {{-- Form / Right Panel --}}
    <section class="auth-panel">
        <div class="auth-inner">
            <div class="auth-logo">
                <div class="auth-logo-mark">+</div>
                <span class="auth-logo-name">Sehat<span>Sentosa</span></span>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" role="alert" style="margin-bottom:20px">
                    <span class="alert-icon"><svg><use href="#ic-warn"/></svg></span>
                    <div class="alert-body">{{ $errors->first() }}</div>
                </div>
            @endif
            @if (session('status'))
                <div class="alert alert-success" role="status" style="margin-bottom:20px">
                    <span class="alert-icon"><svg><use href="#ic-check"/></svg></span>
                    <div class="alert-body">{{ session('status') }}</div>
                </div>
            @endif

            @yield('content')

            <p class="auth-hint" style="margin-top:24px">
                Dengan melanjutkan, Anda menyetujui kebijakan privasi dan syarat penggunaan layanan RS Sehat Sentosa.
            </p>
        </div>
    </section>
</main>

</body>
</html>
