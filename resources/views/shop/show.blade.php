@extends('layouts.shop')

@section('title', $product->name.' '.$product->model.' | SECTYT ECUADOR')

@section('content')
    <div class="container py-4">
        <a href="{{ route('shop.catalog') }}" class="small">Volver al catálogo</a>
        <div class="row g-4 mt-1">
            <div class="col-lg-5">
                @if ($product->image)
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }} {{ $product->model }}" class="shop-photo shop-photo-lg w-100">
                @else
                    <div class="shop-photo shop-photo-lg shop-photo-empty" role="img" aria-label="Sin fotografía de {{ $product->model }}">
                        <i class="bi bi-image"></i>
                        <span>Sin fotografía en el catálogo</span>
                    </div>
                @endif
            </div>
            <div class="col-lg-7">
                <div class="small text-secondary">{{ $product->category->name }}</div>
                <h1 class="h2">{{ $product->name }}</h1>
                <p class="mb-1">{{ $product->brand }} · modelo {{ $product->model }}</p>
                <div class="shop-price display-6">${{ number_format((float) $product->price, 2) }}</div>
                <p class="mt-3">{{ $product->description ?: 'El catálogo no incluye una descripción adicional.' }}</p>

                <dl class="row mb-3">
                    <dt class="col-sm-4">Escala</dt>
                    <dd class="col-sm-8">{{ $product->scale ?: 'No indicada en el catálogo' }}</dd>
                    <dt class="col-sm-4">Material</dt>
                    <dd class="col-sm-8">{{ $product->material ?: 'No indicado en el catálogo' }}</dd>
                    <dt class="col-sm-4">Frecuencia</dt>
                    <dd class="col-sm-8">{{ $product->frequency ?: 'No indicada en el catálogo' }}</dd>
                    <dt class="col-sm-4">Alcance</dt>
                    <dd class="col-sm-8">{{ $product->control_range ?: 'No indicado en el catálogo' }}</dd>
                    <dt class="col-sm-4">Características</dt>
                    <dd class="col-sm-8">{{ $product->features ?: 'No indicadas en el catálogo' }}</dd>
                    @if ($product->features && preg_match('/luz|luces|sonido/i', $product->features))
                        <dt class="col-sm-4">Luces y sonido</dt>
                        <dd class="col-sm-8">{{ $product->features }}</dd>
                    @endif
                    <dt class="col-sm-4">Stock</dt>
                    <dd class="col-sm-8">
                        @if ($product->isOutOfStock())
                            <span class="badge text-bg-danger">Agotado</span>
                        @else
                            {{ $product->stock }} unidades. El catálogo no publica cantidades; este número es de demostración.
                        @endif
                    </dd>
                </dl>

                @if ($product->isOutOfStock())
                    <button type="button" class="btn btn-secondary" disabled>Agregar al carrito</button>
                @else
                    <form method="POST" action="{{ route('cart.store') }}" class="d-flex flex-wrap gap-2 align-items-end">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div>
                            <label for="quantity" class="form-label">Cantidad</label>
                            <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-sectyt">Agregar al carrito</button>
                    </form>
                @endif
            </div>
        </div>

        <h2 class="h4 mt-5 mb-3">Productos relacionados</h2>
        <div class="row g-3">
            @forelse ($related as $item)
                <div class="col-md-6 col-lg-3">
                    @include('shop._card', ['product' => $item])
                </div>
            @empty
                <p class="text-secondary">No hay otros productos en esta categoría.</p>
            @endforelse
        </div>
    </div>
@endsection
