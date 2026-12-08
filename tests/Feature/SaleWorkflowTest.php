<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_waits_for_confirmation_before_changing_stock(): void
    {
        $admin = User::factory()->create();
        $product = $this->product(95, 5);

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('shop.orders.store'), [
                'first_name' => 'Carla',
                'last_name' => 'Pedido',
                'email' => 'carla.pedido@sectyt.test',
                'payment_method' => 'Efectivo',
                'price' => 1,
            ])
            ->assertRedirect();

        $sale = Sale::query()->first();
        $this->assertNotNull($sale);
        $this->assertSame(Sale::STATUS_PENDING, $sale->status);
        $this->assertSame('190.00', $sale->total);
        $this->assertSame('95.00', $sale->details()->first()->unit_price);
        $this->assertNull($sale->user_id);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertNull(session('cart'));

        $this->get(route('shop.orders.show', $sale))
            ->assertOk()
            ->assertSee('$190.00');

        $this->actingAs($admin)
            ->post(route('admin.sales.confirm', $sale))
            ->assertRedirect(route('admin.sales.show', $sale));
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)
            ->post(route('admin.sales.confirm', $sale))
            ->assertSessionHas('error');
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)->post(route('admin.sales.deliver', $sale));
        $this->assertSame(Sale::STATUS_DELIVERED, $sale->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)->post(route('admin.sales.cancel', $sale));
        $this->assertSame(5, $product->fresh()->stock);

        $this->actingAs($admin)
            ->post(route('admin.sales.cancel', $sale))
            ->assertSessionHas('error');
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_confirmation_does_not_oversell_when_two_orders_compete(): void
    {
        $admin = User::factory()->create();
        $product = $this->product(70, 4);
        $customer = Customer::query()->create([
            'first_name' => 'Luis',
            'last_name' => 'Ficticio',
            'email' => 'luis.ficticio@sectyt.test',
        ]);
        $service = app(SaleService::class);
        $first = $service->register($customer, [['product_id' => $product->id, 'quantity' => 3]], 'Transferencia', $admin->id);
        $second = $service->register($customer, [['product_id' => $product->id, 'quantity' => 3]], 'Transferencia', $admin->id);

        $this->actingAs($admin)->post(route('admin.sales.confirm', $first));
        $this->actingAs($admin)
            ->post(route('admin.sales.confirm', $second))
            ->assertSessionHas('error');

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(Sale::STATUS_PENDING, $second->fresh()->status);
    }

    public function test_cancelling_a_pending_sale_leaves_stock_unchanged(): void
    {
        $admin = User::factory()->create();
        $product = $this->product(75, 10);
        $customer = Customer::query()->create([
            'first_name' => 'María',
            'last_name' => 'Ejemplo',
            'email' => 'maria.ejemplo@sectyt.test',
        ]);
        $sale = app(SaleService::class)->register(
            $customer,
            [['product_id' => $product->id, 'quantity' => 4]],
            'Tarjeta',
            null,
        );

        $this->actingAs($admin)->post(route('admin.sales.cancel', $sale));

        $this->assertSame(Sale::STATUS_CANCELLED, $sale->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_guest_cannot_open_sales_and_admin_cannot_sell_more_than_stock(): void
    {
        $admin = User::factory()->create();
        $product = $this->product(150, 2);
        $customer = Customer::query()->create([
            'first_name' => 'Andrés',
            'last_name' => 'Demostración',
            'email' => 'andres.demo@sectyt.test',
        ]);

        $this->get(route('admin.sales.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->from(route('admin.sales.create'))
            ->post(route('admin.sales.store'), [
                'customer_id' => $customer->id,
                'payment_method' => 'Efectivo',
                'lines' => [
                    ['product_id' => $product->id, 'quantity' => 9],
                ],
            ])
            ->assertSessionHas('error');

        $this->assertSame(0, Sale::query()->count());
        $this->assertSame(2, $product->fresh()->stock);
    }

    private function product(float $price, int $stock): Product
    {
        $category = Category::query()->firstOrCreate(
            ['name' => 'Excavadoras'],
            ['description' => null],
        );

        return Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Excavadora HUINA',
            'brand' => 'HUINA',
            'model' => 'M-'.$price.'-'.$stock.'-'.Product::query()->count(),
            'price' => $price,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }
}
