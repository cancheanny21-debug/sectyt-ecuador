@extends('layouts.admin')

@section('title', $product->name.' | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $product->name }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sectyt">Editar</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark">Volver</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body text-center">
                    @if ($product->image)
                        <img src="{{ $product->imageUrl() }}" alt="Imagen de {{ $product->name }} {{ $product->model }}" class="img-fluid rounded">
                    @else
                        <div class="text-secondary py-5">Sin imagen</div>
                    @endif
                    <div class="display-6 fw-bold mt-3">${{ number_format((float) $product->price, 2) }}</div>
                    <div class="text-secondary">USD</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Marca</dt>
                        <dd class="col-sm-8">{{ $product->brand }}</dd>
                        <dt class="col-sm-4">Modelo</dt>
                        <dd class="col-sm-8">{{ $product->model }}</dd>
                        <dt class="col-sm-4">Categoría</dt>
                        <dd class="col-sm-8">{{ $product->category->name }}</dd>
                        <dt class="col-sm-4">Descripción</dt>
                        <dd class="col-sm-8">{{ $product->description ?: 'Sin descripción' }}</dd>
                        <dt class="col-sm-4">Stock</dt>
                        <dd class="col-sm-8">
                            @if ($product->isOutOfStock())
                                <span class="badge text-bg-danger">Agotado</span>
                            @else
                                {{ $product->stock }} unidades
                            @endif
                        </dd>
                        <dt class="col-sm-4">Estado</dt>
                        <dd class="col-sm-8">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</dd>
                        <dt class="col-sm-4">Escala</dt>
                        <dd class="col-sm-8">{{ $product->scale ?: 'No indicada' }}</dd>
                        <dt class="col-sm-4">Material</dt>
                        <dd class="col-sm-8">{{ $product->material ?: 'No indicado' }}</dd>
                        <dt class="col-sm-4">Frecuencia</dt>
                        <dd class="col-sm-8">{{ $product->frequency ?: 'No indicada' }}</dd>
                        <dt class="col-sm-4">Alcance del control</dt>
                        <dd class="col-sm-8">{{ $product->control_range ?: 'No indicado' }}</dd>
                        <dt class="col-sm-4">Características</dt>
                        <dd class="col-sm-8">{{ $product->features ?: 'Sin características adicionales' }}</dd>
                        <dt class="col-sm-4">Ventas asociadas</dt>
                        <dd class="col-sm-8">{{ $product->sale_details_count }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
