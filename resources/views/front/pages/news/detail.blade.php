@extends('front.app')

@section('seo')
    @php
        $newsUrl = route('news.detail', $news->slug);
        $newsImageUrl = $image ? \App\Models\News::resolveAbsoluteMediaUrl($image) : null;
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $newsUrl }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ $newsUrl }}">
    @if ($news->created_at)
        <meta property="article:published_time" content="{{ $news->created_at->toIso8601String() }}">
    @endif
    @if ($news->updated_at)
        <meta property="article:modified_time" content="{{ $news->updated_at->toIso8601String() }}">
    @endif
    @if ($news->category)
        <meta property="article:section" content="{{ $news->category->name }}">
    @endif
    @if ($newsImageUrl)
        <meta property="og:image" content="{{ $newsImageUrl }}">
        <meta property="og:image:alt" content="{{ $news->title }}">
        <meta name="twitter:image" content="{{ $newsImageUrl }}">
    @endif
@endsection

@push('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'NewsArticle',
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $newsUrl],
                    'headline' => $news->title,
                    'description' => $meta_description,
                    'image' => $newsImageUrl ? [$newsImageUrl] : null,
                    'datePublished' => $news->created_at?->toIso8601String(),
                    'dateModified' => $news->updated_at?->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $news->user?->name ?? ($setting_web?->name ?? 'MUI Kota Bukittinggi'),
                    ],
                    'publisher' => ['@id' => route('home') . '#organization'],
                    'articleSection' => $news->category?->name,
                    'inLanguage' => 'id-ID',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => array_values(array_filter([
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Berita', 'item' => route('news')],
                        $news->category ? ['@type' => 'ListItem', 'position' => 3, 'name' => $news->category->name, 'item' => route('news.category', $news->category->slug)] : null,
                        ['@type' => 'ListItem', 'position' => $news->category ? 4 : 3, 'name' => $news->title, 'item' => $newsUrl],
                    ])),
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('news') }}" class="hover:text-emeraldMui">Berita</a>
            @if ($news->category)
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.category', $news->category->slug) }}" class="hover:text-emeraldMui">{{ $news->category->name }}</a>
            @endif
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-8">
                <article class="bg-white border border-line rounded-2xl overflow-hidden">
                    @if ($news->thumbnail)
                        <div class="aspect-[16/9] bg-sand">
                            <img src="{{ $news->getThumbnail() }}" alt="{{ $news->title }}" width="1000" height="563"
                                fetchpriority="high" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="p-6 sm:p-10">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
                            @if ($news->category)
                                <a href="{{ route('news.category', $news->category->slug) }}"
                                    class="px-2.5 py-1 rounded-md bg-emeraldMui-wash text-emeraldMui-dark font-semibold">
                                    {{ $news->category->name }}
                                </a>
                            @endif
                            <span>{{ $news->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                            <span>&bull;</span>
                            <span>{{ $news->viewers->count() }} Kali Dilihat</span>
                            <span>&bull;</span>
                            <span>{{ $news->comments->count() }} Komentar</span>
                        </div>

                        <h1 class="mt-4 font-serif font-bold text-2xl sm:text-4xl text-ink leading-tight">
                            {{ $news->title }}
                        </h1>

                        <div class="mt-6 prose-mui">
                            {!! $news->content !!}
                        </div>

                        {{-- Share Links --}}
                        <div class="mt-8 pt-6 border-t border-line flex flex-wrap items-center justify-between gap-4">
                            <p class="text-xs text-muted">
                                Dibaca {{ $news->viewers->count() }} kali
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <span class="text-muted mr-1">Bagikan:</span>
                                <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . route('news.detail', $news->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">WhatsApp</a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.detail', $news->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">Facebook</a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode(route('news.detail', $news->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">X</a>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Prev / Next Navigation --}}
                @if ($prev_news || $next_news)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($prev_news)
                            <a href="{{ route('news.detail', $prev_news->slug) }}"
                                class="p-4 rounded-xl bg-white border border-line hover:border-emeraldMui transition-colors">
                                <span class="block text-xs text-muted">Berita Sebelumnya</span>
                                <span class="mt-1 block font-serif font-bold text-sm text-ink">{{ Str::limit($prev_news->title, 70) }}</span>
                            </a>
                        @else
                            <div></div>
                        @endif
                        @if ($next_news)
                            <a href="{{ route('news.detail', $next_news->slug) }}"
                                class="p-4 rounded-xl bg-white border border-line hover:border-emeraldMui transition-colors text-right">
                                <span class="block text-xs text-muted">Berita Berikutnya</span>
                                <span class="mt-1 block font-serif font-bold text-sm text-ink">{{ Str::limit($next_news->title, 70) }}</span>
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Author Box --}}
                @if ($news->user)
                    <div class="bg-white border border-line rounded-xl p-5 flex items-center gap-4">
                        <img src="{{ $news->user->getPhoto() }}" alt="Foto {{ $news->user->name }}" width="64" height="64"
                            class="w-16 h-16 rounded-full object-cover border border-line shrink-0">
                        <div>
                            <a href="{{ route('keanggotaan.detail', $news->user->id) }}" class="font-serif font-bold text-base text-ink hover:text-emeraldMui">
                                {{ $news->user->name }}
                            </a>
                            <p class="text-xs text-muted capitalize mt-0.5">{{ $news->user->keanggotaan ?? 'Kontributor' }}</p>
                        </div>
                    </div>
                @endif

                {{-- Comments Section --}}
                <section aria-labelledby="komentar-heading" class="bg-white border border-line rounded-2xl p-6 sm:p-8 space-y-6">
                    <h2 id="komentar-heading" class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">
                        {{ $news->comments->count() }} Komentar
                    </h2>

                    <div class="space-y-5">
                        @forelse ($comments as $comment)
                            @php
                                $commentAvatar = $comment->user_id
                                    ? ($comment->user ? $comment->user->getPhoto() : 'https://ui-avatars.com/api/?background=015C45&color=fff&name=' . urlencode($comment->name))
                                    : 'https://ui-avatars.com/api/?background=4A5750&color=fff&name=' . urlencode($comment->name);
                            @endphp
                            <div class="pb-5 border-b border-line last:border-b-0 last:pb-0">
                                <div class="flex items-start gap-3.5">
                                    <img src="{{ $commentAvatar }}" alt="{{ $comment->name }}" width="44" height="44"
                                        class="w-11 h-11 rounded-full object-cover shrink-0 border border-line">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-semibold text-sm text-ink">{{ $comment->name }}</span>
                                            @if ($comment->user_id == null)
                                                <span class="px-2 py-0.5 rounded bg-sand text-[11px] font-medium text-muted">Tamu</span>
                                            @endif
                                            <span class="text-xs text-muted">&bull; {{ $comment->created_at->format('d M Y') }}</span>
                                        </div>
                                        <p class="mt-1.5 text-sm text-ink leading-relaxed">{{ $comment->comment }}</p>

                                        @if ($comment->children->isNotEmpty())
                                            <div class="mt-4 pl-4 border-l-2 border-line space-y-4">
                                                @foreach ($comment->children as $child)
                                                    <div class="flex items-start gap-3">
                                                        <div class="min-w-0">
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <span class="font-semibold text-xs text-ink">{{ $child->name }}</span>
                                                                <span class="text-xs text-muted">&bull; {{ $child->created_at->format('d M Y') }}</span>
                                                            </div>
                                                            <p class="mt-1 text-sm text-ink">{{ $child->comment }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-muted">Belum ada komentar. Jadilah yang pertama memberikan tanggapan.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('news.comment', $news->slug) }}" method="POST" class="pt-6 border-t border-line space-y-4">
                        @csrf
                        <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                        <div class="hidden" aria-hidden="true">
                            <label for="news-website-url">Website</label>
                            <input id="news-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                        </div>
                        <h3 class="font-serif font-bold text-lg text-ink">Tulis Komentar</h3>

                        @guest
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="comment-name" class="mui-label">Nama</label>
                                    <input id="comment-name" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama Anda"
                                        @error('name') aria-invalid="true" @enderror class="mui-input">
                                    @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="comment-email" class="mui-label">Email</label>
                                    <input id="comment-email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                        @error('email') aria-invalid="true" @enderror class="mui-input">
                                    @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        @endguest

                        <div>
                            <label for="comment-body" class="mui-label">Komentar</label>
                            <textarea id="comment-body" name="comment" rows="4" required placeholder="Tulis tanggapan Anda dengan santun..."
                                @error('comment') aria-invalid="true" @enderror class="mui-textarea">{{ old('comment') }}</textarea>
                            @error('comment')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>

                        @guest
                            @include('front.partials.turnstile', ['action' => 'comment'])
                        @endguest

                        <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Kirim Komentar
                        </button>
                    </form>
                </section>
            </div>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Cari Berita</h2>
                    <form action="{{ route('news') }}" method="GET" class="mt-4 flex gap-2">
                        <label for="news-detail-search" class="sr-only">Kata kunci berita</label>
                        <input id="news-detail-search" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                            class="mui-input flex-1 min-w-0">
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-emeraldMui text-white text-sm font-semibold">Cari</button>
                    </form>
                </div>

                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Kategori</h2>
                    <ul class="mt-3 divide-y divide-line text-sm">
                        @foreach ($categories as $catItem)
                            <li>
                                <a href="{{ route('news.category', $catItem->slug) }}" class="flex items-center justify-between py-2.5 min-h-[44px] text-ink hover:text-emeraldMui">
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
                        @foreach ($latest_news as $latestItem)
                            <article class="py-3 flex items-start gap-3">
                                <a href="{{ route('news.detail', $latestItem->slug) }}" class="shrink-0 w-16 h-14 rounded-lg overflow-hidden bg-sand border border-line">
                                    <img src="{{ $latestItem->getThumbnail() }}"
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
                        @endforeach
                    </div>
                </div>

                @include('front.partials.sidebar_social')
            </aside>
        </div>
    </main>
@endsection
