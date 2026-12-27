<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Cloud Bread</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar">
        <a href="/" class="logo">Cloud <span>Bread.</span></a>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/#kategori">Kategori</a>
            <a href="{{ route('products.index') }}" class="active">Menu Roti</a>
            <a href="/#tentang">Tentang Kami</a>
        </div>

        <div class="nav-actions">
            @auth
                <a href="{{ route(auth()->user()->role.'.dashboard') }}" class="login-btn">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="login-btn">Login</a>
                <a href="{{ route('register') }}" class="register-btn">Register</a>
            @endauth
        </div>
    </nav>

    @yield('content')

    <footer>
        <a href="/" class="logo">Cloud <span>Bread.</span></a>
        <p>Freshly baked with love. Made for your happiness.</p>
        <small>© {{ date('Y') }} Cloud Bread. All Rights Reserved.</small>
    </footer>
</body>
</html>
