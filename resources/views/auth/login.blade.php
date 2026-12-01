@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 overflow-hidden rounded-3xl border border-[#F2C9C4] bg-white shadow-[0_20px_50px_-24px_rgba(59,42,42,0.22)]">
            {{-- Editorial Side Panel --}}
            <div class="lg:col-span-5 bg-[#3B2A2A] text-[#FDF4F2] p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-16 -right-16 h-48 w-48 rounded-full bg-[#C9807C]/25 blur-2xl"></div>
                <div class="absolute -bottom-20 -left-12 h-52 w-52 rounded-full bg-[#B8935A]/20 blur-2xl"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#B8935A]/50 bg-[#FDF4F2]/10 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#F2C9C4]">
                        MUA HAWZA Studio
                    </span>
                    <h1 class="mt-6 font-display text-4xl font-bold leading-tight text-[#FDF4F2]">
                        Sentuhan Elegan untuk Setiap Momen Istimewa
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-[#FDF4F2]/75">
                        Masuk ke akun Anda untuk mengelola jadwal booking makeup, melihat status konfirmasi, atau mengakses panel admin studio.
                    </p>
                </div>

                <div class="relative z-10 mt-10 pt-6 border-t border-[#FDF4F2]/15">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#B8935A] font-semibold">Akun Demo Seeder</p>
                    <div class="mt-2 space-y-1 text-xs text-[#FDF4F2]/75">
                        <p>Admin: <span class="text-[#F2C9C4] font-medium">admin@mua.test</span></p>
                        <p>Pelanggan: <span class="text-[#F2C9C4] font-medium">sari@mua.test</span></p>
                        <p>Password: <span class="text-[#F2C9C4] font-medium">password</span></p>
                    </div>
                </div>
            </div>

            {{-- Login Form --}}
            <div class="lg:col-span-7 p-8 sm:p-12">
                <div class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B8935A]">Selamat Datang Kembali</p>
                    <h2 class="mt-1 font-display text-3xl font-bold text-[#3B2A2A]">Masuk ke Akun Anda</h2>
                    <p class="mt-2 text-sm text-[#3B2A2A]/70">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#C9807C] hover:text-[#3B2A2A] underline underline-offset-4">
                            Daftar sekarang
                        </a>
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-[#C9807C] bg-[#FDF4F2] px-4 py-3.5 text-sm text-[#3B2A2A]">
                        <p class="font-semibold text-[#C9807C]">Terjadi kesalahan saat masuk:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs text-[#3B2A2A]/85">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-2">
                            Alamat Email
                        </label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border {{ $errors->has('email') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-2">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="w-full rounded-xl border {{ $errors->has('password') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 pr-16 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                            <button type="button"
                                    onclick="const p=document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.textContent = p.type === 'password' ? 'Lihat' : 'Tutup';"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#B8935A] hover:text-[#3B2A2A]">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2.5 text-sm text-[#3B2A2A]/80 cursor-pointer">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   {{ old('remember') ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-[#F2C9C4] text-[#C9807C] focus:ring-[#C9807C]">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-[#C9807C] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69] focus:outline-none focus:ring-2 focus:ring-[#B8935A] focus:ring-offset-2">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
