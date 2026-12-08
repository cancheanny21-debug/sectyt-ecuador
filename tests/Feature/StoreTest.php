<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_searches_filters_and_hides_inactive_products(): void
    {
        $excavators = Category::query()->create(['name' => 'Excavadoras', 'description' => null]);
        $combos = Category::query()->create(['name' => 'Combos y promociones', 'description' => null]);

        $this->product($excavators, 'Excavadora HUINA', 'HUINA', '1580', 580, 0, true);
        $cheap = $this->product($excavators, 'Volqueta HUINA', 'HUINA', '1553', 70, 10, true);
        $this->product($excavators, 'Excavadora VOLVO', 'VOLVO', 'E598', 250, 10, true);
        $this->product($combos, 'Combo HUINA 1535 + 1553', 'HUINA', '1535 + 1553', 150, 5, true);
        $this->product($excavators, 'Oculto', 'HUINA', 'OCULTO', 10, 4, false);

        $this->get(route('shop.catalog', ['q' => '1580']))
            ->assertOk()
            ->assertSee('1580')
            ->assertSee('Agotado')
            ->assertDontSee('OCULTO');

        $this->get(route('shop.catalog', ['brand' => 'VOLVO']))
            ->assertOk()
            ->assertSee('E598')
            ->assertDontSee('1553');

        $this->get(route('shop.catalog', ['price_max' => 80, 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('1553')
            ->assertDontSee('E598');

        $this->get(route('shop.catalog', ['sort' => 'price_desc']))
            ->assertOk()
            ->assertSeeInOrder(['$580.00', '$250.00', '$150.00', '$70.00']);

        $this->get(route('shop.promotions'))
            ->assertOk()
            ->assertSee('1535 + 1553')
            ->assertDontSee('E598');

        $this->get(route('shop.products.show', $cheap))
            ->assertOk()
            ->assertSee('No indicada en el catálogo')
            ->assertSee('$70.00');
    }

    public function test_cart_uses_the_database_price_and_blocks_stock_mistakes(): void
    {
        $category = Category::query()->create(['name' => 'Excavadoras', 'description' => null]);
        $product = $this->product($category, 'Excavadora HUINA', 'HUINA', '1535', 95, 2, true);
        $soldOut = $this->product($category, 'Excavadora HUINA', 'HUINA', '1580', 580, 0, true);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('$190.00')
            ->assertDontSee('$2.00');

        $this->from(route('cart.index'))
            ->patch(route('cart.update', $product), ['quantity' => 3])
            ->assertSessionHas('error');

        $this->assertSame(2, session('cart')[$product->id]);

        $this->from(route('shop.products.show', $soldOut))
            ->post(route('cart.store'), [
                'product_id' => $soldOut->id,
                'quantity' => 1,
            ])
            ->assertSessionHas('error');

        $this->assertArrayNotHasKey($soldOut->id, session('cart'));

        $this->delete(route('cart.destroy', $product))
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertSee('El carrito está vacío.');
    }

    private function product(
        Category $category,
        string $name,
        string $brand,
        string $model,
        float $price,
        int $stock,
        bool $active,
    ): Product {
        return Product::query()->create([
            'category_id' => $category->id,
            'name' => $name,
            'brand' => $brand,
            'model' => $model,
            'description' => 'Ficha de prueba.',
            'price' => $price,
            'stock' => $stock,
            'is_active' => $active,
        ]);
    }
}
