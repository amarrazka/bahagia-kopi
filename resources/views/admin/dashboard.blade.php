@extends('layouts.admin')

@section('title', 'Dashboard — Bahagia Kopi')
@section('page-title', 'Dashboard Bahagia Kopi')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="text-muted small">Total Menu</div>
            <div class="fs-3 fw-bold">{{ $stats['menus'] }}</div>
            <div class="small text-muted">{{ $stats['categories'] }} kategori</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="text-muted small">Pelanggan Terdaftar</div>
            <div class="fs-3 fw-bold">{{ $stats['customers'] }}</div>
            <div class="small text-muted">Member & reguler</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="text-muted small">Total Pesanan</div>
            <div class="fs-3 fw-bold">{{ $stats['orders'] }}</div>
            <div class="small text-warning fw-semibold">{{ $stats['active_orders'] }} sedang aktif</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="text-muted small">Pendapatan (Selesai)</div>
            <div class="fs-3 fw-bold text-success">Rp{{ number_format($stats['revenue'], 0, ',', '.') }}</div>
            <div class="small text-muted">Dari pesanan selesai</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <a href="{{ route('admin.orders.create') }}" class="btn btn-kopi btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Pesanan Baru
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Tipe</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td>{{ $order->customer->name ?? 'Walk-in Guest' }}</td>
                                    <td>{{ \App\Models\Order::TYPES[$order->order_type] ?? $order->order_type }}</td>
                                    <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $badge = match($order->status) {
                                                'completed' => 'success',
                                                'preparing' => 'info',
                                                'cancelled' => 'danger',
                                                default => 'warning',
                                            };
                                        @endphp
                                        <span class="badge text-bg-{{ $badge }}">
                                            {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0">Stok Menipis (&le; 20)</h5>
            </div>
            <div class="card-body">
                @forelse ($lowStockMenus as $menu)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $menu->name }}</div>
                            <div class="small text-muted">{{ $menu->category->name }}</div>
                        </div>
                        <span class="badge text-bg-danger">{{ $menu->stock }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Semua stok menu aman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
