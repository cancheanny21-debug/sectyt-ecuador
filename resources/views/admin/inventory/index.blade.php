@extends('layouts.admin')

@section('title', 'Inventario | SECTYT ECUADOR')

@section('content')
    <h1 class="h3 mb-1">Inventario</h1>
    <p class="text-secondary">El stock bajo agrupa productos con 1 a {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} unidades.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small">Unidades disponibles</div>
                    <div class="fs-3 fw-bold">{{ $units }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small">Stock bajo</div>
                    <div class="fs-3 fw-bold">{{ $lowStock }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small">Agotados</div>
                    <div class="fs-3 fw-bold">{{ $outOfStock }}</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.inventory.index') }}" class="card sectyt-card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label for="q" class="form-label">Buscar</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" class="form-control" placeholder="Nombre, marca o modelo">
            </div>
            <div>
                <label for="stock" class="form-label">Existencia</label>
                <select id="stock" name="stock" class="form-select">
                    <option value="">Todas</option>
                    <option value="low" @selected(request('stock') === 'low')>Stock bajo</option>
                    <option value="out" @selected(request('stock') === 'out')>Agotados</option>
                </select>
            </div>
            <button type="submit" class="btn btn-dark">Filtrar</button>
            <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card sectyt-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th style="min-width: 220px;">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <div class="small text-secondary">{{ $product->brand }} {{ $product->model }}</div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                @if ($product->isOutOfStock())
                                    <span class="badge text-bg-danger">Agotado</span>
                                @elseif ($product->isLowStock())
                                    <span class="badge text-bg-warning">Stock bajo</span>
                                @else
                                    <span class="badge text-bg-success">Disponible</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.inventory.update', $product) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input name="stock" type="number" min="0" step="1" value="{{ $product->stock }}" class="form-control" aria-label="Stock de {{ $product->model }}" required>
                                    <button type="submit" class="btn btn-sectyt">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">No hay productos con ese filtro.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="card-body">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
