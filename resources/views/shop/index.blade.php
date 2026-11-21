@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="hero">
    <div>
        <div class="eyebrow">Koleksi Terbaru</div>
        <h1>Temukan perlengkapan terbaik untuk kebutuhan harian Anda.</h1>
        <p>Jelajahi katalog produk pilihan dengan stok terpantau dan pengiriman cepat ke seluruh Indonesia.</p>
    </div>
    <div class="hero-art">🛍️</div>
</div>

<div class="card filters">
    <form method="GET" action="{{ route('shop.index') }}">
        <div class="row">
            <label>Pencarian
                <input class="input" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau SKU...">
            </label>

            <label>Kategori
                <select name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Harga Min
                <input class="input" type="number" name="min_price" min="0" value="{{ request('min_price') }}" placeholder="100000">
            </label>

            <label>Harga Maks
                <input class="input" type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="200000">
            </label>

            <label>Urutkan
                <select name="sort">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                </select>
            </label>

            <label>
                <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> Hanya stok tersedia
            </label>

            <div class="filter-actions">
                <button class="btn">Terapkan</button>
                @if(request()->hasAny(['q', 'category', 'min_price', 'max_price', 'sort', 'in_stock']))
                    <a class="btn-light" href="{{ route('shop.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>
</div>

<div class="section-heading">
    <h2>Daftar Produk</h2>
    <span class="muted">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</span>
</div>

<div class="grid product-grid">
    @forelse($products as $product)
        @php
            $image = $product->image_path ?? $product->image;
        @endphp
        <div class="card product-card">
            @if($image)
                <img class="thumb" src="{{ asset('storage/' . $image) }}" alt="{{ $product->name }}" style="width:100%; height:180px; object-fit:cover; border-radius:12px;">
            @else
                <div class="thumb product-placeholder">📦</div>
            @endif

            <div class="product-info">
                <span class="eyebrow">{{ $product->category?->name ?? 'Umum' }}</span>
                <h3>{{ $product->name }}</h3>
                <div class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="stock {{ $product->stock <= 0 ? 'empty' : '' }}">
                    {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok habis' }}
                </div>
                <a class="btn" href="{{ route('shop.show', $product) }}">Lihat Detail</a>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h3>Produk tidak ditemukan</h3>
            <p class="muted">Coba ubah kata kunci pencarian atau reset filter yang sedang aktif.</p>
        </div>
    @endforelse
</div>

{{ $products->withQueryString()->links('pagination.default') }}
@endsection