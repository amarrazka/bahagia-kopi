<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderPlacementService
{
    /**
     * Create an order along with its line items inside a database transaction.
     *
     * @param  array<string, mixed>  $attributes
     * @param  array<int, array{menu_id: int|string, quantity: int|string}>  $items
     */
    public function createOrder(array $attributes, array $items): Order
    {
        return DB::transaction(function () use ($attributes, $items): Order {
            $order = Order::create([
                'order_code' => $this->generateOrderCode(),
                'customer_id' => $attributes['customer_id'] ?? null,
                'user_id' => $attributes['user_id'] ?? null,
                'order_type' => $attributes['order_type'],
                'table_number' => $attributes['order_type'] === 'dine_in'
                    ? ($attributes['table_number'] ?? null)
                    : null,
                'total_price' => 0,
                'payment_method' => $attributes['payment_method'] ?? 'cash',
                'payment_status' => $attributes['payment_status'] ?? 'unpaid',
                'status' => $attributes['status'] ?? 'pending',
                'notes' => $attributes['notes'] ?? null,
            ]);

            $totalPrice = $this->attachOrderItems($order, $items);
            $order->update(['total_price' => $totalPrice]);

            return $order->fresh(['customer', 'items.menu']);
        });
    }

    /**
     * Find an existing customer by phone or create a new customer record.
     */
    public function resolveCustomer(string $name, string $phone): Customer
    {
        $normalizedPhone = preg_replace('/\s+/', '', trim($phone));

        $customer = Customer::where('phone', $normalizedPhone)->first();
        if ($customer) {
            if ($customer->name !== $name) {
                $customer->update(['name' => $name]);
            }

            return $customer;
        }

        return Customer::create([
            'name' => $name,
            'phone' => $normalizedPhone,
        ]);
    }

    /**
     * @param  array<int, array{menu_id: int|string, quantity: int|string}>  $items
     */
    private function attachOrderItems(Order $order, array $items): int
    {
        $totalPrice = 0;

        foreach ($items as $itemData) {
            $menu = Menu::findOrFail($itemData['menu_id']);
            $quantity = (int) $itemData['quantity'];
            $subtotal = $menu->price * $quantity;
            $totalPrice += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'quantity' => $quantity,
                'unit_price' => $menu->price,
                'subtotal' => $subtotal,
            ]);
        }

        return $totalPrice;
    }

    private function generateOrderCode(): string
    {
        return 'BHG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }
}
