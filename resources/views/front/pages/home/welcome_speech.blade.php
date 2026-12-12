@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('welcome.speech') }}">
    <link rel="canonical" href="{{ route('welcome.speech') }}">
    @if ($welcome?->image)
        <meta property="og:image" content="{{ Storage::url($welcome->image) }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium">Sekapur Sirih</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white border border-line rounded-2xl p-6 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brass">Kata Sambutan Ketua MUI Kota Bukittinggi</p>
                <h1 class="mt-2 font-serif font-bold text-3xl sm:text-4xl text-ink leading-tight">
                    {{ $welcome?->name ?? 'Ketua MUI Kota Bukittinggi' }}
                </h1>

                @if ($welcome?->image)
                    <div class="mt-6 max-w-sm rounded-xl overflow-hidden border border-line bg-paper">
                        <img src="{{ Storage::url($welcome->image) }}" alt="Foto {{ $welcome->name }}" width="400" height="480"
                            fetchpriority="high" class="w-full h-auto object-cover">
                    </div>
                @endif

                <div class="mt-6 prose-mui">
                    <p class="italic text-muted">Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                    @if ($welcome?->content)
                        {!! $welcome->content !!}
                    @else
                        <p class="text-muted">Konten kata sambutan belum tersedia.</p>
                    @endif
                </div>
            </article>

            <div class="lg:col-span-4">
                @include('front.partials.sidebar_social')
            </div>
        </div>
    </main>
@endsection
