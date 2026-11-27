@extends('layouts.portal')

@section('title', 'Katalog Farmasi')
@section('section', 'Farmasi')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">Farmasi RS Sehat Sentosa</span>
        <h1>Katalog farmasi</h1>
        <p>Pilih produk dan isi jumlah yang Anda butuhkan. Ketersediaan dan harga dikonfirmasi petugas farmasi.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('home') }}">
        <svg style="width:14px;height:14px;transform:rotate(180deg)"><use href="#ic-arrow"/></svg>
        Kembali ke beranda
    </a>
</section>

<div class="alert alert-info" role="note">
    <span class="alert-icon"><svg><use href="#ic-info"/></svg></span>
    <div class="alert-body">
        <strong>Katalog demonstrasi</strong>
        Produk dan harga berikut adalah contoh, bukan stok atau harga resmi. Tidak dapat digunakan sebagai rekomendasi medis. Resep, pembayaran, dan pengantaran belum terintegrasi.
    </div>
</div>

<div class="form-card" style="max-width:100%">
    <div class="form-card-header">
        <div class="form-card-icon">
            <svg><use href="#ic-pill"/></svg>
        </div>
        <div>
            <div class="form-card-title">Pilih produk</div>
            <p class="form-card-desc">Masukkan jumlah setiap produk (0 jika tidak diperlukan), lalu klik tombol tinjau keranjang.</p>
        </div>
    </div>

    <div class="form-card-body">
        <form method="POST" action="{{ route('pharmacy.checkout') }}">
            @csrf

            <div class="product-grid">
                @foreach ($products as $sku => $product)
                <article class="product-card">
                    <div class="product-visual product-visual-{{ $product['art'] }}">
                        <div class="product-visual-icon">{{ $product['symbol'] }}</div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">{{ $product['category'] }}</span>
                        <div class="product-name">{{ $product['name'] }}</div>
                        <div class="product-desc">{{ $product['description'] }}</div>
                        <div class="product-footer">
                            <span class="product-price">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                            <div class="product-qty">
                                <span class="product-qty-label">Jml:</span>
                                <input
                                    type="number"
                                    name="items[{{ $sku }}]"
                                    value="{{ old('items.'.$sku, 0) }}"
                                    min="0"
                                    max="10"
                                    aria-label="Jumlah {{ $product['name'] }}"
                                >
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <div class="form-actions" style="justify-content:space-between;margin-top:24px">
                <p class="form-note">Pilih setidaknya 1 produk. Maksimal 10 unit per produk.</p>
                <button class="btn btn-primary btn-lg" type="submit">
                    Tinjau keranjang
                    <svg><use href="#ic-arrow"/></svg>
                </button>
            </div>
        </form>

        <p style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);font-size:12px;color:var(--slate-500);display:flex;gap:8px;align-items:flex-start">
            <svg style="width:14px;height:14px;flex-shrink:0;margin-top:1px;color:var(--slate-400)"><use href="#ic-shield"/></svg>
            Jika membutuhkan obat resep, silakan konsultasikan dengan tenaga kesehatan dan ikuti resep resmi dari dokter.
        </p>
    </div>
</div>

@endsection
