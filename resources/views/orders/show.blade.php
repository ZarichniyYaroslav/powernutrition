@extends('layout')

@section('page-title', 'Замовлення ' . $order->order_number)

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Мої замовлення</a></li>
            <li class="breadcrumb-item active">{{ $order->order_number }}</li>
        </ol>
    </nav>

    <h1>Замовлення {{ $order->order_number }}</h1>
    <p class="text-muted">Створено: {{ $order->created_at->format('d.m.Y H:i') }}</p>

    <div class="row g-4 mt-2">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Товари в замовленні</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th class="text-center">К-сть</th>
                                <th class="text-end">Ціна</th>
                                <th class="text-end">Сума</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ (int) $item->price }} ₴</td>
                                    <td class="text-end"><strong>{{ (int) $item->subtotal() }} ₴</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end">Сума товарів:</td>
                                <td class="text-end">{{ (int) $order->subtotal }} ₴</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Доставка:</td>
                                <td class="text-end">{{ (int) $order->delivery_cost }} ₴</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>До сплати:</strong></td>
                                <td class="text-end"><strong class="text-warning fs-5">{{ (int) $order->total }} ₴</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5>Статус</h5>
                    @switch($order->status)
                        @case('new')      <span class="badge bg-info fs-6">Новий</span>      @break
                        @case('paid')     <span class="badge bg-primary fs-6">Оплачено</span> @break
                        @case('shipped')  <span class="badge bg-warning fs-6">Відправлено</span> @break
                        @case('done')     <span class="badge bg-success fs-6">Завершено</span> @break
                        @case('cancelled')<span class="badge bg-secondary fs-6">Скасовано</span> @break
                    @endswitch
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5>Контактні дані</h5>
                    <p class="mb-1"><i class="bi bi-person"></i> {{ $order->customer_name }}</p>
                    <p class="mb-1"><i class="bi bi-telephone"></i> {{ $order->customer_phone }}</p>
                    <p class="mb-0"><i class="bi bi-envelope"></i> {{ $order->customer_email }}</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5>Доставка</h5>
                    <p class="mb-1">{{ $order->city }}</p>
                    <p class="mb-1 text-muted">{{ $order->address }}</p>
                    <small class="text-muted">{{ $order->delivery_method }}</small>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Оплата</h5>
                    @switch($order->payment_method)
                        @case('card') Картка онлайн @break
                        @case('cod')  Накладений платіж @break
                        @case('cash') Готівка при самовивозі @break
                    @endswitch
                </div>
            </div>

            @if($order->comment)
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <h5>Коментар</h5>
                        <p class="mb-0">{{ $order->comment }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
