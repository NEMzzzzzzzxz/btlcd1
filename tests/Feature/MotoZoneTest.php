<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MotoZoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_and_eloquent_relationships_work()
    {
        $this->seed(DatabaseSeeder::class);

        $moto = Motorcycle::with(['brand', 'category', 'spec', 'promotions'])->first();
        $this->assertNotNull($moto);
        // n-1
        $this->assertInstanceOf(Brand::class, $moto->brand);
        $this->assertInstanceOf(Category::class, $moto->category);
        // 1-1
        $this->assertNotNull($moto->spec);
        $this->assertEquals($moto->id, $moto->spec->motorcycle_id);
        // n-n
        $this->assertGreaterThan(0, $moto->promotions->count());

        $order = Order::with(['customer', 'user', 'items', 'warranty'])->first();
        $this->assertNotNull($order);
        // n-1 & 1-n & 1-1
        $this->assertInstanceOf(Customer::class, $order->customer);
        $this->assertGreaterThan(0, $order->items->count());
        $this->assertNotNull($order->warranty);
        $this->assertEquals($order->id, $order->warranty->order_id);
    }

    public function test_storefront_pages_render_and_online_order_creates_warranty_and_deducts_stock()
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('MOTO');

        $moto = Motorcycle::where('stock', '>', 2)->first();
        $initialStock = $moto->stock;

        $this->get(route('store.motorcycles.show', $moto->slug))
            ->assertStatus(200)
            ->assertSee($moto->name)
            ->assertSee($moto->spec->engine_type);

        $response = $this->post(route('store.motorcycles.order', $moto->slug), [
            'full_name' => 'Nguyễn Test Mua Xe',
            'phone' => '0988777666',
            'email' => 'testbuyer@example.com',
            'address' => '100 Hai Bà Trưng, TP.HCM',
            'quantity' => 1,
            'payment_method' => 'bank_transfer',
            'notes' => 'Giao xe trong ngày',
        ]);

        $order = Order::whereHas('customer', function ($q) {
            $q->where('phone', '0988777666');
        })->first();

        $this->assertNotNull($order);
        $this->assertNotNull($order->warranty);
        $response->assertRedirect(route('store.order.success', $order));

        $this->assertEquals($initialStock - 1, $moto->fresh()->stock);
    }

    public function test_admin_routes_require_authentication_and_render_when_logged_in()
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect('/login');

        $admin = User::where('email', 'admin@motozone.vn')->first();
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertStatus(200);
        $this->get(route('admin.erd'))->assertStatus(200);
        $this->get(route('admin.brands.index'))->assertStatus(200);
        $this->get(route('admin.categories.index'))->assertStatus(200);
        $this->get(route('admin.motorcycles.index'))->assertStatus(200);
        $this->get(route('admin.promotions.index'))->assertStatus(200);
        $this->get(route('admin.customers.index'))->assertStatus(200);
        $this->get(route('admin.orders.index'))->assertStatus(200);
        $this->get(route('admin.warranties.index'))->assertStatus(200);
    }

    public function test_admin_can_create_motorcycle_with_spec_and_promotions_and_cancel_order_restores_stock()
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@motozone.vn')->first();
        $this->actingAs($admin);

        $brand = Brand::first();
        $category = Category::first();
        $promotion = Promotion::first();

        $createResponse = $this->post(route('admin.motorcycles.store'), [
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Ducati Monster Test 937',
            'model_code' => 'DC-M937-2026',
            'engine_cc' => 937,
            'color' => 'Đỏ Ducati',
            'year' => 2026,
            'price' => 420000000,
            'stock' => 3,
            'status' => 'available',
            'engine_type' => 'Testastretta L-Twin 11°',
            'horsepower' => '111 HP @ 9.250 rpm',
            'torque' => '93 Nm @ 6.500 rpm',
            'transmission' => 'Côn tay 6 cấp Quickshifter',
            'fuel_capacity' => '14 lít',
            'weight_kg' => 188,
            'brake_system' => 'Brembo M4.32 ABS Cornering',
            'seat_height_mm' => 820,
            'promotion_ids' => [$promotion->id],
            'promotion_note' => 'Tặng pô độ chính hãng',
        ]);

        $createResponse->assertRedirect(route('admin.motorcycles.index'));

        $created = Motorcycle::where('model_code', 'DC-M937-2026')->first();
        $this->assertNotNull($created);
        $this->assertEquals('Testastretta L-Twin 11°', $created->spec->engine_type);
        $this->assertCount(1, $created->promotions);

        // Place admin order and then cancel it to verify stock restoration
        $customer = Customer::first();
        $orderResp = $this->post(route('admin.orders.store'), [
            'customer_id' => $customer->id,
            'payment_method' => 'cash',
            'status' => 'confirmed',
            'warranty_months' => 36,
            'items' => [
                [
                    'motorcycle_id' => $created->id,
                    'quantity' => 2,
                    'frame_number' => 'ZDM123456',
                    'engine_number' => 'ZDM-ENG-99',
                ],
            ],
        ]);

        $orderResp->assertRedirect();
        $this->assertEquals(1, $created->fresh()->stock);

        $latestOrder = Order::orderByDesc('id')->first();
        $this->patch(route('admin.orders.status', $latestOrder), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertEquals(3, $created->fresh()->stock);
        $this->assertEquals('void', $latestOrder->warranty->fresh()->status);
    }
}
