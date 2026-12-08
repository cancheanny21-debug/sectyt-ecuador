@extends('layouts.shop')

@section('title', 'Pedido '.$sale->id.' | SECTYT ECUADOR')

@section('content')
    <div class="container py-4">
        <h1 class="h3">Pedido {{ $sale->id }}</h1>
        <p class="text-secondary">Estado: <span class="text-capitalize">{{ $sale->status }}</span>. El pago declarado es {{ $sale->payment_method }} y no se realizó ningún cobro.</p>
        <div class="card sectyt-card shadow-sm">
            <div class="card-body">
                <p class="mb-1"><strong>{{ $sale->customer->fullName() }}</strong></p>
                <p class="text-secondary">{{ $sale->customer->email }} · {{ $sale->sale_date->format('d/m/Y') }}</p>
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
    </div>
@endsection
