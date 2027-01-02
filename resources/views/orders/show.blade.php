@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<a href="{{ route('orders.index') }}">&larr; Kembali</a>

<h2 class="my-3">Pesanan {{ $order->order_code }}</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<p>Status pesanan: <strong>{{ ucwords(str_replace('_', ' ', $order->status)) }}</strong></p>
<p>Status pembayaran: <strong>{{ $order->payment ? ucfirst($order->payment->status) : 'Belum dibayar' }}</strong></p>
<p>Alamat: {{ $order->address }}</p>

@if ($order->payment?->status === 'ditolak')
    <div class="alert alert-danger">
        Alasan penolakan: {{ $order->payment->rejection_reason }}
    </div>
@endif

<table class="table">
    <thead>
        <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h5>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h5>

@if ($order->status === 'menunggu_pembayaran')
    <a href="{{ route('orders.payment', $order) }}" class="btn btn-primary mt-3">Upload Bukti Pembayaran</a>
@endif
@endsection
