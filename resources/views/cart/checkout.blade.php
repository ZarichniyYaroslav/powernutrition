@extends('layout')

@section('page-title', 'Оформлення замовлення')

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Кошик</a></li>
            <li class="breadcrumb-item active">Оформлення</li>
        </ol>
    </nav>

    <h1 class="mb-4">Оформлення замовлення</h1>

    <form method="POST" action="{{ route('checkout.place') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">

                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3"><i class="bi bi-person"></i> Контактні дані</h4>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Імʼя та прізвище *</label>
                                <input type="text" name="customer_name"
                                       class="form-control {{ $errors->has('customer_name') ? 'is-invalid' : '' }}"
                                       value="{{ old('customer_name', auth()->user()->name ?? '') }}">
                                @foreach($errors->get('customer_name') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Телефон *</label>
                                <input type="tel" name="customer_phone" placeholder="+380"
                                       class="form-control {{ $errors->has('customer_phone') ? 'is-invalid' : '' }}"
                                       value="{{ old('customer_phone', auth()->user()->phone ?? '') }}">
                                @foreach($errors->get('customer_phone') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="customer_email"
                                       class="form-control {{ $errors->has('customer_email') ? 'is-invalid' : '' }}"
                                       value="{{ old('customer_email', auth()->user()->email ?? '') }}">
                                @foreach($errors->get('customer_email') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3"><i class="bi bi-truck"></i> Доставка</h4>
                        <div class="mb-3">
                            <label class="form-label">Спосіб доставки *</label>
                            <select name="delivery_method" class="form-select">
                                <option value="nova_poshta" {{ old('delivery_method')=='nova_poshta'?'selected':'' }}>
                                    Нова Пошта (відділення)
                                </option>
                                <option value="nova_poshta_courier" {{ old('delivery_method')=='nova_poshta_courier'?'selected':'' }}>
                                    Нова Пошта (курʼєр)
                                </option>
                                <option value="ukrposhta" {{ old('delivery_method')=='ukrposhta'?'selected':'' }}>
                                    Укрпошта
                                </option>
                                <option value="self" {{ old('delivery_method')=='self'?'selected':'' }}>
                                    Самовивіз (м. Хмельницький)
                                </option>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Місто *</label>
                                <input type="text" name="city"
                                       class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}"
                                       value="{{ old('city') }}">
                                @foreach($errors->get('city') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Відділення / адреса *</label>
                                <input type="text" name="address"
                                       class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                                       value="{{ old('address') }}">
                                @foreach($errors->get('address') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3"><i class="bi bi-credit-card"></i> Оплата</h4>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   value="card" id="pay-card" {{ old('payment_method','card')=='card'?'checked':'' }}>
                            <label class="form-check-label" for="pay-card">
                                <i class="bi bi-credit-card"></i> Картка онлайн
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   value="cod" id="pay-cod" {{ old('payment_method')=='cod'?'checked':'' }}>
                            <label class="form-check-label" for="pay-cod">
                                <i class="bi bi-cash"></i> Накладений платіж
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   value="cash" id="pay-cash" {{ old('payment_method')=='cash'?'checked':'' }}>
                            <label class="form-check-label" for="pay-cash">
                                <i class="bi bi-wallet"></i> Готівка при самовивозі
                            </label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3"><i class="bi bi-chat-left-text"></i> Коментар до замовлення</h4>
                        <textarea name="comment" rows="3" class="form-control"
                                  placeholder="Додаткові побажання...">{{ old('comment') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                    <i class="bi bi-check-circle"></i> Підтвердити замовлення на {{ (int) $total }} ₴
                </button>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h4 class="mb-3">Ваше замовлення</h4>
                        @foreach($items as $item)
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <div>
                                    <small class="text-muted d-block">{{ $item['product']->brand }}</small>
                                    <span>{{ $item['product']->name }}</span>
                                    <small class="text-muted"> × {{ $item['qty'] }}</small>
                                </div>
                                <strong>{{ (int) $item['sum'] }} ₴</strong>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between mt-3 mb-2">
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
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong class="fs-5">До сплати:</strong>
                            <strong class="fs-4 text-warning">{{ (int) $total }} ₴</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
