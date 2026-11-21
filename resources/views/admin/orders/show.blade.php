@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $order->code)

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
    <h1>Pesanan {{ $order->code }}</h1>
    <a href="{{ route('admin.orders.index') }}">← Kembali ke Daftar Pesanan</a>
</div>

<div class="card">
    <p>Status Saat Ini: <strong>{{ strtoupper($order->status) }}</strong></p>
    <p>Pelanggan: {{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</p>
    <p>Penerima: {{ $order->recipient_name }} | {{ $order->phone }}</p>
    <p>Alamat: {{ $order->address }}</p>
    <p>Pengiriman: {{ $order->shipping_courier }} {{ $order->shipping_service }} ({{ $order->shipping_eta }})</p>
</div>

<div class="card" style="margin-top:16px">
    <h3>Ubah Status Pesanan</h3>
    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
        @csrf
        @method('PATCH')
        <select class="input" name="status" style="max-width:220px" required>
            @foreach(['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                    {{ strtoupper($status) }}
                </option>
            @endforeach
        </select>
        <button class="btn" type="submit">Simpan Status</button>
    </form>
</div>

<div class="table-scroll" style="margin-top:16px">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp{{ number_format($item->subtotal, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card" style="margin-top:16px">
    <p>Subtotal: Rp{{ number_format($order->subtotal, 2, ',', '.') }}</p>
    <p>Ongkir: Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}</p>
    <h3>Total: Rp{{ number_format($order->grand_total, 2, ',', '.') }}</h3>
</div>
@endsection