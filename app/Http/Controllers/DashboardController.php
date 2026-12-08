<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Resume el negocio con consultas reales. No hay cifras fijas en la vista.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'products' => Product::query()->count(),
            'categories' => Category::query()->count(),
            'customers' => Customer::query()->count(),
            'units' => (int) Product::query()->sum('stock'),
            'outOfStock' => Product::query()->outOfStock()->count(),
            'lowStock' => Product::query()->lowStock()->count(),
            'sales' => Sale::query()->count(),
            'pendingOrders' => Sale::query()->pending()->count(),
            'confirmedIncome' => (float) Sale::query()->earned()->sum('total'),
            'alerts' => Product::query()
                ->with('category')
                ->where('stock', '<=', Product::LOW_STOCK_THRESHOLD)
                ->orderBy('stock')
                ->orderBy('name')
                ->limit(8)
                ->get(),
            'latestSales' => Sale::query()
                ->with('customer')
                ->latest('sale_date')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
