@extends('layout')

@section('page-title', 'Замовлення оформлено')

@section('page-content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    <h2 class="mt-3">Дякуємо за замовлення!</h2>
                    <p class="text-muted">
                        Номер вашого замовлення:
                        <strong class="fs-5 text-dark">{{ $order->order_number }}</strong>
                    </p>
                    <p>Наш менеджер зв'яжеться з вами протягом 15 хвилин для підтвердження.</p>

                    <div class="bg-light p-4 rounded mt-4 text-start">
                        <h5 class="mb-3">Деталі замовлення</h5>
                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between py-1">
                                <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                                <span>{{ (int) ($item->price * $item->quantity) }} ₴</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Всього:</strong>
                            <strong class="text-warning">{{ (int) $order->total }} ₴</strong>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="btn btn-primary-custom">На головну</a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                                Мої замовлення
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
