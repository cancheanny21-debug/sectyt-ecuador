<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Portada con categorías, vehículos disponibles y combos del catálogo.
     */
    public function index(): View
    {
        $comboCategory = Category::query()->where('name', 'Combos y promociones')->first();

        return view('shop.home', [
            'categories' => Category::query()->withCount([
                'products' => fn ($query) => $query->active(),
            ])->orderBy('name')->get(),
            'featured' => Product::query()
                ->active()
                ->available()
                ->with('category')
                ->when($comboCategory, fn ($query) => $query->where('category_id', '!=', $comboCategory->id))
                ->orderBy('name')
                ->orderBy('model')
                ->limit(4)
                ->get(),
            'combos' => Product::query()
                ->active()
                ->with('category')
                ->when($comboCategory, fn ($query) => $query->where('category_id', $comboCategory->id), fn ($query) => $query->whereRaw('0 = 1'))
                ->orderBy('price')
                ->limit(4)
                ->get(),
        ]);
    }

    /**
     * Presenta el grupo y el alcance académico, sin inventar datos comerciales.
     */
    public function about(): View
    {
        return view('shop.about');
    }

    /**
     * El catálogo no publica teléfono, dirección ni correo.
     */
    public function contact(): View
    {
        return view('shop.contact');
    }
}
