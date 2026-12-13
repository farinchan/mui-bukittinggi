@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('contact') }}">
    <link rel="canonical" href="{{ route('contact') }}">
    @if ($favicon)
        <meta property="og:image" content="{{ \App\Models\SettingWebsite::resolveMediaUrl($favicon) }}">
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        #map {
            height: 380px;
            z-index: 1;
        }
    </style>
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <nav aria-label="Breadcrumb" class="text-xs text-muted mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-emeraldMui">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-medium">Kontak</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">Hubungi Kami</h1>
            <p class="mt-2 text-sm sm:text-base text-muted max-w-2xl">
                Layanan komunikasi masyarakat, konsultasi keumatan, dan korespondensi resmi MUI Kota Bukittinggi.
            </p>
        </div>

        <div class="mb-10 rounded-2xl overflow-hidden border border-line bg-sand">
            <div id="map" class="w-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <section class="lg:col-span-8 bg-white border border-line rounded-2xl p-6 sm:p-8">
                <h2 class="font-serif font-bold text-2xl text-ink pb-3 border-b border-line">Kirim Pesan</h2>
                <form action="{{ route('message') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website-url">Website</label>
                        <input id="contact-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="mui-label">Nama Lengkap</label>
                            <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                                @error('name') aria-invalid="true" @enderror class="mui-input">
                            @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="contact-email" class="mui-label">Alamat Email</label>
                            <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                @error('email') aria-invalid="true" @enderror class="mui-input">
                            @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="mui-label">Subjek</label>
                        <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" required placeholder="Perihal pesan"
                            @error('subject') aria-invalid="true" @enderror class="mui-input">
                        @error('subject')<p class="mui-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="contact-message" class="mui-label">Isi Pesan</label>
                        <textarea id="contact-message" name="message" rows="5" required placeholder="Tuliskan pesan Anda..."
                            @error('message') aria-invalid="true" @enderror class="mui-textarea">{{ old('message') }}</textarea>
                        @error('message')<p class="mui-error">{{ $message }}</p>@enderror
                    </div>

                    @if (config('captcha.sitekey') && config('captcha.secret'))
                        <div>
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                            @error('g-recaptcha-response')
                                <p class="mui-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <button type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            </section>

            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-white border border-line rounded-2xl p-6 space-y-5">
                    <h2 class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">Alamat &amp; Informasi</h2>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brass">Sekretariat</h3>
                        <p class="mt-1 text-sm text-ink leading-relaxed">
                            {{ $setting_web?->address && $setting_web->address !== '-' ? $setting_web->address : 'Kota Bukittinggi, Sumatera Barat' }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brass">Telepon</h3>
                        <p class="mt-1 text-sm text-ink">
                            <a href="tel:{{ $setting_web?->phone }}" class="hover:text-emeraldMui">{{ $setting_web?->phone ?? '-' }}</a>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brass">Email</h3>
                        <p class="mt-1 text-sm text-ink">
                            <a href="mailto:{{ $setting_web?->email }}" class="hover:text-emeraldMui">{{ $setting_web?->email ?? '-' }}</a>
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </main>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (function () {
            const setting = @json($setting_web);
            const lat = parseFloat(setting?.latitude) || -0.3051158430561598;
            const lng = parseFloat(setting?.longitude) || 100.36946868126212;

            const map = L.map('map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([lat, lng]).addTo(map);
            const popupTitle = (setting?.name || 'MUI Kota Bukittinggi').replace(/</g, '&lt;');
            const popupAddr = (setting?.address && setting.address !== '-' ? setting.address : 'Kota Bukittinggi, Sumatera Barat').replace(/</g, '&lt;');
            marker.bindPopup('<strong>' + popupTitle + '</strong><br>' + popupAddr).openPopup();
        })();
    </script>
@endsection
