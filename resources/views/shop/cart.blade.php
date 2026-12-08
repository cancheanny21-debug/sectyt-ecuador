@extends('layouts.shop')

@section('title', 'Carrito | SECTYT ECUADOR')

@section('content')
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 mb-0">Carrito</h1>
            @if ($lines->isNotEmpty())
                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Vaciar carrito</button>
                </form>
            @endif
        </div>
        <p class="text-secondary">Los precios se leen de la base de datos. Registrar el pedido lo deja pendiente: el stock se descuenta cuando el administrador lo confirma. No hay cobro real.</p>

        <div class="card sectyt-card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lines as $line)
                            <tr>
                                <td>
                                    <a href="{{ route('shop.products.show', $line['product']) }}">{{ $line['product']->name }}</a>
                                    <div class="small text-secondary">{{ $line['product']->brand }} {{ $line['product']->model }}</div>
                                    @if ($line['quantity'] > $line['product']->stock)
                                        <div class="small text-danger">La cantidad supera el stock actual ({{ $line['product']->stock }}).</div>
                                    @endif
                                </td>
                                <td>${{ number_format((float) $line['product']->price, 2) }}</td>
                                <td style="min-width: 160px;">
                                    <form method="POST" action="{{ route('cart.update', $line['product']) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input name="quantity" type="number" min="1" max="{{ max($line['product']->stock, 1) }}" value="{{ $line['quantity'] }}" class="form-control" aria-label="Cantidad de {{ $line['product']->model }}" required>
                                        <button type="submit" class="btn btn-outline-dark btn-sm">Actualizar</button>
                                    </form>
                                </td>
                                <td>${{ number_format($line['subtotal'], 2) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.destroy', $line['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Quitar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-secondary py-4 text-center">El carrito está vacío.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($lines->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th>${{ number_format($total, 2) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        @if ($lines->isNotEmpty())
            <form method="POST" action="{{ route('shop.orders.store') }}" class="card sectyt-card shadow-sm mt-4">
                @csrf
                <div class="card-body">
                    <h2 class="h5">Registrar pedido</h2>
                    <p class="text-secondary">El método de pago es una declaración. No se procesa ningún cobro.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">Nombres</label>
                            <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Apellidos</label>
                            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="identification" class="form-label">Identificación</label>
                            <input id="identification" name="identification" type="text" value="{{ old('identification') }}" class="form-control @error('identification') is-invalid @enderror">
                            @error('identification')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="phone" class="form-label">Teléfono</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label for="address" class="form-label">Dirección</label>
                            <input id="address" name="address" type="text" value="{{ old('address') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="payment_method" class="form-label">Método de pago declarado</label>
                            <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">Seleccione</option>
                                @foreach (\App\Models\Sale::PAYMENT_METHODS as $method)
                                    <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 px-3 pb-3">
                    <button type="submit" class="btn btn-sectyt">Registrar pedido</button>
                </div>
            </form>
        @endif
    </div>
@endsection
