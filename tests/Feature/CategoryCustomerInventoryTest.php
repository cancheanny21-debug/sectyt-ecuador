<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCustomerInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_can_be_managed_and_blocked_when_it_has_products(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Categoría de aula',
            'description' => 'Solo para la prueba',
        ])->assertRedirect();

        $category = Category::query()->where('name', 'Categoría de aula')->first();
        $this->assertNotNull($category);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Categoría editada',
            'description' => 'Texto actualizado',
        ])->assertRedirect(route('admin.categories.show', $category));

        $this->assertSame('Categoría editada', $category->fresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);

        $used = Category::query()->create(['name' => 'Con productos', 'description' => null]);
        Product::query()->create([
            'category_id' => $used->id,
            'name' => 'Producto ligado',
            'brand' => 'HUINA',
            'model' => 'LIGADO',
            'price' => 10,
            'stock' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $used))
            ->assertSessionHas('error');
        $this->assertModelExists($used);
    }

    public function test_customer_validation_and_sale_protection(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.customers.create'))
            ->post(route('admin.customers.store'), [
                'first_name' => 'Ana',
                'last_name' => 'Prueba',
                'email' => 'correo-invalido',
            ])
            ->assertSessionHasErrors('email');

        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'first_name' => 'Ana',
            'last_name' => 'Prueba',
            'email' => 'ana.prueba@sectyt.test',
            'phone' => '0991111111',
            'address' => 'Dirección de demostración',
        ])->assertRedirect();

        $customer = Customer::query()->where('email', 'ana.prueba@sectyt.test')->first();
        $this->assertNotNull($customer);

        $category = Category::query()->create(['name' => 'Camiones', 'description' => null]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Camión',
            'brand' => 'HUINA',
            'model' => '1501',
            'price' => 150,
            'stock' => 4,
            'is_active' => true,
        ]);
        $sale = Sale::query()->create([
            'customer_id' => $customer->id,
            'sale_date' => now()->toDateString(),
            'total' => 150,
            'payment_method' => 'Efectivo',
            'status' => Sale::STATUS_PENDING,
        ]);
        SaleDetail::query()->create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 150,
            'subtotal' => 150,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.customers.destroy', $customer))
            ->assertSessionHas('error');
        $this->assertModelExists($customer);
    }

    public function test_inventory_updates_stock_from_the_database(): void
    {
        $admin = User::factory()->create();
        $category = Category::query()->create(['name' => 'Excavadoras', 'description' => null]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Excavadora HUINA',
            'brand' => 'HUINA',
            'model' => '1535',
            'price' => 95,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.index'))
            ->assertOk()
            ->assertSee('10');

        $this->actingAs($admin)
            ->from(route('admin.inventory.index'))
            ->patch(route('admin.inventory.update', $product), ['stock' => 2])
            ->assertRedirect(route('admin.inventory.index'))
            ->assertSessionHas('success');

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertTrue($product->fresh()->isLowStock());
    }
}
