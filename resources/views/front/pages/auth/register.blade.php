@extends('front.app')

@section('seo')
    <title>Pendaftaran Anggota | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Formulir pendaftaran keanggotaan dan da'i Majelis Ulama Indonesia Kota Bukittinggi.">
    <meta name="keywords" content="Daftar, Pendaftaran Anggota, MUI Kota Bukittinggi">
@endsection

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--multiple {
            min-height: 46px;
            border: 1px solid #85948C;
            border-radius: 0.625rem;
            background-color: #FFFFFF;
            padding: 5px 10px;
            box-shadow: 0 1px 2px rgba(15, 26, 20, 0.03);
        }
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            outline: none;
            border-color: #017F5F;
            box-shadow: 0 0 0 3px rgba(1, 127, 95, 0.14);
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #E6F4F0;
            border: 1px solid #B7DFCE;
            color: #015C45;
            border-radius: 0.5rem;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 2px 8px;
        }
    </style>
@endsection

@section('content')
    @php
        $oldJobs = is_array(old('job')) ? old('job') : [];
        $oldKepakaran = is_array(old('kepakaran')) ? old('kepakaran') : [];
        $jobOptions = [
            'Ustadz', 'Dosen', 'Guru', 'Arsitek', 'Nelayan', 'Perawat', 'Dokter', 'Bidan',
            'Pemadam Kebakaran', 'Kondektur', 'Pilot', 'Masinis', 'Wartawan', 'Penulis',
            'Insinyur Mesin', 'Ahli Gizi', 'Pustakawan', 'Hakim', 'Notaris', 'Teller Bank',
            'Koki', 'Artis', 'Penerjemah', 'Tentara', 'Tukang Cukur', 'Petani', 'Akuntan',
            'Pengacara', 'Polisi', 'Pegawai Negeri', 'Pegawai Swasta', 'Wiraswasta', 'Lainnya'
        ];
        $kepakaranOptions = [
            'Tafsir', 'Hadist', 'Fiqih', 'Aqidah', 'Tarikh', 'Akhlak', 'Tasawuf',
            'Ekonomi Syariah', 'Keislamaan', 'Filsafat Islam'
        ];
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-brass">Keanggotaan MUI Kota Bukittinggi</p>
            <h1 class="mt-2 font-serif font-bold text-3xl sm:text-4xl text-ink">Pendaftaran Anggota</h1>
            <p class="mt-2 text-sm text-muted max-w-2xl">
                Lengkapi data diri Anda dengan benar. Pengajuan akun akan diverifikasi oleh sekretariat MUI Kota Bukittinggi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <section class="lg:col-span-8 bg-white border border-line rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('register.process') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                    <div class="hidden" aria-hidden="true">
                        <label for="reg-website-url">Website</label>
                        <input id="reg-website-url" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- Foto --}}
                    <div>
                        <label for="photo" class="block text-sm font-semibold text-ink mb-2">Foto Profil (Opsional)</label>
                        <div class="flex flex-wrap items-center gap-4">
                            <img src="{{ asset('images/default.png') }}" alt="Pratinjau foto profil" id="photo_preview"
                                width="96" height="96"
                                class="w-24 h-24 rounded-xl object-cover border border-line bg-sand">
                            <div>
                                <input type="file" accept="image/*" name="photo" id="photo"
                                    class="block text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#6B7A72] file:bg-paper file:text-sm file:font-semibold file:text-ink hover:file:bg-sand">
                                <p class="mt-1.5 text-xs text-muted">Format JPG/PNG, ukuran maksimal 2 MB.</p>
                            </div>
                        </div>
                        @error('photo')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-name" class="mui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                            <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama lengkap beserta gelar"
                                @error('name') aria-invalid="true" @enderror class="mui-input">
                            @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="gender" class="mui-label">Jenis Kelamin <span class="text-red-700">*</span></label>
                            <select name="gender" id="gender" required @error('gender') aria-invalid="true" @enderror class="mui-select">
                                <option value="" disabled @selected(!old('gender'))>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" @selected(old('gender') == 'Laki-laki')>Laki-laki</option>
                                <option value="Perempuan" @selected(old('gender') == 'Perempuan')>Perempuan</option>
                            </select>
                            @error('gender')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-pob" class="mui-label">Tempat Lahir <span class="text-red-700">*</span></label>
                            <input id="reg-pob" type="text" name="place_of_birth" value="{{ old('place_of_birth') }}" required placeholder="Kota/Kabupaten lahir"
                                @error('place_of_birth') aria-invalid="true" @enderror class="mui-input">
                            @error('place_of_birth')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg-dob" class="mui-label">Tanggal Lahir <span class="text-red-700">*</span></label>
                            <input id="reg-dob" type="date" name="birth_date" value="{{ old('birth_date') }}" required
                                @error('birth_date') aria-invalid="true" @enderror class="mui-input">
                            @error('birth_date')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-province" class="mui-label">Provinsi <span class="text-red-700">*</span></label>
                            <input id="reg-province" type="text" name="province" value="{{ old('province') }}" required placeholder="Sumatera Barat"
                                @error('province') aria-invalid="true" @enderror class="mui-input">
                            @error('province')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg-city" class="mui-label">Kota / Kabupaten <span class="text-red-700">*</span></label>
                            <input id="reg-city" type="text" name="city" value="{{ old('city') }}" required placeholder="Kota Bukittinggi"
                                @error('city') aria-invalid="true" @enderror class="mui-input">
                            @error('city')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg-district" class="mui-label">Kecamatan <span class="text-red-700">*</span></label>
                            <input id="reg-district" type="text" name="district" value="{{ old('district') }}" required placeholder="Nama kecamatan"
                                @error('district') aria-invalid="true" @enderror class="mui-input">
                            @error('district')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg-village" class="mui-label">Kelurahan / Kenagarian <span class="text-red-700">*</span></label>
                            <input id="reg-village" type="text" name="village" value="{{ old('village') }}" required placeholder="Nama kelurahan"
                                @error('village') aria-invalid="true" @enderror class="mui-input">
                            @error('village')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-phone" class="mui-label">Nomor HP / WhatsApp <span class="text-red-700">*</span></label>
                            <input id="reg-phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx"
                                @error('phone') aria-invalid="true" @enderror class="mui-input">
                            @error('phone')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="keanggotaan" class="mui-label">Keanggotaan <span class="text-red-700">*</span></label>
                            <select name="keanggotaan" id="keanggotaan" required @error('keanggotaan') aria-invalid="true" @enderror class="mui-select">
                                <option value="" disabled @selected(!old('keanggotaan'))>Pilih Keanggotaan</option>
                                <option value="pengurus" @selected(old('keanggotaan') == 'pengurus')>Pengurus MUI Kota Bukittinggi</option>
                                <option value="anggota" @selected(old('keanggotaan') == 'anggota')>Anggota MUI Kota Bukittinggi</option>
                            </select>
                            @error('keanggotaan')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="reg-address" class="mui-label">Alamat Lengkap <span class="text-red-700">*</span></label>
                        <textarea id="reg-address" name="address" rows="3" required placeholder="Jalan, RT/RW, nomor rumah"
                            @error('address') aria-invalid="true" @enderror class="mui-textarea">{{ old('address') }}</textarea>
                        @error('address')<p class="mui-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="job" class="block text-sm font-semibold text-ink mb-1.5">Pekerjaan / Profesi <span class="text-red-700">*</span></label>
                        <select id="job" name="job[]" multiple="multiple" required class="w-full">
                            @foreach ($jobOptions as $jobOpt)
                                <option value="{{ $jobOpt }}" @selected(in_array($jobOpt, $oldJobs))>{{ $jobOpt }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-muted">Pilih "Ustadz" jika Anda juga mengisi bidang kajian dakwah.</p>
                        @error('job')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div id="kepakaran" class="{{ in_array('Ustadz', $oldJobs) ? '' : 'hidden' }}">
                        <label for="kepakaran_select2" class="block text-sm font-semibold text-emeraldMui mb-1.5">Bidang Kajian Ustadz</label>
                        <select name="kepakaran[]" id="kepakaran_select2" multiple="multiple" class="w-full">
                            @foreach ($kepakaranOptions as $kOpt)
                                <option value="{{ $kOpt }}" @selected(in_array($kOpt, $oldKepakaran))>{{ $kOpt }}</option>
                            @endforeach
                        </select>
                        @error('kepakaran')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="pt-4 border-t border-line grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-email" class="mui-label">Alamat Email <span class="text-red-700">*</span></label>
                            <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
                                @error('email') aria-invalid="true" @enderror class="mui-input">
                            @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg-password" class="mui-label">Kata Sandi <span class="text-red-700">*</span></label>
                            <input id="reg-password" type="password" name="password" required autocomplete="new-password" placeholder="Buat kata sandi"
                                @error('password') aria-invalid="true" @enderror class="mui-input">
                            @error('password')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <label class="flex items-start gap-3 text-sm text-ink">
                        <input type="checkbox" name="remember" value="1" required @checked(old('remember'))
                            class="mt-1 w-4 h-4 rounded border-[#6B7A72] text-emeraldMui focus:ring-emeraldMui">
                        <span>Saya menyetujui Syarat dan Ketentuan Keanggotaan MUI Kota Bukittinggi.</span>
                    </label>

                    @if (config('captcha.sitekey') && config('captcha.secret'))
                        <div>
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                            @error('g-recaptcha-response')
                                <p class="mui-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            Kirim Pendaftaran
                        </button>
                        <p class="text-sm text-muted">
                            Sudah terdaftar? <a href="{{ route('login') }}" class="font-semibold text-emeraldMui hover:underline">Masuk di sini</a>
                        </p>
                    </div>
                </form>
            </section>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-line rounded-2xl p-6">
                    <h2 class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">Syarat &amp; Ketentuan</h2>
                    <div class="mt-4 prose-mui text-sm">
                        @if (!empty($setting_web?->terms_conditions))
                            {!! $setting_web->terms_conditions !!}
                        @else
                            <p class="text-muted">Pendaftar wajib mengisi data identitas yang sah dan bersedia mengikuti ketentuan keanggotaan MUI Kota Bukittinggi.</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-line rounded-2xl p-6 space-y-3 text-sm">
                    <h2 class="font-serif font-bold text-xl text-ink pb-3 border-b border-line">Kontak Sekretariat</h2>
                    <p><strong class="text-muted block text-xs">Email</strong>{{ $setting_web?->email ?? '-' }}</p>
                    <p><strong class="text-muted block text-xs">Telepon</strong>{{ $setting_web?->phone ?? '-' }}</p>
                    <p><strong class="text-muted block text-xs">Alamat</strong>{{ $setting_web?->address ?? '-' }}</p>
                </div>
            </aside>
        </div>
    </main>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        (function () {
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photo_preview');
            if (photoInput && photoPreview) {
                photoInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) { photoPreview.src = e.target.result; };
                    reader.readAsDataURL(file);
                });
            }

            $('#job').select2({ placeholder: 'Pilih Pekerjaan' });
            $('#kepakaran_select2').select2({ placeholder: 'Pilih Bidang Kajian' });

            $('#job').on('change', function () {
                const selected = $(this).val() || [];
                const kepakaranBox = document.getElementById('kepakaran');
                if (kepakaranBox) {
                    kepakaranBox.classList.toggle('hidden', !selected.includes('Ustadz'));
                }
            });
        })();
    </script>
@endsection
