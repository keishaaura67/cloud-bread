@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<h2>Kelola Kategori</h2>
<a href="{{ route('admin.products.index') }}">← Kelola Produk</a>

@if (session('success'))
    <div class="alert alert-info">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex gap-2 my-3">
    @csrf
    <input type="text" name="name" class="form-control" placeholder="Kategori baru" required>
    <button class="btn btn-primary">Tambah</button>
</form>

@foreach ($categories as $category)
    <div class="d-flex gap-2 mb-2">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="d-flex gap-2 flex-grow-1">
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
            <button class="btn btn-warning">Simpan</button>
        </form>
        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
              onsubmit="return confirm('Hapus kategori ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
@endforeach
@endsection
