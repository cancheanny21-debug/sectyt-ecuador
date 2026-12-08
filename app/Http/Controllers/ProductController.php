<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\StockRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Lista los productos registrados, con búsqueda, filtros y paginación.
     */
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->withCount('saleDetails')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('brand', 'like', $term)
                        ->orWhere('model', 'like', $term);
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('brand'), function ($query) use ($request) {
                $query->where('brand', $request->string('brand'));
            })
            ->when($request->input('availability') === 'available', fn ($query) => $query->available())
            ->when($request->input('availability') === 'out', fn ($query) => $query->outOfStock())
            ->when($request->input('availability') === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('name')
            ->orderBy('model')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Product::query()->select('brand')->distinct()->orderBy('brand')->pluck('brand'),
        ]);
    }

    /**
     * Muestra el formulario para registrar un producto.
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
            'product' => new Product(['stock' => 0, 'is_active' => true]),
        ]);
    }

    /**
     * Valida y guarda un producto nuevo. El precio sale del formulario ya validado, no de un campo oculto.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::query()->create($data);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Producto registrado correctamente.');
    }

    /**
     * Muestra la ficha de un producto.
     */
    public function show(Product $product): View
    {
        $product->load('category')->loadCount('saleDetails');

        return view('admin.products.show', compact('product'));
    }

    /**
     * Muestra el formulario con los datos actuales del producto.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Valida y actualiza el producto. Si llega una imagen nueva, reemplaza la anterior.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina el producto si no tiene ventas. Si tiene ventas, se conserva y se indica que puede desactivarse.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->saleDetails()->exists()) {
            return redirect()
                ->route('admin.products.edit', $product)
                ->with('error', 'No se puede eliminar porque tiene ventas asociadas. Puede cambiar su estado a inactivo.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    /**
     * Muestra las existencias reales y permite corregir el stock.
     */
    public function inventory(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->input('stock') === 'low', fn ($query) => $query->lowStock())
            ->when($request->input('stock') === 'out', fn ($query) => $query->outOfStock())
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('model', 'like', $term)
                        ->orWhere('brand', 'like', $term);
                });
            })
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventory.index', [
            'products' => $products,
            'units' => (int) Product::query()->sum('stock'),
            'outOfStock' => Product::query()->outOfStock()->count(),
            'lowStock' => Product::query()->lowStock()->count(),
        ]);
    }

    /**
     * Actualiza solo el stock. El precio y los demás datos no se tocan.
     */
    public function updateStock(StockRequest $request, Product $product): RedirectResponse
    {
        $product->update([
            'stock' => $request->integer('stock'),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Stock de '.$product->name.' '.$product->model.' actualizado.');
    }
}
