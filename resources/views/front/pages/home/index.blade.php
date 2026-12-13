@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('home') }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ route('home') }}">
    @php
        $homeOgImg = null;
        if (isset($banner_list) && $banner_list->isNotEmpty() && $banner_list->first()->image) {
            $homeOgImg = \App\Models\SettingBanner::resolveAbsoluteMediaUrl($banner_list->first()->image);
        } elseif (!empty($setting_web?->logo)) {
            $homeOgImg = \App\Models\SettingWebsite::resolveAbsoluteMediaUrl($setting_web->logo);
        } elseif ($favicon) {
            $homeOgImg = \App\Models\SettingWebsite::resolveAbsoluteMediaUrl($favicon);
        }
    @endphp
    @if ($homeOgImg)
        <meta property="og:image" content="{{ $homeOgImg }}">
        @if (str_starts_with($homeOgImg, 'https://'))
            <meta property="og:image:secure_url" content="{{ $homeOgImg }}">
        @endif
        <meta property="og:image:alt" content="{{ $title }}">
        <meta name="twitter:image" content="{{ $homeOgImg }}">
    @endif
@endsection

@section('content')
    <main>
        {{-- 1. Fullwidth Banner Slider --}}
        <section aria-label="Sorotan Utama" class="w-full bg-emeraldMui-dark border-b border-line">
            @if ($banner_list->isNotEmpty())
                <div id="hero-carousel" class="relative w-full overflow-hidden">
                    <div class="relative aspect-[16/10] sm:aspect-[19/9] lg:aspect-[16/7] min-h-[340px] max-h-[620px] w-full">
                        @foreach ($banner_list as $banner)
                            @php $headingTag = $loop->first ? 'h1' : 'h2'; @endphp
                            <div data-carousel-slide
                                class="absolute inset-0 transition-opacity duration-500 {{ $loop->first ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                                <img src="{{ $banner->getImage() }}"
                                    alt="{{ $banner->title }}"
                                    width="1600" height="685"
                                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#01291E]/95 via-[#013B2C]/55 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 z-20">
                                    <div class="max-w-7xl mx-auto px-14 sm:px-16 lg:px-20 pb-14 sm:pb-12 pt-10">
                                        <div class="max-w-2xl border-l-4 border-[#FDE68A] pl-4 sm:pl-5">
                                            <{{ $headingTag }} class="font-serif font-bold text-xl sm:text-4xl lg:text-[2.5rem] text-white leading-tight drop-shadow-[0_2px_8px_rgba(0,0,0,0.45)]">
                                                @if (!empty($banner->url))
                                                    <a href="{{ $banner->url }}" class="hover:text-[#FDE68A] transition-colors">
                                                        {{ $banner->title }}
                                                    </a>
                                                @else
                                                    {{ $banner->title }}
                                                @endif
                                            </{{ $headingTag }}>
                                            @if (!empty($banner->subtitle))
                                                <p class="mt-2 text-xs sm:text-base text-[#E2E8F0] leading-relaxed line-clamp-2">
                                                    {{ $banner->subtitle }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($banner_list->count() > 1)
                        {{-- Vertically Centered Side Arrows --}}
                        <button type="button" id="carousel-prev" aria-label="Slide sebelumnya"
                            class="absolute left-2.5 sm:left-5 top-1/2 -translate-y-1/2 z-30 inline-flex items-center justify-center w-11 h-11 rounded-full bg-ink/70 text-white border border-white/25 hover:bg-emeraldMui transition-colors">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" id="carousel-next" aria-label="Slide berikutnya"
                            class="absolute right-2.5 sm:right-5 top-1/2 -translate-y-1/2 z-30 inline-flex items-center justify-center w-11 h-11 rounded-full bg-ink/70 text-white border border-white/25 hover:bg-emeraldMui transition-colors">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                        </button>

                        {{-- Bottom Centered / Bar Controls (Dots + Pause) --}}
                        <div class="absolute inset-x-0 bottom-3.5 sm:bottom-5 z-30 pointer-events-none">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between sm:justify-end gap-3">
                                <div class="pointer-events-auto inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-ink/75 border border-white/20">
                                    <div class="flex items-center gap-1.5" role="tablist" aria-label="Pilih slide">
                                        @foreach ($banner_list as $banner)
                                            <button type="button" data-carousel-dot="{{ $loop->index }}"
                                                aria-label="Slide {{ $loop->iteration }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                class="h-2 rounded-full transition-all {{ $loop->first ? 'w-6 bg-[#FDE68A]' : 'w-2 bg-white/60 hover:bg-white' }}">
                                            </button>
                                        @endforeach
                                    </div>
                                    <span class="w-px h-3.5 bg-white/25" aria-hidden="true"></span>
                                    <button type="button" id="carousel-pause" aria-pressed="false" aria-label="Jeda slide otomatis"
                                        class="text-xs font-semibold text-[#D1FAE5] hover:text-white min-h-[32px] px-1">
                                        <span id="carousel-pause-label">Jeda</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 text-white">
                    <div class="max-w-3xl">
                        <div class="w-12 h-1 bg-[#FDE68A] mb-5 rounded-full"></div>
                        <h1 class="font-serif font-bold text-3xl sm:text-5xl leading-tight">
                            Majelis Ulama Indonesia Kota Bukittinggi
                        </h1>
                        <p class="mt-4 text-base sm:text-lg text-[#D1FAE5] leading-relaxed">
                            {{ strip_tags($setting_web?->about ?? 'Wadah musyawarah para ulama, zuama, dan cendekiawan muslim dalam membimbing umat di Kota Bukittinggi.') }}
                        </p>
                    </div>
                </div>
            @endif
        </section>

        {{-- 2. Jadwal Sholat Kota Bukittinggi (Clean Light Strip) --}}
        <section aria-labelledby="jadwal-sholat-heading" class="bg-white border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Ibadah Harian</span>
                        <h2 id="jadwal-sholat-heading" class="font-serif font-bold text-base sm:text-lg text-ink">
                            Jadwal Sholat Kota Bukittinggi
                        </h2>
                        <p id="jadwal-sholat-tanggal" class="text-xs text-muted mt-0.5">
                            Memuat waktu sholat hari ini untuk wilayah Bukittinggi...
                        </p>
                    </div>

                    <div id="jadwal-sholat-loading" class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 flex-1 lg:max-w-3xl" aria-live="polite">
                        @foreach (['Imsak', 'Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'] as $w)
                            <div class="bg-paper border border-line rounded-xl px-3 py-2.5 text-center">
                                <span class="block text-[11px] font-medium text-muted">{{ $w }}</span>
                                <span class="block mt-0.5 text-sm font-bold text-muted">--:--</span>
                            </div>
                        @endforeach
                    </div>

                    <div id="jadwal-sholat-grid" class="hidden grid-cols-3 sm:grid-cols-6 gap-2.5 flex-1 lg:max-w-3xl"></div>

                    <div id="jadwal-sholat-error" class="hidden flex items-center justify-between gap-3 bg-paper border border-line rounded-xl px-4 py-2.5 text-xs sm:text-sm text-ink">
                        <span>Jadwal sholat sementara tidak dapat dimuat.</span>
                        <button type="button" id="jadwal-sholat-retry"
                            class="px-3 py-1.5 min-h-[36px] rounded-lg bg-emeraldMui text-white text-xs font-semibold hover:bg-emeraldMui-dark shrink-0">
                            Coba Lagi
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Editorial Desk: Warta Terkini + Fatwa MUI & Pengumuman --}}
        <section aria-labelledby="warta-heading" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Kiri: Warta Utama + Daftar Artikel Kompak --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex items-end justify-between border-b border-line pb-3">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Publikasi Resmi</span>
                            <h2 id="warta-heading" class="font-serif font-bold text-2xl sm:text-3xl text-ink mt-0.5">Warta &amp; Berita</h2>
                            <div class="w-12 h-0.5 bg-emeraldMui mt-2"></div>
                        </div>
                        <a href="{{ route('news') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emeraldMui-dark hover:text-emeraldMui hover:underline">
                            <span>Semua Berita</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>

                    @if ($news->isNotEmpty())
                        @php $leadNews = $news->first(); @endphp
                        <article class="bg-white border border-line rounded-xl overflow-hidden shadow-[0_1px_2px_rgba(15,26,20,0.04)] hover:border-emeraldMui transition-colors group">
                            <a href="{{ route('news.detail', $leadNews->slug) }}" class="block aspect-[16/9] overflow-hidden bg-sand">
                                <img src="{{ $leadNews->getThumbnail() }}"
                                    alt="{{ $leadNews->title }}"
                                    width="840" height="472" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                            </a>
                            <div class="p-6">
                                <div class="flex flex-wrap items-center gap-2.5 text-xs text-muted">
                                    @if ($leadNews->category)
                                        <span class="px-2.5 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark font-semibold">
                                            {{ $leadNews->category->name }}
                                        </span>
                                    @endif
                                    <span>{{ $leadNews->created_at->locale('id')->translatedFormat('j M Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $leadNews->viewers->count() }} Dilihat</span>
                                </div>
                                <h3 class="mt-3 font-serif font-bold text-xl sm:text-2xl text-ink leading-snug">
                                    <a href="{{ route('news.detail', $leadNews->slug) }}" class="hover:text-emeraldMui transition-colors">
                                        {{ $leadNews->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-muted leading-relaxed">
                                    {{ Str::limit(strip_tags($leadNews->content), 165) }}
                                </p>
                            </div>
                        </article>

                        @if ($news->count() > 1)
                            <div class="bg-white border border-line rounded-xl divide-y divide-line shadow-[0_1px_2px_rgba(15,26,20,0.04)]">
                                @foreach ($news->skip(1) as $item)
                                    <article class="p-4 sm:p-5 flex items-start gap-4 group">
                                        <a href="{{ route('news.detail', $item->slug) }}" class="shrink-0 w-24 sm:w-28 aspect-[4/3] rounded-lg overflow-hidden bg-sand border border-line">
                                            <img src="{{ $item->getThumbnail() }}"
                                                alt="{{ $item->title }}" width="160" height="120" loading="lazy"
                                                class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                        </a>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                                <span class="font-semibold text-emeraldMui-dark">{{ $item->category?->name ?? 'Berita' }}</span>
                                                <span>&bull;</span>
                                                <span>{{ $item->created_at->format('d M Y') }}</span>
                                            </div>
                                            <h3 class="mt-1 font-serif font-bold text-base text-ink leading-snug">
                                                <a href="{{ route('news.detail', $item->slug) }}" class="hover:text-emeraldMui transition-colors">
                                                    {{ Str::limit($item->title, 85) }}
                                                </a>
                                            </h3>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="bg-white border border-line rounded-2xl p-8 text-center">
                            <p class="font-serif font-semibold text-lg text-ink">Belum ada berita yang dipublikasikan.</p>
                            <p class="mt-1 text-sm text-muted">Warta kegiatan MUI Kota Bukittinggi akan tampil di sini.</p>
                        </div>
                    @endif
                </div>

                {{-- Kanan: Fatwa MUI + Pengumuman Resmi --}}
                <div class="lg:col-span-5 space-y-8">
                    {{-- Panel Fatwa --}}
                    <aside class="bg-white border border-line rounded-xl p-6 shadow-[0_1px_2px_rgba(15,26,20,0.04)]">
                        <div class="flex items-end justify-between pb-3 border-b border-line">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Hukum Islam</span>
                                <h2 class="font-serif font-bold text-xl text-ink">Fatwa MUI</h2>
                            </div>
                            <a href="{{ route('news.category', 'fatwa') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emeraldMui-dark hover:text-emeraldMui hover:underline">
                                <span>Indeks Fatwa</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                            </a>
                        </div>

                        <div class="divide-y divide-line mt-2">
                            @forelse ($fatwas as $fatwa)
                                <article class="py-3.5 flex items-start gap-3.5 group">
                                    <a href="{{ route('news.detail', $fatwa->slug) }}" class="shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-sand border border-line">
                                        <img src="{{ $fatwa->getThumbnail() }}"
                                            alt="{{ $fatwa->title }}" width="64" height="64" loading="lazy"
                                            class="w-full h-full object-cover">
                                    </a>
                                    <div class="min-w-0">
                                        <span class="block text-xs text-muted">{{ $fatwa->created_at->diffForHumans() }}</span>
                                        <h3 class="mt-1 font-serif font-semibold text-sm text-ink leading-snug">
                                            <a href="{{ route('news.detail', $fatwa->slug) }}" class="group-hover:text-emeraldMui transition-colors">
                                                {{ Str::limit($fatwa->title, 85) }}
                                            </a>
                                        </h3>
                                    </div>
                                </article>
                            @empty
                                <p class="py-5 text-sm text-muted">Belum ada fatwa terbaru yang diterbitkan.</p>
                            @endforelse
                        </div>
                    </aside>

                    {{-- Panel Pengumuman --}}
                    <aside class="bg-white border border-line rounded-xl p-6 shadow-[0_1px_2px_rgba(15,26,20,0.04)]">
                        <div class="pb-3 border-b border-line">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Maklumat &amp; Edaran</span>
                            <h2 class="font-serif font-bold text-xl text-ink">Pengumuman Resmi</h2>
                        </div>
                        <div class="mt-2 divide-y divide-line">
                            @forelse ($pengumumans as $pengumuman)
                                <article class="py-3.5">
                                    <span class="text-xs font-semibold text-emeraldMui-dark">
                                        {{ $pengumuman->created_at->locale('id')->translatedFormat('j F Y') }}
                                    </span>
                                    <h3 class="mt-1 font-serif font-semibold text-sm sm:text-base text-ink leading-snug">
                                        <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" class="hover:text-emeraldMui transition-colors">
                                            {{ Str::limit($pengumuman->title, 95) }}
                                        </a>
                                    </h3>
                                </article>
                            @empty
                                <p class="py-5 text-sm text-muted">Belum ada pengumuman resmi saat ini.</p>
                            @endforelse
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        {{-- 4. Sekapur Sirih Ketua MUI --}}
        @if ($welcome_speech)
            <section aria-labelledby="sambutan-heading" class="bg-white border-y border-line">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                        <div class="md:col-span-4 lg:col-span-3">
                            <div class="aspect-[4/5] max-w-[260px] mx-auto rounded-xl overflow-hidden border border-line bg-paper shadow-sm">
                                <img src="{{ $welcome_speech->image ? $welcome_speech->getImage() : asset('images/default.png') }}"
                                    alt="Foto {{ $welcome_speech->name }}"
                                    width="320" height="400" loading="lazy"
                                    class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="md:col-span-8 lg:col-span-9 space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">
                                Sekapur Sirih &bull; Ketua Umum MUI Kota Bukittinggi
                            </p>
                            <h2 id="sambutan-heading" class="font-serif font-bold text-2xl sm:text-3xl text-ink">
                                {{ $welcome_speech->name }}
                            </h2>
                            <blockquote class="bg-paper rounded-r-xl border-l-4 border-emeraldMui py-4 pl-5 pr-5 text-base text-ink leading-relaxed">
                                <span class="block text-sm italic text-muted mb-1">Assalamu'alaikum Warahmatullahi Wabarakatuh,</span>
                                {{ Str::limit(strip_tags($welcome_speech->content), 420, '...') }}
                            </blockquote>
                            <div class="pt-1">
                                <a href="{{ route('welcome.speech') }}"
                                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                                    Baca Sambutan Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- 5. Agenda Kegiatan (Timeline) & Kajian Keislaman (2x2 Grid) --}}
        <section aria-labelledby="agenda-kajian-heading" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <h2 id="agenda-kajian-heading" class="sr-only">Agenda Kegiatan dan Kajian Keislaman</h2>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Agenda Kegiatan --}}
                <div class="lg:col-span-5">
                    <div class="flex items-end justify-between pb-3 border-b border-line">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Jadwal Kelembagaan</span>
                            <h3 class="font-serif font-bold text-2xl text-ink mt-0.5">Agenda Kegiatan</h3>
                            <div class="w-12 h-0.5 bg-emeraldMui mt-2"></div>
                        </div>
                    </div>

                    <div class="mt-6 bg-white border border-line rounded-xl shadow-[0_1px_2px_rgba(15,26,20,0.04)] divide-y divide-line overflow-hidden">
                        @forelse ($events as $event)
                            @php
                                $eventStart = \Carbon\Carbon::parse($event->start);
                                $eventEnd = !empty($event->end) ? \Carbon\Carbon::parse($event->end) : null;
                                $isToday = $eventStart->isToday();
                                $isFuture = $eventStart->isFuture();
                            @endphp
                            <article class="group p-4 sm:p-5 hover:bg-paper/70 transition-colors">
                                <a href="{{ route('event.detail', $event->slug) }}" class="flex items-start gap-4">
                                    {{-- Mini Calendar Leaf --}}
                                    <div class="shrink-0 w-14 rounded-xl border border-emeraldMui/25 bg-emeraldMui-wash overflow-hidden text-center shadow-[0_1px_2px_rgba(1,92,69,0.06)]">
                                        <span class="block bg-emeraldMui-dark text-white text-[10px] font-bold uppercase tracking-wider py-0.5">
                                            {{ $eventStart->locale('id')->translatedFormat('M') }}
                                        </span>
                                        <span class="block pt-1 pb-0.5 font-serif font-bold text-xl leading-none text-emeraldMui-dark">
                                            {{ $eventStart->format('d') }}
                                        </span>
                                        <span class="block pb-1.5 text-[10px] font-medium text-muted leading-none">
                                            {{ $eventStart->format('Y') }}
                                        </span>
                                    </div>

                                    {{-- Detail Agenda --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                            @if ($isToday)
                                                <span class="px-2 py-0.5 rounded-md bg-emeraldMui-dark text-white font-semibold">Hari Ini</span>
                                            @elseif ($isFuture)
                                                <span class="px-2 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark font-semibold">Akan Datang</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md bg-sand text-muted font-medium">Terlaksana</span>
                                            @endif
                                            <span class="inline-flex items-center gap-1 text-muted font-medium">
                                                <svg class="w-3.5 h-3.5 text-emeraldMui shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M12 7v5l3 2"/>
                                                </svg>
                                                {{ $eventStart->format('H:i') }}@if($eventEnd && $eventEnd->format('H:i') !== $eventStart->format('H:i')) - {{ $eventEnd->format('H:i') }}@endif WIB
                                            </span>
                                        </div>

                                        <h4 class="mt-1.5 font-serif font-bold text-base text-ink group-hover:text-emeraldMui-dark transition-colors leading-snug">
                                            {{ $event->title }}
                                        </h4>

                                        @if (!empty($event->content))
                                            <p class="mt-1 text-xs text-muted leading-relaxed line-clamp-2">
                                                {{ Str::limit(strip_tags($event->content), 90) }}
                                            </p>
                                        @endif
                                    </div>

                                    <svg class="w-4 h-4 text-muted group-hover:text-emeraldMui-dark group-hover:translate-x-0.5 transition-all shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6"/>
                                    </svg>
                                </a>
                            </article>
                        @empty
                            <div class="p-8 text-center">
                                <p class="font-serif font-semibold text-base text-ink">Belum ada agenda kegiatan terdekat.</p>
                                <p class="mt-1 text-xs text-muted">Jadwal kegiatan MUI Kota Bukittinggi akan ditampilkan di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Kajian Keislaman --}}
                <div class="lg:col-span-7">
                    <div class="flex items-end justify-between pb-3 border-b border-line">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Pembinaan Umat</span>
                            <h3 class="font-serif font-bold text-2xl text-ink mt-0.5">Kajian Keislaman</h3>
                            <div class="w-12 h-0.5 bg-emeraldMui mt-2"></div>
                        </div>
                        <a href="{{ route('kajian') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emeraldMui-dark hover:text-emeraldMui hover:underline">
                            <span>Semua Kajian</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @forelse ($kajians as $kajian)
                            <article class="bg-white border border-line rounded-xl overflow-hidden flex flex-col shadow-[0_1px_2px_rgba(15,26,20,0.04)] hover:border-emeraldMui transition-colors group">
                                <a href="{{ route('kajian.detail', $kajian->slug) }}" class="block aspect-[16/10] overflow-hidden bg-sand">
                                    <img src="{{ $kajian->getThumbnail() }}" alt="{{ $kajian->title }}"
                                        width="480" height="300" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                                </a>
                                <div class="p-5 flex-1 flex flex-col">
                                    <span class="text-xs font-semibold text-emeraldMui-dark">
                                        {{ $kajian->user?->name ?? 'Ustadz MUI Bukittinggi' }}
                                    </span>
                                    <h4 class="mt-1.5 font-serif font-bold text-base text-ink leading-snug flex-1">
                                        <a href="{{ route('kajian.detail', $kajian->slug) }}" class="hover:text-emeraldMui transition-colors">
                                            {{ Str::limit($kajian->title, 70) }}
                                        </a>
                                    </h4>
                                    <p class="mt-3 text-xs text-muted">
                                        {{ $kajian->kajianComment->count() }} Komentar &bull; {{ $kajian->kajianViewer->count() }} Dilihat
                                    </p>
                                </div>
                            </article>
                        @empty
                            <div class="sm:col-span-2 bg-white border border-line rounded-xl p-8 text-center text-sm text-muted">
                                Belum ada publikasi kajian yang tersedia.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. Galeri Dokumentasi & Kanal Resmi --}}
        <section aria-labelledby="galeri-heading" class="bg-white border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <div class="lg:col-span-8">
                        <div class="pb-3 border-b border-line">
                            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Arsip Kegiatan</span>
                            <h2 id="galeri-heading" class="font-serif font-bold text-2xl text-ink mt-0.5">Galeri Dokumentasi</h2>
                            <div class="w-12 h-0.5 bg-emeraldMui mt-2"></div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            @forelse ($list_album as $album)
                                <article class="rounded-xl overflow-hidden border border-line bg-paper hover:border-emeraldMui transition-colors group">
                                    <a href="{{ route('gallery.detail', $album->slug) }}" class="block aspect-[4/3] overflow-hidden bg-sand">
                                        <img src="{{ $album->getThumbnail() }}" alt="{{ $album->title }}"
                                            width="400" height="300" loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                                    </a>
                                    <div class="p-4">
                                        <h3 class="font-serif font-bold text-sm text-ink leading-snug">
                                            <a href="{{ route('gallery.detail', $album->slug) }}" class="hover:text-emeraldMui transition-colors">
                                                {{ $album->title }}
                                            </a>
                                        </h3>
                                        <p class="mt-1 text-xs text-muted">{{ $album->created_at->diffForHumans() }}</p>
                                    </div>
                                </article>
                            @empty
                                <div class="sm:col-span-2 lg:col-span-3 p-6 rounded-xl bg-paper border border-line text-center text-sm text-muted">
                                    Belum ada album dokumentasi yang ditambahkan.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="lg:col-span-4">
                        @include('front.partials.sidebar_social')
                    </div>
                </div>
            </div>
        </section>

        {{-- 7. Hubungi Sekretariat & Peta Lokasi --}}
        <section aria-labelledby="hubungi-heading" class="bg-sand border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
                <div class="bg-white border border-line rounded-xl p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 shadow-[0_1px_2px_rgba(15,26,20,0.04)]">
                    <div class="lg:col-span-7">
                        <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emeraldMui-dark">Layanan Sekretariat</span>
                        <h2 id="hubungi-heading" class="font-serif font-bold text-2xl sm:text-3xl text-ink mt-0.5">Hubungi Sekretariat</h2>
                        <p class="mt-1.5 text-sm text-muted">Kirimkan pertanyaan, permohonan fatwa, atau informasi kegiatan kepada kami.</p>

                        <form method="POST" action="{{ route('message') }}" class="mt-6 space-y-4">
                            @csrf
                            <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                            <div class="hidden" aria-hidden="true">
                                <label for="home-website-url">Website</label>
                                <input id="home-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="home-msg-name" class="mui-label">Nama Lengkap</label>
                                    <input id="home-msg-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                                        @error('name') aria-invalid="true" @enderror class="mui-input">
                                    @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="home-msg-email" class="mui-label">Email</label>
                                    <input id="home-msg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                        @error('email') aria-invalid="true" @enderror class="mui-input">
                                    @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div>
                                <label for="home-msg-subject" class="mui-label">Subjek</label>
                                <input id="home-msg-subject" type="text" name="subject" value="{{ old('subject') }}" required placeholder="Perihal pesan"
                                    @error('subject') aria-invalid="true" @enderror class="mui-input">
                                @error('subject')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="home-msg-body" class="mui-label">Pesan</label>
                                <textarea id="home-msg-body" name="message" rows="4" required placeholder="Tulis pesan Anda di sini..."
                                    @error('message') aria-invalid="true" @enderror class="mui-textarea">{{ old('message') }}</textarea>
                                @error('message')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            @include('front.partials.turnstile', ['action' => 'contact'])
                            <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>

                    <div class="lg:col-span-5 flex flex-col justify-between gap-4">
                        @php
                            $lat = $setting_web?->latitude ?: '-0.3051158430561598';
                            $lng = $setting_web?->longitude ?: '100.36946868126212';
                        @endphp
                        <div class="rounded-xl overflow-hidden border border-line bg-paper h-72 lg:h-full min-h-[300px]">
                            <iframe
                                title="Peta Lokasi Sekretariat MUI Kota Bukittinggi"
                                src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=15&output=embed"
                                width="600" height="450"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <p class="text-xs text-muted">
                            Sekretariat: {{ $setting_web?->address && $setting_web->address !== '-' ? $setting_web->address : 'Kota Bukittinggi, Sumatera Barat' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('scripts')
    <script>
        (function () {
            const slides = document.querySelectorAll('[data-carousel-slide]');
            const dots = document.querySelectorAll('[data-carousel-dot]');
            const prevBtn = document.getElementById('carousel-prev');
            const nextBtn = document.getElementById('carousel-next');
            const pauseBtn = document.getElementById('carousel-pause');
            const pauseLabel = document.getElementById('carousel-pause-label');

            if (slides.length > 1) {
                let current = 0;
                let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let timer = null;

                function showSlide(index) {
                    current = (index + slides.length) % slides.length;
                    slides.forEach(function (slide, idx) {
                        const active = idx === current;
                        slide.classList.toggle('opacity-100', active);
                        slide.classList.toggle('z-10', active);
                        slide.classList.toggle('opacity-0', !active);
                        slide.classList.toggle('z-0', !active);
                        slide.classList.toggle('pointer-events-none', !active);
                        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                    });
                    dots.forEach(function (dot, idx) {
                        const active = idx === current;
                        dot.setAttribute('aria-selected', active ? 'true' : 'false');
                        dot.classList.toggle('w-6', active);
                        dot.classList.toggle('bg-[#FDE68A]', active);
                        dot.classList.toggle('w-2', !active);
                        dot.classList.toggle('bg-white/60', !active);
                    });
                }

                function startAuto() {
                    stopAuto();
                    if (!paused) {
                        timer = setInterval(function () { showSlide(current + 1); }, 6500);
                    }
                }

                function stopAuto() {
                    if (timer) clearInterval(timer);
                    timer = null;
                }

                if (prevBtn) prevBtn.addEventListener('click', function () { showSlide(current - 1); startAuto(); });
                if (nextBtn) nextBtn.addEventListener('click', function () { showSlide(current + 1); startAuto(); });
                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        showSlide(Number(dot.getAttribute('data-carousel-dot')));
                        startAuto();
                    });
                });

                if (pauseBtn) {
                    if (paused) {
                        pauseBtn.setAttribute('aria-pressed', 'true');
                        if (pauseLabel) pauseLabel.textContent = 'Putar';
                    }
                    pauseBtn.addEventListener('click', function () {
                        paused = !paused;
                        pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                        if (pauseLabel) pauseLabel.textContent = paused ? 'Putar' : 'Jeda';
                        if (paused) stopAuto(); else startAuto();
                    });
                }

                startAuto();
            }

            const loadingEl = document.getElementById('jadwal-sholat-loading');
            const gridEl = document.getElementById('jadwal-sholat-grid');
            const errorEl = document.getElementById('jadwal-sholat-error');
            const dateEl = document.getElementById('jadwal-sholat-tanggal');
            const retryBtn = document.getElementById('jadwal-sholat-retry');

            async function loadJadwalSholat() {
                if (!loadingEl || !gridEl || !errorEl) return;
                loadingEl.classList.remove('hidden');
                gridEl.classList.add('hidden');
                gridEl.classList.remove('grid');
                errorEl.classList.add('hidden');

                try {
                    const cityRes = await fetch('https://api.myquran.com/v2/sholat/kota/cari/bukittinggi');
                    if (!cityRes.ok) throw new Error('City lookup failed');
                    const cityJson = await cityRes.json();
                    const kota = (cityJson.data || []).find(function (c) {
                        return (c.lokasi || '').toUpperCase().includes('BUKITTINGGI');
                    }) || (cityJson.data || [])[0];
                    if (!kota || !kota.id) throw new Error('City ID missing');

                    const now = new Date();
                    const yyyy = now.getFullYear();
                    const mm = String(now.getMonth() + 1).padStart(2, '0');
                    const dd = String(now.getDate()).padStart(2, '0');

                    const jadwalRes = await fetch('https://api.myquran.com/v2/sholat/jadwal/' + kota.id + '/' + yyyy + '/' + mm + '/' + dd);
                    if (!jadwalRes.ok) throw new Error('Schedule fetch failed');
                    const jadwalJson = await jadwalRes.json();
                    const jadwal = jadwalJson?.data?.jadwal;
                    if (!jadwal) throw new Error('Schedule empty');

                    const items = [
                        { label: 'Imsak', time: jadwal.imsak },
                        { label: 'Subuh', time: jadwal.subuh },
                        { label: 'Dzuhur', time: jadwal.dzuhur },
                        { label: 'Ashar', time: jadwal.ashar },
                        { label: 'Maghrib', time: jadwal.maghrib },
                        { label: 'Isya', time: jadwal.isya },
                    ];

                    const nowMinutes = now.getHours() * 60 + now.getMinutes();
                    let nextIdx = items.findIndex(function (it) {
                        if (!it.time || !it.time.includes(':')) return false;
                        const parts = it.time.split(':');
                        const mins = parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
                        return mins >= nowMinutes;
                    });
                    if (nextIdx === -1) nextIdx = 0;

                    gridEl.innerHTML = items.map(function (it, idx) {
                        const isNext = idx === nextIdx;
                        const boxCls = isNext
                            ? 'bg-emeraldMui-wash border border-emeraldMui rounded-xl px-3 py-2.5 text-center shadow-[0_2px_8px_rgba(1,127,95,0.10)]'
                            : 'bg-paper border border-line rounded-xl px-3 py-2.5 text-center';
                        const labelCls = isNext
                            ? 'block text-[11px] font-bold text-emeraldMui-dark'
                            : 'block text-[11px] font-medium text-muted';
                        const timeCls = isNext
                            ? 'block mt-0.5 text-sm font-bold text-emeraldMui-dark'
                            : 'block mt-0.5 text-sm font-bold text-ink';
                        return '<div class="' + boxCls + '">' +
                            '<span class="' + labelCls + '">' + it.label + '</span>' +
                            '<span class="' + timeCls + '">' + (it.time || '-') + '</span>' +
                            '</div>';
                    }).join('');

                    if (dateEl) {
                        dateEl.textContent = (jadwalJson.data.lokasi || 'Kota Bukittinggi') + ' \u2022 ' + (jadwal.tanggal || '');
                    }
                    loadingEl.classList.add('hidden');
                    gridEl.classList.remove('hidden');
                    gridEl.classList.add('grid');
                } catch (err) {
                    loadingEl.classList.add('hidden');
                    errorEl.classList.remove('hidden');
                    if (dateEl) dateEl.textContent = 'Wilayah Kota Bukittinggi, Sumatera Barat';
                }
            }

            loadJadwalSholat();
            if (retryBtn) retryBtn.addEventListener('click', loadJadwalSholat);

            fetch("{{ route('visit.ajax') }}", { method: 'GET' }).catch(function () {});
        })();
    </script>
@endsection
