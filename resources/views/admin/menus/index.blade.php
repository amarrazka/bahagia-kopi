@extends('layouts.admin')

@section('title', 'Daftar Menu — Bahagia Kopi')
@section('page-title', 'Daftar Menu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.menus.index') }}" class="d-flex flex-wrap gap-2">
        <select name="category_id" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari menu..." style="width: 200px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
    </form>

    <a href="{{ route('admin.menus.create') }}" class="btn btn-kopi">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        <td>
                            <div class="fw-semibold">
                                {{ $menu->name }}
                                @if ($menu->is_signature)
                                    <span class="badge bg-warning text-dark ms-1">Signature</span>
                                @endif
                            </div>
                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($menu->description, 60) }}</div>
                        </td>
                        <td>{{ $menu->category->name }}</td>
                        <td class="fw-semibold">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $menu->stock <= 20 ? 'text-bg-danger' : 'text-bg-light border' }}">
                                {{ $menu->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $menu->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection
