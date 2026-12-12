@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('mui-kecamatan', $kec->slug) }}">
    <link rel="canonical" href="{{ route('mui-kecamatan', $kec->slug) }}">
    @if ($favicon)
        <meta property="og:image" content="{{ \App\Models\SettingWebsite::resolveMediaUrl($favicon) }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>MUI Kecamatan</span>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium">{{ $kec->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white border border-line rounded-2xl p-6 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brass">Kepengurusan Kecamatan</p>
                <h1 class="mt-2 font-serif font-bold text-3xl sm:text-4xl text-ink leading-tight pb-5 border-b border-line">
                    {{ $kec->name }}
                </h1>

                <div class="mt-6 prose-mui">
                    @if (!empty($kec->content))
                        {!! $kec->content !!}
                    @else
                        <p class="text-muted">Informasi kepengurusan MUI Kecamatan ini belum ditambahkan.</p>
                    @endif
                </div>
            </article>

            <div class="lg:col-span-4">
                @include('front.partials.sidebar_social')
            </div>
        </div>
    </main>
@endsection
