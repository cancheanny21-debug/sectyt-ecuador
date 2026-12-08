@extends('layouts.admin')

@section('title', 'Panel | SECTYT ECUADOR')

@section('content')
    <h1 class="h3 mb-1">Panel administrativo</h1>
    <p class="text-secondary mb-4">Las cifras salen de la base de datos en este momento.</p>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.products.index') }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Productos</div>
                    <div class="fs-3 fw-bold">{{ $products }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.categories.index') }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Categorías</div>
                    <div class="fs-3 fw-bold">{{ $categories }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.customers.index') }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Clientes</div>
                    <div class="fs-3 fw-bold">{{ $customers }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.inventory.index') }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Unidades disponibles</div>
                    <div class="fs-3 fw-bold">{{ $units }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.inventory.index', ['stock' => 'out']) }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Agotados</div>
                    <div class="fs-3 fw-bold">{{ $outOfStock }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.inventory.index', ['stock' => 'low']) }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Stock bajo</div>
                    <div class="fs-3 fw-bold">{{ $lowStock }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.sales.index') }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Ventas registradas</div>
                    <div class="fs-3 fw-bold">{{ $sales }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.sales.index', ['status' => 'pendiente']) }}" class="card sectyt-card shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <div class="text-secondary small">Pedidos pendientes</div>
                    <div class="fs-3 fw-bold">{{ $pendingOrders }}</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card sectyt-card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Ingresos confirmados</div>
                    <div class="fs-3 fw-bold">${{ number_format($confirmedIncome, 2) }}</div>
                    <div class="small text-secondary">Suma de pedidos confirmados y entregados. Los pendientes y cancelados no entran.</div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h5">Accesos rápidos</h2>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.products.create') }}" class="btn btn-sectyt">Nuevo producto</a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-dark">Nueva categoría</a>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-outline-dark">Nuevo cliente</a>
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-dark">Revisar inventario</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Alertas de inventario</h2>
                    <p class="text-secondary small">Productos agotados o con {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} unidades o menos.</p>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($alerts as $product)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $product->name }}</div>
                                            <div class="small text-secondary">{{ $product->brand }} {{ $product->model }} · {{ $product->category->name }}</div>
                                        </td>
                                        <td>
                                            @if ($product->isOutOfStock())
                                                <span class="badge text-bg-danger">Agotado</span>
                                            @else
                                                <span class="badge text-bg-warning">{{ $product->stock }} en stock</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-secondary">No hay productos agotados ni con stock bajo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card sectyt-card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5">Últimos pedidos</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestSales as $sale)
                                    <tr>
                                        <td>
                                            <a class="fw-semibold" href="{{ route('admin.sales.show', $sale) }}">{{ $sale->customer->fullName() }}</a>
                                            <div class="small text-secondary">{{ $sale->sale_date->format('d/m/Y') }}</div>
                                        </td>
                                        <td class="text-capitalize">{{ $sale->status }}</td>
                                        <td class="text-end">${{ number_format((float) $sale->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-secondary">Todavía no hay pedidos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
