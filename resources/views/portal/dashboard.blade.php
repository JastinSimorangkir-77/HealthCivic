@extends('layouts.portal')

@section('title', 'Beranda')
@section('description', 'Ringkasan layanan dan aktivitas akun pasien RS Sehat Sentosa.')
@section('section', 'Beranda')

@section('content')

{{-- Page Heading --}}
<section class="page-heading">
    <div>
        <span class="eyebrow">Ruang Pasien</span>
        <h1>Selamat datang, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
        <p>Kelola permohonan kunjungan, pantau status layanan, dan akses farmasi dari sini.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('appointments.create') }}">
        <svg><use href="#ic-plus"/></svg>
        Buat Janji Temu
    </a>
</section>

{{-- Emergency Notice --}}
<div class="emergency-bar">
    <svg><use href="#ic-warn"/></svg>
    <span><strong>Keadaan darurat?</strong> Portal ini tidak dipantau tenaga klinis secara real-time. Segera datang ke IGD atau hubungi <strong>119</strong>.</span>
</div>

{{-- Stats --}}
<div class="stat-grid">
    <article class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon stat-icon-teal">
                <svg><use href="#ic-calendar"/></svg>
            </div>
            <span class="stat-trend {{ $pendingConfirmationCount > 0 ? 'stat-trend-warn' : 'stat-trend-neutral' }}">
                {{ $pendingConfirmationCount > 0 ? $pendingConfirmationCount . ' pending' : 'Selesai' }}
            </span>
        </div>
        <div>
            <div class="stat-value">{{ $appointmentCount }}</div>
            <div class="stat-label">Permohonan Kunjungan</div>
            <div class="stat-sub">Total tersimpan di akun Anda</div>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon stat-icon-blue">
                <svg><use href="#ic-pill"/></svg>
            </div>
            <span class="stat-trend stat-trend-neutral">Aktif</span>
        </div>
        <div>
            <div class="stat-value">{{ $orderCount }}</div>
            <div class="stat-label">Permohonan Farmasi</div>
            <div class="stat-sub">Permohonan tersimpan di akun Anda</div>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon {{ $pendingConfirmationCount > 0 ? 'stat-icon-amber' : 'stat-icon-teal' }}">
                <svg><use href="#ic-clock"/></svg>
            </div>
            <span class="stat-trend {{ $pendingConfirmationCount > 0 ? 'stat-trend-warn' : 'stat-trend-up' }}">
                {{ $pendingConfirmationCount > 0 ? 'Perlu tindak lanjut' : 'Semua selesai' }}
            </span>
        </div>
        <div>
            <div class="stat-value" style="font-size:20px;line-height:1.3">
                {{ $pendingConfirmationCount > 0 ? 'Menunggu' : 'Tidak Ada' }}
            </div>
            <div class="stat-label">Status Konfirmasi</div>
            <div class="stat-sub">{{ $pendingConfirmationCount }} permohonan menunggu petugas</div>
        </div>
    </article>
</div>

{{-- Quick Access Services --}}
<div class="card card-padded mb-6">
    <div class="section-row">
        <div>
            <span class="section-label">Akses Cepat</span>
            <h2 class="section-title">Layanan pasien</h2>
            <p class="section-desc">Pilih layanan yang Anda butuhkan hari ini.</p>
        </div>
    </div>

    <div class="service-grid">
        <a class="service-card" href="{{ route('appointments.create') }}">
            <div class="service-card-icon svc-teal">
                <svg><use href="#ic-calendar"/></svg>
            </div>
            <span class="service-card-tag">Rawat Jalan</span>
            <h3>Janji Temu Dokter</h3>
            <p>Pilih poli dan jadwal kunjungan yang sesuai kebutuhan Anda.</p>
            <span class="service-card-link">Buat janji <svg><use href="#ic-arrow"/></svg></span>
        </a>

        <a class="service-card" href="{{ route('queue.create') }}">
            <div class="service-card-icon svc-blue">
                <svg><use href="#ic-queue"/></svg>
            </div>
            <span class="service-card-tag">Antrean</span>
            <h3>Antrean Rawat Jalan</h3>
            <p>Ajukan nomor antrean sebelum datang ke rumah sakit.</p>
            <span class="service-card-link">Ambil antrean <svg><use href="#ic-arrow"/></svg></span>
        </a>

        <a class="service-card" href="{{ route('consultations.create') }}">
            <div class="service-card-icon svc-amber">
                <svg><use href="#ic-chat"/></svg>
            </div>
            <span class="service-card-tag">Konsultasi</span>
            <h3>Konsultasi Online</h3>
            <p>Ajukan permohonan konsultasi jarak jauh dengan dokter spesialis.</p>
            <span class="service-card-link">Ajukan konsultasi <svg><use href="#ic-arrow"/></svg></span>
        </a>

        <a class="service-card" href="{{ route('pharmacy.index') }}">
            <div class="service-card-icon svc-purple">
                <svg><use href="#ic-pill"/></svg>
            </div>
            <span class="service-card-tag">Farmasi</span>
            <h3>Farmasi & Obat-obatan</h3>
            <p>Lihat katalog produk dan ajukan permohonan pengambilan obat.</p>
            <span class="service-card-link">Lihat katalog <svg><use href="#ic-arrow"/></svg></span>
        </a>

        <a class="service-card" href="{{ route('bpjs.create') }}">
            <div class="service-card-icon svc-rose">
                <svg><use href="#ic-card"/></svg>
            </div>
            <span class="service-card-tag">Penjamin</span>
            <h3>BPJS & Asuransi</h3>
            <p>Daftarkan kunjungan menggunakan BPJS Kesehatan atau asuransi swasta.</p>
            <span class="service-card-link">Daftar kunjungan <svg><use href="#ic-arrow"/></svg></span>
        </a>
    </div>
