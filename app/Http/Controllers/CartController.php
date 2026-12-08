<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\SaleStateException;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Muestra las líneas guardadas en la sesión, con precios leídos de MySQL.
     */
    public function index(Cart $cart): View
    {
        return view('shop.cart', [
            'lines' => $cart->lines(),
            'total' => $cart->total(),
        ]);
    }

    /**
     * Agrega unidades si el producto está activo y alcanza el stock.
     */
    public function store(AddToCartRequest $request, Cart $cart): RedirectResponse
    {
        $product = Product::query()->active()->findOrFail($request->integer('product_id'));
        $quantity = $request->integer('quantity');
        $already = $cart->items()[$product->id] ?? 0;

        if ($product->isOutOfStock()) {
            return back()->with('error', 'Este producto está agotado.');
        }

        if ($already + $quantity > $product->stock) {
            return back()->with('error', 'La cantidad supera el stock disponible ('.$product->stock.').');
        }

        $cart->add($product->id, $quantity);

        return redirect()
            ->route('cart.index')
            ->with('success', $product->name.' '.$product->model.' se agregó al carrito.');
    }

    /**
     * Reemplaza la cantidad de una línea. El precio no viaja en el formulario.
     */
    public function update(UpdateCartRequest $request, Product $product, Cart $cart): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $quantity = $request->integer('quantity');

        if ($quantity > $product->stock) {
            return back()->with('error', 'La cantidad supera el stock disponible ('.$product->stock.').');
        }

        $cart->set($product->id, $quantity);

        return back()->with('success', 'Cantidad actualizada.');
    }

    /**
     * Quita un producto del carrito.
     */
    public function destroy(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product->id);

        return back()->with('success', 'Producto quitado del carrito.');
    }

    /**
     * Deja la sesión del carrito vacía.
     */
    public function clear(Cart $cart): RedirectResponse
    {
        $cart->clear();

        return back()->with('success', 'El carrito quedó vacío.');
    }

    /**
     * Registra el pedido pendiente con el precio de MySQL y vacía el carrito.
     */
    public function checkout(CheckoutRequest $request, Cart $cart, SaleService $sales): RedirectResponse
    {
        $lines = $cart->lines()
            ->map(fn (array $line) => [
                'product_id' => $line['product']->id,
                'quantity' => $line['quantity'],
            ])
            ->all();

        if ($lines === []) {
            return back()->with('error', 'El carrito está vacío.');
        }

        $customer = $this->customerFromCheckout($request);

        try {
            $sale = $sales->register($customer, $lines, $request->string('payment_method')->toString(), null);
        } catch (InsufficientStockException|SaleStateException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        $cart->clear();
        session()->push('placed_orders', $sale->id);

        return redirect()
            ->route('shop.orders.show', $sale)
            ->with('success', 'Pedido registrado. Queda pendiente de confirmación y todavía no descuenta el stock.');
    }

    /**
     * Muestra el comprobante solo al visitante que acaba de registrarlo.
     */
    public function receipt(Sale $sale): View
    {
        abort_unless(in_array($sale->id, session('placed_orders', []), true), 403);

        $sale->load(['customer', 'details.product']);

        return view('shop.receipt', ['sale' => $sale]);
    }

    private function customerFromCheckout(CheckoutRequest $request): Customer
    {
        $email = $request->string('email')->toString();
        $existing = Customer::query()->where('email', $email)->first();

        if ($request->filled('identification')) {
            $clash = Customer::query()
                ->where('identification', $request->input('identification'))
                ->when($existing, fn ($query) => $query->whereKeyNot($existing->id))
                ->exists();

            if ($clash) {
                throw ValidationException::withMessages([
                    'identification' => 'Ya existe un cliente con esa identificación.',
                ]);
            }
        }

        if ($existing) {
            return $existing;
        }

        return Customer::query()->create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'identification' => $request->input('identification'),
            'email' => $email,
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
        ]);
    }
}
