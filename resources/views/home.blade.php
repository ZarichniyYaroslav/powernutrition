@extends('layout')

@section('page-title', 'Головна')

@section('page-content')

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold">Сила починається з якісного харчування</h1>
                <p class="lead text-white-50 mb-4">
                    PowerNutrition — перевірене спортивне харчування для досягнення твоїх цілей.
                    Протеїни, гейнери, амінокислоти, вітаміни від світових брендів.
                </p>
                <a href="{{ route('catalog.index') }}" class="btn btn-warning btn-lg me-2">
                    Перейти до каталогу
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Про нас</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <i class="bi bi-truck" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Швидка доставка</h5>
                <p class="text-muted">По всій Україні 1–3 дні</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-shield-check" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Гарантія якості</h5>
                <p class="text-muted">Тільки оригінальна продукція</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-cash-coin" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Зручна оплата</h5>
                <p class="text-muted">Картка, готівка, накладений платіж</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-headset" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Підтримка 24/7</h5>
                <p class="text-muted">Завжди на звʼязку</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Категорії</h2>
        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="category-card">
                        <div class="card h-100 shadow-sm">
                            <div class="category-icon" style="background: var(--primary-color);">
                                <i class="bi {{ $category->icon }}"></i>
                            </div>
                            <div class="card-body text-center">
                                <h4>{{ $category->name }}</h4>
                                <p class="text-muted mb-0">{{ $category->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Хіти продажів</h2>
        <div class="row g-4">
            @foreach($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('catalog.index') }}" class="btn btn-primary-custom btn-lg">Весь каталог</a>
        </div>
    </div>
</section>

@endsection
