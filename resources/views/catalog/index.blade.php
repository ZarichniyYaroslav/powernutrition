@extends('layout')

@section('page-title', $currentCategory ? $currentCategory->name : 'Каталог')

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item active">{{ $currentCategory ? $currentCategory->name : 'Каталог' }}</li>
        </ol>
    </nav>

    <h1 class="mb-4">{{ $currentCategory ? $currentCategory->name : 'Каталог товарів' }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}">
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-funnel"></i> Фільтри</h5>

                        <div class="mb-3 pb-3 border-bottom">
                            <h6>Категорія</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" value="" id="cat-all"
                                       {{ !request('category') ? 'checked' : '' }}>
                                <label class="form-check-label" for="cat-all">Всі</label>
                            </div>
                            @foreach($categories as $category)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="category"
                                           value="{{ $category->slug }}" id="cat-{{ $category->slug }}"
                                           {{ request('category') == $category->slug ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cat-{{ $category->slug }}">
                                        {{ $category->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <h6>Ціна, ₴</h6>
                            <div class="d-flex gap-2">
                                <input type="number" name="price_min" class="form-control form-control-sm"
                                       placeholder="Від" value="{{ request('price_min') }}">
                                <input type="number" name="price_max" class="form-control form-control-sm"
                                       placeholder="До" value="{{ request('price_max') }}">
                            </div>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <h6>Бренд</h6>
                            @foreach($brands as $brand)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="brand[]"
                                           value="{{ $brand }}" id="brand-{{ \Str::slug($brand) }}"
                                           {{ in_array($brand, (array) request('brand', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="brand-{{ \Str::slug($brand) }}">
                                        {{ $brand }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="in_stock" value="1"
                                       id="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="in_stock">Тільки в наявності</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="on_sale" value="1"
                                       id="on_sale" {{ request('on_sale') ? 'checked' : '' }}>
                                <label class="form-check-label" for="on_sale">Тільки зі знижкою</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100">Застосувати</button>
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary w-100 mt-2">Скинути</a>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted">Знайдено товарів: {{ $products->count() }}</div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 mb-0 text-muted">Сортувати:</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">За замовчуванням</option>
                            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Ціна ↑</option>
                            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Ціна ↓</option>
                            <option value="name_asc" {{ request('sort')=='name_asc'?'selected':'' }}>Назва А-Я</option>
                            <option value="rating_desc" {{ request('sort')=='rating_desc'?'selected':'' }}>За рейтингом</option>
                        </select>
                    </div>
                </div>

                @if($products->isEmpty())
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-search" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Нічого не знайдено</h4>
                        <p>Спробуйте змінити параметри фільтру</p>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>
@endsection
