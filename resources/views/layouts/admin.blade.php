<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard Toko Roti')</title>

    @vite('resources/js/app.js')
</head>
<body>

    <header class="bg-dark py-3">
        <div class="container d-flex flex-wrap align-items-center gap-3">
            <h4 class="mb-0 me-auto text-white">Panel Admin Toko Roti</h4>

            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="text-white text-decoration-none">Produk</a>
            <a href="{{ route('admin.categories.index') }}" class="text-white text-decoration-none">Kategori</a>
            <a href="{{ route('products.index') }}" class="text-white text-decoration-none">Lihat Katalog</a>
            <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        </div>
    </header>

    <main class="container py-4">
        @yield('content')
    </main>

</body>
</html>
