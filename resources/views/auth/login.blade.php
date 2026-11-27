@extends('layouts.auth')

@section('title', 'Masuk')
@section('description', 'Masuk ke akun pasien RS Sehat Sentosa.')

@section('content')
    <span class="auth-eyebrow">Akses Akun Pasien</span>
    <h1 class="auth-heading">Selamat datang kembali</h1>
    <p class="auth-subtext">Masuk untuk mengakses layanan kesehatan dan riwayat kunjungan Anda.</p>

    <form method="POST" action="{{ route('login.store') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <label for="email">Alamat email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus
                maxlength="255"
                placeholder="nama@email.com"
            >
        </div>

        <div class="auth-field">
            <label for="password">Kata sandi</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                placeholder="Masukkan kata sandi"
            >
        </div>

        <label class="auth-remember">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button class="auth-submit" type="submit">
            Masuk ke akun
            <svg><use href="#ic-arrow"/></svg>
        </button>
    </form>

    <p class="auth-footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Buat akun pasien</a>
    </p>
    <p class="auth-hint">
        Lupa kata sandi? Hubungi petugas RS melalui loket pendaftaran.
    </p>
@endsection
