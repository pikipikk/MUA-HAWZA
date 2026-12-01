@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<section class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 overflow-hidden rounded-3xl border border-[#F2C9C4] bg-white shadow-[0_20px_50px_-24px_rgba(59,42,42,0.22)]">
            {{-- Editorial Side Panel --}}
            <div class="lg:col-span-5 bg-[#3B2A2A] text-[#FDF4F2] p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-14 -right-14 h-48 w-48 rounded-full bg-[#F2C9C4]/20 blur-2xl"></div>
                <div class="absolute -bottom-16 -left-16 h-52 w-52 rounded-full bg-[#B8935A]/20 blur-2xl"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#B8935A]/50 bg-[#FDF4F2]/10 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#F2C9C4]">
                        Registrasi Pelanggan
                    </span>
                    <h1 class="mt-6 font-display text-4xl font-bold leading-tight text-[#FDF4F2]">
                        Mulai Rencanakan Tampilan Terbaik Anda
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-[#FDF4F2]/75">
                        Buat akun pelanggan untuk memesan jadwal makeup wisuda, pesta, prewedding, atau pernikahan serta menulis ulasan layanan kami.
                    </p>
                </div>

                <div class="relative z-10 mt-10 space-y-3 border-t border-[#FDF4F2]/15 pt-6 text-xs text-[#FDF4F2]/80">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-[#B8935A]"></span>
                        <span>Pantau status konfirmasi booking secara langsung</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-[#C9807C]"></span>
                        <span>Terhubung cepat dengan WhatsApp admin studio</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-[#F2C9C4]"></span>
                        <span>Bagikan pengalaman &amp; ulasan hasil makeup Anda</span>
                    </div>
                </div>
            </div>

            {{-- Register Form --}}
            <div class="lg:col-span-7 p-8 sm:p-12">
                <div class="mb-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B8935A]">Akun Baru</p>
                    <h2 class="mt-1 font-display text-3xl font-bold text-[#3B2A2A]">Daftar di MUA HAWZA</h2>
                    <p class="mt-2 text-sm text-[#3B2A2A]/70">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-[#C9807C] hover:text-[#3B2A2A] underline underline-offset-4">
                            Masuk di sini
                        </a>
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-[#C9807C] bg-[#FDF4F2] px-4 py-3.5 text-sm text-[#3B2A2A]">
                        <p class="font-semibold text-[#C9807C]">Mohon periksa kembali data Anda:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs text-[#3B2A2A]/85">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-1.5">
                            Nama Lengkap
                        </label>
                        <input id="name"
                               name="name"
                               type="text"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Contoh: Sari Wulandari"
                               class="w-full rounded-xl border {{ $errors->has('name') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-1.5">
                                Alamat Email
                            </label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl border {{ $errors->has('email') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-1.5">
                                Nomor WhatsApp / HP
                            </label>
                            <input id="phone"
                                   name="phone"
                                   type="text"
                                   value="{{ old('phone') }}"
                                   required
                                   autocomplete="tel"
                                   placeholder="081234567890"
                                   class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-1.5">
                                Kata Sandi
                            </label>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border {{ $errors->has('password') ? 'border-[#C9807C]' : 'border-[#F2C9C4]' }} bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-1.5">
                                Konfirmasi Kata Sandi
                            </label>
                            <input id="password_confirmation"
                                   name="password_confirmation"
                                   type="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Ulangi kata sandi"
                                   class="w-full rounded-xl border border-[#F2C9C4] bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full rounded-full bg-[#C9807C] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69] focus:outline-none focus:ring-2 focus:ring-[#B8935A] focus:ring-offset-2">
                            Buat Akun Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
