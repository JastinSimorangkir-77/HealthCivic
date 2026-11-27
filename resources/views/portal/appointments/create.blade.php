@extends('layouts.portal')

@section('title', $service['title'])
@section('section', $service['title'])

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Layanan Pasien</span>
        <h1>{{ $service['title'] }}</h1>
        <p>{{ $service['description'] }}</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('home') }}">
        <svg style="width:14px;height:14px;transform:rotate(180deg)"><use href="#ic-arrow"/></svg>
        Kembali ke beranda
    </a>
</section>

<div class="alert alert-info" role="note">
    <span class="alert-icon"><svg><use href="#ic-info"/></svg></span>
    <div class="alert-body">
        <strong>Perhatian penting</strong>
        Kode yang diterbitkan adalah referensi permohonan, bukan konfirmasi jadwal resmi atau nomor antrean. Jangan gunakan formulir ini untuk kondisi darurat — segera ke IGD.
    </div>
</div>

<div class="form-card" style="max-width:760px">
    <div class="form-card-header">
        <div class="form-card-icon">
            <svg><use href="#ic-calendar"/></svg>
        </div>
        <div>
            <div class="form-card-title">Detail permohonan {{ strtolower($service['title']) }}</div>
            <p class="form-card-desc">Data akun Anda digunakan sebagai identitas permohonan. Pastikan data sudah benar di halaman profil.</p>
        </div>
    </div>

    <div class="form-card-body">
        {{-- Informasi Akun --}}
        <div class="info-box" style="margin-bottom:20px">
            <div class="info-box-item">
                <span class="info-box-label">Atas nama</span>
                <span class="info-box-value">{{ auth()->user()->name }}</span>
            </div>
            <div class="info-box-item">
                <span class="info-box-label">Email terdaftar</span>
                <span class="info-box-value">{{ auth()->user()->email }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            <input type="hidden" name="service_type" value="{{ $serviceType }}">

            <div class="form-grid">
                {{-- Poli --}}
                <div class="field">
                    <label for="f-specialty">Poli tujuan</label>
                    <select id="f-specialty" name="specialty" required>
                        <option value="">Pilih poli</option>
                        @foreach ($specialties as $value => $label)
                            <option value="{{ $value }}" @selected(old('specialty') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dokter --}}
                <div class="field">
                    <label for="f-doctor">
                        Dokter pilihan
                        <span class="field-hint">(opsional)</span>
                    </label>
                    <input id="f-doctor" name="doctor" value="{{ old('doctor') }}" maxlength="120" placeholder="Nama dokter bila ada preferensi">
                </div>

                {{-- Tanggal --}}
                <div class="field">
                    <label for="f-date">Tanggal kunjungan</label>
                    <input
                        id="f-date"
                        type="date"
                        name="visit_date"
                        value="{{ old('visit_date') }}"
                        min="{{ today()->toDateString() }}"
                        max="{{ today()->addDays(90)->toDateString() }}"
                        required
                    >
                </div>

                {{-- Waktu --}}
                <div class="field">
                    <label for="f-slot">Waktu yang diinginkan</label>
                    <select id="f-slot" name="time_slot" required>
                        <option value="">Pilih sesi waktu</option>
                        @foreach ($timeSlots as $slot)
                            <option value="{{ $slot }}" @selected(old('time_slot') === $slot)>{{ str_replace('–', ' – ', $slot) }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Pembayaran --}}
                @if ($serviceType === 'bpjs')
                    <div class="field field-full">
                        <label>Metode pembayaran</label>
                        <input value="BPJS Kesehatan" readonly>
                        <input type="hidden" name="insurance" value="bpjs">
                    </div>
                @else
                    <div class="field field-full">
                        <label for="f-insurance">Metode pembayaran</label>
                        <select id="f-insurance" name="insurance" required>
                            <option value="">Pilih metode pembayaran</option>
                            <option value="umum" @selected(old('insurance') === 'umum')>Umum / Mandiri</option>
                            <option value="bpjs" @selected(old('insurance') === 'bpjs')>BPJS Kesehatan</option>
                            <option value="asuransi" @selected(old('insurance') === 'asuransi')>Asuransi Swasta</option>
                        </select>
                    </div>
                @endif

                {{-- BPJS Number --}}
                @if ($serviceType === 'bpjs')
                    <div class="field field-full">
                        <label for="f-bpjs">Nomor peserta BPJS</label>
                        <input id="f-bpjs" name="bpjs_number" value="{{ old('bpjs_number') }}" maxlength="30" autocomplete="off" required placeholder="13 digit nomor peserta BPJS">
                    </div>
                @elseif (old('insurance') === 'bpjs')
                    <div class="field field-full">
                        <label for="f-bpjs">Nomor peserta BPJS</label>
                        <input id="f-bpjs" name="bpjs_number" value="{{ old('bpjs_number') }}" maxlength="30" autocomplete="off" required placeholder="13 digit nomor peserta BPJS">
                    </div>
                @else
                    <div class="field field-full">
                        <label for="f-bpjs">
                            Nomor peserta BPJS
                            <span class="field-hint">(isi jika memilih BPJS)</span>
                        </label>
                        <input id="f-bpjs" name="bpjs_number" value="{{ old('bpjs_number') }}" maxlength="30" autocomplete="off" placeholder="Isi bila menggunakan BPJS Kesehatan">
                    </div>
                @endif

                {{-- Catatan konsultasi --}}
                @if ($serviceType === 'consultation')
                    <div class="field field-full">
                        <label for="f-notes">
                            Catatan permohonan konsultasi
                            <span class="field-hint">(hindari informasi darurat)</span>
                        </label>
                        <textarea id="f-notes" name="notes" rows="4" maxlength="2000" placeholder="Jelaskan singkat keluhan atau hal yang ingin dikonsultasikan">{{ old('notes') }}</textarea>
                    </div>
                @endif
            </div>

            <div style="margin-top:20px;padding-top:18px;border-top:1px solid var(--border)">
                <label class="consent-row">
                    <input type="checkbox" name="privacy_consent" value="1" required>
                    <span>Saya menyetujui penggunaan data akun untuk memproses permohonan ini. Catatan konsultasi disimpan secara terenkripsi dan hanya dapat diakses petugas yang berwenang.</span>
                </label>
                <p class="form-note" style="margin-top:10px">Jadwal dan nomor antrean masih memerlukan konfirmasi petugas RS. Verifikasi BPJS/rujukan dilakukan saat Anda datang ke rumah sakit.</p>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary btn-lg" type="submit">
                    Kirim permohonan
                    <svg><use href="#ic-arrow"/></svg>
                </button>
                <a class="btn btn-secondary" href="{{ route('home') }}">Batalkan</a>
            </div>
        </form>
    </div>
</div>

@endsection
