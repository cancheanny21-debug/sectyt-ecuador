<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_uses_database_totals_and_only_earned_income(): void
    {
        $admin = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Excavadoras',
            'description' => null,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Excavadora agotada',
            'brand' => 'HUINA',
            'model' => '1580',
            'price' => 580,
            'stock' => 0,
            'is_active' => true,
        ]);
        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Excavadora baja',
            'brand' => 'HUINA',
            'model' => '1535',
            'price' => 95,
            'stock' => 2,
            'is_active' => true,
        ]);
        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Excavadora disponible',
            'brand' => 'HUINA',
            'model' => '1592',
            'price' => 150,
            'stock' => 10,
            'is_active' => true,
        ]);

        $customer = Customer::query()->create([
            'first_name' => 'Andrés',
            'last_name' => 'Demostración',
            'email' => 'andres.demo@sectyt.test',
        ]);

        $this->sale($customer, 100, Sale::STATUS_PENDING, '2026-12-01');
        $this->sale($customer, 150, Sale::STATUS_CONFIRMED, '2026-12-02');
        $this->sale($customer, 40, Sale::STATUS_DELIVERED, '2026-12-03');
        $this->sale($customer, 80, Sale::STATUS_CANCELLED, '2026-12-04');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('products', 3);
        $response->assertViewHas('categories', 1);
        $response->assertViewHas('customers', 1);
        $response->assertViewHas('units', 12);
        $response->assertViewHas('outOfStock', 1);
        $response->assertViewHas('lowStock', 1);
        $response->assertViewHas('sales', 4);
        $response->assertViewHas('pendingOrders', 1);
        $response->assertViewHas('confirmedIncome', 190.0);
        $response->assertSee('1580');
        $response->assertSee('1535');
        $response->assertDontSee('1592');
        $response->assertSee('Andrés Demostración');
        $response->assertSee('$190.00');
        $response->assertSee('Menú');
    }

    public function test_dashboard_shows_empty_states_when_there_are_no_sales_or_alerts(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Todavía no hay pedidos registrados.')
            ->assertSee('No hay productos agotados ni con stock bajo.')
            ->assertSee('$0.00');
    }

    private function sale(Customer $customer, float $total, string $status, string $date): void
    {
        Sale::query()->create([
            'customer_id' => $customer->id,
            'sale_date' => $date,
            'total' => $total,
            'payment_method' => 'Efectivo',
            'status' => $status,
        ]);
    }
}
