@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
<a href="{{ route('admin.payments.index') }}">&larr; Kembali</a>
<h2 class="my-3">Pesanan {{ $order->order_code }}</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<p>Pelanggan: {{ $order->user->name }}<br>Alamat: {{ $order->address }}</p>
<p>Status pesanan: <strong>{{ ucwords(str_replace('_', ' ', $order->status)) }}</strong></p>

<ul>
    @foreach ($order->items as $item)
        <li>{{ $item->product_name }} x {{ $item->quantity }}</li>
    @endforeach
</ul>
<h5>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h5>

@if (! $order->payment)
    <p>Pelanggan belum mengunggah bukti pembayaran.</p>
@else
    <p>Status pembayaran: <strong>{{ ucfirst($order->payment->status) }}</strong></p>
    <img src="{{ route('admin.payments.proof', $order->payment) }}" alt="Bukti pembayaran" class="img-fluid mb-3" style="max-width: 350px">

    @if ($order->payment->status === 'pending')
        <form action="{{ route('admin.payments.approve', $order) }}" method="POST" class="mb-3">
            @csrf
            <button class="btn btn-success">Setujui</button>
        </form>

        <form action="{{ route('admin.payments.reject', $order) }}" method="POST">
            @csrf
            <textarea name="rejection_reason" class="form-control mb-2" placeholder="Alasan penolakan" required></textarea>
            <button class="btn btn-danger">Tolak</button>
        </form>
    @elseif ($order->payment->status === 'disetujui')
        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-flex gap-2">
            @csrf
            <select name="status" class="form-select w-auto">
                @foreach (['diproses', 'dikirim', 'selesai'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Ubah Status</button>
        </form>
    @else
        <p>Alasan penolakan: {{ $order->payment->rejection_reason }}</p>
    @endif
@endif
@endsection
