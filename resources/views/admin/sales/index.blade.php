@extends('layouts.admin')

@section('title', 'Ventas | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Ventas</h1>
        <a href="{{ route('admin.sales.create') }}" class="btn btn-sectyt">Nuevo pedido</a>
    </div>

    <form method="GET" action="{{ route('admin.sales.index') }}" class="card sectyt-card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label for="status" class="form-label">Estado</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Todos</option>
                    @foreach (['pendiente', 'confirmado', 'entregado', 'cancelado'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-dark">Filtrar</button>
            <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card sectyt-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Pago declarado</th>
                        <th>Estado</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>{{ $sale->sale_date->format('d/m/Y') }}</td>
                            <td>{{ $sale->customer->fullName() }}</td>
                            <td>{{ $sale->payment_method }}</td>
                            <td class="text-capitalize">{{ $sale->status }}</td>
                            <td class="text-end">${{ number_format((float) $sale->total, 2) }}</td>
                            <td class="text-end"><a href="{{ route('admin.sales.show', $sale) }}" class="btn btn-sm btn-outline-dark">Ver</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No hay pedidos con ese filtro.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($sales->hasPages())
            <div class="card-body">{{ $sales->links() }}</div>
        @endif
    </div>
@endsection
