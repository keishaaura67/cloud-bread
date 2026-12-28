@extends('layouts.catalog')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid w-100 rounded-4" alt="{{ $product->name }}">
            @else
                <div class="bg-white rounded-4 p-5 text-center text-muted">Belum ada foto</div>
            @endif
        </div>

        <div class="col-md-6">
            <span class="eyebrow">{{ strtoupper($product->category->name) }}</span>
            <h1 class="my-3">{{ $product->name }}</h1>
            <h3>Rp{{ number_format($product->price, 0, ',', '.') }}</h3>

            <p class="my-4">{{ $product->description ?? 'Belum ada deskripsi.' }}</p>

            <p>
                @if ($product->stock > 0)
                    <span class="badge bg-success">Tersedia: {{ $product->stock }} pcs</span>
                @else
                    <span class="badge bg-danger">Stok habis</span>
                @endif
            </p>

            <a href="{{ route('products.index') }}" class="btn btn-outline-dark mt-3">← Kembali ke Menu</a>
        </div>
    </div>
</div>
@endsection
