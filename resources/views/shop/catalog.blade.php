@extends('layouts.shop')

@section('title', $heading.' | SECTYT ECUADOR')

@section('content')
    <div class="container py-4">
        <h1 class="h3 mb-1">{{ $heading }}</h1>
        <p class="text-secondary">{{ $intro }}</p>

        <form method="GET" class="card sectyt-card shadow-sm mb-4">
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label for="q" class="form-label">Nombre o modelo</label>
                    <input id="q" name="q" type="search" value="{{ request('q') }}" class="form-control" placeholder="Ejemplo: 1535">
                </div>
                <div class="col-md-4">
                    <label for="brand" class="form-label">Marca</label>
                    <select id="brand" name="brand" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>
                </div>
                @unless ($lockCategory)
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Categoría</label>
                        <select id="category_id" name="category_id" class="form-select">
                            <option value="">Todas</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endunless
                <div class="col-6 col-md-3">
                    <label for="price_min" class="form-label">Precio mínimo</label>
                    <input id="price_min" name="price_min" type="number" min="0" step="0.01" value="{{ request('price_min') }}" class="form-control">
                </div>
                <div class="col-6 col-md-3">
                    <label for="price_max" class="form-label">Precio máximo</label>
                    <input id="price_max" name="price_max" type="number" min="0" step="0.01" value="{{ request('price_max') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="availability" class="form-label">Disponibilidad</label>
                    <select id="availability" name="availability" class="form-select">
                        <option value="">Todas</option>
                        <option value="available" @selected(request('availability') === 'available')>Disponibles</option>
                        <option value="out" @selected(request('availability') === 'out')>Agotados</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="sort" class="form-label">Orden</label>
                    <select id="sort" name="sort" class="form-select">
                        <option value="name" @selected(request('sort', 'name') === 'name')>Nombre</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Precio: menor a mayor</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Precio: mayor a menor</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Filtrar</button>
                    <a href="{{ request()->routeIs('shop.promotions') ? route('shop.promotions') : route('shop.catalog') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-3">
                    @include('shop._card', ['product' => $product])
                </div>
            @empty
                <p class="text-secondary">No hay productos con esos filtros.</p>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
