<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bahagiakopi.id'],
            [
                'name' => 'Admin Bahagia Kopi',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $barista = User::updateOrCreate(
            ['email' => 'barista@bahagiakopi.id'],
            [
                'name' => 'Barista Bahagia',
                'password' => Hash::make('password'),
                'role' => 'worker',
            ]
        );

        $categoriesData = [
            [
                'name' => 'Signature Coffee',
                'description' => 'Racikan kopi susu dan kopi signature khas Bahagia Kopi.',
                'menus' => [
                    ['name' => 'Kopi Bahagia', 'description' => 'Kopi susu signature dengan gula aren khas Bahagia Kopi yang creamy dan manis pas.', 'price' => 25000, 'stock' => 60, 'is_signature' => true],
                    ['name' => 'Kopi Semangat', 'description' => 'Espresso double shot dengan susu segar dan sentuhan karamel ringan.', 'price' => 25000, 'stock' => 55, 'is_signature' => true],
                    ['name' => "Bu'le / Madam", 'description' => 'Perpaduan kopi susu lembut dengan aroma vanila dan krim spesial.', 'price' => 25000, 'stock' => 45, 'is_signature' => true],
                    ['name' => 'Ais Kopi Hitam Persik', 'description' => 'Kopi hitam dingin segar dengan infusi sirup buah persik.', 'price' => 25000, 'stock' => 40, 'is_signature' => false],
                    ['name' => 'Ais Kopi Hitam Stroberi', 'description' => 'Kopi hitam dingin dengan rasa manis asam stroberi yang menyegarkan.', 'price' => 25000, 'stock' => 40, 'is_signature' => false],
                ],
            ],
            [
                'name' => 'Espresso & Classic',
                'description' => 'Pilihan kopi klasik berbasis espresso panas maupun dingin.',
                'menus' => [
                    ['name' => 'Americano', 'description' => 'Double shot espresso disajikan dengan air panas atau es batu.', 'price' => 22000, 'stock' => 70, 'is_signature' => false],
                    ['name' => 'Café Latte', 'description' => 'Espresso dengan steamed milk lembut dan microfoam tipis.', 'price' => 25000, 'stock' => 65, 'is_signature' => false],
                    ['name' => 'Cappuccino', 'description' => 'Keseimbangan espresso, steamed milk, dan foam tebal yang kaya.', 'price' => 25000, 'stock' => 50, 'is_signature' => false],
                    ['name' => 'Mochaccino', 'description' => 'Paduan espresso, cokelat premium, dan susu segar.', 'price' => 30000, 'stock' => 45, 'is_signature' => false],
                ],
            ],
            [
                'name' => 'Non-Kopi & Chilled Tea',
                'description' => 'Minuman cokelat, matcha, dan teh dingin rasa buah.',
                'menus' => [
                    ['name' => 'Signature Chocolate', 'description' => 'Cokelat pekat creamy yang nikmat disajikan panas atau dingin.', 'price' => 30000, 'stock' => 50, 'is_signature' => true],
                    ['name' => 'Matcha Latte', 'description' => 'Bubuk matcha Jepang autentik berpadu dengan susu segar.', 'price' => 30000, 'stock' => 45, 'is_signature' => false],
                    ['name' => 'Chilled Lychee Tea', 'description' => 'Teh dingin menyegarkan dengan aroma dan buah leci.', 'price' => 25000, 'stock' => 60, 'is_signature' => false],
                    ['name' => 'Chilled Peach Tea', 'description' => 'Teh dingin dengan kesegaran rasa buah persik.', 'price' => 25000, 'stock' => 60, 'is_signature' => false],
                    ['name' => 'Chilled Pandan Tea', 'description' => 'Teh dingin beraroma pandan wangi khas Nusantara.', 'price' => 25000, 'stock' => 40, 'is_signature' => false],
                ],
            ],
            [
                'name' => 'Makanan & Camilan',
                'description' => 'Rice bowl, dimsum, toast, dan pastry pendamping ngopi.',
                'menus' => [
                    ['name' => 'Rice Bowl Ayam Pedazz', 'description' => 'Nasi hangat dengan ayam goreng renyah dan sambal pedazz khas.', 'price' => 35000, 'stock' => 30, 'is_signature' => true],
                    ['name' => 'Rice Bowl Ayam Nanban', 'description' => 'Ayam krispi dengan saus nanban manis gurih dan saus tartar.', 'price' => 36000, 'stock' => 30, 'is_signature' => false],
                    ['name' => 'Dimsum Ayam Udang', 'description' => '4 pcs dimsum kukus hangat dengan saus chili oil.', 'price' => 24000, 'stock' => 40, 'is_signature' => false],
                    ['name' => 'Cream Cheese Bagel', 'description' => 'Bagel panggang hangat dengan olesan cream cheese lembut.', 'price' => 26000, 'stock' => 25, 'is_signature' => false],
                    ['name' => 'Bento Cake Mini', 'description' => 'Kue mini lembut cocok untuk teman minum kopi atau perayaan kecil.', 'price' => 45000, 'stock' => 15, 'is_signature' => false],
                ],
            ],
        ];

        $allMenus = [];
        foreach ($categoriesData as $catData) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($catData['name'])],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                ]
            );

            foreach ($catData['menus'] as $menuData) {
                $menu = Menu::updateOrCreate(
                    ['name' => $menuData['name']],
                    [
                        'category_id' => $category->id,
                        'description' => $menuData['description'],
                        'price' => $menuData['price'],
                        'stock' => $menuData['stock'],
                        'is_signature' => $menuData['is_signature'],
                        'is_available' => true,
                    ]
                );
                $allMenus[$menu->name] = $menu;
            }
        }

        $customers = [
            Customer::updateOrCreate(
                ['phone' => '081234567890'],
                ['name' => 'Raka Pratama', 'email' => 'raka@example.com', 'notes' => 'Suka less sugar']
            ),
            Customer::updateOrCreate(
                ['phone' => '082198765432'],
                ['name' => 'Nadia Kusuma', 'email' => 'nadia@example.com', 'notes' => 'Langganan pagi sebelum kerja']
            ),
            Customer::updateOrCreate(
                ['phone' => '085611223344'],
                ['name' => 'Dimas Wijaya', 'email' => 'dimas@example.com', 'notes' => 'Sering pesan Rice Bowl + Kopi Semangat']
            ),
        ];

        if (Order::count() === 0) {
            $sampleOrders = [
                [
                    'order_code' => 'BHG-20261130-001',
                    'customer_id' => $customers[0]->id,
                    'user_id' => $admin->id,
                    'order_type' => 'dine_in',
                    'table_number' => 'Meja 03',
                    'status' => 'completed',
                    'notes' => 'Kopi Bahagia less sugar',
                    'items' => [
                        ['menu' => $allMenus['Kopi Bahagia'], 'qty' => 2],
                        ['menu' => $allMenus['Dimsum Ayam Udang'], 'qty' => 1],
                    ],
                ],
                [
                    'order_code' => 'BHG-20261130-002',
                    'customer_id' => $customers[1]->id,
                    'user_id' => $barista->id,
                    'order_type' => 'takeaway',
                    'table_number' => null,
                    'status' => 'preparing',
                    'notes' => 'Pakai cup terpisah',
                    'items' => [
                        ['menu' => $allMenus['Matcha Latte'], 'qty' => 1],
                        ['menu' => $allMenus['Cream Cheese Bagel'], 'qty' => 1],
                    ],
                ],
                [
                    'order_code' => 'BHG-20261130-003',
                    'customer_id' => $customers[2]->id,
                    'user_id' => $admin->id,
                    'order_type' => 'dine_in',
                    'table_number' => 'Meja 07',
                    'status' => 'pending',
                    'notes' => null,
                    'items' => [
                        ['menu' => $allMenus['Kopi Semangat'], 'qty' => 1],
                        ['menu' => $allMenus['Rice Bowl Ayam Pedazz'], 'qty' => 1],
                    ],
                ],
            ];

            foreach ($sampleOrders as $orderData) {
                $total = 0;
                foreach ($orderData['items'] as $item) {
                    $total += $item['menu']->price * $item['qty'];
                }

                $order = Order::create([
                    'order_code' => $orderData['order_code'],
                    'customer_id' => $orderData['customer_id'],
                    'user_id' => $orderData['user_id'],
                    'order_type' => $orderData['order_type'],
                    'table_number' => $orderData['table_number'],
                    'total_price' => $total,
                    'status' => $orderData['status'],
                    'notes' => $orderData['notes'],
                ]);

                foreach ($orderData['items'] as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu']->id,
                        'quantity' => $item['qty'],
                        'unit_price' => $item['menu']->price,
                        'subtotal' => $item['menu']->price * $item['qty'],
                    ]);
                }
            }
        }
    }
}
