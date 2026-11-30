@extends('layouts.admin')

@section('title', 'Buat Pesanan — Bahagia Kopi')
@section('page-title', 'Buat Pesanan Baru')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4">
    <form action="{{ route('admin.orders.store') }}" method="POST">
        @csrf
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="customer_id" class="form-label">Pelanggan (Opsional)</label>
                <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                    <option value="">Walk-in Guest</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="order_type" class="form-label">Tipe Pesanan <span class="text-danger">*</span></label>
                <select id="order_type" name="order_type" class="form-select @error('order_type') is-invalid @enderror" required>
                    @foreach (\App\Models\Order::TYPES as $key => $label)
                        <option value="{{ $key }}" {{ old('order_type', 'dine_in') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('order_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label for="table_number" class="form-label">No. Meja</label>
                <input type="text" id="table_number" name="table_number" value="{{ old('table_number') }}"
                       class="form-control @error('table_number') is-invalid @enderror" placeholder="Meja 01">
                @error('table_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ old('status', 'pending') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5 class="fw-bold mb-3">Item Pesanan</h5>
        @error('items')
            <div class="alert alert-danger small">{{ $message }}</div>
        @enderror

        <div id="order-items-container" class="d-grid gap-2 mb-3">
            <div class="row g-2 align-items-center order-item-row">
                <div class="col-md-7">
                    <select name="items[0][menu_id]" class="form-select menu-select" required>
                        <option value="">Pilih Menu...</option>
                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}" data-price="{{ $menu->price }}">
                                {{ $menu->name }} — Rp{{ number_format($menu->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[0][quantity]" value="1" min="1" class="form-control qty-input" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-outline-danger remove-item-btn" disabled>Hapus</button>
                </div>
            </div>
        </div>

        <button type="button" id="add-item-btn" class="btn btn-sm btn-outline-secondary mb-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Baris Menu
        </button>

        <div class="mb-3">
            <label for="notes" class="form-label">Catatan Pesanan</label>
            <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Contoh: less sugar, es dipisah">{{ old('notes') }}</textarea>
        </div>

        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
            <div class="fs-5 fw-bold">
                Estimasi Total: <span id="order-total-preview" class="text-success">Rp0</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-kopi">Simpan Pesanan</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('order-items-container');
    const addBtn = document.getElementById('add-item-btn');
    const totalPreview = document.getElementById('order-total-preview');
    let rowIndex = 1;

    function updateTotal() {
        let total = 0;
        container.querySelectorAll('.order-item-row').forEach(row => {
            const select = row.querySelector('.menu-select');
            const qty = parseInt(row.querySelector('.qty-input').value || '0', 10);
            const price = parseInt(select.selectedOptions[0]?.dataset.price || '0', 10);
            total += price * qty;
        });
        totalPreview.textContent = 'Rp' + total.toLocaleString('id-ID');

        const rows = container.querySelectorAll('.order-item-row');
        rows.forEach(row => {
            row.querySelector('.remove-item-btn').disabled = rows.length === 1;
        });
    }

    addBtn.addEventListener('click', () => {
        const firstRow = container.querySelector('.order-item-row');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelector('.menu-select').name = `items[${rowIndex}][menu_id]`;
        newRow.querySelector('.menu-select').value = '';
        newRow.querySelector('.qty-input').name = `items[${rowIndex}][quantity]`;
        newRow.querySelector('.qty-input').value = 1;
        container.appendChild(newRow);
        rowIndex++;
        updateTotal();
    });

    container.addEventListener('change', updateTotal);
    container.addEventListener('input', updateTotal);
    container.addEventListener('click', (e) => {
        if (e.target.closest('.remove-item-btn')) {
            e.target.closest('.order-item-row').remove();
            updateTotal();
        }
    });

    updateTotal();
});
</script>
@endpush
