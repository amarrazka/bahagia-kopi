<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderPlacementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $orders = Order::with(['customer', 'user', 'items.menu'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        $menus = Menu::with('category')->where('is_available', true)->orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'menus'));
    }

    public function store(Request $request, OrderPlacementService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_type' => ['required', Rule::in(array_keys(Order::TYPES))],
            'table_number' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $orderService->createOrder([
            'customer_id' => $data['customer_id'] ?? null,
            'user_id' => Auth::id(),
            'order_type' => $data['order_type'],
            'table_number' => $data['table_number'] ?? null,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ], $data['items']);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan baru berhasil dibuat.');
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'user', 'items.menu.category']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $order->load(['items.menu']);
        $customers = Customer::orderBy('name')->get();
        $menus = Menu::with('category')->where('is_available', true)->orderBy('name')->get();

        return view('admin.orders.edit', compact('order', 'customers', 'menus'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_type' => ['required', Rule::in(array_keys(Order::TYPES))],
            'table_number' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data, $order) {
            $order->items()->delete();

            $total = 0;
            foreach ($data['items'] as $itemData) {
                $menu = Menu::findOrFail($itemData['menu_id']);
                $qty = (int) $itemData['quantity'];
                $subtotal = $menu->price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $qty,
                    'unit_price' => $menu->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update([
                'customer_id' => $data['customer_id'] ?? null,
                'order_type' => $data['order_type'],
                'table_number' => $data['order_type'] === 'dine_in' ? ($data['table_number'] ?? null) : null,
                'total_price' => $total,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    public function verifyPayment(Order $order): RedirectResponse
    {
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => $order->paid_at ?? now(),
            'status' => $order->status === 'pending' ? 'preparing' : $order->status,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pembayaran QRIS telah diverifikasi lunas.');
    }
}
