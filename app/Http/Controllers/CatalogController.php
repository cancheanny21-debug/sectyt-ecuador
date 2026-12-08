<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Lista los productos activos con la búsqueda y los filtros del visitante.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('shop.catalog', [
            'products' => $this->query($filters)->paginate(8)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Product::query()->active()->select('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'heading' => 'Catálogo',
            'intro' => 'Vehículos y combos registrados en la base de datos.',
            'lockCategory' => false,
        ]);
    }

    /**
     * Muestra solo la categoría de combos publicada en el catálogo.
     */
    public function promotions(Request $request): View
    {
        $filters = $this->filters($request);
        $category = Category::query()->where('name', 'Combos y promociones')->first();
        $products = $category === null
            ? Product::query()->whereRaw('0 = 1')->paginate(8)
            : $this->query([...$filters, 'category_id' => $category->id])->paginate(8)->withQueryString();

        return view('shop.catalog', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Product::query()->active()->select('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'heading' => 'Combos y promociones',
            'intro' => 'Precios por unidad de los combos publicados en el catálogo.',
            'lockCategory' => true,
        ]);
    }

    /**
     * Ficha de un producto activo, con otros de la misma categoría.
     */
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $related = Product::query()
            ->active()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderBy('name')
            ->orderBy('model')
            ->limit(4)
            ->get();

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:80'],
            'category_id' => ['nullable', 'integer'],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'min:0'],
            'availability' => ['nullable', 'in:available,out'],
            'sort' => ['nullable', 'in:name,price_asc,price_desc'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function query(array $filters): Builder
    {
        return Product::query()
            ->active()
            ->with('category')
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $query->where(function (Builder $inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('model', 'like', $term);
                });
            })
            ->when(filled($filters['brand'] ?? null), fn (Builder $query) => $query->where('brand', $filters['brand']))
            ->when(filled($filters['category_id'] ?? null), fn (Builder $query) => $query->where('category_id', $filters['category_id']))
            ->when(filled($filters['price_min'] ?? null), fn (Builder $query) => $query->where('price', '>=', $filters['price_min']))
            ->when(filled($filters['price_max'] ?? null), fn (Builder $query) => $query->where('price', '<=', $filters['price_max']))
            ->when(($filters['availability'] ?? null) === 'available', fn (Builder $query) => $query->available())
            ->when(($filters['availability'] ?? null) === 'out', fn (Builder $query) => $query->outOfStock())
            ->when(($filters['sort'] ?? 'name') === 'price_asc', fn (Builder $query) => $query->orderBy('price'))
            ->when(($filters['sort'] ?? 'name') === 'price_desc', fn (Builder $query) => $query->orderByDesc('price'))
            ->when(! in_array($filters['sort'] ?? 'name', ['price_asc', 'price_desc'], true), function (Builder $query) {
                $query->orderBy('name')->orderBy('model');
            });
    }
}
