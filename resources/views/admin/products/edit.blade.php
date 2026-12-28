@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<h2>Edit Produk</h2>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control mb-3" value="{{ old('name', $product->name) }}" required>

    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select mb-3" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>

    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control mb-3">{{ old('description', $product->description) }}</textarea>

    <label class="form-label">Harga</label>
    <input type="number" name="price" min="0" class="form-control mb-3" value="{{ old('price', $product->price) }}" required>

    <label class="form-label">Stok</label>
    <input type="number" name="stock" min="0" class="form-control mb-3" value="{{ old('stock', $product->stock) }}" required>

    <label class="form-label">Foto (kosongkan jika tidak diganti)</label>
    @if ($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" width="120" class="d-block mb-2" alt="{{ $product->name }}">
    @endif
    <input type="file" name="image" accept="image/*" class="form-control mb-3">

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
