@extends('layouts.admin')
@section('title', 'Kelola Pesanan')

@section('content')
<h1>Kelola Pesanan</h1>

<form method="GET" action="{{ route('admin.orders.index') }}" class="card" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px">
    <input class="input" type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode order / nama penerima" style="max-width:260px">
    <select class="input" name="status" style="max-width:200px">
        <option value="">Semua Status</option>
        @foreach(['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ strtoupper($status) }}
            </option>
        @endforeach
    </select>
    <button class="btn" type="submit">Filter</button>
    @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.orders.index') }}" class="btn">Reset</a>
    @endif
</form>

<div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->code }}</td>
                <td>{{ $order->recipient_name }}<br><small class="muted">{{ $order->user->email ?? '-' }}</small></td>
                <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
                <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                <td><strong>{{ strtoupper($order->status) }}</strong></td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:18px">{{ $orders->withQueryString()->links() }}</div>
@endsection