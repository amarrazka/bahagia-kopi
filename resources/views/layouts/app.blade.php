<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bahagia Kopi — Bento Cake & Kopi Bandung')</title>
    <meta name="description" content="Bahagia Kopi — Bento Cake, Kopi Espresso &amp; Minuman Spesial di Bandung &amp; Cimahi.">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Fraunces:ital,wght@1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons (icons only, no layout) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Vite (Tailwind CSS + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans bg-cream text-ink antialiased">

    {{-- ===== NAVBAR ===== --}}
    <nav class="bg-espresso-95 backdrop-blur-md sticky top-0 z-50 border-b border-pink/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 flex-shrink-0">
                        <x-bahagia-logo class="w-full h-full" />
                    </div>
                    <span class="font-display font-bold text-cream text-lg leading-none">
                        Bahagia<span class="text-pink">Kopi</span>
                    </span>
                </a>

                {{-- Desktop Nav Links --}}
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}#menu"
                       class="text-cream/70 hover:text-pink transition-colors duration-200">Menu</a>
                    <a href="{{ route('home') }}#outlet"
                       class="text-cream/70 hover:text-pink transition-colors duration-200">Outlet</a>
                    @yield('navbar_actions')
                    <a href="{{ route('orders.public.create') }}"
                       class="inline-flex items-center gap-1.5 bg-pink hover:bg-pink-dark text-espresso font-semibold px-4 py-2 rounded-full text-sm transition-colors duration-200">
                        <i class="bi bi-bag-heart-fill text-xs"></i>
                        Pesan Sekarang
                    </a>
                </div>

                {{-- Mobile: Pesan button --}}
                <div class="md:hidden">
                    <a href="{{ route('orders.public.create') }}"
                       class="inline-flex items-center gap-1 bg-pink hover:bg-pink-dark text-espresso font-semibold px-3 py-1.5 rounded-full text-sm transition-colors duration-200">
                        <i class="bi bi-bag-heart-fill"></i>
                        Pesan
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== MAIN ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-espresso text-cream/80 pt-14 pb-8 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-cream/10">

                {{-- Brand Column --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10"><x-bahagia-logo class="w-full h-full" /></div>
                        <span class="font-display font-bold text-cream text-xl">Bahagia<span class="text-pink">Kopi</span></span>
                    </div>
                    <p class="text-sm text-cream/60 leading-relaxed mb-5">
                        Bento Cake, Espresso, & Minuman Spesial.<br>
                        Bikin hari-mu lebih <span class="font-editorial text-pink">bahagia</span>.
                    </p>
                    <a href="https://www.instagram.com/bahagiakopi/" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 text-sm text-pink hover:text-pink-dark transition-colors duration-200">
                        <i class="bi bi-instagram text-base"></i>
                        @bahagiakopi
                    </a>
                </div>

                {{-- Outlet 1 & 2 --}}
                <div>
                    <h4 class="font-display font-semibold text-cream text-sm uppercase tracking-widest mb-4 opacity-50">Outlet</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex gap-2">
                            <i class="bi bi-geo-alt-fill text-pink mt-0.5 flex-shrink-0"></i>
                            <div>
                                <p class="font-semibold text-cream">Banda</p>
                                <p class="text-cream/60">Jl. Banda No.8, Bandung</p>
                            </div>
                        </li>
                        <li class="flex gap-2">
                            <i class="bi bi-geo-alt-fill text-pink mt-0.5 flex-shrink-0"></i>
                            <div>
                                <p class="font-semibold text-cream">Halimun</p>
                                <p class="text-cream/60">Jl. Halimun No.21, Bandung</p>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Outlet 3 & 4 --}}
                <div>
                    <h4 class="font-display font-semibold text-cream text-sm uppercase tracking-widest mb-4 opacity-50">&nbsp;</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex gap-2">
                            <i class="bi bi-geo-alt-fill text-pink mt-0.5 flex-shrink-0"></i>
                            <div>
                                <p class="font-semibold text-cream">Braga</p>
                                <p class="text-cream/60">Jl. Braga No.61, Bandung</p>
                            </div>
                        </li>
                        <li class="flex gap-2">
                            <i class="bi bi-geo-alt-fill text-pink mt-0.5 flex-shrink-0"></i>
                            <div>
                                <p class="font-semibold text-cream">Cimahi</p>
                                <p class="text-cream/60">Jl. Pasar Atas No.29, Cimahi</p>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Jam & Info --}}
                <div>
                    <h4 class="font-display font-semibold text-cream text-sm uppercase tracking-widest mb-4 opacity-50">Info</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2 text-cream/70">
                            <i class="bi bi-clock text-pink"></i>
                            Senin–Minggu · 08.00–22.00
                        </li>
                        <li class="flex items-center gap-2 text-cream/70">
                            <i class="bi bi-whatsapp text-pink"></i>
                            <a href="https://wa.me/6281234567890" class="hover:text-pink transition-colors">WhatsApp</a>
                        </li>
                        <li class="flex items-center gap-2 text-cream/70">
                            <i class="bi bi-credit-card-2-front text-pink"></i>
                            GoPay · QRIS · Cash
                        </li>
                    </ul>
                </div>
            </div>

            <p class="text-center text-xs text-cream/30 mt-8">
                © {{ date('Y') }} Bahagia Kopi · Dibuat dengan ☕ & ❤️
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
