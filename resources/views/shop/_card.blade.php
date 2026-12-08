<article class="card sectyt-card shadow-sm h-100">
    @if ($product->image)
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }} {{ $product->model }}" class="shop-photo">
    @else
        <div class="shop-photo shop-photo-empty" role="img" aria-label="Sin fotografía de {{ $product->model }}">
            <i class="bi bi-image"></i>
            <span>Sin fotografía en el catálogo</span>
        </div>
    @endif
    <div class="card-body d-flex flex-column">
        <div class="small text-secondary">{{ $product->category->name }}</div>
        <h2 class="h5 mb-1">{{ $product->name }}</h2>
        <div class="small mb-2">{{ $product->brand }} · {{ $product->model }}</div>
        <div class="shop-price mb-2">${{ number_format((float) $product->price, 2) }}</div>
        @if ($product->isOutOfStock())
            <span class="badge text-bg-danger align-self-start mb-3">Agotado</span>
        @else
            <span class="badge text-bg-success align-self-start mb-3">Disponible</span>
        @endif
        <div class="mt-auto d-flex flex-wrap gap-2">
            <a href="{{ route('shop.products.show', $product) }}" class="btn btn-outline-dark btn-sm">Ver detalles</a>
            @if ($product->isOutOfStock())
                <button type="button" class="btn btn-secondary btn-sm" disabled>Agregar al carrito</button>
            @else
                <form method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-sectyt btn-sm">Agregar al carrito</button>
                </form>
            @endif
        </div>
    </div>
</article>
