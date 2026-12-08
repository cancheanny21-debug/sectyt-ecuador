@extends('layouts.admin')

@section('title', 'Productos | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Productos</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sectyt">
            <i class="bi bi-plus-lg me-1"></i> Nuevo producto
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="card sectyt-card shadow-sm mb-4">
        <div class="card-body row g-3 align-items-end">
            <div class="col-lg-4">
                <label for="q" class="form-label">Buscar</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" class="form-control" placeholder="Nombre, marca o modelo">
            </div>
            <div class="col-md-4 col-lg-2">
                <label for="category_id" class="form-label">Categoría</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label for="brand" class="form-label">Marca</label>
                <select id="brand" name="brand" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label for="availability" class="form-label">Disponibilidad</label>
                <select id="availability" name="availability" class="form-select">
                    <option value="">Todas</option>
                    <option value="available" @selected(request('availability') === 'available')>Con stock</option>
                    <option value="out" @selected(request('availability') === 'out')>Agotados</option>
                    <option value="inactive" @selected(request('availability') === 'inactive')>Inactivos</option>
                </select>
            </div>
            <div class="col-md-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Filtrar</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card sectyt-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th>Modelo</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <div class="small text-secondary">{{ $product->brand }}</div>
                            </td>
                            <td>{{ $product->model }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td class="fw-semibold">${{ number_format((float) $product->price, 2) }}</td>
                            <td>
                                @if ($product->isOutOfStock())
                                    <span class="badge text-bg-danger">Agotado</span>
                                @else
                                    {{ $product->stock }}
                                @endif
                            </td>
                            <td>{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-dark">Editar</a>
                                @if ($product->sale_details_count > 0)
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Desactivar</a>
                                @else
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteProductModal"
                                        data-action="{{ route('admin.products.destroy', $product) }}"
                                        data-name="{{ $product->name }} {{ $product->model }}"
                                    >Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No hay productos con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="card-body">{{ $products->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductTitle" aria-hidden="true">
        <div class="modal-dialog">
            <form id="deleteProductForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="deleteProductTitle">Eliminar producto</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">¿Confirma la eliminación de <strong id="deleteProductName"></strong>? Esta acción no se puede deshacer.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('deleteProductModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteProductForm').action = button.getAttribute('data-action');
            document.getElementById('deleteProductName').textContent = button.getAttribute('data-name');
        });
    </script>
@endsection
