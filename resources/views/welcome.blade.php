<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>KocakCoffee - Order</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>

    <div class="web-container">
        <section class="screen active" id="welcome-screen">
            <div class="hero-content">
                <h1>kocakCoffee</h1>
                <p>Kopi Cair Andalan Kita</p>
                <button class="btn-hero" onclick="goTo('home-screen')">Pesan Sekarang</button>
            </div>
        </section>

        <section class="screen" id="home-screen">
            <nav class="navbar">
                <div class="logo">Kocak<span>Coffee</span></div>
                <div class="nav-right">
                    <div class="nav-links">
                        <span onclick="goTo('welcome-screen')">Home</span>
                        <span class="active">Menu</span>
                    </div>
                    <button class="cart-btn" onclick="toggleCart()">
                        <span id="cart-count">🛒0</span>
                    </button>
                </div>
            </nav>

            <main class="main-content">
                <header class="content-header">
                    <div class="welcome-text">
                        <h2>Pesan Kopimu Sekarang! </h2>
                    </div>
                    <div class="tabs">
                        <button class="tab active" onclick="filterMenu('all')">Produk</button>
                        <button class="tab" onclick="filterMenu('top')">Best Seller</button>
                    </div>
                </header>

                <div class="menu-grid">
                    @php
                    $images = [
                        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRxQGcmq1BeHCWkbKZ1JyFI-1yalThu9NrrSg&s',
                        'https://www.cleaneatingkitchen.com/wp-content/uploads/2022/07/espresso-americano-over-ice-with-straw.jpg',
                        'https://radarmukomuko.bacakoran.co/upload/d6d99f8abba13f78e353619c643fc2f1.jpg',
                        'https://img-global.cpcdn.com/steps/62d90b9d6966342e/400x400cq80/photo.jpg',
                        'https://sprudge.com/wp-content/uploads/2016/04/Sprudge-ObjetoEncontrado-JulianaGanan-Sprudge-ObjetoEncontrado-JulianaGanan-BSB_Coffee_Shops_Guide_objeto_latte_art_Lucas_Hamu_01.jpg',
                        'https://images.ctfassets.net/v601h1fyjgba/2L61TpcCFqcNMOtgXklc4s/732a70a58d6dfc25e24378c67900ed16/15697_Keurig_CafeCreations_Salted_Caramel_Latte_Hi.jpg',
                        'https://www.shutterstock.com/image-photo/iced-hazelnut-coffee-latte-topped-260nw-1037594023.jpg',
                        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQPS3ZzFw5T4I2i4cB1vzyR4eenkghJ7v6uWw&s',
                        'https://www.citymarket.com/content/v2/binary/image/vanilla.png',
                    ];
                    @endphp

                    @foreach ($menus as $index => $menu)
                        @php $image = $images[$index] ?? $images[0]; @endphp
                        <div class="coffee-card @if(in_array($menu->menu, $topMenus->pluck('menu')->toArray())) top-pick-item @endif">
                            <div class="card-img" style="background-image: url('{{ $image }}');">
                                <button class="plus-btn" onclick="addToCart('{{ $menu->menu }}', {{ $menu->harga }}, this)">+</button>
                            </div>
                            <div class="card-info">
                                <h4>{{ $menu->menu }}</h4>
                                <p class="price">Rp{{ number_format($menu->harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </main>

            <div id="cart-sidebar" class="sidebar">
                <div class="sidebar-header">
                    <h3>Keranjang Saya</h3>
                    <button class="close-btn" onclick="toggleCart()">✕</button>
                </div>
                <div id="cart-items" class="sidebar-body"></div>
                <div class="sidebar-footer">
                    <div class="total">
                        <span>Total:</span>
                        <span id="cart-total">Rp0</span>
                    </div>
                    <div class="footer-buttons">
                        <button class="cancel-btn" onclick="clearCart()">Batal</button>
                        <button class="checkout-btn" onclick="checkout()">Pesan Sekarang</button>
                    </div>
                </div>
            </div>

            <footer style="margin-top: 50px; padding: 40px 20px; background: #f8f9fa; border-top: 2px solid #c67c4e;">
                <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 200px; text-align: center;">
                        <div style="font-size: 24px; font-weight: bold; color: #c67c4e; margin-bottom: 10px;">Kocak<span style="color: #333;">Coffee</span></div>
                        <p style="color: #666; font-size: 14px; margin: 0;">© 2026 KocakCoffee - Order</p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center;">
                        <p style="color: #666; font-size: 14px; margin: 5px 0;"><strong>085951558783</strong></p>
                        <p style="color: #666; font-size: 14px; margin: 5px 0;"><strong>minumkopi145@gmail.com</strong> </p>
                        <p style="color: #666; font-size: 14px; margin: 5px 0;"><strong>Jl. Suka Kaya No.19</strong> </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center;">
                        <a href="/login" style="color: #c67c4e; text-decoration: none; font-weight: bold; font-size: 14px;">Admin</a>
                    </div>
                </div>
            </footer>
        </section>

    <script src="{{ asset('bootstrap.js') }}"></script>
</body>
</html>