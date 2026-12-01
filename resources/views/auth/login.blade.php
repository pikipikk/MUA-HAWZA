@extends('layouts.app')

@section('title', 'Masuk')

@push('styles')
    @include('auth._styles')
@endpush

@section('content')
<section class="auth-section">
    <div class="container px-3 px-sm-4">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="auth-card">
                    <div class="row g-0">
                        {{-- Form Masuk (tampil pertama di mobile) --}}
                        <div class="col-lg-7 order-1 order-lg-2">
                            <div class="auth-form-wrap">
                                <div class="mb-4">
                                    <p class="auth-eyebrow">Selamat Datang Kembali</p>
                                    <h2 class="auth-title">Masuk ke Akun Anda</h2>
                                    <p class="auth-subtitle">
                                        Belum punya akun?
                                        <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
                                    </p>
                                </div>

                                @if ($errors->any())
                                    <div role="alert" class="auth-alert mb-4">
                                        <p class="title">Terjadi kesalahan saat masuk:</p>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label auth-label">Alamat Email</label>
                                        <input id="email"
                                               name="email"
                                               type="email"
                                               value="{{ old('email') }}"
                                               required
                                               autofocus
                                               autocomplete="email"
                                               placeholder="nama@email.com"
                                               class="form-control auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label auth-label">Kata Sandi</label>
                                        <div class="position-relative auth-password">
                                            <input id="password"
                                                   name="password"
                                                   type="password"
                                                   required
                                                   autocomplete="current-password"
                                                   placeholder="Masukkan kata sandi"
                                                   class="form-control auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                            <button type="button"
                                                    class="auth-toggle"
                                                    aria-controls="password"
                                                    aria-pressed="false"
                                                    onclick="const i=document.getElementById('password');const s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Sembunyikan':'Lihat';this.setAttribute('aria-pressed',s);">Lihat</button>
                                        </div>
                                    </div>

                                    <div class="form-check auth-check mb-4">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="remember"
                                               id="remember"
                                               value="1"
                                               {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="remember" style="color: rgba(59,42,42,.8);">Ingat saya</label>
                                    </div>

                                    <button type="submit" class="btn btn-mua w-100 py-2 fs-6">Masuk</button>
                                </form>
                            </div>
                        </div>

                        {{-- Panel Editorial --}}
                        <div class="col-lg-5 order-2 order-lg-1">
                            <div class="auth-panel">
                                <div>
                                    <span class="auth-badge">MUA HAWZA Studio</span>
                                    <h1 class="auth-panel-title">Sentuhan Elegan untuk Setiap Momen Istimewa</h1>
                                    <p class="auth-panel-text">
                                        Masuk ke akun Anda untuk mengelola jadwal booking makeup, melihat status konfirmasi, atau mengakses panel admin studio.
                                    </p>
                                </div>

                                <div class="auth-panel-foot">
                                    <p class="label mb-2">Akun Demo Seeder</p>
                                    <p class="mb-1">Admin: <strong>admin@mua.test</strong></p>
                                    <p class="mb-1">Pelanggan: <strong>sari@mua.test</strong></p>
                                    <p class="mb-0">Password: <strong>password</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection