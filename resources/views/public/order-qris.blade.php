@extends('layouts.app')

@section('title', 'Pembayaran QRIS ' . $order->order_code . ' — Bahagia Kopi')

@section('content')
<section class="py-6 lg:py-10 min-h-screen bg-cream">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-3 mb-6">
            <div>
                <a href="{{ route('home') }}#menu"
                   class="inline-flex items-center gap-1 text-pink hover:text-pink-dark text-sm font-semibold transition-colors mb-1">
                    <i class="bi bi-arrow-left"></i> Kembali ke Bahagia Kopi
                </a>
                <h1 class="font-display font-extrabold text-espresso text-3xl">Pembayaran QRIS</h1>
            </div>

            {{-- Payment Status Badge --}}
            @php
                $statusMap = [
                    'paid'                 => ['bg-green-100 text-green-700 border-green-200', 'bi-check-circle-fill', 'Pembayaran Lunas'],
                    'pending_verification' => ['bg-blue-100 text-blue-700 border-blue-200',  'bi-hourglass-split',   'Menunggu Verifikasi'],
                ];
                [$statusClass, $statusIcon, $statusLabel] = $statusMap[$order->payment_status]
                    ?? ['bg-yellow-100 text-yellow-700 border-yellow-200', 'bi-qr-code-scan', 'Menunggu Pembayaran'];
            @endphp
            <span class="inline-flex items-center gap-1.5 {{ $statusClass }} border text-sm font-semibold px-4 py-2 rounded-full">
                <i class="bi {{ $statusIcon }}"></i>
                {{ $statusLabel }}
            </span>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
        <div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-5 text-sm">
            <i class="bi bi-check-circle-fill text-base flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 mb-5 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

            {{-- ===== LEFT: QRIS Image ===== --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow-md border border-pink/10 p-5 text-center">
                    {{-- Amount --}}
                    <div class="text-xs text-muted font-semibold uppercase tracking-widest mb-1">Total yang Harus Dibayar</div>
                    <div class="font-display font-extrabold text-pink text-4xl mb-3" id="exactTotalText">
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </div>

                    {{-- Copy Amount --}}
                    <button type="button"
                            class="inline-flex items-center gap-1 border border-pink/30 text-muted hover:border-pink hover:text-espresso text-xs font-semibold px-3 py-1.5 rounded-full transition-all mb-4"
                            onclick="navigator.clipboard?.writeText('{{ $order->total_price }}'); this.innerHTML='<i class=\'bi bi-check2 mr-1\'></i>Nominal Disalin';">
                        <i class="bi bi-clipboard"></i>
                        Salin Nominal ({{ $order->total_price }})
                    </button>

                    {{-- QR Image --}}
                    <div class="bg-latte rounded-2xl p-3 mb-4">
                        <img src="{{ asset('images/qris-bahagia-kopi.jpg') }}"
                             alt="QRIS GoPay Merchant Bahagia Kopi"
                             class="w-full rounded-xl shadow-sm object-contain max-h-96">
                    </div>

                    {{-- Merchant Info --}}
                    <div class="text-xs text-muted mb-4 leading-relaxed">
                        Merchant: <strong class="text-espresso">MAR GEMING SLIBAW, PENGEN</strong><br>
                        NMID: <code>ID1025398749180</code><br>
                        Scan pakai GoPay · BCA · Mandiri · OVO · Dana · ShopeePay
                    </div>

                    {{-- Download --}}
                    <a href="{{ asset('images/qris-bahagia-kopi.jpg') }}"
                       download="QRIS-Bahagia-Kopi-{{ $order->order_code }}.jpg"
                       class="inline-flex items-center gap-1.5 border border-espresso/20 hover:border-espresso text-espresso text-xs font-semibold px-4 py-2 rounded-full transition-all">
                        <i class="bi bi-download"></i>
                        Download Gambar QRIS
                    </a>
                </div>
            </div>

            {{-- ===== RIGHT: Order Summary + Confirm ===== --}}
            <div class="lg:col-span-3 grid gap-5">

                {{-- Order Detail Card --}}
                <div class="bg-white rounded-3xl shadow-sm border border-pink/10 p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <div class="text-xs text-muted uppercase tracking-widest">Kode Pesanan</div>
                            <h4 class="font-display font-bold text-espresso text-2xl">{{ $order->order_code }}</h4>
                        </div>
                        <span class="bg-latte text-pink text-xs font-semibold px-3 py-1 rounded-full border border-pink/20">
                            {{ \App\Models\Order::TYPES[$order->order_type] ?? $order->order_type }}
                            {{ $order->table_number ? '· ' . $order->table_number : '' }}
                        </span>
                    </div>

                    {{-- Customer Info --}}
                    <div class="flex flex-wrap gap-4 text-sm text-muted mb-4 pb-4 border-b border-pink/10">
                        <div>Pelanggan: <strong class="text-espresso">{{ $order->customer->name ?? 'Guest' }}</strong></div>
                        <div>WhatsApp: <strong class="text-espresso">{{ $order->customer->phone ?? '-' }}</strong></div>
                    </div>

                    {{-- Order Items Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left bg-latte/60">
                                    <th class="py-2 px-3 rounded-l-xl text-muted font-semibold text-xs uppercase">Menu</th>
                                    <th class="py-2 px-3 text-center text-muted font-semibold text-xs uppercase">Qty</th>
                                    <th class="py-2 px-3 rounded-r-xl text-right text-muted font-semibold text-xs uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-pink/10">
                                @foreach ($order->items as $item)
                                <tr>
                                    <td class="py-2.5 px-3">
                                        <div class="font-semibold text-espresso">{{ $item->menu->name }}</div>
                                        <div class="text-xs text-muted">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 text-center text-espresso">{{ $item->quantity }}</td>
                                    <td class="py-2.5 px-3 text-right font-semibold text-espresso">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-pink/20">
                                    <td colspan="2" class="py-3 px-3 text-right font-bold text-espresso">Total</td>
                                    <td class="py-3 px-3 text-right font-extrabold text-pink text-lg">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if ($order->notes)
                    <div class="mt-3 bg-latte/60 border border-pink/20 rounded-xl px-4 py-3 text-sm">
                        <strong class="text-espresso">Catatan:</strong> {{ $order->notes }}
                    </div>
                    @endif
                </div>

                {{-- Payment Confirm Card --}}
                <div class="bg-white rounded-3xl shadow-sm border border-pink/10 p-5">
                    <h5 class="font-display font-bold text-espresso text-lg mb-2 flex items-center gap-2">
                        <i class="bi bi-check2-square text-pink"></i>
                        Konfirmasi Pembayaran
                    </h5>
                    <p class="text-muted text-sm mb-4 leading-relaxed">
                        Scan QRIS menggunakan aplikasi e-wallet Anda. Setelah transfer sebesar
                        <strong class="text-espresso">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>,
                        klik konfirmasi di bawah agar pesanan segera dibuat oleh barista.
                    </p>

                    @if ($order->payment_status === 'paid')
                        <div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm font-semibold">
                            <i class="bi bi-check-circle-fill text-base"></i>
                            Pembayaran sudah diverifikasi lunas. Pesanan sedang disiapkan! 🎉
                        </div>
                    @else
                        @if ($order->payment_status === 'pending_verification')
                        <div class="flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-xl px-4 py-3 text-sm mb-4">
                            <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                            Konfirmasi sudah dikirim{{ $order->paid_at ? ' pada ' . $order->paid_at->format('d M Y H:i') : '' }}.
                            Anda tetap dapat memperbarui bukti pembayaran.
                        </div>
                        @endif

                        <form method="POST"
                              action="{{ route('orders.qris.confirm', $order->order_code) }}"
                              enctype="multipart/form-data"
                              class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @csrf

                            <div>
                                <label for="payment_reference" class="block text-xs font-semibold text-espresso mb-1">
                                    Nama Pengirim / E-Wallet (Opsional)
                                </label>
                                <input type="text"
                                       id="payment_reference"
                                       name="payment_reference"
                                       value="{{ old('payment_reference', $order->payment_reference) }}"
                                       class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink/30 focus:border-pink transition-all"
                                       placeholder="GoPay a.n. Budi">
                            </div>

                            <div>
                                <label for="payment_proof" class="block text-xs font-semibold text-espresso mb-1">
                                    Upload Bukti Bayar (Opsional)
                                </label>
                                <input type="file"
                                       id="payment_proof"
                                       name="payment_proof"
                                       accept="image/*"
                                       class="w-full border border-pink/20 rounded-xl px-3 py-2 text-sm text-muted file:mr-3 file:border-0 file:bg-latte file:text-espresso file:text-xs file:font-semibold file:px-3 file:py-1 file:rounded-full focus:outline-none focus:ring-2 focus:ring-pink/30">
                            </div>

                            @if ($order->payment_proof_path)
                            <div class="sm:col-span-2">
                                <div class="text-xs text-muted mb-1">Bukti bayar terunggah:</div>
                                <img src="{{ asset($order->payment_proof_path) }}"
                                     alt="Bukti pembayaran QRIS"
                                     class="rounded-xl border border-pink/20 max-h-40 object-contain">
                            </div>
                            @endif

                            <div class="sm:col-span-2">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 bg-pink hover:bg-pink-dark text-espresso font-bold px-6 py-2.5 rounded-xl text-sm transition-colors duration-200 shadow-md shadow-pink/20">
                                    <i class="bi bi-send-check"></i>
                                    Saya Sudah Bayar via QRIS
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Bersihkan cart setelah pesanan dibuat
localStorage.removeItem('bahagia_kopi_cart_v1');
</script>
@endpush
