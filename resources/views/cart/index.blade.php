@extends('layout')

@section('page-title', 'Кошик')

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item active">Кошик</li>
        </ol>
    </nav>

    <h1 class="mb-4"><i class="bi bi-cart3"></i> Ваш кошик</h1>

    @if(empty($items))
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
            <h3 class="mt-3">Ваш кошик порожній</h3>
            <p class="text-muted">Додайте товари з каталогу, щоб оформити замовлення</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary-custom btn-lg mt-3">До каталогу</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach($items as $item)
                    @php $product = $item['product']; @endphp
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 col-3">
                                    <div class="bg-light rounded text-center py-3"
                                         style="font-size: 2.5rem; color: var(--primary-color);">
                                        <i class="bi {{ $product->icon }}"></i>
                                    </div>
                                </div>
                                <div class="col-md-4 col-9">
                                    <div class="product-brand">{{ $product->brand }}</div>
                                    <h6>
                                        <a href="{{ route('catalog.show', $product->id) }}"
                                           class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">{{ $product->flavor }} · {{ $product->weight }}</small>
                                </div>
                                <div class="col-md-3 col-6 mt-3 mt-md-0">
                                    <form action="{{ route('cart.update', $product->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="qty" class="form-control text-center"
                                                   value="{{ $item['qty'] }}" min="1">
                                            <button type="submit" class="btn btn-outline-secondary">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-2 col-4 mt-3 mt-md-0 text-end">
                                    <div class="fw-bold text-warning fs-5">{{ (int) $item['sum'] }} ₴</div>
                                    <small class="text-muted">{{ (int) $product->price }} ₴/шт</small>
                                </div>
                                <div class="col-md-1 col-2 mt-3 mt-md-0 text-end">
                                    <form action="{{ route('cart.remove', $product->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Видалити">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <form action="{{ route('cart.clear') }}" method="POST"
                      onsubmit="return confirm('Очистити кошик?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Очистити кошик
                    </button>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h4 class="mb-4">Підсумок замовлення</h4>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Сума товарів:</span>
                            <span>{{ (int) $subtotal }} ₴</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Доставка:</span>
                            <span>
                                @if($delivery == 0)
                                    <span class="text-success">Безкоштовно</span>
                                @else
                                    {{ (int) $delivery }} ₴
                                @endif
                            </span>
                        </div>
                        @if($delivery > 0)
                            <small class="text-muted d-block mb-3">
                                Безкоштовна доставка від 2000 ₴
                            </small>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong class="fs-5">До сплати:</strong>
                            <strong class="fs-4 text-warning">{{ (int) $total }} ₴</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-primary-custom w-100 btn-lg">
                            Оформити замовлення <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            Продовжити покупки
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
