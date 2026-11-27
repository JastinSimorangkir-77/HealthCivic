@extends('layouts.auth')

@section('title', 'Buat Akun Pasien')
@section('description', 'Daftarkan akun pasien RS Sehat Sentosa untuk mengakses seluruh layanan.')

@section('content')
    <span class="auth-eyebrow">Registrasi Pasien</span>
    <h1 class="auth-heading">Buat akun pasien</h1>
    <p class="auth-subtext">Daftarkan akun untuk menyimpan riwayat kunjungan dan permohonan layanan secara aman.</p>

    <form method="POST" action="{{ route('register.store') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <label for="reg-name">Nama lengkap</label>
            <input
                type="text"
                id="reg-name"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
                required
                autofocus
                maxlength="120"
                placeholder="Sesuai kartu identitas (KTP/KK)"
            >
        </div>

        <div class="auth-field">
            <label for="reg-email">Alamat email</label>
            <input
                type="email"
                id="reg-email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                maxlength="255"
                placeholder="nama@email.com"
            >
        </div>

        <div class="auth-field">
            <label for="reg-phone">Nomor telepon</label>
            <input
                type="tel"
                id="reg-phone"
                name="phone"
                value="{{ old('phone') }}"
                autocomplete="tel"
                required
                maxlength="25"
                placeholder="Contoh: 0812 3456 7890"
            >
        </div>

        <div class="auth-field">
            <label for="reg-password">Kata sandi</label>
            <input
                type="password"
                id="reg-password"
                name="password"
                autocomplete="new-password"
                required
                minlength="12"
                placeholder="Minimal 12 karakter, kombinasi huruf & angka"
            >
        </div>

        <div class="auth-field">
            <label for="reg-password-confirm">Konfirmasi kata sandi</label>
            <input
                type="password"
                id="reg-password-confirm"
                name="password_confirmation"
                autocomplete="new-password"
                required
                minlength="12"
                placeholder="Ketik ulang kata sandi"
            >
        </div>

        <label class="auth-remember" style="align-items:flex-start;gap:10px">
            <input type="checkbox" name="privacy_consent" value="1" required style="margin-top:2px;flex-shrink:0">
            <span style="font-size:12px;line-height:1.6;color:var(--slate-600)">
                Saya menyetujui pemrosesan data pribadi untuk menggunakan layanan RS Sehat Sentosa. Data disimpan secara terenkripsi.
            </span>
        </label>

        <button class="auth-submit" type="submit">
            Buat akun dengan aman
            <svg><use href="#ic-arrow"/></svg>
        </button>
    </form>

    <p class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
    <p class="auth-hint">
        Nomor telepon dan data profil tersimpan terenkripsi dan tidak dibagikan ke pihak ketiga.
    </p>
@endsection
