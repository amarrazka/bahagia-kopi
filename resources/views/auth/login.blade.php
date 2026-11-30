@extends('layouts.app')

@section('title', 'Login Staff — Bahagia Kopi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-cup-hot-fill text-kopi fs-1"></i>
                    <h3 class="fw-bold mt-2">Login Staff Bahagia Kopi</h3>
                    <p class="text-muted small">Masuk untuk mengelola menu, kategori, pelanggan, dan pesanan.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success small">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-kopi w-100 fw-semibold py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

                <div class="alert alert-light border small mt-4 mb-0">
                    <strong>Akun Demo (Seeder):</strong><br>
                    Email: <code>admin@bahagiakopi.id</code><br>
                    Password: <code>password</code>
                </div>

                <div class="text-center mt-3 small">
                    Belum punya akun staff? <a href="{{ route('register') }}" class="text-kopi fw-semibold">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
