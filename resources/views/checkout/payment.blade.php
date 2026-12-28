@extends('layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<h2>Upload Bukti Pembayaran</h2>
<p>Pesanan {{ $order->order_code }}, total <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>

@error('proof')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<form action="{{ route('orders.payment.store', $order) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="proof" class="form-control mb-3" accept=".jpg,.jpeg,.png" required>
    <button type="submit" class="btn btn-primary">Kirim Bukti</button>
    <a href="{{ route('orders.show', $order) }}" class="btn btn-link">Batal</a>
</form>
@endsection
