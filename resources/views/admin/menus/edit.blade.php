@extends('layouts.admin')

@section('title', 'Edit Menu — Bahagia Kopi')
@section('page-title', 'Edit Menu: ' . $menu->name)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width: 720px;">
    <form action="{{ route('admin.menus.update', $menu) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Menu <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}" min="1000" step="500"
                       class="form-control @error('price') is-invalid @enderror" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $menu->stock) }}" min="0"
                       class="form-control @error('stock') is-invalid @enderror" required>
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $menu->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-4 mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_available">Tersedia untuk dipesan</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_signature" name="is_signature" value="1" {{ old('is_signature', $menu->is_signature) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_signature">Menu Signature</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kopi">Perbarui Menu</button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
