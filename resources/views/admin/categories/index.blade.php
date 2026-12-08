@extends('layouts.admin')

@section('title', 'Categorías | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Categorías</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sectyt">Nueva categoría</a>
    </div>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="card sectyt-card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap gap-2">
            <input name="q" type="search" value="{{ request('q') }}" class="form-control" style="max-width: 320px;" placeholder="Buscar por nombre">
            <button type="submit" class="btn btn-dark">Buscar</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card sectyt-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Productos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>{{ $category->description ?: 'Sin descripción' }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-dark">Editar</a>
                                @if ($category->products_count === 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal" data-action="{{ route('admin.categories.destroy', $category) }}" data-name="{{ $category->name }}">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">No hay categorías con ese nombre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="card-body">{{ $categories->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="deleteCategoryForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5">Eliminar categoría</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">¿Confirma la eliminación de <strong id="deleteCategoryName"></strong>?</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('deleteCategoryModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteCategoryForm').action = button.getAttribute('data-action');
            document.getElementById('deleteCategoryName').textContent = button.getAttribute('data-name');
        });
    </script>
@endsection
