@extends('management.app')
@section('content')
    @php
        $user = Auth::user();
    @endphp
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            {{-- Hero Sambutan --}}
            <div class="card mb-5 mb-xl-8">
                <div class="card-body py-9 px-8 d-flex flex-column flex-md-row align-items-center justify-content-between gap-6">
                    <div>
                        <div class="text-muted fs-7 fw-semibold mb-2">
                            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}
                            &bull;
                            {{ \Alkoumi\LaravelHijriDate\Hijri::Date('l, j F Y') }} H
                        </div>
                        <h1 class="fs-2hx fw-bold text-gray-900 mb-3">
                            Selamat Datang, {{ $user->name }}
                        </h1>
                        <p class="fs-5 text-gray-600 mb-6 mw-600px">
                            Selamat datang di portal pengelolaan Majelis Ulama Indonesia Kota Bukittinggi. Gunakan menu di bawah atau bilah samping untuk mulai mengelola konten.
                        </p>
                        <div class="d-flex flex-wrap gap-3">

                            @role('admin')
                                <a href="{{ route('management.dashboard') }}" class="btn btn-light-primary">
                                    Buka Dashboard
                                </a>
                            @endrole
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-light">
                                Lihat Halaman Depan
                            </a>
                        </div>
                    </div>
                    <div class="text-center flex-shrink-0">
                        <img src="{{ asset('assets-management/media/svg/illustrations/easy/1.svg') }}" class="w-175px" alt="Ilustrasi Selamat Datang" loading="lazy">
                    </div>
                </div>
            </div>

            {{-- Widget Pintasan Menu --}}
            <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
                <div class="col-md-4">
                    <a href="{{ route('management.news.index') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body d-flex align-items-start gap-4">
                            <span class="symbol symbol-45px symbol-circle bg-light-primary flex-shrink-0">
                                <i class="ki-duotone ki-book fs-2 text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                            </span>
                            <div>
                                <h3 class="fs-4 fw-bold text-gray-900 mb-1">Berita &amp; Fatwa</h3>
                                <p class="text-gray-600 fs-7 mb-0">Tulis, perbarui, dan kelola artikel berita serta komentar pembaca.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('management.kajian.index') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body d-flex align-items-start gap-4">
                            <span class="symbol symbol-45px symbol-circle bg-light-success flex-shrink-0">
                                <i class="ki-duotone ki-award fs-2 text-success"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            </span>
                            <div>
                                <h3 class="fs-4 fw-bold text-gray-900 mb-1">Kajian Keislaman</h3>
                                <p class="text-gray-600 fs-7 mb-0">Susun dan publikasikan materi kajian dakwah keislaman.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('management.my-profile') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body d-flex align-items-start gap-4">
                            <span class="symbol symbol-45px symbol-circle bg-light-info flex-shrink-0">
                                <i class="ki-duotone ki-profile-circle fs-2 text-info"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            </span>
                            <div>
                                <h3 class="fs-4 fw-bold text-gray-900 mb-1">Profil Saya</h3>
                                <p class="text-gray-600 fs-7 mb-0">Perbarui foto profil, biodata diri, email, dan kata sandi akun Anda.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Dua Kolom: Informasi Pribadi Singkat & Sesi Login --}}
            <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
                {{-- Kiri: Informasi Pribadi Singkat --}}
                <div class="col-lg-5">
                    <div class="card card-flush h-100">
                        <div class="card-header pt-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Informasi Pribadi</span>
                                <span class="text-muted mt-1 fw-semibold fs-7">Ringkasan identitas akun Anda</span>
                            </h3>
                            <div class="card-toolbar">
                                <a href="{{ route('management.my-profile') }}" class="btn btn-sm btn-light-primary">Edit</a>
                            </div>
                        </div>
                        <div class="card-body pt-4">
                            <div class="d-flex align-items-center gap-4 mb-5 pb-5 border-bottom border-gray-200">
                                <div class="symbol symbol-60px symbol-circle">
                                    <img src="{{ $user->getPhoto() }}" alt="Foto {{ $user->name }}" loading="lazy">
                                </div>
                                <div class="min-w-0">
                                    <div class="fs-5 fw-bold text-gray-900 text-truncate">{{ $user->name }}</div>
                                    <div class="text-muted fs-7 text-truncate">{{ $user->email }}</div>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        @foreach ($user->getRoleNames() as $roleName)
                                            <span class="badge badge-light-primary text-capitalize fs-8">{{ $roleName }}</span>
                                        @endforeach
                                        @if (!empty($user->keanggotaan))
                                            <span class="badge badge-light-success text-capitalize fs-8">{{ $user->keanggotaan }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @php
                                $kepakaranText = is_array(json_decode($user->kepakaran ?? '', true))
                                    ? implode(', ', json_decode($user->kepakaran, true))
                                    : ($user->kepakaran ?: '-');
                            @endphp
                            <div class="d-flex flex-column gap-3 fs-7">
                                <div class="d-flex justify-content-between gap-3">
                                    <span class="text-muted fw-semibold">No. Telepon</span>
                                    <span class="text-gray-900 fw-semibold text-end">{{ $user->phone ?: '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between gap-3">
                                    <span class="text-muted fw-semibold">Kepakaran</span>
                                    <span class="text-gray-900 fw-semibold text-end">{{ $kepakaranText }}</span>
                                </div>
                                <div class="d-flex justify-content-between gap-3">
                                    <span class="text-muted fw-semibold">Alamat</span>
                                    <span class="text-gray-900 fw-semibold text-end">{{ \Illuminate\Support\Str::limit($user->address ?: '-', 55) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan: Informasi Session Login & Manage --}}
                <div class="col-lg-7">
                    <div class="card card-flush h-100">
                        <div class="card-header pt-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Sesi Login Aktif</span>
                                <span class="text-muted mt-1 fw-semibold fs-7">Kelola perangkat yang sedang masuk ke akun Anda</span>
                            </h3>
                            @if ($sessions->where('is_current', false)->isNotEmpty())
                                <div class="card-toolbar">
                                    <form action="{{ route('management.sessions.destroy-others') }}" method="POST"
                                        onsubmit="return confirm('Keluarkan semua sesi perangkat lain?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light-danger">
                                            Keluarkan Sesi Lain
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                        <div class="card-body pt-4">
                            @forelse ($sessions as $sess)
                                <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom border-gray-200">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <span class="symbol symbol-40px bg-light flex-shrink-0">
                                            @if ($sess->is_mobile)
                                                <i class="ki-duotone ki-phone fs-2 text-gray-700"><span class="path1"></span><span class="path2"></span></i>
                                            @else
                                                <i class="ki-duotone ki-screen fs-2 text-gray-700"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold text-gray-900 fs-6">
                                                {{ $sess->platform }} &bull; {{ $sess->browser }}
                                            </div>
                                            <div class="text-muted fs-7">
                                                IP: {{ $sess->ip_address }} &bull; Aktif {{ $sess->last_active }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if ($sess->is_current)
                                            <span class="badge badge-light-success fw-semibold">Sesi Saat Ini</span>
                                        @else
                                            <form action="{{ route('management.sessions.destroy', $sess->id) }}" method="POST"
                                                onsubmit="return confirm('Keluarkan sesi perangkat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light-danger">
                                                    Keluarkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted fs-7 mb-0">
                                    Sesi login saat ini aktif pada IP {{ request()->ip() }}.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
