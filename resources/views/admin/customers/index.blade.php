@extends('layouts.admin')

@section('title', 'Clientes | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-0">Clientes</h1>
            <p class="text-secondary mb-0">Los registros de demostración son ficticios.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-sectyt">Nuevo cliente</a>
    </div>

    <form method="GET" action="{{ route('admin.customers.index') }}" class="card sectyt-card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap gap-2">
            <input name="q" type="search" value="{{ request('q') }}" class="form-control" style="max-width: 360px;" placeholder="Nombre, correo o identificación">
            <button type="submit" class="btn btn-dark">Buscar</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card sectyt-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Cliente</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Ventas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $customer->fullName() }}</div>
                                <div class="small text-secondary">{{ $customer->identification ?: 'Sin identificación' }}</div>
                            </td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?: 'Sin teléfono' }}</td>
                            <td>{{ $customer->sales_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-dark">Editar</a>
                                @if ($customer->sales_count === 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCustomerModal" data-action="{{ route('admin.customers.destroy', $customer) }}" data-name="{{ $customer->fullName() }}">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">No hay clientes con esa búsqueda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($customers->hasPages())
            <div class="card-body">{{ $customers->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="deleteCustomerForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5">Eliminar cliente</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">¿Confirma la eliminación de <strong id="deleteCustomerName"></strong>?</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('deleteCustomerModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteCustomerForm').action = button.getAttribute('data-action');
            document.getElementById('deleteCustomerName').textContent = button.getAttribute('data-name');
        });
    </script>
@endsection
