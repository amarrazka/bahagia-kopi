@extends('layouts.app')

@section('title', 'Pesan Menu & Bayar QRIS — Bahagia Kopi')

@section('navbar_actions')
    <a href="{{ route('home') }}#menu"
       class="flex items-center gap-1 text-cream/70 hover:text-pink text-sm font-medium transition-colors duration-200">
        <i class="bi bi-book"></i>
        <span>Lihat Menu</span>
    </a>
@endsection

@section('content')
<section class="py-6 lg:py-10 min-h-screen bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <a href="{{ route('home') }}#menu"
                   class="inline-flex items-center gap-1 text-pink hover:text-pink-dark text-sm font-semibold transition-colors mb-1">
                    <i class="bi bi-arrow-left"></i> Kembali ke Menu
                </a>
                <h1 class="font-display font-extrabold text-espresso text-3xl">Pemesanan Mandiri &amp; QRIS</h1>
                <p class="text-muted text-sm mt-1">Pilih menu di kiri, lengkapi data pemesan di panel kanan.</p>
            </div>
            {{-- Live Cart Counter --}}
            <div class="flex items-center gap-2 bg-white border border-pink/20 px-4 py-2 rounded-full shadow-sm text-sm">
                <i class="bi bi-bag-heart-fill text-pink"></i>
                <span class="text-ink">Dipilih: <strong id="headerOrderCount">0</strong> item</span>
                <span class="text-muted">·</span>
                <strong class="text-pink" id="headerOrderTotal">Rp0</strong>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 mb-5 text-sm">
            <p class="font-bold mb-1"><i class="bi bi-exclamation-triangle-fill mr-1"></i> Pesanan belum dapat diproses:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Main Grid: Left (menu list) + Right (cart + form) --}}
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6 items-start">

            {{-- ============ LEFT COLUMN: Menu List ============ --}}
            <div class="lg:col-span-4">

                {{-- Search + Filter Bar --}}
                <div class="bg-white rounded-2xl shadow-sm border border-pink/10 p-4 mb-4">
                    {{-- Search --}}
                    <div class="relative mb-3">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted">
                            <i class="bi bi-search text-sm"></i>
                        </span>
                        <input type="text"
                               id="orderMenuSearch"
                               class="w-full pl-9 pr-4 py-2.5 border border-pink/20 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all"
                               placeholder="Cari nama menu..."
                               aria-label="Cari menu">
                    </div>

                    {{-- Category Filter Pills --}}
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                        <button type="button"
                                class="pill-filter js-cat-tab active text-xs font-semibold px-3 py-1.5 rounded-full border transition-all"
                                data-category="all">
                            Semua
                        </button>
                        @foreach ($categories as $cat)
                            @if ($cat->menus->isNotEmpty())
                            <button type="button"
                                    class="pill-filter js-cat-tab text-xs font-semibold px-3 py-1.5 rounded-full border transition-all"
                                    data-category="{{ $cat->slug }}">
                                {{ $cat->name }}
                            </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Menu Cards --}}
                <div class="grid gap-3" id="orderMenuList">
                    @foreach ($menus as $menu)
                    <div class="bg-white rounded-2xl border border-pink/10 hover:border-pink/30 shadow-sm overflow-hidden transition-all js-order-menu-card"
                         data-category="{{ $menu->category->slug }}"
                         data-search="{{ strtolower($menu->name . ' ' . $menu->description . ' ' . $menu->category->name) }}">
                        <div class="flex items-center">
                            {{-- Photo --}}
                            <div class="w-24 h-24 sm:w-28 sm:h-28 flex-shrink-0 overflow-hidden">
                                <img src="{{ $menu->photoUrl() }}"
                                     alt="{{ $menu->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 p-3 sm:p-4">
                                <div class="flex flex-wrap gap-1.5 mb-1">
                                    <span class="text-xs font-semibold bg-latte text-pink px-2 py-0.5 rounded-full">
                                        {{ $menu->category->name }}
                                    </span>
                                    @if ($menu->is_signature)
                                    <span class="text-xs font-semibold bg-pink text-espresso px-2 py-0.5 rounded-full">
                                        ⭐ Signature
                                    </span>
                                    @endif
                                </div>
                                <h4 class="font-display font-bold text-espresso text-base leading-tight">{{ $menu->name }}</h4>
                                @if($menu->description)
                                <p class="text-muted text-xs mt-0.5 line-clamp-1">{{ $menu->description }}</p>
                                @endif
                            </div>

                            {{-- Price + Action --}}
                            <div class="flex flex-col items-end gap-2 pr-3 sm:pr-4 flex-shrink-0">
                                <span class="font-bold text-pink text-sm whitespace-nowrap">
                                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                                <div class="menu-action-slot"
                                     data-menu-id="{{ $menu->id }}"
                                     data-menu-name="{{ $menu->name }}"
                                     data-menu-price="{{ $menu->price }}"
                                     data-menu-category="{{ $menu->category->name }}"
                                     data-menu-stock="{{ $menu->stock ?? 50 }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ============ RIGHT COLUMN: Cart + Form ============ --}}
            <div class="lg:col-span-3 lg:sticky lg:top-20">
                <div class="bg-white rounded-2xl shadow-md border border-pink/10 p-5">
                    <h2 class="font-display font-bold text-espresso text-lg mb-4 flex items-center gap-2">
                        <i class="bi bi-bag-heart-fill text-pink"></i>
                        Ringkasan Pesanan
                    </h2>

                    {{-- Empty State --}}
                    <div id="orderEmptyState" class="text-center py-10 text-muted">
                        <div class="text-5xl mb-3">🛍️</div>
                        <p class="font-semibold text-sm">Belum ada menu dipilih</p>
                        <p class="text-xs mt-1">Klik <strong>Tambah</strong> pada menu di kiri</p>
                    </div>

                    {{-- Order Form --}}
                    <form id="publicOrderForm"
                          action="{{ route('orders.public.store') }}"
                          method="POST"
                          class="hidden flex-col gap-3">
                        @csrf

                        {{-- Cart Items --}}
                        <div id="cartItemsList" class="grid gap-2 max-h-56 overflow-y-auto pr-1 hidden-scrollbar"></div>
                        <div id="cartHiddenInputs"></div>

                        {{-- Total --}}
                        <div class="flex items-center justify-between bg-latte rounded-xl px-4 py-3">
                            <span class="font-semibold text-sm text-espresso">Total Pembayaran</span>
                            <span class="font-bold text-pink text-lg" id="summaryCartTotal">Rp0</span>
                        </div>

                        {{-- Clear Cart --}}
                        <button type="button" id="clearCartBtn"
                                class="hidden text-xs text-muted hover:text-red-500 underline text-left transition-colors">
                            Hapus semua item
                        </button>

                        {{-- Customer Name --}}
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-espresso mb-1">
                                Nama Pemesan <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="customer_name"
                                   name="customer_name"
                                   value="{{ old('customer_name') }}"
                                   class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all"
                                   placeholder="Contoh: Budi Santoso"
                                   required>
                        </div>

                        {{-- Customer Phone --}}
                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold text-espresso mb-1">
                                No. WhatsApp / HP <span class="text-red-500">*</span>
                            </label>
                            <input type="tel"
                                   id="customer_phone"
                                   name="customer_phone"
                                   value="{{ old('customer_phone') }}"
                                   class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all"
                                   placeholder="Contoh: 081234567890"
                                   required>
                        </div>

                        {{-- Order Type + Table Number --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="order_type" class="block text-xs font-semibold text-espresso mb-1">Tipe Pesanan</label>
                                <select id="order_type" name="order_type"
                                        class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all bg-white">
                                    <option value="dine_in" {{ old('order_type', 'dine_in') === 'dine_in' ? 'selected' : '' }}>Dine In</option>
                                    <option value="takeaway" {{ old('order_type') === 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                                </select>
                            </div>
                            <div id="tableNumberGroup">
                                <label for="table_number" class="block text-xs font-semibold text-espresso mb-1">
                                    Nomor Meja <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="table_number"
                                       name="table_number"
                                       value="{{ old('table_number') }}"
                                       class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all"
                                       placeholder="Meja 04">
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="notes" class="block text-xs font-semibold text-espresso mb-1">Catatan (Opsional)</label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="2"
                                      class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all resize-none"
                                      placeholder="Less sugar, es dipisah...">{{ old('notes') }}</textarea>
                        </div>

                        {{-- QRIS Info --}}
                        <div class="bg-latte border border-pink/20 rounded-xl px-4 py-3 text-xs">
                            <div class="flex items-center gap-2 font-bold text-espresso mb-1">
                                <i class="bi bi-qr-code-scan text-pink text-base"></i>
                                QRIS GoPay Merchant
                            </div>
                            <p class="text-muted leading-relaxed">
                                Merchant: <strong class="text-espresso">MAR GEMING SLIBAW, PENGEN</strong><br>
                                Kode QRIS muncul setelah pesanan dibuat.
                            </p>
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 bg-pink hover:bg-pink-dark text-espresso font-bold py-3 rounded-xl text-sm transition-colors duration-200 shadow-md shadow-pink/20">
                            <i class="bi bi-qr-code text-base"></i>
                            Buat Pesanan &amp; Scan QRIS
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Smooth scrollbar for cart list */
    .hidden-scrollbar::-webkit-scrollbar { width: 4px; }
    .hidden-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .hidden-scrollbar::-webkit-scrollbar-thumb { background: #F49AC1; border-radius: 4px; }

    /* Filter pills */
    .pill-filter {
        border-color: rgba(216, 107, 154, 0.3);
        color: #6B5E66;
        background-color: #FFFFFF;
    }
    .pill-filter:hover {
        border-color: #F49AC1;
        color: #1F1B1E;
    }
    .pill-filter.active {
        background-color: #F49AC1;
        border-color: #F49AC1;
        color: #1F1B1E;
    }
</style>
@endpush

@push('scripts')
<script>
(() => {
    const STORAGE_KEY = 'bahagia_kopi_cart_v1';
    const formatRupiah = (amount) => 'Rp' + Number(amount || 0).toLocaleString('id-ID');

    const loadCart = () => {
        try { const raw = localStorage.getItem(STORAGE_KEY); return raw ? JSON.parse(raw) : {}; }
        catch { return {}; }
    };
    const saveCart = (cart) => {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); } catch {}
    };

    let cart = loadCart();
    let activeCategory = 'all';

    const els = {
        headerCount:  document.getElementById('headerOrderCount'),
        headerTotal:  document.getElementById('headerOrderTotal'),
        emptyState:   document.getElementById('orderEmptyState'),
        form:         document.getElementById('publicOrderForm'),
        itemsList:    document.getElementById('cartItemsList'),
        hiddenInputs: document.getElementById('cartHiddenInputs'),
        summaryTotal: document.getElementById('summaryCartTotal'),
        clearBtn:     document.getElementById('clearCartBtn'),
        orderType:    document.getElementById('order_type'),
        tableGroup:   document.getElementById('tableNumberGroup'),
        tableInput:   document.getElementById('table_number'),
        searchInput:  document.getElementById('orderMenuSearch'),
    };

    const updateQuantity = (menu, delta) => {
        const id = String(menu.id);
        const current = cart[id]?.quantity || 0;
        const next = Math.max(0, Math.min(menu.stock || 50, current + delta));
        if (next === 0) { delete cart[id]; }
        else { cart[id] = { id: menu.id, name: menu.name, price: Number(menu.price), category: menu.category, stock: Number(menu.stock || 50), quantity: next }; }
        saveCart(cart);
        render();
    };

    const renderMenuButtons = () => {
        document.querySelectorAll('.menu-action-slot').forEach((slot) => {
            const id = slot.dataset.menuId;
            const qty = cart[id]?.quantity || 0;
            if (qty === 0) {
                slot.innerHTML = `<button type="button" class="bg-pink hover:bg-pink-dark text-espresso text-xs font-bold px-3 py-1.5 rounded-full transition-colors js-add-item"><i class="bi bi-plus-lg mr-1"></i>Tambah</button>`;
            } else {
                slot.innerHTML = `
                    <div class="flex items-center gap-1" role="group">
                        <button type="button" class="w-7 h-7 flex items-center justify-center rounded-full border border-pink/30 text-muted hover:border-pink hover:text-pink text-sm font-bold transition-colors js-dec-item">−</button>
                        <span class="w-7 text-center font-bold text-espresso text-sm">${qty}</span>
                        <button type="button" class="w-7 h-7 flex items-center justify-center rounded-full bg-pink hover:bg-pink-dark text-espresso text-sm font-bold transition-colors js-inc-item">+</button>
                    </div>`;
            }
        });
    };

    const renderSummary = () => {
        const items = Object.values(cart);
        const totalQty   = items.reduce((s, i) => s + i.quantity, 0);
        const totalPrice = items.reduce((s, i) => s + (i.price * i.quantity), 0);

        els.headerCount.textContent = totalQty;
        els.headerTotal.textContent = formatRupiah(totalPrice);
        els.summaryTotal.textContent = formatRupiah(totalPrice);

        const hasItems = totalQty > 0;
        els.emptyState.classList.toggle('hidden', hasItems);
        els.itemsList.classList.toggle('hidden', !hasItems);
        els.clearBtn.classList.toggle('hidden', !hasItems);
        els.form.classList.toggle('hidden', !hasItems);
        els.form.classList.toggle('flex', hasItems);

        els.itemsList.innerHTML = items.map((item) => `
            <div class="flex items-center justify-between bg-latte/60 border border-pink/10 rounded-xl px-3 py-2">
                <div>
                    <div class="font-semibold text-espresso text-sm">${item.name}</div>
                    <div class="text-muted text-xs mt-0.5">${formatRupiah(item.price)} × ${item.quantity} = <strong>${formatRupiah(item.price * item.quantity)}</strong></div>
                </div>
                <div class="flex items-center gap-1 ml-3 flex-shrink-0">
                    <button type="button" class="w-6 h-6 flex items-center justify-center rounded-full border border-pink/30 text-muted hover:text-pink text-xs font-bold js-drawer-dec" data-id="${item.id}">−</button>
                    <span class="w-5 text-center text-xs font-bold text-espresso">${item.quantity}</span>
                    <button type="button" class="w-6 h-6 flex items-center justify-center rounded-full bg-pink text-espresso text-xs font-bold js-drawer-inc" data-id="${item.id}">+</button>
                </div>
            </div>
        `).join('');

        els.hiddenInputs.innerHTML = items.map((item, idx) => `
            <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
            <input type="hidden" name="items[${idx}][quantity]" value="${item.quantity}">
        `).join('');
    };

    const filterMenus = () => {
        const term = (els.searchInput.value || '').trim().toLowerCase();
        document.querySelectorAll('.js-order-menu-card').forEach((card) => {
            const matchesCat    = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = !term || card.dataset.search.includes(term);
            card.classList.toggle('hidden', !(matchesCat && matchesSearch));
        });
    };

    const syncTableField = () => {
        const isDineIn = els.orderType.value === 'dine_in';
        els.tableGroup.classList.toggle('hidden', !isDineIn);
        els.tableInput.required = isDineIn;
    };

    const render = () => { renderMenuButtons(); renderSummary(); };

    document.addEventListener('click', (event) => {
        const catBtn = event.target.closest('.js-cat-tab');
        if (catBtn) {
            activeCategory = catBtn.dataset.category;
            document.querySelectorAll('.js-cat-tab').forEach((btn) => btn.classList.remove('active'));
            catBtn.classList.add('active');
            filterMenus();
            return;
        }
        const slot = event.target.closest('.menu-action-slot');
        if (slot) {
            const menu = { id: slot.dataset.menuId, name: slot.dataset.menuName, price: Number(slot.dataset.menuPrice), category: slot.dataset.menuCategory, stock: Number(slot.dataset.menuStock) };
            if (event.target.closest('.js-add-item') || event.target.closest('.js-inc-item')) { updateQuantity(menu, 1); }
            else if (event.target.closest('.js-dec-item')) { updateQuantity(menu, -1); }
            return;
        }
        const incBtn = event.target.closest('.js-drawer-inc');
        if (incBtn && cart[incBtn.dataset.id]) { updateQuantity(cart[incBtn.dataset.id], 1); return; }
        const decBtn = event.target.closest('.js-drawer-dec');
        if (decBtn && cart[decBtn.dataset.id]) { updateQuantity(cart[decBtn.dataset.id], -1); }
    });

    els.searchInput.addEventListener('input', filterMenus);
    els.clearBtn.addEventListener('click', () => { cart = {}; saveCart(cart); render(); });
    els.orderType.addEventListener('change', syncTableField);

    syncTableField();
    render();
})();
</script>
@endpush
