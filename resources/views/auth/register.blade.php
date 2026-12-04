@extends('layouts.app')

@section('title', 'Daftar Staff — Bahagia Kopi')

@section('content')
<section class="min-h-[calc(100vh-160px)] flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-xl border border-pink/25 p-7 sm:p-9">
            <div class="text-center mb-7">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-latte text-pink-dark text-2xl mb-3 shadow-sm">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-ink tracking-tight">Registrasi Akun Staff</h1>
                <p class="text-sm text-muted mt-1">Buat akun untuk mengakses dashboard pengelolaan Bahagia Kopi.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Nama lengkap"
                           class="w-full rounded-xl border px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition @error('name') border-rose-500 @else border-pink/30 @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@bahagiakopi.id"
                           class="w-full rounded-xl border px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition @error('email') border-rose-500 @else border-pink/30 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition @error('password') border-rose-500 @else border-pink/30 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-pink/30 px-4 py-2.5 text-sm text-ink bg-cream/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink focus:border-pink-dark transition">
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-espresso hover:bg-pink-dark text-white font-semibold text-sm py-3 px-4 shadow-md transition cursor-pointer mt-2">
                    <i class="bi bi-check2-circle"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <p class="text-center text-sm text-muted mt-5">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-pink-dark hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</section>
@endsection
