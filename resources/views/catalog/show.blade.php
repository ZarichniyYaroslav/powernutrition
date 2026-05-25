@extends('layout')

@section('page-title', $product->name)

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">Каталог</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">
                    {{ $product->category->name }}
                </a>
            </li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="bg-light rounded-3 text-center py-5"
                 style="font-size: 12rem; color: var(--primary-color);">
                <i class="bi {{ $product->icon }}"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-brand mb-2">{{ $product->brand }}</div>
            <h1>{{ $product->name }}</h1>
            <div class="text-warning fs-5 mb-2">
                {!! str_repeat('★', $product->rating) . str_repeat('☆', 5 - $product->rating) !!}
                <span class="text-muted">({{ $product->reviews_count }} відгуків)</span>
            </div>
            <div class="mb-3">
                @if($product->in_stock)
                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> В наявності</span>
                @else
                    <span class="badge bg-secondary">Немає в наявності</span>
                @endif
            </div>

            <div class="mb-4">
                <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">
                    {{ (int) $product->price }} ₴
                </span>
                @if($product->hasDiscount())
                    <span class="product-price-old fs-4">{{ (int) $product->old_price }} ₴</span>
                @endif
            </div>

            <p class="lead">{{ $product->description }}</p>

            <table class="table table-sm mt-4">
                <tbody>
                    <tr><th width="40%">Смак</th><td>{{ $product->flavor ?? '—' }}</td></tr>
                    <tr><th>Вага / форма</th><td>{{ $product->weight ?? '—' }}</td></tr>
                    <tr><th>Кількість порцій</th><td>{{ $product->servings ?? '—' }}</td></tr>
                    <tr><th>Бренд</th><td>{{ $product->brand }}</td></tr>
                    <tr><th>Категорія</th><td>{{ $product->category->name }}</td></tr>
                </tbody>
            </table>

            @if($product->in_stock)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="form-label">Кількість</label>
                            <input type="number" name="qty" class="form-control text-center" value="1" min="1" max="50">
                        </div>
                        <div class="col-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                <i class="bi bi-cart-plus"></i> Додати в кошик
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-md-8">
            <h3>Опис товару</h3>
            <p>{{ $product->description }}</p>
            <p>
                Спортивне харчування {{ $product->brand }} — це гарантія високої якості та результату.
                Продукт виготовлений з використанням передових технологій і пройшов всі необхідні сертифікації.
            </p>
            <h5 class="mt-4">Спосіб застосування</h5>
            <p>
                Змішайте 1 порцію продукту з 200–300 мл води або молока. Вживайте відповідно до рекомендацій,
                вказаних на упаковці. Не перевищуйте рекомендовану денну норму.
            </p>
            <h5 class="mt-4">Зберігання</h5>
            <p>
                Зберігати в сухому, прохолодному місці, недоступному для дітей. Уникати потрапляння прямих
                сонячних променів. Після відкриття щільно закривати упаковку.
            </p>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5><i class="bi bi-truck text-warning"></i> Доставка</h5>
                    <p class="mb-2">Нова Пошта — 1–2 дні</p>
                    <p class="mb-2">Кур'єр по Хмельницькому — день у день</p>
                    <p class="mb-0">Безкоштовно від 2000 ₴</p>
                </div>
            </div>
        </div>
    </div>

    @if($similar->isNotEmpty())
        <hr class="my-5">
        <h3 class="mb-4">Схожі товари</h3>
        <div class="row g-4">
            @foreach($similar as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</div>
@endsection
