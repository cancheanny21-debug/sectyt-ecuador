@extends('layouts.admin')

@section('title', $category->name.' | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $category->name }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sectyt">Editar</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark">Volver</a>
        </div>
    </div>
    <div class="card sectyt-card shadow-sm mb-4">
        <div class="card-body">
            <p class="mb-1 text-secondary">Descripción</p>
            <p class="mb-0">{{ $category->description ?: 'Sin descripción' }}</p>
        </div>
    </div>
    <div class="card sectyt-card shadow-sm">
        <div class="card-body">
            <h2 class="h5">Productos asociados ({{ $category->products->count() }})</h2>
            @forelse ($category->products as $product)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $product->name }} {{ $product->model }}</span>
                    <span>{{ $product->isOutOfStock() ? 'Agotado' : $product->stock.' en stock' }}</span>
                </div>
            @empty
                <p class="text-secondary mb-0">Esta categoría todavía no tiene productos.</p>
            @endforelse
        </div>
    </div>
@endsection
