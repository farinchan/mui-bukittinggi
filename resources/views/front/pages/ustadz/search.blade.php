@extends('front.app')

@if (request()->filled('q'))
    @section('robots', 'noindex, follow')
@endif

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('ustadz.search') }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ route('ustadz.search') }}">
    @if ($favicon)
        @php $ustadzOgImg = \App\Models\SettingWebsite::resolveAbsoluteMediaUrl($favicon); @endphp
        <meta property="og:image" content="{{ $ustadzOgImg }}">
        <meta name="twitter:image" content="{{ $ustadzOgImg }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="max-w-2xl mx-auto text-center mb-10">
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">Pencarian Ustadz &amp; Da'i</h1>
            <p class="mt-2 text-sm sm:text-base text-muted">
                Temukan ustadz serta daftar kajian keislaman yang telah dipublikasikan di MUI Kota Bukittinggi.
            </p>
            <form action="{{ route('ustadz.search') }}" method="GET" class="mt-6 flex gap-2">
                <label for="ustadz-search-box" class="sr-only">Nama Ustadz</label>
                <input id="ustadz-search-box" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik nama ustadz..."
                    class="mui-input flex-1 min-w-0">
                <button type="submit"
                    class="px-6 py-3 min-h-[48px] rounded-xl bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                    Cari
                </button>
            </form>
        </div>

        <div class="space-y-6">
            @forelse ($list_ustadz as $ustadz)
                @php
                    $decodedKepakaran = json_decode($ustadz->kepakaran ?? '[]', true);
                    $kepakaranLabel = is_array($decodedKepakaran) ? implode(', ', $decodedKepakaran) : $ustadz->kepakaran;
                @endphp
                <section class="bg-white border border-line rounded-2xl p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-4 flex flex-col items-center text-center lg:border-r lg:border-line lg:pr-6">
                        <img src="{{ $ustadz->getPhoto() }}" alt="Foto {{ $ustadz->name }}" width="120" height="120" loading="lazy"
                            class="w-28 h-28 rounded-full object-cover border border-line bg-sand">
                        <h2 class="mt-4 font-serif font-bold text-xl text-ink">
                            <a href="{{ route('keanggotaan.detail', $ustadz->id) }}" class="hover:text-emeraldMui">
                                {{ $ustadz->name }}
                            </a>
                        </h2>
                        <span class="mt-1 px-2.5 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark text-xs font-semibold capitalize">
                            {{ $ustadz->keanggotaan }}
                        </span>
                        @if (!empty($kepakaranLabel))
                            <p class="mt-3 text-xs text-muted">
                                <strong class="text-ink">Bidang Kajian:</strong> {{ $kepakaranLabel }}
                            </p>
                        @endif
                    </div>

                    <div class="lg:col-span-8">
                        <div class="flex items-center justify-between pb-3 border-b border-line">
                            <h3 class="font-serif font-bold text-lg text-ink">Publikasi Kajian</h3>
                            <a href="{{ route('keanggotaan.detail', $ustadz->id) }}" class="text-xs font-semibold text-emeraldMui hover:underline">
                                Lihat Profil &amp; Semua Kajian
                            </a>
                        </div>

                        <div class="mt-4 space-y-4">
                            @forelse ($ustadz->kajian->take(3) as $kajian)
                                <article class="pb-4 border-b border-line last:border-b-0 last:pb-0">
                                    <h4 class="font-serif font-bold text-base text-ink">
                                        <a href="{{ route('kajian.detail', $kajian->slug) }}" class="hover:text-emeraldMui">
                                            {{ $kajian->title }}
                                        </a>
                                    </h4>
                                    <p class="mt-1 text-xs text-muted">
                                        {{ $kajian->kajianComment->count() }} Komentar &bull; {{ $kajian->kajianViewer->count() }} Kali Dilihat
                                    </p>
                                    <p class="mt-1.5 text-sm text-muted leading-relaxed">
                                        {{ Str::limit(strip_tags($kajian->content), 160, '...') }}
                                    </p>
                                </article>
                            @empty
                                <p class="text-sm text-muted py-2">Ustadz ini belum mempublikasikan kajian.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            @empty
                <div class="bg-white border border-line rounded-2xl p-10 text-center">
                    <h2 class="font-serif font-bold text-xl text-ink">Ustadz tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-muted">Coba periksa ejaan nama atau kosongkan kotak pencarian untuk melihat semua daftar.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
