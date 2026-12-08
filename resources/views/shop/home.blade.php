@extends('layouts.shop')

@section('title', 'SECTYT ECUADOR')

@section('content')
    <section class="shop-hero">
        <div class="container py-5">
            <p class="sectyt-gold mb-2">Vehículos a control remoto</p>
            <h1 class="display-5 fw-bold sectyt-brand">SECTYT ECUADOR</h1>
            <p class="lead col-lg-8">Domina cualquier terreno con SECTYT ECUADOR.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sectyt btn-lg" href="{{ route('shop.catalog') }}">Explorar catálogo</a>
                <a class="btn btn-outline-warning btn-lg" href="#productos">Ver productos</a>
                <a class="btn btn-outline-light btn-lg" href="{{ route('shop.promotions') }}">Ver promociones</a>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="h4 mb-3">Categorías</h2>
        <div class="row g-3">
            @forelse ($categories as $category)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('shop.catalog', ['category_id' => $category->id]) }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                        <div class="card-body">
                            <div class="fw-semibold">{{ $category->name }}</div>
                            <div class="small text-secondary">{{ $category->products_count }} {{ $category->products_count === 1 ? 'producto' : 'productos' }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-secondary">Todavía no hay categorías registradas.</p>
            @endforelse
        </div>
    </section>

    <section id="productos" class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1">Productos destacados</h2>
                <p class="text-secondary mb-0">Cuatro vehículos disponibles, ordenados por nombre. El catálogo completo está en la siguiente página.</p>
            </div>
            <a href="{{ route('shop.catalog') }}">Ver todo el catálogo</a>
        </div>
        <div class="row g-3">
            @forelse ($featured as $product)
                <div class="col-md-6 col-lg-3">
                    @include('shop._card', ['product' => $product])
                </div>
            @empty
                <p class="text-secondary">No hay vehículos disponibles para mostrar.</p>
            @endforelse
        </div>
    </section>

    <section class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1">Combos y promociones</h2>
                <p class="text-secondary mb-0">Los cuatro combos de menor precio del catálogo.</p>
            </div>
            <a href="{{ route('shop.promotions') }}">Ver promociones</a>
        </div>
        <div class="row g-3">
            @forelse ($combos as $product)
                <div class="col-md-6 col-lg-3">
                    @include('shop._card', ['product' => $product])
                </div>
            @empty
                <p class="text-secondary">No hay combos registrados.</p>
            @endforelse
        </div>
    </section>
@endsection
