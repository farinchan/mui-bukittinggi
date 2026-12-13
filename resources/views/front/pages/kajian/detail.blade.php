@extends('front.app')

@section('seo')
    @php
        $kajianUrl = route('kajian.detail', $kajian->slug);
        $kajianImageUrl = $image ? \App\Models\Kajian::resolveAbsoluteMediaUrl($image) : null;
    @endphp
    <title>{{ $title }} | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $kajianUrl }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ $kajianUrl }}">
    @if ($kajian->created_at)
        <meta property="article:published_time" content="{{ $kajian->created_at->toIso8601String() }}">
    @endif
    @if ($kajian->updated_at)
        <meta property="article:modified_time" content="{{ $kajian->updated_at->toIso8601String() }}">
    @endif
    @if ($kajianImageUrl)
        <meta property="og:image" content="{{ $kajianImageUrl }}">
        <meta property="og:image:alt" content="{{ $kajian->title }}">
        <meta name="twitter:image" content="{{ $kajianImageUrl }}">
    @endif
@endsection

@push('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $kajianUrl],
                    'headline' => $kajian->title,
                    'description' => $meta_description,
                    'image' => $kajianImageUrl ? [$kajianImageUrl] : null,
                    'datePublished' => $kajian->created_at?->toIso8601String(),
                    'dateModified' => $kajian->updated_at?->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $kajian->user?->name ?? ($setting_web?->name ?? 'MUI Kota Bukittinggi'),
                    ],
                    'publisher' => ['@id' => route('home') . '#organization'],
                    'inLanguage' => 'id-ID',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kajian', 'item' => route('kajian')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $kajian->title, 'item' => $kajianUrl],
                    ],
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
            <a href="{{ route('kajian') }}" class="hover:text-emeraldMui">Kajian</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium truncate max-w-xs">{{ $kajian->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-8">
                <article class="bg-white border border-line rounded-2xl overflow-hidden">
                    <div class="aspect-[16/9] bg-sand">
                        <img src="{{ $kajian->getThumbnail() }}" alt="{{ $kajian->title }}" width="1000" height="563"
                            fetchpriority="high" class="w-full h-full object-cover">
                    </div>

                    <div class="p-6 sm:p-10">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
                            @if ($kajian->user)
                                <a href="{{ route('keanggotaan.detail', $kajian->user->id) }}"
                                    class="px-2.5 py-1 rounded-md bg-brass-soft text-brass font-semibold">
                                    Ustadz {{ $kajian->user->name }}
                                </a>
                            @endif
                            <span>{{ $kajian->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                            <span>&bull;</span>
                            <span>{{ $kajian->kajianViewer->count() }} Kali Dilihat</span>
                            <span>&bull;</span>
                            <span>{{ $kajian->kajianComment->count() }} Komentar</span>
                        </div>

                        <h1 class="mt-4 font-serif font-bold text-2xl sm:text-4xl text-ink leading-tight">
                            {{ $kajian->title }}
                        </h1>

                        <div class="mt-6 prose-mui">
                            {!! $kajian->content !!}
                        </div>

                        @if (!empty($kajian->tags))
                            <div class="mt-6 pt-5 border-t border-line flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-muted">Topik:</span>
                                @foreach (explode(',', $kajian->tags) as $tag)
                                    @if (trim($tag) !== '')
                                        <span class="px-2.5 py-1 rounded-md bg-paper border border-line text-xs text-ink">{{ trim($tag) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-6 pt-5 border-t border-line flex flex-wrap items-center justify-between gap-4">
                            <p class="text-xs text-muted">{{ $kajian->kajianViewer->count() }} orang telah membaca kajian ini</p>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <span class="text-muted mr-1">Bagikan:</span>
                                <a href="https://wa.me/?text={{ urlencode($kajian->title . ' ' . route('kajian.detail', $kajian->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">WhatsApp</a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('kajian.detail', $kajian->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">Facebook</a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($kajian->title) }}&url={{ urlencode(route('kajian.detail', $kajian->slug)) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-paper border border-line text-ink hover:border-emeraldMui hover:text-emeraldMui">X</a>
                            </div>
                        </div>
                    </div>
                </article>

                @if ($prev_kajian || $next_kajian)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($prev_kajian)
                            <a href="{{ route('kajian.detail', $prev_kajian->slug) }}" class="p-4 rounded-xl bg-white border border-line hover:border-emeraldMui transition-colors">
                                <span class="block text-xs text-muted">Kajian Sebelumnya</span>
                                <span class="mt-1 block font-serif font-bold text-sm text-ink">{{ Str::limit($prev_kajian->title, 70) }}</span>
                            </a>
                        @else
                            <div></div>
                        @endif
                        @if ($next_kajian)
                            <a href="{{ route('kajian.detail', $next_kajian->slug) }}" class="p-4 rounded-xl bg-white border border-line hover:border-emeraldMui transition-colors text-right">
                                <span class="block text-xs text-muted">Kajian Berikutnya</span>
                                <span class="mt-1 block font-serif font-bold text-sm text-ink">{{ Str::limit($next_kajian->title, 70) }}</span>
                            </a>
                        @endif
                    </div>
                @endif

                @if ($kajian->user)
                    <div class="bg-white border border-line rounded-xl p-5 flex items-center gap-4">
                        <img src="{{ $kajian->user->getPhoto() }}" alt="Foto {{ $kajian->user->name }}" width="64" height="64"
                            class="w-16 h-16 rounded-full object-cover border border-line shrink-0">
                        <div>
                            <a href="{{ route('keanggotaan.detail', $kajian->user->id) }}" class="font-serif font-bold text-base text-ink hover:text-emeraldMui">
                                {{ $kajian->user->name }}
                            </a>
                            <p class="text-xs text-muted capitalize mt-0.5">{{ $kajian->user->keanggotaan ?? 'Ustadz / Penulis' }}</p>
                        </div>
                    </div>
                @endif

                <section aria-labelledby="kajian-komentar-heading" class="bg-white border border-line rounded-2xl p-6 sm:p-8 space-y-6">
                    <h2 id="kajian-komentar-heading" class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">
                        {{ $kajian->kajianComment->count() }} Komentar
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
                                                    <div>
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="font-semibold text-xs text-ink">{{ $child->name }}</span>
                                                            <span class="text-xs text-muted">&bull; {{ $child->created_at->format('d M Y') }}</span>
                                                        </div>
                                                        <p class="mt-1 text-sm text-ink">{{ $child->comment }}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-muted">Belum ada komentar untuk kajian ini.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('kajian.comment', $kajian->slug) }}" method="POST" class="pt-6 border-t border-line space-y-4">
                        @csrf
                        <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                        <div class="hidden" aria-hidden="true">
                            <label for="kajian-website-url">Website</label>
                            <input id="kajian-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                        </div>
                        <h3 class="font-serif font-bold text-lg text-ink">Tulis Komentar</h3>

                        @guest
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="kajian-comment-name" class="mui-label">Nama</label>
                                    <input id="kajian-comment-name" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama Anda"
                                        @error('name') aria-invalid="true" @enderror class="mui-input">
                                    @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="kajian-comment-email" class="mui-label">Email</label>
                                    <input id="kajian-comment-email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                        @error('email') aria-invalid="true" @enderror class="mui-input">
                                    @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        @endguest

                        <div>
                            <label for="kajian-comment-body" class="mui-label">Komentar</label>
                            <textarea id="kajian-comment-body" name="comment" rows="4" required placeholder="Tulis tanggapan atau pertanyaan Anda..."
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

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Cari Kajian</h2>
                    <form action="{{ route('kajian') }}" method="GET" class="mt-4 flex gap-2">
                        <label for="kajian-detail-search" class="sr-only">Kata kunci kajian</label>
                        <input id="kajian-detail-search" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik topik kajian..."
                            class="mui-input flex-1 min-w-0">
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-emeraldMui text-white text-sm font-semibold">Cari</button>
                    </form>
                </div>

                <div class="bg-white border border-line rounded-xl p-6">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Kajian Terbaru</h2>
                    <div class="mt-3 divide-y divide-line">
                        @foreach ($latest_kajian as $kajianItem)
                            <article class="py-3 flex items-start gap-3">
                                <a href="{{ route('kajian.detail', $kajianItem->slug) }}" class="shrink-0 w-16 h-14 rounded-lg overflow-hidden bg-sand border border-line">
                                    <img src="{{ $kajianItem->getThumbnail() }}" alt="{{ $kajianItem->title }}" width="64" height="56" loading="lazy" class="w-full h-full object-cover">
                                </a>
                                <div class="min-w-0">
                                    <h3 class="font-serif font-semibold text-sm text-ink leading-snug">
                                        <a href="{{ route('kajian.detail', $kajianItem->slug) }}" class="hover:text-emeraldMui">
                                            {{ Str::limit($kajianItem->title, 65) }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-muted">{{ $kajianItem->created_at->format('d M Y') }}</p>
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
