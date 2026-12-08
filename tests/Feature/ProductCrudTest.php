<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_create_show_update_and_delete_a_product(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Excavadoras',
            'description' => 'Categoría de prueba',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Excavadora de prueba',
            'brand' => 'HUINA',
            'model' => 'TEST-01',
            'category_id' => $category->id,
            'description' => 'Excavadora a control remoto.',
            'price' => '120.50',
            'stock' => 4,
            'scale' => '1:14',
            'material' => 'ABS',
            'frequency' => '2.4 GHz',
            'control_range' => '30 metros',
            'features' => 'Luces.',
            'is_active' => 1,
            'image' => UploadedFile::fake()->createWithContent(
                'excavadora.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
            ),
        ]);

        $product = Product::query()->where('model', 'TEST-01')->first();

        $this->assertNotNull($product);
        $response->assertRedirect(route('admin.products.show', $product));
        Storage::disk('public')->assertExists($product->image);

        $this->actingAs($admin)
            ->get(route('admin.products.show', $product))
            ->assertOk()
            ->assertSee('Excavadora de prueba')
            ->assertSee('120.50');

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Excavadora editada',
            'brand' => 'HUINA',
            'model' => 'TEST-01',
            'category_id' => $category->id,
            'price' => '130.00',
            'stock' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.show', $product));

        $this->assertSame('Excavadora editada', $product->fresh()->name);
        $this->assertSame('130.00', $product->fresh()->price);

        $image = $product->image;

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_product_form_rejects_invalid_price_duplicate_model_and_bad_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Volquetas',
            'description' => 'Categoría de prueba',
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Volqueta HUINA',
            'brand' => 'HUINA',
            'model' => '1553',
            'price' => 70,
            'stock' => 10,
            'is_active' => true,
        ]);

        $payload = [
            'name' => 'Volqueta repetida',
            'brand' => 'HUINA',
            'model' => '1553',
            'category_id' => $category->id,
            'price' => 0,
            'stock' => -1,
            'is_active' => 1,
            'image' => UploadedFile::fake()->create('manual.pdf', 100, 'application/pdf'),
        ];

        $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), $payload)
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['price', 'stock', 'model', 'image']);
    }

    public function test_product_with_sales_cannot_be_deleted(): void
    {
        $admin = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Camiones',
            'description' => 'Categoría de prueba',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Camión tractor HUINA',
            'brand' => 'HUINA',
            'model' => '1501',
            'price' => 150,
            'stock' => 10,
            'is_active' => true,
        ]);
        $customer = Customer::query()->create([
            'first_name' => 'Cliente',
            'last_name' => 'Demostración',
            'email' => 'cliente.demo@sectyt.test',
        ]);
        $sale = Sale::query()->create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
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
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.edit', $product))
            ->assertSessionHas('error');

        $this->assertModelExists($product);
        $this->assertTrue($product->fresh()->is_active);
    }
}
