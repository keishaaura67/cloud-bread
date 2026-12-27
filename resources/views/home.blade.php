
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Bread - Freshly Baked Happiness</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="logo">Cloud <span>Bread.</span></a>

        <div class="nav-links">
            <a href="/" class="active">Home</a>
            <a href="#kategori">Kategori</a>
            <a href="{{ route('products.index') }}">Menu Roti</a>
            <a href="#tentang">Tentang Kami</a>
        </div>

        <div class="nav-actions">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route(auth()->user()->role.'.dashboard') }}" class="login-btn">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="login-btn">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="register-btn">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">FRESH FROM OUR OVEN</span>
            <h1>Freshly Baked,<br>Made with <span>Love.</span></h1>
            <p>
                Nikmati berbagai pilihan roti dan pastry lezat
                yang dibuat dengan bahan berkualitas dan penuh cinta
                untuk menemani hari-harimu.
            </p>

            <a href="{{ route('products.index') }}" class="primary-btn">Jelajahi Menu →</a>

            <div class="hero-note">
                <span>✦</span> Freshly baked every day
            </div>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=1000"
                alt="Freshly baked bread">
            <div class="image-label">
                <strong>Made Fresh</strong>
                <small>Every single day ♡</small>
            </div>
        </div>
    </section>

    <!-- KATEGORI -->
    <section class="section" id="kategori">
        <div class="section-heading">
            <span class="eyebrow">EXPLORE OUR MENU</span>
            <h2>Find Your Favorite <span>Treats</span></h2>
            <p>Pilihan rasa untuk setiap suasana.</p>
        </div>

        <div class="category-grid">
            <a href="{{ route('products.index', ['category' => 'Croissant']) }}" class="category-card">
                <span>🥐</span>
                <h3>Croissant</h3>
                <p>Flaky & buttery</p>
            </a>

            <a href="{{ route('products.index', ['category' => 'Bread']) }}" class="category-card">
                <span>🍞</span>
                <h3>Bread</h3>
                <p>Soft & delicious</p>
            </a>

            <a href="{{ route('products.index', ['category' => 'Cake']) }}" class="category-card">
                <span>🍰</span>
                <h3>Cake</h3>
                <p>Sweet moments</p>
            </a>

            <a href="{{ route('products.index', ['category' => 'Cookies']) }}" class="category-card">
                <span>🍪</span>
                <h3>Cookies</h3>
                <p>Little happiness</p>
            </a>
        </div>
    </section>

    <!-- PRODUK -->
    <section class="section products-section" id="produk">
        <div class="section-heading">
            <span class="eyebrow">OUR BEST SELLERS</span>
            <h2>Made to Make You <span>Smile.</span></h2>
            <p>Temukan roti favorit yang siap menemani harimu.</p>
        </div>

        <div class="product-grid">
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=700"
                     alt="Croissant">
                <div class="product-info">
                    <span class="product-category">PASTRY</span>
                    <h3>Butter Croissant</h3>
                    <p>Croissant renyah dengan aroma butter.</p>
                    <strong>Rp18.000</strong>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1586444248902-2f64eddc13df?w=700"
                     alt="Fresh bread">
                <div class="product-info">
                    <span class="product-category">BREAD</span>
                    <h3>Fresh Bread</h3>
                    <p>Roti lembut untuk menemani pagi.</p>
                    <strong>Rp15.000</strong>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700"
                     alt="Chocolate cake">
                <div class="product-info">
                    <span class="product-category">CAKE</span>
                    <h3>Chocolate Cake</h3>
                    <p>Kue cokelat manis dan lembut.</p>
                    <strong>Rp35.000</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="about-section" id="tentang">
        <div>
            <span class="eyebrow">A LITTLE STORY ABOUT US</span>
            <h2>Every Bite Has<br>A Little <span>Happiness.</span></h2>
        </div>

        <p>
            Cloud Bread hadir untuk memberikan pengalaman menikmati
            roti berkualitas dengan rasa yang istimewa. Kami percaya
            bahwa kebahagiaan sederhana bisa dimulai dari satu gigitan roti.
        </p>
    </section>

    <!-- FOOTER -->
    <footer>
        <a href="/" class="logo">Cloud <span>Bread.</span></a>
        <p>Freshly baked with love. Made for your happiness.</p>
        <small>© 2026 Cloud Bread. All Rights Reserved.</small>
    </footer>

</body>
</html>
