@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if ($favicon)
        <meta property="og:image" content="{{ Storage::url($favicon) }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <nav aria-label="Breadcrumb" class="text-xs text-muted mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news') }}" class="hover:text-emeraldMui">Berita</a>
                @if (!empty($category))
                    <span aria-hidden="true">/</span>
                    <span class="text-ink font-medium">{{ $category->name }}</span>
                @endif
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">
                @if (!empty($category))
                    {{ $category->name }}
                @else
                    Warta &amp; Berita MUI Kota Bukittinggi
                @endif
            </h1>
            @if (!empty($category?->description))
                <p class="mt-2 text-sm sm:text-base text-muted max-w-2xl">{{ $category->description }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-6">
                @forelse ($list_news as $news)
                    <article class="bg-white border border-line rounded-xl overflow-hidden grid grid-cols-1 sm:grid-cols-12 group">
                        <a href="{{ route('news.detail', $news->slug) }}" class="sm:col-span-5 aspect-[16/10] sm:aspect-auto sm:min-h-[210px] overflow-hidden bg-sand">
                            <img src="{{ $news->thumbnail ? Storage::url($news->thumbnail) : asset('images/default.png') }}"
                                alt="{{ $news->title }}" width="480" height="320"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                        </a>
                        <div class="sm:col-span-7 p-5 sm:p-6 flex flex-col">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-muted">
                                @if ($news->category)
                                    <a href="{{ route('news.category', $news->category->slug) }}"
                                        class="px-2.5 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark font-semibold">
                                        {{ $news->category->name }}
                                    </a>
                                @endif
                                <span>{{ $news->created_at->locale('id')->translatedFormat('j M Y') }}</span>
                            </div>

                            <h2 class="mt-2.5 font-serif font-bold text-xl text-ink leading-snug">
                                <a href="{{ route('news.detail', $news->slug) }}" class="hover:text-emeraldMui transition-colors">
                                    {{ $news->title }}
                                </a>
                            </h2>

                            <p class="mt-2 text-sm text-muted leading-relaxed flex-1">
                                {{ Str::limit(strip_tags($news->content), 155, '...') }}
                            </p>

                            <div class="mt-4 pt-3 border-t border-line flex flex-wrap items-center gap-4 text-xs text-muted">
                                @if ($news->user)
                                    <a href="{{ route('keanggotaan.detail', $news->user->id) }}" class="hover:text-emeraldMui font-medium">
                                        {{ $news->user->name }}
                                    </a>
                                @endif
                                <span>{{ $news->comments->count() }} Komentar</span>
                                <span>{{ $news->viewers->count() }} Dilihat</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white border border-line rounded-xl p-10 text-center">
                        <h2 class="font-serif font-bold text-xl text-ink">Berita tidak ditemukan</h2>
                        <p class="mt-2 text-sm text-muted">
                            @if (request('q'))
                                Tidak ada hasil untuk kata kunci "{{ request('q') }}". Coba gunakan kata kunci lain.
                            @else
                                Belum ada berita yang dipublikasikan pada kategori ini.
                            @endif
                        </p>
                        @if (request('q'))
                            <a href="{{ route('news') }}" class="mt-4 inline-flex items-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                                Lihat Semua Berita
                            </a>
                        @endif
                    </div>
                @endforelse

                {{-- Paginasi --}}
                @if ($list_news->hasPages())
                    @php
                        $pageRoute = request()->routeIs('news.category') && !empty($category)
                            ? fn($p) => route('news.category', ['slug' => $category->slug, 'page' => $p, 'q' => request('q')])
                            : fn($p) => route('news', ['page' => $p, 'q' => request('q')]);
                    @endphp
                    <nav aria-label="Navigasi Halaman" class="pt-4 flex flex-wrap items-center justify-center gap-1.5">
                        @if ($list_news->onFirstPage())
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $pageRoute($list_news->currentPage() - 1) }}" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui hover:text-emeraldMui">Sebelumnya</a>
                        @endif

                        @for ($p = max(1, $list_news->currentPage() - 2); $p <= min($list_news->lastPage(), $list_news->currentPage() + 2); $p++)
                            <a href="{{ $pageRoute($p) }}"
                                aria-current="{{ $p == $list_news->currentPage() ? 'page' : 'false' }}"
                                class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ $p == $list_news->currentPage() ? 'bg-emeraldMui text-white' : 'bg-white border border-line text-ink hover:border-emeraldMui' }}">
                                {{ $p }}
                            </a>
                        @endfor

                        @if ($list_news->hasMorePages())
                            <a href="{{ $pageRoute($list_news->currentPage() + 1) }}" class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui hover:text-emeraldMui">Berikutnya</a>
                        @else
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </nav>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Cari Berita</h2>
                    <form action="{{ url()->current() }}" method="GET" class="mt-4 flex gap-2">
                        <label for="news-search-input" class="sr-only">Kata kunci berita</label>
                        <input id="news-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                            class="mui-input flex-1 min-w-0">
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Kategori</h2>
                    <ul class="mt-3 divide-y divide-line text-sm">
                        @foreach ($categories as $catItem)
                            <li>
                                <a href="{{ route('news.category', $catItem->slug) }}"
                                    class="flex items-center justify-between py-2.5 min-h-[44px] hover:text-emeraldMui transition-colors {{ (!empty($category) && $category->id === $catItem->id) ? 'font-bold text-emeraldMui' : 'text-ink' }}">
                                    <span>{{ $catItem->name }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-sand text-xs text-muted font-semibold">{{ $catItem->news->count() }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Berita Terbaru</h2>
                    <div class="mt-3 divide-y divide-line">
                        @forelse ($latest_news as $latestItem)
                            <article class="py-3 flex items-start gap-3">
                                <a href="{{ route('news.detail', $latestItem->slug) }}" class="shrink-0 w-16 h-14 rounded-lg overflow-hidden bg-sand border border-line">
                                    <img src="{{ $latestItem->thumbnail ? Storage::url($latestItem->thumbnail) : asset('images/default.png') }}"
                                        alt="{{ $latestItem->title }}" width="64" height="56" loading="lazy" class="w-full h-full object-cover">
                                </a>
                                <div class="min-w-0">
                                    <h3 class="font-serif font-semibold text-sm text-ink leading-snug">
                                        <a href="{{ route('news.detail', $latestItem->slug) }}" class="hover:text-emeraldMui">
                                            {{ Str::limit($latestItem->title, 65) }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-muted">{{ $latestItem->created_at->format('d M Y') }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="py-4 text-sm text-muted">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>

                @include('front.partials.sidebar_social')
            </aside>
        </div>
    </main>
@endsection
