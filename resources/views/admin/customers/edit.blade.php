@extends('layouts.admin')

@section('title', 'Edit Pelanggan — Bahagia Kopi')
@section('page-title', 'Edit Pelanggan: ' . $customer->name)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width: 640px;">
    <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Nomor HP <span class="text-danger">*</span></label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                   class="form-control @error('phone') is-invalid @enderror" required>
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Catatan Preferensi</label>
            <textarea id="notes" name="notes" rows="2"
                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $customer->notes) }}</textarea>
            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kopi">Perbarui</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
