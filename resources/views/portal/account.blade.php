@extends('layouts.portal')

@section('title', 'Profil Saya')
@section('section', 'Profil Saya')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Pengaturan Akun</span>
        <h1>Profil pasien</h1>
        <p>Informasi akun yang digunakan untuk permohonan layanan RS Sehat Sentosa.</p>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-secondary" type="submit">
            <svg style="width:14px;height:14px"><use href="#ic-logout"/></svg>
            Keluar dari akun
        </button>
    </form>
</section>

<div class="card profile-card" style="max-width:720px">
    <div class="profile-header">
        <div class="profile-avatar-lg">
            {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
        </div>
        <div class="profile-info">
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
            <div style="margin-top:8px">
                <span class="profile-role">
                    <svg style="width:12px;height:12px"><use href="#ic-shield"/></svg>
                    {{ $user->role->label() }}
                </span>
            </div>
        </div>
    </div>

    <div class="profile-details">
        <div class="profile-detail">
            <div class="profile-detail-label">Nama lengkap</div>
            <div class="profile-detail-value">{{ $user->name }}</div>
        </div>
        <div class="profile-detail">
            <div class="profile-detail-label">Alamat email</div>
            <div class="profile-detail-value">{{ $user->email }}</div>
        </div>
        <div class="profile-detail">
            <div class="profile-detail-label">Nomor telepon</div>
            <div class="profile-detail-value">{{ $user->phone }}</div>
        </div>
        <div class="profile-detail">
            <div class="profile-detail-label">Terdaftar sejak</div>
            <div class="profile-detail-value">{{ $user->created_at->format('d F Y') }}</div>
        </div>
        <div class="profile-detail" style="grid-column:1/-1;border-bottom:0">
            <div class="profile-detail-label">Status privasi</div>
            <div style="margin-top:6px">
                <span class="badge badge-confirmed">
                    <svg style="width:12px;height:12px"><use href="#ic-shield"/></svg>
                    Data profil tersimpan terenkripsi
                </span>
            </div>
        </div>
    </div>

    <div style="padding:20px 24px;border-top:1px solid var(--border)">
        <div class="alert alert-info" style="margin-bottom:0">
            <span class="alert-icon"><svg><use href="#ic-info"/></svg></span>
            <div class="alert-body">
                <strong>Perubahan data akun</strong>
                Untuk memperbarui nama, nomor telepon, atau email, hubungi petugas melalui kanal resmi rumah sakit. Pembaruan profil mandiri belum tersedia.
            </div>
        </div>
    </div>
</div>

@endsection
