@extends('front.app')

@section('seo')
    <title>Kajian Keislaman | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Kumpulan kajian keislaman oleh para ulama dan da'i Majelis Ulama Indonesia Kota Bukittinggi.">
    <meta name="keywords" content="Kajian, MUI Kota Bukittinggi, Dakwah">
    <meta property="og:title" content="Kajian Keislaman | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}">
    <meta property="og:description" content="Kumpulan kajian keislaman Majelis Ulama Indonesia Kota Bukittinggi.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('kajian') }}">
    <link rel="canonical" href="{{ route('kajian') }}">
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <nav aria-label="Breadcrumb" class="text-xs text-muted mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-medium">Kajian</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">Kajian Keislaman</h1>
            <p class="mt-2 text-sm sm:text-base text-muted max-w-2xl">
                Karya tulis dan tausiyah para ulama, ustadz, serta anggota MUI Kota Bukittinggi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-6">
                @forelse ($list_kajian as $kajian)
                    <article class="bg-white border border-line rounded-xl overflow-hidden grid grid-cols-1 sm:grid-cols-12 group">
                        <a href="{{ route('kajian.detail', $kajian->slug) }}" class="sm:col-span-5 aspect-[16/10] sm:aspect-auto sm:min-h-[210px] overflow-hidden bg-sand">
                            <img src="{{ $kajian->getThumbnail() }}" alt="{{ $kajian->title }}" width="480" height="320"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                        </a>
                        <div class="sm:col-span-7 p-5 sm:p-6 flex flex-col">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-muted">
                                @if ($kajian->user)
                                    <a href="{{ route('keanggotaan.detail', $kajian->user->id) }}" class="font-semibold text-brass hover:underline">
                                        Ustadz {{ $kajian->user->name }}
                                    </a>
                                @endif
                                <span>&bull;</span>
                                <span>{{ $kajian->created_at->diffForHumans() }}</span>
                            </div>

                            <h2 class="mt-2 font-serif font-bold text-xl text-ink leading-snug">
                                <a href="{{ route('kajian.detail', $kajian->slug) }}" class="hover:text-emeraldMui transition-colors">
                                    {{ $kajian->title }}
                                </a>
                            </h2>

                            <p class="mt-2 text-sm text-muted leading-relaxed flex-1">
                                {{ Str::limit(strip_tags($kajian->content), 160, '...') }}
                            </p>

                            <div class="mt-4 pt-3 border-t border-line flex flex-wrap items-center gap-4 text-xs text-muted">
                                <span>{{ $kajian->kajianComment->count() }} Komentar</span>
                                <span>{{ $kajian->kajianViewer->count() }} Kali Dilihat</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white border border-line rounded-xl p-10 text-center">
                        <h2 class="font-serif font-bold text-xl text-ink">Kajian tidak ditemukan</h2>
                        <p class="mt-2 text-sm text-muted">
                            @if (request('q'))
                                Tidak ada kajian yang cocok dengan kata kunci "{{ request('q') }}".
                            @else
                                Belum ada publikasi kajian yang tersedia saat ini.
                            @endif
                        </p>
                        @if (request('q'))
                            <a href="{{ route('kajian') }}" class="mt-4 inline-flex items-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                                Tampilkan Semua Kajian
                            </a>
                        @endif
                    </div>
                @endforelse

                @if ($list_kajian->hasPages())
                    <nav aria-label="Navigasi Halaman" class="pt-4 flex flex-wrap items-center justify-center gap-1.5">
                        @if ($list_kajian->onFirstPage())
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ route('kajian', ['page' => $list_kajian->currentPage() - 1, 'q' => request()->q]) }}" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui">Sebelumnya</a>
                        @endif

                        @for ($p = max(1, $list_kajian->currentPage() - 2); $p <= min($list_kajian->lastPage(), $list_kajian->currentPage() + 2); $p++)
                            <a href="{{ route('kajian', ['page' => $p, 'q' => request()->q]) }}"
                                aria-current="{{ $p == $list_kajian->currentPage() ? 'page' : 'false' }}"
                                class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ $p == $list_kajian->currentPage() ? 'bg-emeraldMui text-white' : 'bg-white border border-line text-ink hover:border-emeraldMui' }}">
                                {{ $p }}
                            </a>
                        @endfor

                        @if ($list_kajian->hasMorePages())
                            <a href="{{ route('kajian', ['page' => $list_kajian->currentPage() + 1, 'q' => request()->q]) }}" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui">Berikutnya</a>
                        @else
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </nav>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Cari Kajian</h2>
                    <form action="{{ route('kajian') }}" method="GET" class="mt-4 flex gap-2">
                        <label for="kajian-search-input" class="sr-only">Kata kunci kajian</label>
                        <input id="kajian-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik topik kajian..."
                            class="mui-input flex-1 min-w-0">
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Kajian Terbaru</h2>
                    <div class="mt-3 divide-y divide-line">
                        @forelse ($latest_kajian as $kajianNew)
                            <article class="py-3 flex items-start gap-3">
                                <a href="{{ route('kajian.detail', $kajianNew->slug) }}" class="shrink-0 w-16 h-14 rounded-lg overflow-hidden bg-sand border border-line">
                                    <img src="{{ $kajianNew->getThumbnail() }}" alt="{{ $kajianNew->title }}" width="64" height="56" loading="lazy" class="w-full h-full object-cover">
                                </a>
                                <div class="min-w-0">
                                    <h3 class="font-serif font-semibold text-sm text-ink leading-snug">
                                        <a href="{{ route('kajian.detail', $kajianNew->slug) }}" class="hover:text-emeraldMui">
                                            {{ Str::limit($kajianNew->title, 65) }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-muted">{{ $kajianNew->created_at->format('d M Y') }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="py-4 text-sm text-muted">Belum ada kajian terbaru.</p>
                        @endforelse
                    </div>
                </div>

                @include('front.partials.sidebar_social')
            </aside>
        </div>
    </main>
@endsection
