@extends('layouts.admin')

@section('title', 'Nuevo pedido | SECTYT ECUADOR')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Registrar pedido</h1>
        <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-dark">Volver</a>
    </div>
    <form method="POST" action="{{ route('admin.sales.store') }}" class="card sectyt-card shadow-sm">
        @csrf
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">Cliente</label>
                    <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Seleccione</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>{{ $customer->fullName() }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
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
            <h2 class="h6">Productos</h2>
            <p class="text-secondary small">El precio se toma de la base de datos al guardar. El stock se descuenta al confirmar.</p>
            <div id="sale-lines" class="d-flex flex-column gap-2">
                @for ($index = 0; $index < max(3, count(old('lines', []))); $index++)
                    <div class="row g-2 sale-line">
                        <div class="col-md-8">
                            <label class="form-label">Producto</label>
                            <select name="lines[{{ $index }}][product_id]" class="form-select">
                                <option value="">Sin producto</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected((string) old('lines.'.$index.'.product_id') === (string) $product->id)>
                                        {{ $product->name }} {{ $product->model }} — ${{ number_format((float) $product->price, 2) }} — stock {{ $product->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cantidad</label>
                            <input name="lines[{{ $index }}][quantity]" type="number" min="1" value="{{ old('lines.'.$index.'.quantity', 1) }}" class="form-control">
                        </div>
                    </div>
                @endfor
            </div>
            @error('lines')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            <button type="button" class="btn btn-outline-dark btn-sm mt-3" id="add-sale-line">Agregar línea</button>
        </div>
        <div class="card-footer bg-white border-0 px-3 pb-3">
            <button type="submit" class="btn btn-sectyt">Guardar pedido pendiente</button>
        </div>
    </form>
    <template id="sale-line-template">
        <div class="row g-2 sale-line">
            <div class="col-md-8">
                <label class="form-label">Producto</label>
                <select class="form-select line-product">
                    <option value="">Sin producto</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} {{ $product->model }} — ${{ number_format((float) $product->price, 2) }} — stock {{ $product->stock }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad</label>
                <input type="number" min="1" value="1" class="form-control line-quantity">
            </div>
        </div>
    </template>
    <script>
        document.getElementById('add-sale-line').addEventListener('click', function () {
            const list = document.getElementById('sale-lines');
            const index = list.querySelectorAll('.sale-line').length;
            const fragment = document.getElementById('sale-line-template').content.cloneNode(true);
            const product = fragment.querySelector('.line-product');
            const quantity = fragment.querySelector('.line-quantity');
            product.name = 'lines[' + index + '][product_id]';
            quantity.name = 'lines[' + index + '][quantity]';
            list.appendChild(fragment);
        });
    </script>
@endsection
