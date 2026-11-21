@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<h1>Dashboard</h1>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:20px">
    <div class="card">
        <p class="muted">Total Pendapatan</p>
        <h3>Rp{{ number_format($totalRevenue ?? 0, 2, ',', '.') }}</h3>
    </div>
    <div class="card">
        <p class="muted">Total Transaksi</p>
        <h3>{{ $totalOrders ?? 0 }}</h3>
    </div>
    <div class="card">
        <p class="muted">Pesanan Pending</p>
        <h3>{{ $pendingOrders ?? 0 }}</h3>
    </div>
    <div class="card">
        <p class="muted">Produk Aktif</p>
        <h3>{{ $totalProducts ?? 0 }}</h3>
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px">
        <h3>Transaksi Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}">Lihat Semua →</a>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders ?? [] as $order)
                <tr>
                    <td>{{ $order->code }}</td>
                    <td>{{ $order->recipient_name }}</td>
                    <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
                    <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                    <td><strong>{{ strtoupper($order->status) }}</strong></td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Belum ada transaksi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection