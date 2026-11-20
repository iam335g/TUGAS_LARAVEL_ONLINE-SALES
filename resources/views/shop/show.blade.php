@extends('layouts.app')
@section('title', $product->name)

@section('content')
<p><a class="btn-light" href="{{ route('shop.index') }}">&larr; Kembali ke Katalog</a></p>

<div class="card">
    <div class="checkout-layout">
        <div>
            @if($product->image_path)
                <img style="width:100%;max-height:420px;object-fit:cover;border-radius:14px" src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
            @else
                <div class="thumb product-placeholder" style="height:360px">📦</div>
            @endif
        </div>

        <div>
            <span class="eyebrow">{{ $product->category?->name ?? 'Umum' }} &bull; SKU: {{ $product->sku }}</span>
            <h1 style="margin-top:8px">{{ $product->name }}</h1>
            <div class="price" style="font-size:28px">Rp{{ number_format($product->price, 0, ',', '.') }}</div>

            <div class="stock {{ $product->stock <= 0 ? 'empty' : '' }}" style="margin-bottom:18px">
                {{ $product->stock > 0 ? 'Tersedia (' . $product->stock . ' unit)' : 'Stok habis' }}
            </div>

            <hr>
            <h3>Deskripsi Produk</h3>
            <p class="muted" style="white-space:pre-line">{{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}</p>
            <hr>

            @if($product->stock > 0)
                <p class="muted">Tombol tambah ke keranjang akan diaktifkan pada Milestone 5.</p>
            @else
                <button class="btn" disabled>Stok Habis</button>
            @endif
        </div>
    </div>
</div>
@endsection