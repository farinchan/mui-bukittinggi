@extends('front.app')

@section('seo')
    <title>Data Pribadi | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Informasi profil anggota MUI Kota Bukittinggi.">
@endsection

@section('content')
    @php
        $decodedJob = json_decode($user->job ?? '[]', true);
        $jobs = is_array($decodedJob) ? $decodedJob : ($user->job ? [$user->job] : []);
        $decodedKepakaran = json_decode($user->kepakaran ?? '[]', true);
        $kepakaranText = is_array($decodedKepakaran) ? implode(', ', $decodedKepakaran) : $user->kepakaran;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                @include('front.pages.user.__sidebar')
            </div>

            <div class="lg:col-span-8">
                <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-line">
                        <div>
                            <h1 class="font-serif font-bold text-2xl text-ink">Data Pribadi</h1>
                            <p class="text-xs text-muted mt-0.5">Identitas keanggotaan Anda di MUI Kota Bukittinggi.</p>
                        </div>
                        <a href="{{ route('user.profile.edit') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Edit Profil
                        </a>
                    </div>

                    <dl class="mt-4 divide-y divide-line text-sm">
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Nama Lengkap</dt>
                            <dd class="sm:col-span-2 text-ink font-medium">{{ $user->name }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Jenis Kelamin</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->gender ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Tempat, Tanggal Lahir</dt>
                            <dd class="sm:col-span-2 text-ink">
                                {{ $user->place_of_birth ?: '-' }}{{ $user->birth_date ? ', ' . \Carbon\Carbon::parse($user->birth_date)->locale('id')->translatedFormat('j F Y') : '' }}
                            </dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Nomor HP</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->phone ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Provinsi</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->province ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Kota / Kabupaten</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->city ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Kecamatan</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->district ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Kelurahan / Kenagarian</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->village ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Alamat</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->address ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Pekerjaan</dt>
                            <dd class="sm:col-span-2 text-ink">
                                @if (count($jobs) > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($jobs as $item)
                                            <span class="px-2.5 py-0.5 rounded-md bg-sand text-xs font-medium text-ink">{{ $item }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        @if (collect($jobs)->contains('Ustadz'))
                            <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                                <dt class="font-semibold text-muted">Bidang Kajian</dt>
                                <dd class="sm:col-span-2 text-ink font-medium">{{ $kepakaranText ?: '-' }}</dd>
                            </div>
                        @endif
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Keanggotaan</dt>
                            <dd class="sm:col-span-2 text-ink capitalize">{{ $user->keanggotaan ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="font-semibold text-muted">Email</dt>
                            <dd class="sm:col-span-2 text-ink">{{ $user->email }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </main>
@endsection
