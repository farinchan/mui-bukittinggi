@php
    $footerName = $setting_web?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi';
@endphp

<footer class="bg-emeraldMui-dark text-[#D1FAE5] border-t-4 border-emeraldMui mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            {{-- Lembaga & Alamat --}}
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center shrink-0">
                    @if (!empty($setting_web?->logo))
                        <img src="{{ Storage::url($setting_web->logo) }}" alt="Logo {{ $footerName }}"
                            class="h-12 sm:h-14 w-auto object-contain"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                        <span class="hidden font-serif font-bold text-xl text-white tracking-tight">MUI Kota Bukittinggi</span>
                    @else
                        <span class="font-serif font-bold text-xl text-white tracking-tight">MUI Kota Bukittinggi</span>
                    @endif
                </a>

                @if (!empty($setting_web?->about))
                    <p class="text-sm leading-relaxed text-[#D1FAE5] max-w-md">
                        {{ Str::limit(strip_tags($setting_web->about), 220) }}
                    </p>
                @endif

                <dl class="space-y-1.5 text-sm text-[#D1FAE5] pt-2">
                    @if (!empty($setting_web?->address) && $setting_web->address !== '-')
                        <div>
                            <dt class="sr-only">Alamat</dt>
                            <dd>{{ $setting_web->address }}</dd>
                        </div>
                    @endif
                    @if (!empty($setting_web?->phone))
                        <div>
                            <dt class="sr-only">Telepon</dt>
                            <dd><a href="tel:{{ $setting_web->phone }}" class="hover:text-white underline-offset-2 hover:underline">{{ $setting_web->phone }}</a></dd>
                        </div>
                    @endif
                    @if (!empty($setting_web?->email))
                        <div>
                            <dt class="sr-only">Email</dt>
                            <dd><a href="mailto:{{ $setting_web->email }}" class="hover:text-white underline-offset-2 hover:underline">{{ $setting_web->email }}</a></dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Tautan Utama --}}
            <div class="md:col-span-3 space-y-3">
                <h2 class="font-serif font-bold text-base text-[#FDE68A]">Tautan Cepat</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('news') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Berita &amp; Informasi</a></li>
                    <li><a href="{{ route('news.category', 'fatwa') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Fatwa MUI</a></li>
                    <li><a href="{{ route('kajian') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Kajian Keislaman</a></li>
                    <li><a href="{{ route('keanggotaan') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Direktori Da'i</a></li>
                    <li><a href="{{ route('contact') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div class="md:col-span-4 space-y-3">
                <h2 class="font-serif font-bold text-base text-[#FDE68A]">Buletin Informasi</h2>
                <p class="text-sm text-[#D1FAE5] leading-relaxed">
                    Daftarkan email Anda untuk menerima kabar kajian, fatwa, dan pengumuman resmi MUI Kota Bukittinggi.
                </p>
                <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-2 pt-1">
                    @csrf
                    <label for="footer-subscribe-email" class="sr-only">Alamat Email</label>
                    <input id="footer-subscribe-email" type="email" name="email" required placeholder="nama@email.com"
                        class="mui-input-dark flex-1 min-w-0">
                    <button type="submit"
                        class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#FDE68A] text-ink text-sm font-bold hover:bg-[#FCD34D] transition-colors shrink-0">
                        Langganan
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#D1FAE5]">
            <p>&copy; {{ date('Y') }} Majelis Ulama Indonesia (MUI) Kota Bukittinggi.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('asset') }}" class="hover:text-white transition-colors">Peta Aset</a>
                <a href="{{ route('contact') }}" class="hover:text-white transition-colors">Kontak Sekretariat</a>
                @guest
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors">Portal Anggota</a>
                @endguest
            </div>
        </div>
    </div>
</footer>
