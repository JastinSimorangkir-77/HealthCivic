@extends('layouts.portal')

@section('title', 'Konfirmasi Pesanan Farmasi')
@section('section', 'Pesanan Farmasi')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Ruang Farmasi</span>
        <h1>Konfirmasi pesanan obat</h1>
        <p>Tinjau permohonan produk mandiri yang diajukan pasien dan konfirmasikan pesanan yang tersedia.</p>
    </div>
</section>

<div class="alert alert-warning" role="note">
    <span class="alert-icon"><svg><use href="#ic-warn"/></svg></span>
    <div class="alert-body">
        <strong>Verifikasi sebelum diproses</strong>
        Stok, harga, resep, pembayaran, dan pengantaran belum terhubung ke sistem. Pastikan ketersediaan dan kesesuaian produk secara langsung sebelum menghubungi pasien.
    </div>
</div>

<div class="card">
    <div class="section-row" style="padding:20px 24px 0">
        <div>
            <span class="section-label">Permohonan Pasien</span>
            <h2 class="section-title">Daftar pesanan masuk</h2>
            <p class="section-desc">Pesanan menunggu konfirmasi ditampilkan lebih dahulu.</p>
        </div>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><svg><use href="#ic-pill"/></svg></div>
            <h3>Belum ada pesanan farmasi</h3>
            <p>Permohonan produk mandiri dari pasien akan tampil di sini.</p>
        </div>
    @else
        <div class="table-wrap" style="margin-top:16px">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Pasien</th>
                        <th>Item Pesanan</th>
                        <th>Metode Pemenuhan</th>
                        <th>Estimasi Total</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td>
                            <span class="code-cell">{{ $order->order_code }}</span>
                            <div class="td-label" style="margin-top:4px">{{ $order->patient_name }}</div>
                            <div class="td-label">{{ $order->phone }}</div>
                            @if ($order->user)
                                <div class="td-label">{{ $order->user->email }}</div>
                            @endif
                        </td>
                        <td>
                            @foreach ($order->items as $item)
                                <div style="font-size:12px;color:var(--slate-700)">
                                    {{ $item['name'] }}
                                    <span style="color:var(--slate-500);font-weight:600"> × {{ $item['quantity'] }}</span>
                                </div>
                            @endforeach
                        </td>
                        <td>
                            <strong style="font-size:13px">
                                {{ $order->fulfillment === 'pickup' ? 'Ambil di farmasi' : 'Pengantaran' }}
                            </strong>
                            @if ($order->delivery_address)
                                <div class="td-label" style="max-width:200px;white-space:normal;line-height:1.4">
                                    {{ $order->delivery_address }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="font-size:14px;color:var(--slate-800)">
                                Rp{{ number_format($order->total, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            @if ($order->status === 'menunggu_konfirmasi')
                                <span class="badge badge-pending">Menunggu konfirmasi</span>
                            @else
                                <span class="badge badge-confirmed">Dikonfirmasi</span>
                                @if ($order->confirmedBy)
                                    <div class="td-label">oleh {{ $order->confirmedBy->name }}</div>
                                    @if ($order->confirmed_at)
                                        <div class="td-label">{{ $order->confirmed_at->format('d M Y, H:i') }}</div>
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td>
                            @if ($order->status === 'menunggu_konfirmasi')
                                <form method="POST" action="{{ route('admin.pharmacy-orders.confirm', $order) }}">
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
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
