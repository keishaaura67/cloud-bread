@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')
<h2 class="mb-4">Daftar Pesanan</h2>

<table class="table">
    <thead>
        <tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Pesanan</th><th>Pembayaran</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->order_code }}</td>
                <td>{{ $order->user->name }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $order->status)) }}</td>
                <td>{{ $order->payment ? ucfirst($order->payment->status) : 'Belum dibayar' }}</td>
                <td><a href="{{ route('admin.payments.show', $order) }}" class="btn btn-sm btn-primary">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada pesanan.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
