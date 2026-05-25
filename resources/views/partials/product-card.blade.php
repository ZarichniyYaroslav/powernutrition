@php /** @var \App\Models\Product $product */ @endphp
<div class="col-md-6 col-lg-3">
    <div class="product-card bg-white d-flex flex-column">
        <div class="product-image">
            @if($product->hasDiscount())
                <span class="product-badge">Знижка</span>
            @endif
            <i class="bi {{ $product->icon }}"></i>
        </div>
        <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="product-brand">{{ $product->brand }}</div>
            <h6 class="mt-2">
                <a href="{{ route('catalog.show', $product->id) }}" class="text-decoration-none text-dark">
                    {{ $product->name }}
                </a>
            </h6>
            <div class="text-warning small mb-2">
                {!! str_repeat('★', $product->rating) . str_repeat('☆', 5 - $product->rating) !!}
                <span class="text-muted">({{ $product->reviews_count }})</span>
            </div>
            <div class="product-price mb-2">
                {{ (int) $product->price }} ₴
                @if($product->hasDiscount())
                    <span class="product-price-old">{{ (int) $product->old_price }} ₴</span>
                @endif
            </div>
            <div class="mt-auto">
                @if($product->in_stock)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="bi bi-cart-plus"></i> В кошик
                        </button>
                    </form>
                @else
                    <button class="btn btn-secondary w-100" disabled>Немає в наявності</button>
                @endif
            </div>
        </div>
    </div>
</div>
