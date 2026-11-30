@extends('layouts.app')

@section('title', 'Bahagia Kopi — Bento Cake & Kopi Spesial Bandung')

@section('content')

{{-- ===================================================================
     HERO SECTION
=================================================================== --}}
<section class="relative min-h-[88vh] flex items-center overflow-hidden bg-espresso">

    {{-- Background photo --}}
    <div class="absolute inset-0">
        <img src="{{ asset('images/hero-bahagia.jpg') }}" alt="Bahagia Kopi"
             class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-espresso via-espresso/80 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
        <div class="max-w-2xl">
            {{-- Badge --}}
            <span class="inline-flex items-center gap-1.5 bg-pink/15 border border-pink/30 text-pink text-xs font-semibold px-3 py-1 rounded-full mb-6 tracking-wide uppercase">
                <i class="bi bi-stars"></i> Bento Cake &amp; Kopi Spesial
            </span>

            {{-- Heading --}}
            <h1 class="font-display font-extrabold text-cream leading-[1.05] mb-6"
                style="font-size: clamp(2.5rem, 6vw, 4.5rem);">
                Setiap Tegukan<br>
                Bikin <span class="font-editorial text-pink">Bahagia</span>
            </h1>

            <p class="text-cream/70 text-lg leading-relaxed mb-10 max-w-lg">
                Espresso autentik, bento cake artisan, dan minuman spesial — dinikmati di 4 gerai kami di Bandung &amp; Cimahi.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="#menu"
                   class="inline-flex items-center gap-2 bg-pink hover:bg-pink-dark text-espresso font-bold px-6 py-3 rounded-full text-base transition-all duration-200 shadow-lg shadow-pink/25">
                    <i class="bi bi-grid-3x2-gap-fill"></i>
                    Lihat Menu
                </a>
                <a href="{{ route('orders.public.create') }}"
                   class="inline-flex items-center gap-2 border border-cream/30 hover:border-pink text-cream hover:text-pink font-semibold px-6 py-3 rounded-full text-base transition-all duration-200">
                    <i class="bi bi-bag-heart"></i>
                    Pesan Sekarang
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-cream/40 animate-bounce hidden md:block">
        <i class="bi bi-chevron-double-down text-xl"></i>
    </div>
</section>


{{-- ===================================================================
     MARQUEE STRIP
=================================================================== --}}
<div class="bg-pink border-y-2 border-espresso py-3 overflow-hidden">
    <div class="flex gap-0 whitespace-nowrap animate-marquee" style="width: max-content;">
        @php
            $items = ['☕ Signature Coffee', '🎂 Bento Cake', '🍵 Chilled Tea', '🥐 Makanan & Camilan', '📍 4 Lokasi Bandung', '💳 GoPay & QRIS', '☕ Signature Coffee', '🎂 Bento Cake', '🍵 Chilled Tea', '🥐 Makanan & Camilan', '📍 4 Lokasi Bandung', '💳 GoPay & QRIS'];
        @endphp
        @foreach($items as $item)
            <span class="inline-block font-display font-bold text-espresso text-sm px-6 tracking-wide">
                {{ $item }}
            </span>
        @endforeach
    </div>
</div>


