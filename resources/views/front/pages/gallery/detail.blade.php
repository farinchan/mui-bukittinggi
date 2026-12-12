@extends('front.app')

@section('seo')
    <title>{{ $album->title }} | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $album->meta_keywords ?? $album->title }}">

    <meta property="og:title" content="{{ $album->title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('gallery.detail', $album->slug) }}">
    <link rel="canonical" href="{{ route('gallery.detail', $album->slug) }}">
    <meta property="og:image" content="{{ $album->getThumbnail() }}">
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-medium">Galeri</span>
        </nav>

        <section class="bg-white border border-line rounded-2xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <div class="md:col-span-4 aspect-[4/3] rounded-xl overflow-hidden border border-line bg-sand">
                <img src="{{ $album->getThumbnail() }}" alt="{{ $album->title }}" width="480" height="360"
                    fetchpriority="high" class="w-full h-full object-cover">
            </div>
            <div class="md:col-span-8">
                <span class="text-xs font-bold uppercase tracking-wider text-brass">Album Dokumentasi</span>
                <h1 class="mt-2 font-serif font-bold text-2xl sm:text-4xl text-ink leading-tight">{{ $album->title }}</h1>
                @if (!empty($album->description))
                    <p class="mt-3 text-sm sm:text-base text-muted leading-relaxed">{{ $album->description }}</p>
                @endif
            </div>
        </section>

        <section aria-labelledby="galeri-items-heading" class="mt-10">
            <h2 id="galeri-items-heading" class="font-serif font-bold text-2xl text-ink pb-3 border-b border-line">
                Foto &amp; Video Dokumentasi
            </h2>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($galleries as $gallery)
                    @if ($gallery->type === 'video' && $gallery->video)
                        <div class="bg-white border border-line rounded-xl overflow-hidden">
                            <div class="aspect-video bg-ink">
                                <iframe src="{{ $gallery->getVideo() }}" title="Video {{ $album->title }}"
                                    width="560" height="315" class="w-full h-full border-0" allowfullscreen loading="lazy"></iframe>
                            </div>
                        </div>
                    @else
                        <button type="button" data-lightbox-src="{{ $gallery->getFoto() }}"
                            data-lightbox-alt="Dokumentasi {{ $album->title }} ({{ $loop->iteration }})"
                            class="group text-left bg-white border border-line rounded-xl overflow-hidden hover:border-emeraldMui transition-colors">
                            <div class="aspect-[4/3] bg-sand overflow-hidden">
                                <img src="{{ $gallery->getFoto() }}" alt="Dokumentasi {{ $album->title }} ({{ $loop->iteration }})"
                                    width="480" height="360" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                            </div>
                            <div class="px-4 py-2.5 text-xs font-medium text-muted group-hover:text-emeraldMui">
                                Lihat ukuran penuh
                            </div>
                        </button>
                    @endif
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 bg-white border border-line rounded-xl p-10 text-center text-sm text-muted">
                        Belum ada foto atau video dalam album ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Lightbox Dialog --}}
        <dialog id="gallery-lightbox" class="p-0 bg-transparent max-w-4xl w-full backdrop:bg-ink/80 rounded-xl">
            <div class="bg-white border border-line rounded-xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-line">
                    <span id="lightbox-caption" class="text-sm font-semibold text-ink truncate">Pratinjau Foto</span>
                    <button type="button" id="lightbox-close" aria-label="Tutup pratinjau"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-lg border border-line text-ink hover:bg-sand">
                        Tutup
                    </button>
                </div>
                <div class="bg-ink flex items-center justify-center max-h-[75vh]">
                    <img id="lightbox-img" src="" alt="" class="max-h-[75vh] w-auto object-contain">
                </div>
            </div>
        </dialog>
    </main>
@endsection

@section('scripts')
    <script>
        (function () {
            const dialog = document.getElementById('gallery-lightbox');
            const imgEl = document.getElementById('lightbox-img');
            const captionEl = document.getElementById('lightbox-caption');
            const closeBtn = document.getElementById('lightbox-close');
            let lastTrigger = null;

            if (!dialog) return;

            document.querySelectorAll('[data-lightbox-src]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    lastTrigger = btn;
                    imgEl.src = btn.getAttribute('data-lightbox-src');
                    imgEl.alt = btn.getAttribute('data-lightbox-alt') || '';
                    captionEl.textContent = btn.getAttribute('data-lightbox-alt') || 'Pratinjau Foto';
                    dialog.showModal();
                    if (closeBtn) closeBtn.focus();
                });
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function () { dialog.close(); });
            }
            dialog.addEventListener('click', function (e) {
                if (e.target === dialog) dialog.close();
            });
            dialog.addEventListener('close', function () {
                if (lastTrigger) lastTrigger.focus();
            });
        })();
    </script>
@endsection
