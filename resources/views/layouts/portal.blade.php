<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f1c1a">
    <meta name="description" content="@yield('description', 'Portal layanan pasien RS Sehat Sentosa — jadwal, antrean, dan farmasi dalam satu tempat.')">
    <title>@yield('title', 'Portal') · RS Sehat Sentosa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- SVG Icon Library --}}
<svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:none">
    <symbol id="ic-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 12L12 3l9 9"/><path d="M5 10v9a1 1 0 0 0 1 1h4v-5h4v5h4a1 1 0 0 0 1-1v-9"/>
    </symbol>
    <symbol id="ic-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
    </symbol>
    <symbol id="ic-queue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 6h16M4 12h10M4 18h7"/>
    </symbol>
    <symbol id="ic-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8A8.5 8.5 0 0 1 12 20a8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7A8.4 8.4 0 0 1 4 11.5 8.5 8.5 0 0 1 12 3a8.5 8.5 0 0 1 8.5 8.5z"/>
    </symbol>
    <symbol id="ic-pill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="m10.5 20.5 10-10a4.95 4.95 0 0 0-7-7l-10 10a4.95 4.95 0 0 0 7 7Z"/><path d="m8.5 8.5 7 7"/>
    </symbol>
    <symbol id="ic-card" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>
    </symbol>
    <symbol id="ic-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
    </symbol>
    <symbol id="ic-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
    </symbol>
    <symbol id="ic-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
    </symbol>
    <symbol id="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14m-6-6 6 6-6 6"/>
    </symbol>
    <symbol id="ic-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"/>
    </symbol>
    <symbol id="ic-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
    </symbol>
    <symbol id="ic-warn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
    </symbol>
    <symbol id="ic-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
    </symbol>
    <symbol id="ic-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><polyline points="9 12 11 14 15 10"/>
    </symbol>
    <symbol id="ic-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
    </symbol>
    <symbol id="ic-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
    </symbol>
    <symbol id="ic-staff" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
    </symbol>
    <symbol id="ic-cross" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 3h6v6h6v6h-6v6H9v-6H3v-6h6z"/>
    </symbol>
