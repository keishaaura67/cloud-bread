@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<h2>Tambah Produk</h2>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control mb-3" value="{{ old('name') }}" required>

    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select mb-3" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>

    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control mb-3">{{ old('description') }}</textarea>

    <label class="form-label">Harga</label>
    <input type="number" name="price" min="0" class="form-control mb-3" value="{{ old('price') }}" required>

    <label class="form-label">Stok</label>
    <input type="number" name="stock" min="0" class="form-control mb-3" value="{{ old('stock') }}" required>

    <label class="form-label">Foto (maks. 2 MB)</label>
    <input type="file" name="image" accept="image/*" class="form-control mb-3">

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
