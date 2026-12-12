@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('keanggotaan') }}">
    <link rel="canonical" href="{{ route('keanggotaan') }}">
    @if ($favicon)
        <meta property="og:image" content="{{ \App\Models\SettingWebsite::resolveMediaUrl($favicon) }}">
    @endif
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <nav aria-label="Breadcrumb" class="text-xs text-muted mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-medium">Da'i &amp; Keanggotaan</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">Direktori Da'i &amp; Pengurus MUI</h1>
            <p class="mt-2 text-sm sm:text-base text-muted max-w-2xl">
                Daftar pengurus dan anggota aktif Majelis Ulama Indonesia Kota Bukittinggi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-6">
                <form action="{{ route('keanggotaan') }}" method="GET"
                    class="bg-white border border-line rounded-xl p-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    <div class="sm:col-span-5">
                        <label for="filter-nama" class="mui-label">Nama Anggota / Da'i</label>
                        <input id="filter-nama" type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama..."
                            class="mui-input">
                    </div>
                    <div class="sm:col-span-5">
                        <label for="filter-keanggotaan" class="mui-label">Status Keanggotaan</label>
                        <select id="filter-keanggotaan" name="keanggotaan" class="mui-select">
                            <option value="Semua">Semua Keanggotaan</option>
                            <option value="pengurus" @if (request('keanggotaan') == 'pengurus') selected @endif>Pengurus MUI Kota Bukittinggi</option>
                            <option value="anggota" @if (request('keanggotaan') == 'anggota') selected @endif>Anggota MUI Kota Bukittinggi</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                            class="w-full min-h-[44px] px-4 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse ($users as $user)
                        <article class="bg-white border border-line rounded-xl p-5 text-center flex flex-col items-center hover:border-emeraldMui transition-colors">
                            <img src="{{ $user->getPhoto() }}" alt="Foto {{ $user->name }}" width="112" height="112" loading="lazy"
                                class="w-24 h-24 rounded-full object-cover border border-line bg-sand">
                            <h2 class="mt-4 font-serif font-bold text-base text-ink leading-snug">
                                <a href="{{ route('keanggotaan.detail', $user->id) }}" class="hover:text-emeraldMui transition-colors">
                                    {{ $user->name }}
                                </a>
                            </h2>
                            <span class="mt-1.5 inline-block px-2.5 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark text-xs font-semibold capitalize">
                                {{ $user->keanggotaan }}
                            </span>
                            <a href="{{ route('keanggotaan.detail', $user->id) }}"
                                class="mt-4 inline-flex items-center justify-center min-h-[40px] px-4 rounded-lg border border-line text-xs font-semibold text-ink hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                                Lihat Profil
                            </a>
                        </article>
                    @empty
                        <div class="sm:col-span-2 lg:col-span-3 bg-white border border-line rounded-xl p-10 text-center">
                            <h2 class="font-serif font-bold text-lg text-ink">Anggota tidak ditemukan</h2>
                            <p class="mt-1.5 text-sm text-muted">Coba ubah kata kunci pencarian atau pilih filter "Semua Keanggotaan".</p>
                        </div>
                    @endforelse
                </div>

                @if ($users->hasPages())
                    <nav aria-label="Navigasi Halaman" class="pt-4 flex flex-wrap items-center justify-center gap-1.5">
                        @if ($users->onFirstPage())
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ route('keanggotaan', ['page' => $users->currentPage() - 1, 'nama' => request()->nama, 'keanggotaan' => request()->keanggotaan]) }}"
                                class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui">Sebelumnya</a>
                        @endif

                        @for ($p = max(1, $users->currentPage() - 2); $p <= min($users->lastPage(), $users->currentPage() + 2); $p++)
                            <a href="{{ route('keanggotaan', ['page' => $p, 'nama' => request()->nama, 'keanggotaan' => request()->keanggotaan]) }}"
                                aria-current="{{ $p == $users->currentPage() ? 'page' : 'false' }}"
                                class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ $p == $users->currentPage() ? 'bg-emeraldMui text-white' : 'bg-white border border-line text-ink hover:border-emeraldMui' }}">
                                {{ $p }}
                            </a>
                        @endfor

                        @if ($users->hasMorePages())
                            <a href="{{ route('keanggotaan', ['page' => $users->currentPage() + 1, 'nama' => request()->nama, 'keanggotaan' => request()->keanggotaan]) }}"
                                class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line bg-white text-sm font-medium text-ink hover:border-emeraldMui">Berikutnya</a>
                        @else
                            <span class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg border border-line text-muted opacity-50 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </nav>
                @endif
            </div>

            <div class="lg:col-span-4">
                @include('front.partials.sidebar_social')
            </div>
        </div>
    </main>
@endsection
