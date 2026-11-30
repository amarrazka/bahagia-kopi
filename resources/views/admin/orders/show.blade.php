@extends('layouts.admin')

@section('title', 'Detail Pesanan — Bahagia Kopi')
@section('page-title', 'Detail Pesanan: ' . $order->order_code)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $order->order_code }}</h4>
            <div class="text-muted small">
                Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} &middot; Kasir: {{ $order->user?->name ?? 'Self-Order (QRIS)' }}
            </div>
        </div>
        <div class="d-flex gap-2">
            @if ($order->payment_method === 'qris' && $order->payment_status !== 'paid')
                <form action="{{ route('admin.orders.verify-payment', $order) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="bi bi-check-circle me-1"></i> Verifikasi Lunas
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="row g-3 mb-4 small">
        <div class="col-sm-3">
            <div class="text-muted">Pelanggan</div>
            <div class="fw-semibold">{{ $order->customer->name ?? 'Walk-in Guest' }}</div>
        </div>
        <div class="col-sm-3">
            <div class="text-muted">Tipe & Meja</div>
            <div class="fw-semibold">
                {{ \App\Models\Order::TYPES[$order->order_type] ?? $order->order_type }}
                {{ $order->table_number ? '(' . $order->table_number . ')' : '' }}
            </div>
        </div>
        <div class="col-sm-3">
            <div class="text-muted">Status Pesanan</div>
            <div class="fw-semibold">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</div>
        </div>
        <div class="col-sm-3">
            <div class="text-muted">Pembayaran</div>
            <div class="fw-semibold">
                {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}
                ({{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }})
            </div>
        </div>
    </div>

    @if ($order->payment_method === 'qris' && ($order->payment_reference || $order->payment_proof_path))
        <div class="alert alert-light border small mb-4">
            <div class="fw-semibold mb-1">Detail Konfirmasi QRIS</div>
            @if ($order->payment_reference)
                <div>Referensi / Pengirim: <strong>{{ $order->payment_reference }}</strong></div>
            @endif
            @if ($order->payment_proof_path)
                <div class="mt-2">
                    <a href="{{ asset($order->payment_proof_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-image me-1"></i> Lihat Bukti Pembayaran
                    </a>
                </div>
            @endif
        </div>
    @endif

    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Menu</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->menu->name }}</div>
                            <div class="small text-muted">{{ $item->menu->category->name }}</div>
                        </td>
                        <td class="text-end">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end fw-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-end fs-5 text-success">Rp{{ number_format($order->total_price, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    @if ($order->notes)
        <div class="alert alert-light border small mb-0">
            <strong>Catatan:</strong> {{ $order->notes }}
        </div>
    @endif
</div>
@endsection
