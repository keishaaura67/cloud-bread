@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<h2 class="mb-4">Riwayat Pesanan</h2>

@forelse ($orders as $order)
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">{{ $order->order_code }}</h5>
                <div class="text-muted">{{ $order->created_at->format('d-m-Y H:i') }}</div>
                <div>Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span>
            </div>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">Detail</a>
        </div>
    </div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse
@endsection
