@extends('front.app')

@section('seo')
    <title>Masuk Akun | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Masuk ke portal anggota Majelis Ulama Indonesia Kota Bukittinggi.">
    <meta name="keywords" content="Login, Masuk, MUI Kota Bukittinggi">
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="max-w-md mx-auto bg-white border border-line rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="text-center pb-6 border-b border-line">
                <p class="text-xs font-bold uppercase tracking-wider text-brass">Portal Anggota</p>
                <h1 class="mt-2 font-serif font-bold text-2xl sm:text-3xl text-ink">Masuk ke Akun Anda</h1>
                <p class="mt-1.5 text-sm text-muted">Gunakan email dan kata sandi yang telah disetujui admin.</p>
            </div>

            <form method="POST" action="{{ route('login.process') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                <div class="hidden" aria-hidden="true">
                    <label for="login-website-url">Website</label>
                    <input id="login-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="login-email" class="mui-label">Alamat Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        placeholder="nama@email.com" @error('email') aria-invalid="true" @enderror
                        class="mui-input">
                    @error('email')
                        <p class="mui-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="login-password" class="mui-label">Kata Sandi</label>
                    <div class="relative">
                        <input id="login-password" type="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan kata sandi" @error('password') aria-invalid="true" @enderror
                            class="mui-input !pr-16">
                        <button type="button" id="toggle-login-password" aria-label="Tampilkan kata sandi"
                            class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-emeraldMui hover:text-emeraldMui-dark">
                            Lihat
                        </button>
                    </div>
                    @error('password')
                        <p class="mui-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs">
                    <a href="{{ route('contact') }}" class="text-muted hover:text-emeraldMui underline-offset-2 hover:underline">
                        Kendala masuk? Hubungi sekretariat
                    </a>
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
                    class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                    Masuk
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-line text-center text-sm text-muted">
                Belum memiliki akun anggota?
                <a href="{{ route('register') }}" class="font-semibold text-emeraldMui hover:underline">Daftar di sini</a>
            </p>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        (function () {
            const btn = document.getElementById('toggle-login-password');
            const input = document.getElementById('login-password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                const isPwd = input.type === 'password';
                input.type = isPwd ? 'text' : 'password';
                btn.textContent = isPwd ? 'Tutup' : 'Lihat';
                btn.setAttribute('aria-label', isPwd ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        })();
    </script>
@endsection
