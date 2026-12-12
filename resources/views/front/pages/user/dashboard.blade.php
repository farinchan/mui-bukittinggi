@extends('front.app')

@section('seo')
    <title>Dashboard Anggota | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Dashboard anggota Majelis Ulama Indonesia Kota Bukittinggi.">
@endsection

@section('content')
    @php
        $totalKajian = Auth::user()->kajian()->count();
    @endphp
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                @include('front.pages.user.__sidebar')
            </div>

            <div class="lg:col-span-8 space-y-6">
                <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-brass">Portal Anggota</p>
                    <h1 class="mt-2 font-serif font-bold text-2xl sm:text-3xl text-ink">
                        Assalamu'alaikum, {{ Auth::user()->name }}
                    </h1>
                    <p class="mt-2 text-sm text-muted leading-relaxed">
                        Kelola profil keanggotaan serta publikasi kajian keislaman Anda di portal MUI Kota Bukittinggi.
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-paper border border-line">
                            <span class="text-xs font-semibold text-muted uppercase">Kajian Diterbitkan</span>
                            <p class="mt-1 font-serif font-bold text-3xl text-emeraldMui">{{ $totalKajian }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-paper border border-line">
                            <span class="text-xs font-semibold text-muted uppercase">Status Keanggotaan</span>
                            <p class="mt-1 font-serif font-bold text-xl text-ink capitalize">{{ Auth::user()->keanggotaan ?? 'Anggota' }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('user.kajian.create') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Tulis Kajian Baru
                        </a>
                        <a href="{{ route('user.profile.edit') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg border border-[#6B7A72] text-ink text-sm font-semibold hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            Perbarui Profil
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
