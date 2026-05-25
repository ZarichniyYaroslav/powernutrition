@extends('layout')

@section('page-title', 'Мої замовлення')

@section('page-content')
<div class="container py-4">
    <h1 class="mb-4">Мої замовлення</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">
            У вас ще немає замовлень. <a href="{{ route('catalog.index') }}">Перейти до каталогу →</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>№ замовлення</th>
                            <th>Дата</th>
                            <th>Сума</th>
                            <th>Статус</th>
                            <th class="text-end">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td>{{ (int) $order->total }} ₴</td>
                                <td>
                                    @switch($order->status)
                                        @case('new')      <span class="badge bg-info">Новий</span>      @break
                                        @case('paid')     <span class="badge bg-primary">Оплачено</span> @break
                                        @case('shipped')  <span class="badge bg-warning">Відправлено</span> @break
                                        @case('done')     <span class="badge bg-success">Завершено</span> @break
                                        @case('cancelled')<span class="badge bg-secondary">Скасовано</span> @break
                                        @default          <span class="badge bg-light text-dark">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary">
                                        Деталі
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