</div>

{{-- Recent Appointments --}}
<div class="card mb-6">
    <div class="section-row" style="padding:20px 24px 0">
        <div>
            <span class="section-label">Aktivitas Terbaru</span>
            <h2 class="section-title">Riwayat kunjungan</h2>
        </div>
        <a class="text-link" href="{{ route('appointments.create') }}">
            Buat baru <svg><use href="#ic-arrow"/></svg>
        </a>
    </div>

    @if ($appointments->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><svg><use href="#ic-calendar"/></svg></div>
            <h3>Belum ada permohonan kunjungan</h3>
            <p>Permohonan yang Anda buat akan ditampilkan di sini.</p>
            <a class="btn btn-primary btn-sm" href="{{ route('appointments.create') }}">
                <svg><use href="#ic-plus"/></svg> Buat janji temu
            </a>
        </div>
    @else
        <div class="table-wrap" style="margin-top:16px">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis Layanan</th>
                        <th>Poli Tujuan</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appt)
                    <tr>
                        <td><span class="code-cell">{{ $appt->appointment_code }}</span></td>
                        <td>{{ ['appointment' => 'Janji temu', 'queue' => 'Antrean', 'consultation' => 'Konsultasi', 'bpjs' => 'BPJS'][$appt->service_type] ?? 'Kunjungan' }}</td>
                        <td>{{ ucfirst(str_replace('-', ' ', $appt->specialty)) }}</td>
                        <td>{{ $appt->visit_date->format('d M Y') }}<div class="td-label">{{ $appt->time_slot }}</div></td>
                        <td>
                            @if ($appt->status === 'menunggu_konfirmasi')
                                <span class="badge badge-pending">Menunggu konfirmasi</span>
                            @elseif ($appt->status === 'dikonfirmasi')
                                <span class="badge badge-confirmed">Dikonfirmasi</span>
                            @else
                                <span class="badge badge-info">{{ str_replace('_', ' ', $appt->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Recent Pharmacy Orders --}}
<div class="card">
    <div class="section-row" style="padding:20px 24px 0">
        <div>
            <span class="section-label">Farmasi</span>
            <h2 class="section-title">Riwayat permohonan farmasi</h2>
        </div>
        <a class="text-link" href="{{ route('pharmacy.index') }}">
            Lihat katalog <svg><use href="#ic-arrow"/></svg>
        </a>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><svg><use href="#ic-pill"/></svg></div>
            <h3>Belum ada permohonan farmasi</h3>
            <p>Permohonan pesanan obat yang Anda ajukan akan tampil di sini.</p>
            <a class="btn btn-primary btn-sm" href="{{ route('pharmacy.index') }}">
                <svg><use href="#ic-pill"/></svg> Lihat katalog farmasi
            </a>
        </div>
    @else
        <div class="table-wrap" style="margin-top:16px">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Metode Pemenuhan</th>
                        <th>Estimasi Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td><span class="code-cell">{{ $order->order_code }}</span></td>
                        <td>{{ $order->fulfillment === 'pickup' ? 'Ambil di farmasi' : 'Pengantaran' }}</td>
                        <td><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></td>
                        <td>
                            @if ($order->status === 'menunggu_konfirmasi')
                                <span class="badge badge-pending">Menunggu konfirmasi</span>
                            @elseif ($order->status === 'dikonfirmasi')
                                <span class="badge badge-confirmed">Dikonfirmasi</span>
                            @else
                                <span class="badge badge-info">{{ str_replace('_', ' ', $order->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
