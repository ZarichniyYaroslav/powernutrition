<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page-title', 'Головна') | PowerNutrition</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #ff6b00;
            --dark-color: #1a1a2e;
        }
        body { background: #fafafa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar-brand { font-weight: 700; color: var(--primary-color) !important; }
        .navbar { box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .nav-pills .nav-link.active { background: var(--primary-color); }
        .nav-link { color: var(--dark-color); font-weight: 500; }
        .nav-link:hover { color: var(--primary-color); }
        .btn-primary-custom {
            background: var(--primary-color); border: none; color: white; font-weight: 600;
        }
        .btn-primary-custom:hover { background: #e85f00; color: white; }
        .cart-badge {
            position: absolute; top: -6px; right: -8px;
            background: var(--primary-color); color: white;
            border-radius: 50%; padding: 2px 7px; font-size: 0.7rem; font-weight: 700;
        }
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 80px 0; color: white;
        }
        .product-card {
            border: none; border-radius: 12px; overflow: hidden;
            transition: all 0.3s; height: 100%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        .product-image {
            height: 200px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-size: 5rem; color: var(--primary-color); position: relative;
        }
        .product-badge {
            position: absolute; top: 10px; left: 10px;
            background: var(--primary-color); color: white;
            padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
        }
        .product-brand { font-size: 0.8rem; color: #999; text-transform: uppercase; letter-spacing: 1px; }
        .product-price { font-size: 1.4rem; font-weight: 700; color: var(--primary-color); }
        .product-price-old { text-decoration: line-through; color: #999; font-size: 0.95rem; margin-left: 6px; font-weight: 400; }
        .category-card { text-decoration: none; color: inherit; display: block; }
        .category-card .card { transition: all 0.3s; border: none; }
        .category-card:hover .card { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important; }
        .category-icon {
            height: 100px; display: flex; align-items: center; justify-content: center;
            color: white; font-size: 3rem;
        }
        footer { background: var(--dark-color); color: white; padding: 40px 0 20px; margin-top: 60px; }
        footer h5 { color: var(--primary-color); font-weight: 600; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: var(--primary-color); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; margin-top: 30px; text-align: center; color: rgba(255,255,255,0.5); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-lightning-charge-fill"></i> PowerNutrition
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'fw-bold' : '' }}" href="{{ route('home') }}">Головна</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalog.*') ? 'fw-bold' : '' }}" href="{{ route('catalog.index') }}">Каталог</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'fw-bold' : '' }}" href="{{ route('about') }}">Про нас</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contacts') ? 'fw-bold' : '' }}" href="{{ route('contacts') }}">Контакти</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item me-3">
                    <a href="{{ route('cart.index') }}" class="position-relative text-dark" style="font-size: 1.4rem;">
                        <i class="bi bi-cart3"></i>
                        @php $cartCount = array_sum(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                @auth
                    <li class="nav-item dropdown">
                        <a id="userDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box-seam"></i> Мої замовлення</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Вийти
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Увійти</a></li>
                    <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-primary-custom ms-2">Реєстрація</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<main>
    @yield('page-content')
</main>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="bi bi-lightning-charge-fill"></i> PowerNutrition</h5>
                <p class="text-white-50">Інтернет-магазин якісного спортивного харчування. Тільки оригінальна продукція від світових брендів.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Меню</h5>
                <a href="{{ route('home') }}" class="d-block py-1">Головна</a>
                <a href="{{ route('catalog.index') }}" class="d-block py-1">Каталог</a>
                <a href="{{ route('about') }}" class="d-block py-1">Про нас</a>
                <a href="{{ route('contacts') }}" class="d-block py-1">Контакти</a>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Категорії</h5>
                <a href="{{ route('catalog.index', ['category' => 'protein']) }}" class="d-block py-1">Протеїни</a>
                <a href="{{ route('catalog.index', ['category' => 'gainer']) }}" class="d-block py-1">Гейнери</a>
                <a href="{{ route('catalog.index', ['category' => 'amino']) }}" class="d-block py-1">Амінокислоти</a>
                <a href="{{ route('catalog.index', ['category' => 'creatine']) }}" class="d-block py-1">Креатин</a>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Контакти</h5>
                <p class="text-white-50 mb-1"><i class="bi bi-telephone"></i> +380 (67) 123-45-67</p>
                <p class="text-white-50 mb-1"><i class="bi bi-envelope"></i> info@powernutrition.ua</p>
                <p class="text-white-50"><i class="bi bi-geo-alt"></i> м. Хмельницький, вул. Інститутська, 11</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} PowerNutrition — курсовий проєкт з дисципліни «Вебтехнології», ХНУ.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
