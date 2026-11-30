<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderPlacementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicOrderController extends Controller
{
    public function create(Request $request): View
    {
        $categories = \App\Models\Category::with(['menus' => function ($query) {
            $query->where('is_available', true)->orderByDesc('is_signature')->orderBy('name');
        }])->orderBy('name')->get();

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderByDesc('is_signature')
            ->orderBy('name')
            ->get();

        return view('public.order-create', compact('categories', 'menus'));
    }

    public function store(Request $request, OrderPlacementService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'order_type' => ['required', Rule::in(array_keys(Order::TYPES))],
            'table_number' => ['nullable', 'string', 'max:20', 'required_if:order_type,dine_in'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => [
                'required',
                Rule::exists('menus', 'id')->where('is_available', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'table_number.required_if' => 'Nomor meja wajib diisi untuk pesanan Dine In.',
            'items.required' => 'Pilih minimal 1 menu sebelum membuat pesanan.',
            'items.min' => 'Pilih minimal 1 menu sebelum membuat pesanan.',
        ]);

        $customer = $orderService->resolveCustomer(
            $data['customer_name'],
            $data['customer_phone']
        );

        $order = $orderService->createOrder([
            'customer_id' => $customer->id,
            'user_id' => null,
            'order_type' => $data['order_type'],
            'table_number' => $data['table_number'] ?? null,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ], $data['items']);

        return redirect()
            ->route('orders.qris.show', $order->order_code)
            ->with('success', 'Pesanan berhasil dibuat! Silakan scan QRIS di bawah untuk menyelesaikan pembayaran.');
    }

    public function show(string $orderCode): View
    {
        $order = Order::with(['customer', 'items.menu.category'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('public.order-qris', compact('order'));
    }

    public function confirmPayment(Request $request, string $orderCode): RedirectResponse
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        $data = $request->validate([
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'payment_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $proofPath = $order->payment_proof_path;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = $order->order_code . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/payment-proofs');
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $proofPath = 'uploads/payment-proofs/' . $filename;
        }

        $order->update([
            'payment_status' => 'pending_verification',
            'payment_reference' => $data['payment_reference'] ?? $order->payment_reference,
            'payment_proof_path' => $proofPath,
            'paid_at' => $order->paid_at ?? now(),
        ]);

        return redirect()
            ->route('orders.qris.show', $order->order_code)
            ->with('success', 'Konfirmasi pembayaran QRIS diterima! Barista kami sedang memverifikasi pesanan Anda.');
    }
}
