<footer class="mt-16 bg-[#3B2A2A] text-[#FDF4F2] border-t border-[#B8935A]/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            {{-- Brand Info --}}
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border border-[#B8935A] bg-[#FDF4F2]/10 font-display text-lg font-bold text-[#F2C9C4]">
                        MH
                    </span>
                    <div>
                        <p class="font-display text-2xl font-bold tracking-wide text-[#FDF4F2]">MUA HAWZA</p>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-[#B8935A]">Beauty &amp; Bridal Studio</p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-[#FDF4F2]/75 max-w-sm">
                    Layanan tata rias profesional untuk wisuda, lamaran, akad nikah, resepsi, dan sesi pemotretan dengan hasil halus, tahan lama, dan personal.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="font-display text-lg font-semibold text-[#F2C9C4] mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm text-[#FDF4F2]/80">
                    <li><a href="{{ route('home') }}" class="hover:text-[#F2C9C4] transition">Beranda</a></li>
                    @if (Route::has('services.index'))
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#F2C9C4] transition">Layanan &amp; Harga</a></li>
                    @endif
                    @if (Route::has('portfolios.index'))
                        <li><a href="{{ route('portfolios.index') }}" class="hover:text-[#F2C9C4] transition">Portofolio</a></li>
                    @endif
                    @if (Route::has('reviews.index'))
                        <li><a href="{{ route('reviews.index') }}" class="hover:text-[#F2C9C4] transition">Ulasan Pelanggan</a></li>
                    @endif
                    @guest
                        <li><a href="{{ route('login') }}" class="hover:text-[#F2C9C4] transition">Masuk / Daftar</a></li>
                    @endguest
                </ul>
            </div>

            {{-- Contact & Booking --}}
            <div>
                <h3 class="font-display text-lg font-semibold text-[#F2C9C4] mb-4">Reservasi &amp; Konsultasi</h3>
                <p class="text-sm text-[#FDF4F2]/75 mb-4">
                    Ingin menanyakan ketersediaan jadwal atau konsultasi look makeup? Hubungi admin kami langsung melalui WhatsApp.
                </p>
                <a href="https://wa.me/{{ config('booking.wa_number') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full border border-[#B8935A] bg-[#C9807C] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#B8935A]">
                    <span>Chat WhatsApp Admin</span>
                    <span class="text-xs opacity-90">(+{{ config('booking.wa_number') }})</span>
                </a>
                <p class="mt-4 text-xs text-[#FDF4F2]/60">
                    Buka setiap hari &bull; 06.00 – 20.00 WIB (Home service &amp; Studio)
                </p>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-[#FDF4F2]/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#FDF4F2]/60">
            <p>&copy; {{ date('Y') }} MUA HAWZA. Seluruh hak cipta dilindungi.</p>
            <p class="text-[#B8935A]">Crafted with elegance &bull; #FDF4F2 &bull; #F2C9C4 &bull; #C9807C &bull; #B8935A</p>
        </div>
    </div>
</footer>
