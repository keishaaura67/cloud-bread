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

    <header class="bg-dark text-white py-3">
        <div class="container">
            <h4 class="mb-0">Panel Admin Toko Roti</h4>
        </div>
    </header>

    <main class="container py-4">
        @yield('content')
    </main>

</body>
</html>