{{-- ===================================================================
     SIGNATURE / FEATURED CARDS
=================================================================== --}}
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-pink font-semibold text-sm uppercase tracking-widest">Favorit Pelanggan</span>
            <h2 class="font-display font-extrabold text-espresso text-4xl mt-2">
                Yang Paling <span class="font-editorial text-pink">Dicintai</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $featured = [
                    ['img' => 'cat-signature.jpg', 'tag' => 'Signature Coffee', 'name' => 'Bahagia Latte', 'desc' => 'Espresso dengan susu segar & foam lembut — minuman wajib coba!', 'price' => 'Mulai Rp 25.000'],
                    ['img' => 'cat-signature.jpg', 'tag' => 'Bestseller 🔥', 'name' => 'Bento Cake', 'desc' => 'Bento cake artisan dengan tema custom — cocok untuk hadiah istimewa.', 'price' => 'Mulai Rp 45.000'],
                    ['img' => 'cat-nonkopi.jpg', 'tag' => 'Non-Kopi', 'name' => 'Chilled Tea', 'desc' => 'Teh segar dengan pilihan rasa buah — menyegarkan di hari yang panas.', 'price' => 'Mulai Rp 18.000'],
                ];
            @endphp
            @foreach($featured as $f)
            <div class="group relative bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 border border-pink/10">
                <div class="relative overflow-hidden h-56">
                    <img src="{{ asset('images/' . $f['img']) }}" alt="{{ $f['name'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-espresso/60 to-transparent"></div>
                    <span class="absolute top-4 left-4 bg-pink text-espresso text-xs font-bold px-3 py-1 rounded-full">
                        {{ $f['tag'] }}
                    </span>
                </div>
                <div class="p-6">
                    <h3 class="font-display font-bold text-espresso text-xl mb-2">{{ $f['name'] }}</h3>
                    <p class="text-muted text-sm leading-relaxed mb-4">{{ $f['desc'] }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-pink font-bold text-base">{{ $f['price'] }}</span>
                        <a href="{{ route('orders.public.create') }}"
                           class="text-xs font-semibold text-espresso bg-latte hover:bg-pink hover:text-espresso px-3 py-1.5 rounded-full transition-colors duration-200">
                            Pesan →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ===================================================================
     FULL MENU (VIEW-ONLY)
=================================================================== --}}
<section id="menu" class="py-20 bg-latte/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-pink font-semibold text-sm uppercase tracking-widest">Menu Kami</span>
            <h2 class="font-display font-extrabold text-espresso text-4xl mt-2">
                Pilihan <span class="font-editorial text-pink">Lengkap</span>
            </h2>
            <p class="text-muted mt-3 max-w-lg mx-auto">Semua dibuat fresh setiap hari dengan bahan pilihan terbaik.</p>
        </div>

        @php
            $categoryImages = [
                'Signature Coffee'      => 'cat-signature.jpg',
                'Espresso Classic'      => 'cat-espresso.jpg',
                'Non-Kopi & Chilled Tea'=> 'cat-nonkopi.jpg',
                'Makanan & Camilan'     => 'cat-makanan.jpg',
            ];
            $categoryIcons = [
                'Signature Coffee'       => 'bi-cup-hot-fill',
                'Espresso Classic'       => 'bi-cup-straw',
                'Non-Kopi & Chilled Tea' => 'bi-droplet-fill',
                'Makanan & Camilan'      => 'bi-basket2-fill',
            ];
        @endphp

        @forelse($categories as $category)
        <div class="mb-16">
            {{-- Category Header --}}
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 rounded-2xl bg-pink/15 flex items-center justify-center flex-shrink-0">
                    <i class="bi {{ $categoryIcons[$category->name] ?? 'bi-grid' }} text-pink text-xl"></i>
                </div>
                <div>
                    <h3 class="font-display font-bold text-espresso text-2xl">{{ $category->name }}</h3>
                    <p class="text-muted text-sm">{{ $category->menus->count() }} item tersedia</p>
                </div>
                <div class="flex-1 h-px bg-pink/20 ml-4"></div>
            </div>

            {{-- Menu Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($category->menus->where('is_available', true) as $menu)
                <div class="bg-white rounded-2xl overflow-hidden border border-pink/10 hover:border-pink/30 hover:shadow-md hover:-translate-y-1 transition-all duration-250 group">
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-400">
                        <div class="absolute inset-0 bg-gradient-to-t from-espresso/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-4">
                        <h4 class="font-display font-semibold text-espresso text-base leading-tight mb-1">{{ $menu->name }}</h4>
                        @if($menu->description)
                        <p class="text-muted text-xs leading-relaxed mb-3 line-clamp-2">{{ $menu->description }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-pink text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            <a href="{{ route('orders.public.create') }}"
                               class="text-xs bg-latte hover:bg-pink text-espresso font-semibold px-3 py-1 rounded-full transition-colors duration-200">
                                + Pesan
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <p class="text-center text-muted py-16">Menu sedang dalam pembaruan. Silakan kunjungi outlet terdekat kami.</p>
        @endforelse

        {{-- CTA Order --}}
        <div class="mt-6 text-center">
            <a href="{{ route('orders.public.create') }}"
               class="inline-flex items-center gap-2 bg-espresso hover:bg-ink text-cream font-bold px-8 py-4 rounded-full text-base transition-colors duration-200 shadow-lg">
                <i class="bi bi-bag-heart-fill text-pink"></i>
                Mulai Pesan Sekarang
            </a>
        </div>
    </div>
</section>


{{-- ===================================================================
     OUTLET SECTION
=================================================================== --}}
<section id="outlet" class="py-20 bg-espresso text-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-pink font-semibold text-sm uppercase tracking-widest">Temukan Kami</span>
            <h2 class="font-display font-extrabold text-cream text-4xl mt-2">
                4 Outlet di <span class="font-editorial text-pink">Bandung</span>
            </h2>
        </div>

        @php
            $outlets = [
                ['name' => 'Banda',   'addr' => 'Jl. Banda No.8',          'city' => 'Bandung',  'icon' => '🏠', 'hours' => '08.00–22.00'],
                ['name' => 'Halimun', 'addr' => 'Jl. Halimun No.21',       'city' => 'Bandung',  'icon' => '☕', 'hours' => '08.00–22.00'],
                ['name' => 'Braga',   'addr' => 'Jl. Braga No.61',         'city' => 'Bandung',  'icon' => '🌃', 'hours' => '10.00–23.00'],
                ['name' => 'Cimahi',  'addr' => 'Jl. Pasar Atas No.29',    'city' => 'Cimahi',   'icon' => '🎪', 'hours' => '09.00–21.00'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($outlets as $outlet)
            <div class="group relative bg-cream/5 hover:bg-pink/10 border border-cream/10 hover:border-pink/40 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1.5 cursor-default">
                <div class="text-3xl mb-4">{{ $outlet['icon'] }}</div>
                <h3 class="font-display font-bold text-cream text-xl mb-1">{{ $outlet['name'] }}</h3>
                <p class="text-cream/60 text-sm mb-0.5">{{ $outlet['addr'] }}</p>
                <p class="text-pink text-sm font-semibold mb-4">{{ $outlet['city'] }}</p>
                <div class="flex items-center gap-1.5 text-cream/50 text-xs">
                    <i class="bi bi-clock"></i>
                    {{ $outlet['hours'] }}
                </div>
                <div class="absolute top-5 right-5 w-7 h-7 rounded-full bg-pink/0 group-hover:bg-pink/20 flex items-center justify-center transition-all duration-300">
                    <i class="bi bi-arrow-right text-pink text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ===================================================================
     CTA BANNER
=================================================================== --}}
<section class="py-20 bg-pink relative overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(circle at 20% 50%, #1F1B1E 1px, transparent 1px), radial-gradient(circle at 80% 50%, #1F1B1E 1px, transparent 1px); background-size: 32px 32px;">
    </div>
    <div class="relative z-10 max-w-3xl mx-auto px-4 text-center">
        <div class="text-5xl mb-6">☕</div>
        <h2 class="font-display font-extrabold text-espresso text-4xl mb-4">
            Siap Memesan?
        </h2>
        <p class="text-espresso/70 text-lg mb-8">
            Pesan online lewat website kami — bayar dengan QRIS atau GoPay, mudah &amp; cepat.
        </p>
        <a href="{{ route('orders.public.create') }}"
           class="inline-flex items-center gap-2 bg-espresso hover:bg-ink text-cream font-bold px-8 py-4 rounded-full text-lg transition-all duration-200 shadow-xl">
            <i class="bi bi-bag-heart-fill text-pink"></i>
            Pesan Sekarang
        </a>
    </div>
</section>

@endsection
