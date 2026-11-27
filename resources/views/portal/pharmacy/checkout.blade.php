@extends('layouts.portal')

@section('title', 'Tinjau Permohonan Farmasi')
@section('section', 'Farmasi / Tinjau Pesanan')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Farmasi</span>
        <h1>Tinjau permohonan</h1>
        <p>Periksa daftar item dan metode pemenuhan sebelum mengirim permohonan ke rumah sakit.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('pharmacy.index') }}">
        <svg style="width:14px;height:14px;transform:rotate(180deg)"><use href="#ic-arrow"/></svg>
        Kembali ke katalog
    </a>
</section>

<div class="alert alert-info" role="note">
    <span class="alert-icon"><svg><use href="#ic-info"/></svg></span>
    <div class="alert-body">
        <strong>Belum ada pembayaran</strong>
        Stok, harga, resep, dan pengantaran belum terintegrasi. Petugas farmasi akan menghubungi Anda untuk verifikasi sebelum ada transaksi.
    </div>
</div>

<div class="form-card" style="max-width:760px">
    <div class="form-card-header">
        <div class="form-card-icon">
            <svg><use href="#ic-pill"/></svg>
        </div>
        <div>
            <div class="form-card-title">Ringkasan permohonan</div>
            <p class="form-card-desc">Harga berikut adalah perkiraan dari katalog demonstrasi dan belum bersifat final.</p>
        </div>
    </div>

    <div class="form-card-body">
        {{-- Item List --}}
        <div class="card" style="margin-bottom:20px;overflow:hidden">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th style="text-align:center">Jumlah</th>
                            <th style="text-align:right">Harga Satuan</th>
                            <th style="text-align:right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                        <tr>
                            <td><strong style="color:var(--slate-800);font-size:13px">{{ $item['name'] }}</strong></td>
                            <td style="text-align:center">{{ $item['quantity'] }}</td>
                            <td style="text-align:right">Rp{{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                            <td style="text-align:right"><strong>Rp{{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;background:var(--slate-25);border-top:1px solid var(--border)">
                <span style="font-size:13px;color:var(--slate-500)">Estimasi total permohonan</span>
                <strong style="font-size:18px;color:var(--slate-800)">Rp{{ number_format($total, 0, ',', '.') }}</strong>
            </div>
        </div>

        {{-- Akun Info --}}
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

        {{-- Form --}}
        <form method="POST" action="{{ route('pharmacy-orders.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field field-full">
                    <label for="f-fulfillment">Metode pemenuhan</label>
                    <select
                        id="f-fulfillment"
                        name="fulfillment"
                        required
                        data-address-toggle="[data-delivery-address]"
                    >
                        <option value="pickup" @selected(old('fulfillment', 'pickup') === 'pickup')>Ambil langsung di farmasi rumah sakit</option>
                        <option value="delivery" @selected(old('fulfillment') === 'delivery')>Ajukan informasi pengantaran</option>
                    </select>
                </div>

                <div class="field field-full" data-delivery-address>
                    <label for="f-address">
                        Alamat pengantaran
                        <span class="field-hint">(wajib jika memilih pengantaran)</span>
                    </label>
                    <input
                        id="f-address"
                        name="delivery_address"
                        value="{{ old('delivery_address') }}"
                        maxlength="500"
                        autocomplete="street-address"
                        placeholder="Alamat lengkap untuk ditinjau petugas farmasi"
                    >
                </div>
            </div>

            <div style="margin-top:20px;padding-top:18px;border-top:1px solid var(--border)">
                <label class="consent-row">
                    <input type="checkbox" name="privacy_consent" value="1" required>
                    <span>Saya menyetujui penggunaan data akun dan alamat untuk menindaklanjuti permohonan farmasi ini. Harga dan ketersediaan stok masih perlu dikonfirmasi petugas.</span>
                </label>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary btn-lg" type="submit">
                    Ajukan permohonan
                    <svg><use href="#ic-arrow"/></svg>
                </button>
                <a class="btn btn-secondary" href="{{ route('pharmacy.index') }}">Kembali ke katalog</a>
            </div>
        </form>
    </div>
</div>

@endsection