</svg>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
    {{-- ─── SIDEBAR ─── --}}
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
        <div class="sidebar-header">
            <a class="brand" href="{{ route('home') }}" aria-label="RS Sehat Sentosa — beranda">
                <div class="brand-mark">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 3h6v6h6v6h-6v6H9v-6H3v-6h6z"/>
                    </svg>
                </div>
                <div class="brand-copy">
                    <span class="brand-name">Sehat<span>Sentosa</span></span>
                    <span class="brand-sub">{{ auth()->user()->isPatient() ? 'Portal Pasien' : 'Portal Petugas' }}</span>
                </div>
            </a>
        </div>

        <div class="sidebar-section">
            <span class="sidebar-label">{{ auth()->user()->isPatient() ? 'Layanan Pasien' : 'Panel Petugas' }}</span>
            <nav>
                @if (auth()->user()->isPatient())
                <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                   href="{{ route('home') }}" title="Beranda">
                    <span class="nav-icon"><svg><use href="#ic-home"/></svg></span>
                    <span class="nav-label">Beranda</span>
                </a>
                <a class="nav-link {{ request()->routeIs('appointments.*') ? 'is-active' : '' }}"
                   href="{{ route('appointments.create') }}" title="Janji Temu">
                    <span class="nav-icon"><svg><use href="#ic-calendar"/></svg></span>
                    <span class="nav-label">Janji Temu</span>
                </a>
                <a class="nav-link {{ request()->routeIs('queue.*') ? 'is-active' : '' }}"
                   href="{{ route('queue.create') }}" title="Antrean">
                    <span class="nav-icon"><svg><use href="#ic-queue"/></svg></span>
                    <span class="nav-label">Antrean</span>
                </a>
                <a class="nav-link {{ request()->routeIs('consultations.*') ? 'is-active' : '' }}"
                   href="{{ route('consultations.create') }}" title="Konsultasi">
                    <span class="nav-icon"><svg><use href="#ic-chat"/></svg></span>
                    <span class="nav-label">Konsultasi</span>
                </a>
                <a class="nav-link {{ request()->routeIs('pharmacy*') ? 'is-active' : '' }}"
                   href="{{ route('pharmacy.index') }}" title="Farmasi">
                    <span class="nav-icon"><svg><use href="#ic-pill"/></svg></span>
                    <span class="nav-label">Farmasi</span>
                </a>
                <a class="nav-link {{ request()->routeIs('bpjs.*') ? 'is-active' : '' }}"
                   href="{{ route('bpjs.create') }}" title="BPJS & Asuransi">
                    <span class="nav-icon"><svg><use href="#ic-card"/></svg></span>
                    <span class="nav-label">BPJS & Asuransi</span>
                </a>
                @else
                    @can('manage-appointments')
                    <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.appointments.index') }}" title="Konfirmasi Kunjungan">
                        <span class="nav-icon"><svg><use href="#ic-calendar"/></svg></span>
                        <span class="nav-label">Konfirmasi Kunjungan</span>
                    </a>
                    @endcan
                    @can('manage-pharmacy-orders')
                    <a class="nav-link {{ request()->routeIs('admin.pharmacy-orders.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.pharmacy-orders.index') }}" title="Pesanan Farmasi">
                        <span class="nav-icon"><svg><use href="#ic-pill"/></svg></span>
                        <span class="nav-label">Pesanan Farmasi</span>
                    </a>
                    @endcan
                @endif
            </nav>
        </div>

        <div class="sidebar-section" style="margin-top:8px">
            <span class="sidebar-label">Akun</span>
            <nav>
                <a class="nav-link {{ request()->routeIs('account.*') ? 'is-active' : '' }}"
                   href="{{ route('account.show') }}" title="Profil Saya">
                    <span class="nav-icon"><svg><use href="#ic-user"/></svg></span>
                    <span class="nav-label">Profil Saya</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->role->label() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="sidebar-logout" type="submit" title="Keluar" aria-label="Keluar dari akun">
                        <svg><use href="#ic-logout"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ─── MAIN ─── --}}
    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka menu">
                    <svg><use href="#ic-menu"/></svg>
                </button>
                <div class="breadcrumbs">
                    <span>{{ auth()->user()->isPatient() ? 'Ruang pasien' : 'Ruang petugas' }}</span>
                    <span class="sep">/</span>
                    <strong>@yield('section', 'Beranda')</strong>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-date">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                <span class="topbar-divider"></span>
                <a class="topbar-avatar" href="{{ route('account.show') }}" aria-label="Profil saya">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                </a>
            </div>
        </header>

        <div class="page-wrap">
            @if (session('status'))
                <div class="alert alert-success" role="status">
                    <span class="alert-icon"><svg><use href="#ic-check"/></svg></span>
                    <div class="alert-body">{{ session('status') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span class="alert-icon"><svg><use href="#ic-warn"/></svg></span>
                    <div class="alert-body">{{ session('error') }}</div>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <span class="alert-icon"><svg><use href="#ic-warn"/></svg></span>
                    <div class="alert-body"><strong>Terdapat kesalahan pada formulir</strong>{{ $errors->first() }}</div>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="page-footer">
            <span>© {{ now()->year }} RS Sehat Sentosa · Semua hak dilindungi.</span>
            <span style="color:#ea580c;font-weight:600">⚠ Keadaan darurat? Segera ke IGD atau hubungi 119.</span>
        </footer>
    </div>
</div>

{{-- Mobile Bottom Nav --}}
<nav class="mobile-nav" aria-label="Navigasi cepat">
    <div class="mobile-nav-inner">
        @if (auth()->user()->isPatient())
        <a class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">
            <svg><use href="#ic-home"/></svg><span>Beranda</span>
        </a>
        <a class="mobile-nav-link {{ request()->routeIs('appointments.*') ? 'is-active' : '' }}" href="{{ route('appointments.create') }}">
            <svg><use href="#ic-calendar"/></svg><span>Janji</span>
        </a>
        <a class="mobile-nav-link {{ request()->routeIs('pharmacy*') ? 'is-active' : '' }}" href="{{ route('pharmacy.index') }}">
            <svg><use href="#ic-pill"/></svg><span>Farmasi</span>
        </a>
        <a class="mobile-nav-link {{ request()->routeIs('account.*') ? 'is-active' : '' }}" href="{{ route('account.show') }}">
            <svg><use href="#ic-user"/></svg><span>Profil</span>
        </a>
        @else
            @can('manage-appointments')
            <a class="mobile-nav-link" href="{{ route('admin.appointments.index') }}">
                <svg><use href="#ic-calendar"/></svg><span>Kunjungan</span>
            </a>
            @endcan
            @can('manage-pharmacy-orders')
            <a class="mobile-nav-link" href="{{ route('admin.pharmacy-orders.index') }}">
                <svg><use href="#ic-pill"/></svg><span>Farmasi</span>
            </a>
            @endcan
            <a class="mobile-nav-link" href="{{ route('account.show') }}">
                <svg><use href="#ic-user"/></svg><span>Profil</span>
            </a>
        @endif
    </div>
</nav>

<script>
(function() {
    var btn = document.getElementById('mobileMenuBtn');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    if (!btn || !sidebar || !overlay) return;

    function open() {
        sidebar.classList.add('is-open');
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function close() {
        sidebar.classList.remove('is-open');
        overlay.style.display = '';
        document.body.style.overflow = '';
    }

    btn.addEventListener('click', function() {
        sidebar.classList.contains('is-open') ? close() : open();
    });
    overlay.addEventListener('click', close);
})();
</script>
</body>
</html>
