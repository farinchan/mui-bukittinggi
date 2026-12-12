@php
    $navProfiles = \App\Models\Profile::all();
    $navCategories = \App\Models\NewsCategory::all();
    $navKomisi = \App\Models\OrganisasiOtonom::all();
    $navKecamatan = \App\Models\MuiKecamatan::all();
    $brandName = $setting_web?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi';
@endphp

<header class="sticky top-0 z-40 bg-white border-b border-line shadow-[0_1px_3px_rgba(15,26,20,0.05)]">
    {{-- Slim Top Civic & Hijri Date Bar --}}
    <div id="top-civic-bar" class="bg-emeraldMui-dark text-white text-xs grid grid-rows-[1fr] opacity-100 transition-[grid-template-rows,opacity] duration-200 ease-out">
        <div class="overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-[#D1FAE5] min-w-0">
                <svg class="w-3.5 h-3.5 text-[#FDE68A] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <span class="truncate">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}
                    <span class="mx-1.5 text-[#FDE68A]" aria-hidden="true">/</span>
                    <span class="text-[#FDE68A] font-medium">{{ \Alkoumi\LaravelHijriDate\Hijri::Date('l, j F Y') }} H</span>
                </span>
            </div>

            <div class="hidden sm:flex items-center gap-4 text-[#D1FAE5] shrink-0">
                @if (!empty($setting_web?->email))
                    <a href="mailto:{{ $setting_web->email }}" class="hover:text-white transition-colors underline-offset-2 hover:underline">
                        {{ $setting_web->email }}
                    </a>
                @endif
                <div class="flex items-center gap-2.5">
                    @if (!empty($setting_web?->facebook))
                        <a href="{{ $setting_web->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook MUI Kota Bukittinggi" class="hover:text-[#FDE68A] transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"/></svg>
                        </a>
                    @endif
                    @if (!empty($setting_web?->instagram))
                        <a href="{{ $setting_web->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram MUI Kota Bukittinggi" class="hover:text-[#FDE68A] transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                        </a>
                    @endif
                    @if (!empty($setting_web?->youtube))
                        <a href="{{ $setting_web->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube MUI Kota Bukittinggi" class="hover:text-[#FDE68A] transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.75 12 4.75 12 4.75s-5.93 0-7.64.49A2.75 2.75 0 0 0 2.42 7.2 28.6 28.6 0 0 0 2 12a28.6 28.6 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.49 7.64.49 7.64.49s5.93 0 7.64-.49a2.75 2.75 0 0 0 1.94-1.95A28.6 28.6 0 0 0 22 12a28.6 28.6 0 0 0-.42-4.81ZM10 15.25v-6.5L15.5 12 10 15.25Z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- Unified Single-Row Main Navbar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 h-16 lg:h-[70px]">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 shrink-0 group">
                @if (!empty($setting_web?->logo))
                    <img src="{{ Storage::url($setting_web->logo) }}" alt="Logo {{ $brandName }}" width="40" height="40"
                        class="h-10 w-auto max-w-[120px] object-contain"
                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                    <span class="hidden w-9 h-9 rounded-lg bg-emeraldMui text-[#FDE68A] font-serif font-bold text-sm items-center justify-center shrink-0">MUI</span>
                @else
                    <span class="w-9 h-9 rounded-lg bg-emeraldMui text-[#FDE68A] font-serif font-bold text-sm flex items-center justify-center shrink-0">MUI</span>
                @endif
                <div class="hidden sm:block leading-tight">
                    <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">
                        Majelis Ulama Indonesia
                    </span>
                    <span class="block font-serif font-bold text-ink text-[15px] tracking-tight group-hover:text-emeraldMui transition-colors">
                        Kota Bukittinggi
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-0.5 text-[13.5px] font-medium">
                <a href="{{ route('home') }}"
                    class="px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('home') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                    Beranda
                </a>

                @if ($navProfiles->isNotEmpty())
                    <div class="relative" data-nav-dropdown>
                        <button type="button" data-nav-dropdown-trigger aria-expanded="false" aria-controls="dropdown-profile"
                            class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('profile') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                            <span>Profil</span>
                            <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div id="dropdown-profile" class="hidden absolute left-0 mt-2 w-56 rounded-lg bg-white border border-line border-t-2 border-t-emeraldMui shadow-lg py-1.5 z-50">
                            @foreach ($navProfiles as $profileItem)
                                <a href="{{ route('profile', $profileItem->slug) }}"
                                    class="block px-4 py-2 text-sm text-ink hover:bg-emeraldMui-wash hover:text-emeraldMui-dark transition-colors">
                                    {{ $profileItem->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="relative" data-nav-dropdown>
                    <button type="button" data-nav-dropdown-trigger aria-expanded="false" aria-controls="dropdown-news"
                        class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('news') || request()->routeIs('news.detail') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                        <span>Berita</span>
                        <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                    </button>
                    <div id="dropdown-news" class="hidden absolute left-0 mt-2 w-52 rounded-lg bg-white border border-line border-t-2 border-t-emeraldMui shadow-lg py-1.5 z-50">
                        <a href="{{ route('news') }}" class="block px-4 py-2 text-sm font-semibold text-emeraldMui hover:bg-emeraldMui-wash transition-colors">
                            Semua Berita
                        </a>
                        @foreach ($navCategories as $categoryItem)
                            <a href="{{ route('news.category', $categoryItem->slug) }}"
                                class="block px-4 py-2 text-sm text-ink hover:bg-emeraldMui-wash hover:text-emeraldMui-dark transition-colors">
                                {{ $categoryItem->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('news.category', 'fatwa') }}"
                    class="px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->is('news/category/fatwa') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                    Fatwa
                </a>

                <a href="{{ route('kajian') }}"
                    class="px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('kajian*') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                    Kajian
                </a>

                <a href="{{ route('keanggotaan') }}"
                    class="px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('keanggotaan*') || request()->routeIs('ustadz.search') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                    Da'i MUI
                </a>

                @if ($navKomisi->isNotEmpty())
                    <div class="relative" data-nav-dropdown>
                        <button type="button" data-nav-dropdown-trigger aria-expanded="false" aria-controls="dropdown-komisi"
                            class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('ortom') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                            <span>Komisi</span>
                            <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div id="dropdown-komisi" class="hidden absolute left-0 mt-2 w-60 rounded-lg bg-white border border-line border-t-2 border-t-emeraldMui shadow-lg py-1.5 z-50">
                            @foreach ($navKomisi as $komisiItem)
                                <a href="{{ route('ortom', $komisiItem->slug) }}"
                                    class="block px-4 py-2 text-sm text-ink hover:bg-emeraldMui-wash hover:text-emeraldMui-dark transition-colors">
                                    {{ $komisiItem->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($navKecamatan->isNotEmpty())
                    <div class="relative" data-nav-dropdown>
                        <button type="button" data-nav-dropdown-trigger aria-expanded="false" aria-controls="dropdown-kecamatan"
                            class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('mui-kecamatan') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                            <span>Kecamatan</span>
                            <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div id="dropdown-kecamatan" class="hidden absolute left-0 mt-2 w-60 rounded-lg bg-white border border-line border-t-2 border-t-emeraldMui shadow-lg py-1.5 z-50">
                            @foreach ($navKecamatan as $kecItem)
                                <a href="{{ route('mui-kecamatan', $kecItem->slug) }}"
                                    class="block px-4 py-2 text-sm text-ink hover:bg-emeraldMui-wash hover:text-emeraldMui-dark transition-colors">
                                    {{ $kecItem->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <a href="{{ route('contact') }}"
                    class="px-2.5 py-2 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('contact') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
                    Kontak
                </a>
            </nav>

            {{-- Right Actions (Desktop Search Popover + Auth) + Mobile Trigger --}}
            <div class="flex items-center gap-2 shrink-0">
                {{-- Desktop Search Popover Trigger --}}
                <div class="relative hidden xl:block" id="desktop-search-wrapper">
                    <button type="button" id="desktop-search-toggle" aria-expanded="false" aria-controls="desktop-search-popover"
                        aria-label="Cari Ustadz atau Da'i"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-line bg-paper text-ink hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
                    </button>

                    <div id="desktop-search-popover"
                        class="hidden absolute right-0 mt-2 w-80 rounded-xl bg-white border border-line shadow-lg p-3 z-50">
                        <form action="{{ route('ustadz.search') }}" method="GET" role="search" class="flex gap-2">
                            <label for="header-ustadz-search" class="sr-only">Cari Ustadz atau Da'i</label>
                            <input id="header-ustadz-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama Ustadz / Da'i..."
                                class="mui-input flex-1 min-w-0 !min-h-[40px] !py-1.5">
                            <button type="submit"
                                class="px-3.5 py-2 min-h-[40px] rounded-lg bg-emeraldMui text-white text-xs font-semibold hover:bg-emeraldMui-dark transition-colors">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Desktop Auth Actions --}}
                <div class="hidden xl:flex items-center gap-2">
                    @auth
                        <a href="{{ Auth::user()->hasRole('admin') ? route('admin.dashboard') : route('user.profile') }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[40px] rounded-lg bg-emeraldMui text-white text-xs font-semibold hover:bg-emeraldMui-dark transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20a8 8 0 0 1 16 0"/>
                            </svg>
                            <span class="max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-3.5 py-2 min-h-[40px] rounded-lg border border-[#6B7A72] text-ink text-xs font-semibold hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center px-3.5 py-2 min-h-[40px] rounded-lg bg-emeraldMui text-white text-xs font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Mobile / Tablet Menu Trigger --}}
                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu-drawer"
                    class="xl:hidden inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-lg border border-[#6B7A72] bg-paper text-ink text-sm font-semibold hover:bg-sand transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Slide-Over Menu Drawer --}}
    <div id="mobile-menu-drawer" class="hidden fixed inset-0 z-50 xl:hidden" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
        <div id="mobile-menu-backdrop" class="fixed inset-0 bg-ink/50"></div>
        <div class="relative ml-auto w-full max-w-sm h-full bg-white border-l border-line flex flex-col overflow-y-auto shadow-xl">
            <div class="flex items-center justify-between px-5 py-4 bg-paper border-b border-line">
                <span class="font-serif font-bold text-base text-ink">Navigasi MUI Bukittinggi</span>
                <button type="button" id="mobile-menu-close" aria-label="Tutup Menu"
                    class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-lg border border-[#6B7A72] bg-white text-ink hover:bg-sand">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-5">
                <form action="{{ route('ustadz.search') }}" method="GET" role="search" class="flex gap-2">
                    <label for="mobile-ustadz-search" class="sr-only">Cari Ustadz</label>
                    <input id="mobile-ustadz-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari Ustadz / Da'i..."
                        class="mui-input flex-1 min-w-0">
                    <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                        Cari
                    </button>
                </form>

                <nav aria-label="Navigasi Seluler" class="space-y-1 text-base font-medium">
                    <a href="{{ route('home') }}" class="flex items-center min-h-[44px] px-3 rounded-lg {{ request()->routeIs('home') ? 'bg-emeraldMui-wash text-emeraldMui-dark font-semibold' : 'text-ink hover:bg-sand' }}">Beranda</a>

                    @if ($navProfiles->isNotEmpty())
                        <details class="rounded-lg">
                            <summary class="flex items-center justify-between min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">
                                <span>Profil</span>
                                <span class="text-xs text-muted">+</span>
                            </summary>
                            <div class="pl-4 py-1 space-y-1">
                                @foreach ($navProfiles as $profileItem)
                                    <a href="{{ route('profile', $profileItem->slug) }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm text-muted hover:text-emeraldMui hover:bg-sand">{{ $profileItem->name }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    <details class="rounded-lg">
                        <summary class="flex items-center justify-between min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">
                            <span>Berita</span>
                            <span class="text-xs text-muted">+</span>
                        </summary>
                        <div class="pl-4 py-1 space-y-1">
                            <a href="{{ route('news') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold text-emeraldMui hover:bg-sand">Semua Berita</a>
                            @foreach ($navCategories as $categoryItem)
                                <a href="{{ route('news.category', $categoryItem->slug) }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm text-muted hover:text-emeraldMui hover:bg-sand">{{ $categoryItem->name }}</a>
                            @endforeach
                        </div>
                    </details>

                    <a href="{{ route('news.category', 'fatwa') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">Fatwa</a>
                    <a href="{{ route('kajian') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">Kajian</a>
                    <a href="{{ route('keanggotaan') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">Da'i MUI</a>

                    @if ($navKomisi->isNotEmpty())
                        <details class="rounded-lg">
                            <summary class="flex items-center justify-between min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">
                                <span>Komisi</span>
                                <span class="text-xs text-muted">+</span>
                            </summary>
                            <div class="pl-4 py-1 space-y-1">
                                @foreach ($navKomisi as $komisiItem)
                                    <a href="{{ route('ortom', $komisiItem->slug) }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm text-muted hover:text-emeraldMui hover:bg-sand">{{ $komisiItem->name }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if ($navKecamatan->isNotEmpty())
                        <details class="rounded-lg">
                            <summary class="flex items-center justify-between min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">
                                <span>MUI Kecamatan</span>
                                <span class="text-xs text-muted">+</span>
                            </summary>
                            <div class="pl-4 py-1 space-y-1">
                                @foreach ($navKecamatan as $kecItem)
                                    <a href="{{ route('mui-kecamatan', $kecItem->slug) }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm text-muted hover:text-emeraldMui hover:bg-sand">{{ $kecItem->name }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    <a href="{{ route('contact') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-ink hover:bg-sand">Kontak</a>
                </nav>

                <div class="pt-4 border-t border-line flex flex-col gap-2.5">
                    @auth
                        <a href="{{ Auth::user()->hasRole('admin') ? route('admin.dashboard') : route('user.profile') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                            Akun: {{ Auth::user()->name }}
                        </a>
                        <a href="{{ route('logout') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg border border-[#6B7A72] text-ink text-sm font-semibold">
                            Keluar
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg border border-[#6B7A72] text-ink text-sm font-semibold">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                            Daftar Anggota
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const searchToggle = document.getElementById('desktop-search-toggle');
        const searchPopover = document.getElementById('desktop-search-popover');
        const searchInput = document.getElementById('header-ustadz-search');
        const searchWrapper = document.getElementById('desktop-search-wrapper');

        if (!searchToggle || !searchPopover) return;

        function setSearchOpen(open) {
            searchPopover.classList.toggle('hidden', !open);
            searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && searchInput) {
                searchInput.focus();
            }
        }

        searchToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = searchToggle.getAttribute('aria-expanded') === 'true';
            setSearchOpen(!isOpen);
        });

        document.addEventListener('click', function (e) {
            if (searchWrapper && !searchWrapper.contains(e.target)) {
                setSearchOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !searchPopover.classList.contains('hidden')) {
                setSearchOpen(false);
                searchToggle.focus();
            }
        });
    })();

    (function () {
        const topBar = document.getElementById('top-civic-bar');
        if (!topBar) return;

        let isCollapsed = false;
        let ticking = false;

        function updateTopBar() {
            const y = window.scrollY || window.pageYOffset || 0;
            if (!isCollapsed && y > 36) {
                isCollapsed = true;
                topBar.classList.remove('grid-rows-[1fr]', 'opacity-100');
                topBar.classList.add('grid-rows-[0fr]', 'opacity-0', 'pointer-events-none');
                topBar.setAttribute('aria-hidden', 'true');
            } else if (isCollapsed && y <= 8) {
                isCollapsed = false;
                topBar.classList.remove('grid-rows-[0fr]', 'opacity-0', 'pointer-events-none');
                topBar.classList.add('grid-rows-[1fr]', 'opacity-100');
                topBar.removeAttribute('aria-hidden');
            }
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(updateTopBar);
                ticking = true;
            }
        }, { passive: true });

        updateTopBar();
    })();
</script>
