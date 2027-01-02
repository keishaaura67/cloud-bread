@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h2>Dashboard Admin</h2>
<p class="text-muted">Selamat datang, {{ Auth::user()->name }}.</p>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="border rounded p-3">Total pesanan<h3>{{ $totalOrders }}</h3></div></div>
    <div class="col-md-4"><div class="border rounded p-3">Menunggu verifikasi<h3>{{ $pendingPayments }}</h3></div></div>
    <div class="col-md-4"><div class="border rounded p-3">Pesanan selesai<h3>{{ $completedOrders }}</h3></div></div>
</div>

<a href="{{ route('admin.payments.index') }}" class="btn btn-primary mb-3">Kelola Pesanan</a>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>
@endsection
