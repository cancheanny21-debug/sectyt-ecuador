<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Lista las categorías y cuántos productos tiene cada una.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where('name', 'like', $term);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Muestra el formulario para registrar una categoría.
     */
    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category,
        ]);
    }

    /**
     * Valida y guarda una categoría nueva.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create($request->validated());

        return redirect()
            ->route('admin.categories.show', $category)
            ->with('success', 'Categoría registrada correctamente.');
    }

    /**
     * Muestra la categoría y los productos que agrupa.
     */
    public function show(Category $category): View
    {
        $category->load(['products' => fn ($query) => $query->orderBy('name')->orderBy('model')]);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Muestra el formulario con los datos actuales.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Valida y actualiza la categoría.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.show', $category)
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Elimina la categoría solo si no tiene productos asociados.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.show', $category)
                ->with('error', 'No se puede eliminar porque tiene productos asociados.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
