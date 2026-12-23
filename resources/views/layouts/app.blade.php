<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Website Toko Roti')</title>

    @vite('resources/js/app.js')
</head>
<body>

    <nav class="navbar navbar-dark navbar-roti">
        <div class="container">
            <a class="navbar-brand" href="/">
                Toko Roti
            </a>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="footer-roti text-center py-3">
        &copy; {{ date('Y') }} Website Toko Roti
    </footer>

</body>
</html>
