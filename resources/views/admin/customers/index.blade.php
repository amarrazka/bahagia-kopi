@extends('layouts.admin')

@section('title', 'Pelanggan — Bahagia Kopi')
@section('page-title', 'Data Pelanggan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama / no. HP..." style="width: 240px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>

    <a href="{{ route('admin.customers.create') }}" class="btn btn-kopi">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Catatan</th>
                    <th>Total Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td class="fw-semibold">{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td class="text-muted small">{{ $customer->notes ?? '-' }}</td>
                        <td><span class="badge text-bg-secondary">{{ $customer->orders_count }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $customers->links('pagination::bootstrap-5') }}</div>
@endsection
