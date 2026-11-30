@extends('layouts.admin')

@section('title', 'Pesanan — Bahagia Kopi')
@section('page-title', 'Daftar Pesanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex flex-wrap gap-2">
        <select name="status" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode / pelanggan..." style="width: 220px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
    </form>

    <a href="{{ route('admin.orders.create') }}" class="btn btn-kopi">
        <i class="bi bi-plus-lg me-1"></i> Buat Pesanan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tipe / Meja</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Kasir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php
                        $badge = match($order->status) {
                            'completed' => 'success',
                            'preparing' => 'info',
                            'cancelled' => 'danger',
                            default => 'warning',
                        };
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                {{ $order->order_code }}
                            </a>
                            <div class="small text-muted">{{ $order->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td>{{ $order->customer->name ?? 'Walk-in Guest' }}</td>
                        <td>
                            {{ \App\Models\Order::TYPES[$order->order_type] ?? $order->order_type }}
                            @if ($order->table_number)
                                <div class="small text-muted">{{ $order->table_number }}</div>
                            @endif
                        </td>
                        <td><span class="badge text-bg-light border">{{ $order->items->sum('quantity') }} item</span></td>
                        <td class="fw-semibold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $badge }}">
                                {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                            </span>
                            @if ($order->payment_method === 'qris')
                                <div class="mt-1">
                                    <span class="badge rounded-pill text-bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending_verification' ? 'info' : 'secondary') }}">
                                        QRIS: {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="small">{{ $order->user?->name ?? 'Self-Order (QRIS)' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
