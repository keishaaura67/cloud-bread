@extends('layouts.catalog')

@section('title', 'Menu Roti')

@section('content')
<section class="section products-section">
    <div class="section-heading">
        <span class="eyebrow">EXPLORE OUR MENU</span>
        <h2>Katalog <span>Roti.</span></h2>
        <p>Temukan roti favorit yang siap menemani harimu.</p>
    </div>

    <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->name]) }}"
            class="btn {{ request('category') === $category->name ? 'btn-dark' : 'btn-outline-dark' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="product-grid">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="product-card text-decoration-none">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                @endif
                <div class="product-info">
                    <span class="product-category">{{ strtoupper($product->category->name) }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>
            </a>
        @empty
            <p>Belum ada produk.</p>
        @endforelse
    </div>
</section>
@endsection
