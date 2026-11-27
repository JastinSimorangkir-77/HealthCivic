@extends('layouts.portal')

@section('title', 'Konfirmasi Kunjungan')
@section('section', 'Konfirmasi Kunjungan')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Ruang Petugas</span>
        <h1>Konfirmasi kunjungan pasien</h1>
        <p>Tinjau permohonan yang masuk dan konfirmasikan kunjungan yang dapat dilayani.</p>
    </div>
</section>

<div class="alert alert-warning" role="note">
    <span class="alert-icon"><svg><use href="#ic-warn"/></svg></span>
    <div class="alert-body">
        <strong>Periksa jadwal operasional terlebih dahulu</strong>
        Konfirmasi di portal ini mencatat persetujuan petugas, tetapi belum tersambung dengan jadwal atau sistem antrean operasional rumah sakit.
    </div>
</div>

<div class="card">
    <div class="section-row" style="padding:20px 24px 0">
        <div>
            <span class="section-label">Permohonan Pasien</span>
            <h2 class="section-title">Daftar kunjungan masuk</h2>
            <p class="section-desc">Permohonan menunggu konfirmasi ditampilkan lebih dahulu.</p>
        </div>
    </div>

    @if ($appointments->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><svg><use href="#ic-calendar"/></svg></div>
            <h3>Belum ada permohonan kunjungan</h3>
            <p>Permohonan pasien yang masuk akan tampil di sini secara otomatis.</p>
        </div>
    @else
        <div class="table-wrap" style="margin-top:16px">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Pasien</th>
                        <th>Layanan / Poli</th>
                        <th>Jadwal</th>
                        <th>Dokter Pilihan</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appt)
                    <tr>
                        <td>
                            <span class="code-cell">{{ $appt->appointment_code }}</span>
                            <div class="td-label" style="margin-top:4px">{{ $appt->patient_name }}</div>
                            <div class="td-label">{{ $appt->phone }}</div>
                            @if ($appt->user)
                                <div class="td-label">{{ $appt->user->email }}</div>
                            @endif
                        </td>
                        <td>
                            <strong style="font-size:13px;color:var(--slate-800)">
                                {{ ['appointment' => 'Janji temu', 'queue' => 'Antrean', 'consultation' => 'Konsultasi', 'bpjs' => 'BPJS'][$appt->service_type] ?? 'Kunjungan' }}
                            </strong>
                            <div class="td-label">{{ ucfirst(str_replace('-', ' ', $appt->specialty)) }}</div>
                        </td>
                        <td>
                            <strong style="font-size:13px">{{ $appt->visit_date->format('d M Y') }}</strong>
                            <div class="td-label">{{ $appt->time_slot }}</div>
                        </td>
                        <td>
                            <span style="font-size:13px;color:var(--slate-{{ $appt->doctor ? '700' : '400' }})">
                                {{ $appt->doctor ?: 'Tidak ditentukan' }}
                            </span>
                        </td>
                        <td>
                            <span style="font-size:12px;text-transform:capitalize">
                                {{ ['umum' => 'Umum/Mandiri', 'bpjs' => 'BPJS Kesehatan', 'asuransi' => 'Asuransi Swasta'][$appt->insurance] ?? $appt->insurance }}
                            </span>
                            @if ($appt->bpjs_number)
                                <div class="td-label">No. {{ $appt->bpjs_number }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($appt->status === 'menunggu_konfirmasi')
                                <span class="badge badge-pending">Menunggu konfirmasi</span>
                            @else
                                <span class="badge badge-confirmed">Dikonfirmasi</span>
                                @if ($appt->confirmedBy)
                                    <div class="td-label">oleh {{ $appt->confirmedBy->name }}</div>
                                    @if ($appt->confirmed_at)
                                        <div class="td-label">{{ $appt->confirmed_at->format('d M Y, H:i') }}</div>
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td>
                            @if ($appt->status === 'menunggu_konfirmasi')
                                <form method="POST" action="{{ route('admin.appointments.confirm', $appt) }}">
                                    @csrf
                                    <button class="btn btn-primary btn-sm" type="submit">
                                        <svg><use href="#ic-check"/></svg>
                                        Konfirmasi
                                    </button>
                                </form>
                            @else
                                <span class="badge badge-confirmed" style="font-size:11px">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $appointments->links() }}
        </div>
    @endif
</div>

@endsection
