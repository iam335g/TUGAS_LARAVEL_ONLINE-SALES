@extends('layouts.admin')
@section('title', 'Stok')

@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Histori Stok</h1>
    <a class="btn" href="{{ route('admin.stock.create') }}">Barang Masuk</a>
</div>

<div class="card">
    <form class="row" method="GET">
        <label>Produk
            <select name="product_id">
                <option value="">Semua</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>Tipe
            <select name="type">
                <option value="">Semua</option>
                <option value="IN" @selected(request('type') == 'IN')>IN</option>
                <option value="OUT" @selected(request('type') == 'OUT')>OUT</option>
            </select>
        </label>

        <button class="btn">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th>Qty</th>
                    <th>Referensi</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->product?->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ strtoupper($movement->type) === 'IN' ? 'badge-success' : 'badge-danger' }}">
                                {{ strtoupper($movement->type) }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity ?? $movement->qty }}</td>
                        <td>{{ $movement->reference ?? $movement->note ?? '-' }}</td>
                        <td>{{ $movement->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada pergerakan stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $movements->withQueryString()->links() }}
</div>
@endsection