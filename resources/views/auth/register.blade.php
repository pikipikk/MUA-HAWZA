@extends('layouts.app')

@section('title', 'Daftar Akun')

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
                        {{-- Form Daftar (tampil pertama di mobile) --}}
                        <div class="col-lg-7 order-1 order-lg-2">
                            <div class="auth-form-wrap">
                                <div class="mb-4">
                                    <p class="auth-eyebrow">Akun Baru</p>
                                    <h2 class="auth-title">Daftar di MUA HAWZA</h2>
                                    <p class="auth-subtitle">
                                        Sudah punya akun?
                                        <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
                                    </p>
                                </div>

                                @if ($errors->any())
                                    <div role="alert" class="auth-alert mb-4">
                                        <p class="title">Mohon periksa kembali data Anda:</p>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="name" class="form-label auth-label">Nama Lengkap</label>
                                            <input id="name"
                                                   name="name"
                                                   type="text"
                                                   value="{{ old('name') }}"
                                                   required
                                                   autofocus
                                                   autocomplete="name"
                                                   placeholder="Contoh: Sari Wulandari"
                                                   class="form-control auth-input {{ $errors->has('name') ? 'is-invalid' : '' }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="email" class="form-label auth-label">Alamat Email</label>
                                            <input id="email"
                                                   name="email"
                                                   type="email"
                                                   value="{{ old('email') }}"
                                                   required
                                                   autocomplete="email"
                                                   placeholder="nama@email.com"
                                                   class="form-control auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="phone" class="form-label auth-label">Nomor WhatsApp / HP</label>
                                            <input id="phone"
                                                   name="phone"
                                                   type="tel"
                                                   inputmode="tel"
                                                   value="{{ old('phone') }}"
                                                   required
                                                   autocomplete="tel"
                                                   placeholder="081234567890"
                                                   class="form-control auth-input {{ $errors->has('phone') ? 'is-invalid' : '' }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password" class="form-label auth-label">Kata Sandi</label>
                                            <div class="position-relative auth-password">
                                                <input id="password"
                                                       name="password"
                                                       type="password"
                                                       required
                                                       autocomplete="new-password"
                                                       placeholder="Minimal 8 karakter"
                                                       class="form-control auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                                <button type="button"
                                                        class="auth-toggle"
                                                        aria-controls="password"
                                                        aria-pressed="false"
                                                        onclick="const i=document.getElementById('password');const s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Sembunyikan':'Lihat';this.setAttribute('aria-pressed',s);">Lihat</button>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password_confirmation" class="form-label auth-label">Konfirmasi Kata Sandi</label>
                                            <div class="position-relative auth-password">
                                                <input id="password_confirmation"
                                                       name="password_confirmation"
                                                       type="password"
                                                       required
                                                       autocomplete="new-password"
                                                       placeholder="Ulangi kata sandi"
                                                       class="form-control auth-input">
                                                <button type="button"
                                                        class="auth-toggle"
                                                        aria-controls="password_confirmation"
                                                        aria-pressed="false"
                                                        onclick="const i=document.getElementById('password_confirmation');const s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Sembunyikan':'Lihat';this.setAttribute('aria-pressed',s);">Lihat</button>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <button type="submit" class="btn btn-mua w-100 py-2 fs-6">Buat Akun Pelanggan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Panel Editorial --}}
                        <div class="col-lg-5 order-2 order-lg-1">
                            <div class="auth-panel">
                                <div>
                                    <span class="auth-badge">Registrasi Pelanggan</span>
                                    <h1 class="auth-panel-title">Mulai Rencanakan Tampilan Terbaik Anda</h1>
                                    <p class="auth-panel-text">
                                        Buat akun pelanggan untuk memesan jadwal makeup wisuda, pesta, prewedding, atau pernikahan serta menulis ulasan layanan kami.
                                    </p>
                                </div>

                                <div class="auth-panel-foot d-grid gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="auth-dot" style="background: var(--mua-gold);"></span>
                                        <span>Pantau status konfirmasi booking secara langsung</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="auth-dot" style="background: var(--mua-rose);"></span>
                                        <span>Terhubung cepat dengan WhatsApp admin studio</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="auth-dot" style="background: var(--mua-blush);"></span>
                                        <span>Bagikan pengalaman &amp; ulasan hasil makeup Anda</span>
                                    </div>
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