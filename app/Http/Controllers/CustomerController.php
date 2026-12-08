<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Lista los clientes de demostración y los registrados en el panel.
     */
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->withCount('sales')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('identification', 'like', $term);
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Muestra el formulario para registrar un cliente.
     */
    public function create(): View
    {
        return view('admin.customers.create', [
            'customer' => new Customer,
        ]);
    }

    /**
     * Valida y guarda un cliente. No se usan datos personales reales.
     */
    public function store(CustomerRequest $request): RedirectResponse
    {
        $customer = Customer::query()->create($request->validated());

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Muestra la ficha del cliente.
     */
    public function show(Customer $customer): View
    {
        $customer->loadCount('sales');

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Muestra el formulario con los datos actuales.
     */
    public function edit(Customer $customer): View
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Valida y actualiza el cliente.
     */
    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Elimina el cliente solo si no tiene ventas asociadas.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->sales()->exists()) {
            return redirect()
                ->route('admin.customers.show', $customer)
                ->with('error', 'No se puede eliminar porque tiene ventas asociadas.');
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
