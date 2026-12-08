<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\SaleStateException;
use App\Http\Requests\SaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Historial de pedidos, con filtro por estado.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $sales = Sale::query()
            ->with('customer')
            ->when(in_array($status, [
                Sale::STATUS_PENDING,
                Sale::STATUS_CONFIRMED,
                Sale::STATUS_DELIVERED,
                Sale::STATUS_CANCELLED,
            ], true), fn ($query) => $query->where('status', $status))
            ->latest('sale_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sales.index', [
            'sales' => $sales,
        ]);
    }

    /**
     * Formulario para armar un pedido desde el panel.
     */
    public function create(): View
    {
        return view('admin.sales.create', [
            'customers' => Customer::query()->orderBy('last_name')->orderBy('first_name')->get(),
            'products' => Product::query()->active()->orderBy('name')->orderBy('model')->get(),
        ]);
    }

    /**
     * Guarda el pedido como pendiente. El administrador queda en user_id.
     */
    public function store(SaleRequest $request, SaleService $sales): RedirectResponse
    {
        try {
            $sale = $sales->register(
                Customer::query()->findOrFail($request->integer('customer_id')),
                $request->input('lines'),
                $request->string('payment_method')->toString(),
                $request->user()->id,
            );
        } catch (InsufficientStockException|SaleStateException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.sales.show', $sale)
            ->with('success', 'Pedido registrado como pendiente. El stock se descuenta al confirmar.');
    }

    /**
     * Detalle del pedido, con las acciones que su estado permite.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'user', 'details.product']);

        return view('admin.sales.show', ['sale' => $sale]);
    }

    /**
     * Confirma y descuenta el inventario.
     */
    public function confirm(Sale $sale, SaleService $sales): RedirectResponse
    {
        return $this->change($sale, fn () => $sales->confirm($sale), 'Pedido confirmado. El stock fue descontado.');
    }

    /**
     * Pasa un pedido confirmado a entregado, sin volver a tocar el stock.
     */
    public function deliver(Sale $sale, SaleService $sales): RedirectResponse
    {
        return $this->change($sale, fn () => $sales->deliver($sale), 'Pedido marcado como entregado.');
    }

    /**
     * Cancela. Si el stock ya se había descontado, lo devuelve.
     */
    public function cancel(Sale $sale, SaleService $sales): RedirectResponse
    {
        return $this->change($sale, fn () => $sales->cancel($sale), 'Pedido cancelado.');
    }

    private function change(Sale $sale, callable $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (InsufficientStockException|SaleStateException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.sales.show', $sale)
            ->with('success', $success);
    }
}
