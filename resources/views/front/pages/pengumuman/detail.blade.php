@extends('front.app')

@section('seo')
    @php
        $pengumumanUrl = route('pengumuman.detail', $pengumuman->slug);
        $pengumumanImageUrl = $pengumuman->image ? \App\Models\Pengumuman::resolveAbsoluteMediaUrl($pengumuman->image) : null;
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $pengumumanUrl }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ $pengumumanUrl }}">
    @if ($pengumuman->created_at)
        <meta property="article:published_time" content="{{ $pengumuman->created_at->toIso8601String() }}">
    @endif
    @if ($pengumuman->updated_at)
        <meta property="article:modified_time" content="{{ $pengumuman->updated_at->toIso8601String() }}">
    @endif
    @if ($pengumumanImageUrl)
        <meta property="og:image" content="{{ $pengumumanImageUrl }}">
        <meta property="og:image:alt" content="{{ $pengumuman->title }}">
        <meta name="twitter:image" content="{{ $pengumumanImageUrl }}">
    @endif
@endsection

@push('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $pengumumanUrl],
                    'headline' => $pengumuman->title,
                    'description' => $meta_description,
                    'image' => $pengumumanImageUrl ? [$pengumumanImageUrl] : null,
                    'datePublished' => $pengumuman->created_at?->toIso8601String(),
                    'dateModified' => $pengumuman->updated_at?->toIso8601String(),
                    'publisher' => ['@id' => route('home') . '#organization'],
                    'inLanguage' => 'id-ID',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $pengumuman->title, 'item' => $pengumumanUrl],
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium">Pengumuman</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white border border-line rounded-2xl overflow-hidden">
                @if ($pengumuman->image)
                    <div class="aspect-[16/9] bg-sand">
                        <img src="{{ $pengumuman->getImage() }}" alt="{{ $pengumuman->title }}" width="1000" height="563"
                            fetchpriority="high" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
                        <span class="px-2.5 py-1 rounded-md bg-brass-soft text-brass font-semibold">Pengumuman Resmi</span>
                        @if ($pengumuman->user)
                            <span>{{ $pengumuman->user->name }}</span>
                            <span>&bull;</span>
                        @endif
                        <span>{{ $pengumuman->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                    </div>

                    <h1 class="mt-4 font-serif font-bold text-2xl sm:text-4xl text-ink leading-tight">
                        {{ $pengumuman->title }}
                    </h1>

                    <div class="mt-6 prose-mui">
                        {!! $pengumuman->content !!}
                    </div>

                    @if ($pengumuman->file)
                        <div class="mt-8 pt-6 border-t border-line space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="font-serif font-bold text-lg text-ink">Dokumen Lampiran (PDF)</h2>
                                <a href="{{ $pengumuman->getFile() }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                                    Buka / Unduh PDF
                                </a>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-line bg-paper">
                                <object data="{{ $pengumuman->getFile() }}" type="application/pdf" width="100%" height="700" class="w-full min-h-[500px] sm:min-h-[700px]">
                                    <p class="p-6 text-sm text-muted">
                                        Pratinjau PDF tidak didukung pada peramban ini.
                                        <a href="{{ $pengumuman->getFile() }}" class="text-emeraldMui font-semibold underline">Unduh dokumen di sini</a>.
                                    </p>
                                </object>
                            </div>
                        </div>
                    @endif
                </div>
            </article>

            <div class="lg:col-span-4">
                @include('front.partials.sidebar_social')
            </div>
        </div>
    </main>
@endsection
