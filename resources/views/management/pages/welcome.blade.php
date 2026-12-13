@extends('management.app')
@section('content')
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <div class="card mb-5 mb-xl-8">
                <div class="card-body py-10 px-8 d-flex flex-column flex-md-row align-items-center justify-content-between gap-6">
                    <div>
                        <h1 class="fs-2hx fw-bold text-gray-900 mb-3">
                            Selamat Datang, {{ Auth::user()->name }}
                        </h1>
                        <p class="fs-5 text-gray-600 mb-6 mw-600px">
                            Kelola konten warta, fatwa, pengumuman, agenda kegiatan, kajian keislaman, keanggotaan da'i, serta pengaturan portal resmi Majelis Ulama Indonesia Kota Bukittinggi.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            @role('admin')
                                <a href="{{ route('management.dashboard') }}" class="btn btn-primary">
                                    Buka Dashboard Statistik
                                </a>
                            @endrole
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-light">
                                Lihat Halaman Depan
                            </a>
                        </div>
                    </div>
                    <div class="text-center flex-shrink-0">
                        <img src="{{ asset('assets-management/media/svg/illustrations/easy/1.svg') }}" class="w-200px" alt="Ilustrasi Selamat Datang">
                    </div>
                </div>
            </div>

            <div class="row g-5 g-xl-8">
                <div class="col-md-4">
                    <a href="{{ route('management.news.index') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body">
                            <h3 class="fs-4 fw-bold text-gray-900 mb-2">Berita &amp; Fatwa</h3>
                            <p class="text-gray-600 fs-6 mb-0">Kelola publikasi berita, kategori, fatwa MUI, dan komentar pembaca.</p>
                        </div>
                    </a>
                </div>
                @role('admin')
                <div class="col-md-4">
                    <a href="{{ route('management.event.index') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body">
                            <h3 class="fs-4 fw-bold text-gray-900 mb-2">Agenda Kegiatan</h3>
                            <p class="text-gray-600 fs-6 mb-0">Atur jadwal kegiatan, mudzakarah, seminar, dan lampiran agenda.</p>
                        </div>
                    </a>
                </div>
                @endrole
                <div class="col-md-4">
                    <a href="{{ route('management.kajian.index') }}" class="card card-flush h-100 hover-elevate-up">
                        <div class="card-body">
                            <h3 class="fs-4 fw-bold text-gray-900 mb-2">Kajian Keislaman</h3>
                            <p class="text-gray-600 fs-6 mb-0">Publikasikan materi kajian keislaman dan moderasi komentar.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
