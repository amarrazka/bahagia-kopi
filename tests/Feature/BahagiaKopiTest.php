<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BahagiaKopiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_displays_seeded_menu(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bahagia Kopi');
        $response->assertSee('Kopi Bahagia');
        $response->assertDontSee('id="publicOrderForm"', false);

        $orderPage = $this->get('/order');
        $orderPage->assertStatus(200);
        $orderPage->assertSee('Pemesanan Mandiri');
        $orderPage->assertSee('id="publicOrderForm"', false);
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_staff_can_login_and_perform_crud(): void
    {
        $this->seed();

        $user = User::where('email', 'admin@bahagiakopi.id')->firstOrFail();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->actingAs($user);

        // Create Category
        $this->post('/admin/categories', [
            'name' => 'Seasonal Drink',
            'description' => 'Menu musiman terbatas',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('name', 'Seasonal Drink')->firstOrFail();

        // Create Menu
        $this->post('/admin/menus', [
            'category_id' => $category->id,
            'name' => 'Es Kopi Susu Aren Spesial',
            'description' => 'Menu uji coba',
            'price' => 28000,
            'stock' => 25,
            'is_available' => '1',
            'is_signature' => '1',
        ])->assertRedirect('/admin/menus');

        $menu = Menu::where('name', 'Es Kopi Susu Aren Spesial')->firstOrFail();

        // Create Customer
        $this->post('/admin/customers', [
            'name' => 'Siti Aminah',
            'phone' => '081299998888',
            'email' => 'siti@example.com',
        ])->assertRedirect('/admin/customers');

        $customer = Customer::where('phone', '081299998888')->firstOrFail();

        // Create Order
        $this->post('/admin/orders', [
            'customer_id' => $customer->id,
            'order_type' => 'dine_in',
            'table_number' => 'Meja 05',
            'status' => 'pending',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 2],
            ],
        ])->assertRedirect('/admin/orders');

        $order = Order::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame(56000, $order->total_price);

        // Update & Delete Order
        $this->put("/admin/orders/{$order->id}", [
            'customer_id' => $customer->id,
            'order_type' => 'takeaway',
            'status' => 'completed',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ])->assertRedirect("/admin/orders/{$order->id}");

        $this->assertSame(28000, $order->fresh()->total_price);

        $this->delete("/admin/orders/{$order->id}")->assertRedirect('/admin/orders');
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_public_customer_can_order_and_pay_with_qris(): void
    {
        $this->seed();

        $menu = Menu::where('name', 'Kopi Bahagia')->firstOrFail();

        $response = $this->post('/order', [
            'customer_name' => 'Rina Wijaya',
            'customer_phone' => '081234567899',
            'order_type' => 'dine_in',
            'table_number' => 'Meja 03',
            'notes' => 'Less sugar',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 2],
            ],
        ]);

        $order = Order::where('payment_method', 'qris')->latest()->firstOrFail();
        $response->assertRedirect("/order/{$order->order_code}");

        $this->assertSame($menu->price * 2, $order->total_price);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertNull($order->user_id);

        $qrisPage = $this->get("/order/{$order->order_code}");
        $qrisPage->assertStatus(200);
        $qrisPage->assertSee($order->order_code);
        $qrisPage->assertSee('MAR GEMING SLIBAW, PENGEN');
        $qrisPage->assertSee('qris-bahagia-kopi.jpg');

        $confirm = $this->post("/order/{$order->order_code}/confirm-payment", [
            'payment_reference' => 'GoPay Rina',
        ]);
        $confirm->assertRedirect("/order/{$order->order_code}");

        $this->assertSame('pending_verification', $order->fresh()->payment_status);
        $this->assertSame('GoPay Rina', $order->fresh()->payment_reference);

        $staff = User::where('email', 'admin@bahagiakopi.id')->firstOrFail();
        $this->actingAs($staff);

        $this->get('/admin/orders')
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee('Self-Order (QRIS)');

        $this->post("/admin/orders/{$order->id}/verify-payment")
            ->assertRedirect("/admin/orders/{$order->id}");

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('preparing', $order->fresh()->status);
    }

    public function test_public_dine_in_order_requires_table_number(): void
    {
        $this->seed();
        $menu = Menu::firstOrFail();

        $response = $this->post('/order', [
            'customer_name' => 'Andi',
            'customer_phone' => '081111222333',
            'order_type' => 'dine_in',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ]);

        $response->assertSessionHasErrors(['table_number']);
    }
}
