@extends('front.app')

@section('seo')
    <title>{{ $event->title }} | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($event->content), 160) }}">
    <meta name="keywords" content="{{ $event->meta_keywords ?? $event->title }}">

    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($event->content), 160) }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ route('event.detail', $event->slug) }}">
    <link rel="canonical" href="{{ route('event.detail', $event->slug) }}">
    @if ($event->image)
        <meta property="og:image" content="{{ Storage::url($event->image) }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium">Agenda Kegiatan</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white border border-line rounded-2xl overflow-hidden">
                @if ($event->image)
                    <div class="aspect-[16/9] bg-sand">
                        <img src="{{ Storage::url($event->image) }}" alt="{{ $event->title }}" width="1000" height="563"
                            fetchpriority="high" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
                        <span class="px-2.5 py-1 rounded-md bg-emeraldMui-wash text-emeraldMui-dark font-semibold">Agenda MUI</span>
                        @if ($event->user)
                            <span>{{ $event->user->name }}</span>
                            <span>&bull;</span>
                        @endif
                        <span>Dipublikasikan {{ $event->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                    </div>

                    <h1 class="mt-4 font-serif font-bold text-2xl sm:text-4xl text-ink leading-tight">
                        {{ $event->title }}
                    </h1>

                    <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-paper border border-line text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-muted uppercase">Waktu Mulai</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ \Carbon\Carbon::parse($event->start)->locale('id')->translatedFormat('j F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-muted uppercase">Waktu Selesai</dt>
                            <dd class="mt-1 font-semibold text-ink">
                                {{ $event->end ? \Carbon\Carbon::parse($event->end)->locale('id')->translatedFormat('j F Y, H:i') . ' WIB' : '-' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6 prose-mui">
                        {!! $event->content !!}
                    </div>

                    @if ($event->file)
                        <div class="mt-8 pt-6 border-t border-line space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="font-serif font-bold text-lg text-ink">Surat / Lampiran Agenda</h2>
                                <a href="{{ Storage::url($event->file) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                                    Buka / Unduh PDF
                                </a>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-line bg-paper">
                                <object data="{{ Storage::url($event->file) }}" type="application/pdf" width="100%" height="700" class="w-full min-h-[500px] sm:min-h-[700px]">
                                    <p class="p-6 text-sm text-muted">
                                        Pratinjau PDF tidak didukung pada peramban ini.
                                        <a href="{{ Storage::url($event->file) }}" class="text-emeraldMui font-semibold underline">Unduh dokumen di sini</a>.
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
