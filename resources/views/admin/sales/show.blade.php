@extends('layouts.admin')

@section('title', 'Pedido '.$sale->id.' | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-0">Pedido {{ $sale->id }}</h1>
            <p class="text-secondary mb-0">{{ $sale->sale_date->format('d/m/Y') }} · {{ $sale->customer->fullName() }}</p>
        </div>
        <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-dark">Volver</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card sectyt-card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->name }} {{ $detail->product->model }}</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td>${{ number_format((float) $detail->unit_price, 2) }}</td>
                                    <td class="text-end">${{ number_format((float) $detail->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">${{ number_format((float) $sale->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card sectyt-card shadow-sm">
                <div class="card-body">
                    <p class="mb-1">Estado: <strong class="text-capitalize">{{ $sale->status }}</strong></p>
                    <p class="mb-1">Pago declarado: {{ $sale->payment_method }}</p>
                    <p class="mb-3">Registrado por: {{ $sale->user?->name ?? 'Tienda pública' }}</p>
                    <div class="d-flex flex-column gap-2">
                        @if ($sale->canConfirm())
                            <form method="POST" action="{{ route('admin.sales.confirm', $sale) }}">
                                @csrf
                                <button type="submit" class="btn btn-sectyt w-100">Confirmar y descontar stock</button>
                            </form>
                        @endif
                        @if ($sale->canDeliver())
                            <form method="POST" action="{{ route('admin.sales.deliver', $sale) }}">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100">Marcar entregado</button>
                            </form>
                        @endif
                        @if ($sale->canCancel())
                            <form method="POST" action="{{ route('admin.sales.cancel', $sale) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100">Cancelar pedido</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
