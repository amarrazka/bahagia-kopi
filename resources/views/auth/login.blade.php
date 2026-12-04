@extends('layouts.app')

@section('title', 'Login Staff — Bahagia Kopi')

@section('content')
<section class="min-h-[calc(100vh-160px)] flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-xl border border-pink/25 p-7 sm:p-9">
            <div class="text-center mb-7">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-latte text-pink-dark text-2xl mb-3 shadow-sm">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-ink tracking-tight">Login Staff Bahagia Kopi</h1>
                <p class="text-sm text-muted mt-1">Masuk untuk mengelola pesanan, menu, dan operasional kafe.</p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@bahagiakopi.id"
                           class="w-full rounded-xl border px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition @error('email') border-rose-500 @else border-pink/30 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full rounded-xl border px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition @error('password') border-rose-500 @else border-pink/30 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm text-muted cursor-pointer select-none">
                        <input type="checkbox" id="remember" name="remember"
                               class="w-4 h-4 rounded border-pink/40 text-pink-dark focus:ring-pink">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-espresso hover:bg-pink-dark text-white font-semibold text-sm py-3 px-4 shadow-md transition cursor-pointer">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>

            <div class="mt-6 rounded-2xl bg-latte/70 border border-pink/25 p-4 text-xs text-ink space-y-1.5">
                <div class="font-bold text-pink-dark uppercase tracking-wider text-[11px]">Akun Demo (Seeder)</div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span><strong>Admin:</strong> <code class="bg-white px-1.5 py-0.5 rounded border border-pink/20">admin@bahagiakopi.id</code></span>
                    <span>Pass: <code class="bg-white px-1.5 py-0.5 rounded border border-pink/20">password</code></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span><strong>Barista:</strong> <code class="bg-white px-1.5 py-0.5 rounded border border-pink/20">barista@bahagiakopi.id</code></span>
                    <span>Pass: <code class="bg-white px-1.5 py-0.5 rounded border border-pink/20">password</code></span>
                </div>
            </div>

            <p class="text-center text-sm text-muted mt-5">
                Belum punya akun staff?
                <a href="{{ route('register') }}" class="font-semibold text-pink-dark hover:underline">Daftar di sini</a>
            </p>
        </div>
    </div>
</section>
@endsection
