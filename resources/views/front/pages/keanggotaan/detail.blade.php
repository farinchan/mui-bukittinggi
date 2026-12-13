@extends('front.app')

@section('seo')
    @php
        $memberTitle = ($user?->name ? $user->name . ' | ' : '') . ($setting_web?->name ?? 'MUI Kota Bukittinggi');
        $memberUrl = url()->current();
        $rawPhoto = $user && method_exists($user, 'getPhoto') ? $user->getPhoto() : null;
        $memberPhoto = $rawPhoto ? (str_starts_with($rawPhoto, 'http') ? $rawPhoto : url($rawPhoto)) : null;
    @endphp
    <title>{{ $memberTitle }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">
    <meta property="og:title" content="{{ $user?->name ?? $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="profile">
    <meta property="og:url" content="{{ $memberUrl }}">
    <meta name="twitter:title" content="{{ $user?->name ?? $title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">
    <link rel="canonical" href="{{ $memberUrl }}">
    @if ($memberPhoto)
        <meta property="og:image" content="{{ $memberPhoto }}">
        <meta name="twitter:image" content="{{ $memberPhoto }}">
    @endif
@endsection

@if ($user)
    @push('schema')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Person',
                        'name' => $user->name,
                        'description' => $meta_description,
                        'image' => $memberPhoto,
                        'url' => $memberUrl,
                        'worksFor' => ['@id' => route('home') . '#organization'],
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => "Da'i & Keanggotaan", 'item' => route('keanggotaan')],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $user->name, 'item' => $memberUrl],
                        ],
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endpush
@endif

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('keanggotaan') }}" class="hover:text-emeraldMui">Da'i &amp; Keanggotaan</a>
            @if ($user)
                <span aria-hidden="true">/</span>
                <span class="text-ink font-medium">{{ $user->name }}</span>
            @endif
        </nav>

        @if ($user)
            @php
                $decodedJob = json_decode($user->job ?? '[]', true);
                $jobs = is_array($decodedJob) ? $decodedJob : ($user->job ? [$user->job] : []);
                $decodedKepakaran = json_decode($user->kepakaran ?? '[]', true);
                $kepakaranText = is_array($decodedKepakaran) ? implode(', ', $decodedKepakaran) : $user->kepakaran;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-4">
                    <div class="bg-white border border-line rounded-2xl p-6 text-center">
                        <img src="{{ $user->getPhoto() }}" alt="Foto {{ $user->name }}" width="180" height="180"
                            fetchpriority="high" class="w-40 h-40 mx-auto rounded-full object-cover border border-line bg-sand">
                        <h1 class="mt-4 font-serif font-bold text-2xl text-ink">{{ $user->name }}</h1>
                        <span class="mt-2 inline-block px-3 py-1 rounded-md bg-emeraldMui-wash text-emeraldMui-dark text-xs font-semibold capitalize">
                            {{ $user->keanggotaan }}
                        </span>
                    </div>
                </aside>

                <div class="lg:col-span-8 space-y-8">
                    <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                        <h2 class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">Informasi Anggota</h2>
                        <dl class="mt-4 divide-y divide-line text-sm">
                            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                <dt class="font-semibold text-muted">Nama Lengkap</dt>
                                <dd class="sm:col-span-2 text-ink font-medium">{{ $user->name }}</dd>
                            </div>
                            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                <dt class="font-semibold text-muted">Jenis Kelamin</dt>
                                <dd class="sm:col-span-2 text-ink">{{ $user->gender ?: '-' }}</dd>
                            </div>
                            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                <dt class="font-semibold text-muted">Pekerjaan / Profesi</dt>
                                <dd class="sm:col-span-2 text-ink">
                                    @if (count($jobs) > 0)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($jobs as $jobItem)
                                                <span class="px-2.5 py-0.5 rounded-md bg-sand text-xs font-medium text-ink">{{ $jobItem }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                            @if (collect($jobs)->contains('Ustadz') && !empty($kepakaranText))
                                <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                    <dt class="font-semibold text-muted">Bidang Kajian</dt>
                                    <dd class="sm:col-span-2 text-ink font-medium">{{ $kepakaranText }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>

                    @if (collect($jobs)->contains('Ustadz'))
                        <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                            <h2 class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">Publikasi Kajian Ustadz</h2>
                            <div class="mt-5 space-y-5">
                                @forelse ($user->kajian as $kajian)
                                    <article class="grid grid-cols-1 sm:grid-cols-12 gap-4 pb-5 border-b border-line last:border-b-0 last:pb-0">
                                        <a href="{{ route('kajian.detail', $kajian->slug) }}" class="sm:col-span-4 aspect-[16/10] rounded-lg overflow-hidden bg-sand border border-line">
                                            <img src="{{ $kajian->getThumbnail() }}" alt="{{ $kajian->title }}" width="320" height="200" loading="lazy" class="w-full h-full object-cover">
                                        </a>
                                        <div class="sm:col-span-8">
                                            <h3 class="font-serif font-bold text-lg text-ink leading-snug">
                                                <a href="{{ route('kajian.detail', $kajian->slug) }}" class="hover:text-emeraldMui">
                                                    {{ $kajian->title }}
                                                </a>
                                            </h3>
                                            <p class="mt-1 text-xs text-muted">
                                                {{ $kajian->kajianComment->count() }} Komentar &bull; {{ $kajian->kajianViewer->count() }} Dilihat &bull; {{ $kajian->created_at->diffForHumans() }}
                                            </p>
                                            <p class="mt-2 text-sm text-muted leading-relaxed">
                                                {{ Str::limit(strip_tags($kajian->content), 160, '...') }}
                                            </p>
                                        </div>
                                    </article>
                                @empty
                                    <p class="text-sm text-muted">Belum ada kajian yang dipublikasikan.</p>
                                @endforelse
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-white border border-line rounded-2xl p-10 text-center">
                <h1 class="font-serif font-bold text-2xl text-ink">Data anggota tidak ditemukan</h1>
                <a href="{{ route('keanggotaan') }}" class="mt-4 inline-flex items-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                    Kembali ke Direktori
                </a>
            </div>
        @endif
    </main>
@endsection
