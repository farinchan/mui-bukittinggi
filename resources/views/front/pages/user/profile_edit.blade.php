@extends('front.app')

@section('seo')
    <title>Edit Profil | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Perbarui profil keanggotaan MUI Kota Bukittinggi.">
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
            border-color: #0A5C43;
            box-shadow: 0 0 0 3px rgba(10, 92, 67, 0.14);
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #E6F4EE;
            border: 1px solid #B7DFCE;
            color: #0A5C43;
            border-radius: 0.5rem;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 2px 8px;
        }
    </style>
@endsection

@section('content')
    @php
        $decodedJobs = json_decode($user->job ?? '[]', true);
        $currentJobs = is_array(old('job'))
            ? old('job')
            : (is_array($decodedJobs) ? $decodedJobs : ($user->job ? [$user->job] : []));

        $jobOptions = [
            'Ustadz', 'Dosen', 'Guru', 'Arsitek', 'Nelayan', 'Perawat', 'Dokter', 'Bidan',
            'Pemadam Kebakaran', 'Kondektur', 'Pilot', 'Masinis', 'Wartawan', 'Penulis',
            'Insinyur Mesin', 'Ahli Gizi', 'Pustakawan', 'Hakim', 'Notaris', 'Teller Bank',
            'Koki', 'Artis', 'Penerjemah', 'Tentara', 'Tukang Cukur', 'Petani', 'Akuntan',
            'Pengacara', 'Polisi', 'Pegawai Negeri', 'Pegawai Swasta', 'Wiraswasta', 'Lainnya'
        ];
        $kepakaranOptions = ['Tafsir', 'Hadist', 'Fiqih', 'Aqidah', 'Tarikh', 'Akhlak', 'Tasawuf', 'Ekonomi Syariah'];
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                @include('front.pages.user.__sidebar')
            </div>

            <div class="lg:col-span-8">
                <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                    <div class="pb-4 border-b border-line">
                        <h1 class="font-serif font-bold text-2xl text-ink">Perbarui Profil</h1>
                        <p class="text-xs text-muted mt-1">Pastikan data diri dan kontak Anda selalu mutakhir.</p>
                    </div>

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @method('PUT')
                        @csrf

                        <div>
                            <label for="photo" class="block text-sm font-semibold text-ink mb-2">Foto Profil</label>
                            <div class="flex flex-wrap items-center gap-4">
                                <img src="{{ $user->getPhoto() }}" alt="Foto {{ $user->name }}" id="photo_preview"
                                    width="96" height="96"
                                    class="w-24 h-24 rounded-xl object-cover border border-line bg-sand">
                                <div>
                                    <input type="file" accept="image/*" name="photo" id="photo"
                                        class="block text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#6B7A72] file:bg-paper file:text-sm file:font-semibold file:text-ink hover:file:bg-sand">
                                    <p class="mt-1 text-xs text-muted">Kosongkan jika tidak ingin mengganti foto.</p>
                                </div>
                            </div>
                            @error('photo')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-name" class="mui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                                <input id="edit-name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                                    @error('name') aria-invalid="true" @enderror class="mui-input">
                                @error('name')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="edit-gender" class="mui-label">Jenis Kelamin <span class="text-red-700">*</span></label>
                                <select name="gender" id="edit-gender" required @error('gender') aria-invalid="true" @enderror class="mui-select">
                                    <option value="" disabled @selected(!old('gender', $user->gender))>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" @selected(old('gender', $user->gender) == 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('gender', $user->gender) == 'Perempuan')>Perempuan</option>
                                </select>
                                @error('gender')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-pob" class="mui-label">Tempat Lahir <span class="text-red-700">*</span></label>
                                <input id="edit-pob" type="text" name="place_of_birth" value="{{ old('place_of_birth', $user->place_of_birth) }}" required
                                    @error('place_of_birth') aria-invalid="true" @enderror class="mui-input">
                                @error('place_of_birth')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="edit-dob" class="mui-label">Tanggal Lahir <span class="text-red-700">*</span></label>
                                <input id="edit-dob" type="date" name="birth_date"
                                    value="{{ old('birth_date', $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '') }}" required
                                    @error('birth_date') aria-invalid="true" @enderror class="mui-input">
                                @error('birth_date')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-phone" class="mui-label">Nomor HP <span class="text-red-700">*</span></label>
                                <input id="edit-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                                    @error('phone') aria-invalid="true" @enderror class="mui-input">
                                @error('phone')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="keanggotaan" class="mui-label">Keanggotaan <span class="text-red-700">*</span></label>
                                <select name="keanggotaan" id="keanggotaan" required @error('keanggotaan') aria-invalid="true" @enderror class="mui-select">
                                    <option value="" disabled @selected(!old('keanggotaan', $user->keanggotaan))>Pilih Keanggotaan</option>
                                    <option value="pengurus" @selected(old('keanggotaan', $user->keanggotaan) == 'pengurus')>Pengurus MUI Kota Bukittinggi</option>
                                    <option value="anggota" @selected(old('keanggotaan', $user->keanggotaan) == 'anggota')>Anggota MUI Kota Bukittinggi</option>
                                </select>
                                @error('keanggotaan')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="edit-address" class="mui-label">Alamat <span class="text-red-700">*</span></label>
                            <textarea id="edit-address" name="address" rows="3" required
                                @error('address') aria-invalid="true" @enderror class="mui-textarea">{{ old('address', $user->address) }}</textarea>
                            @error('address')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="job" class="block text-sm font-semibold text-ink mb-1.5">Pekerjaan <span class="text-red-700">*</span></label>
                            <select id="job" name="job[]" multiple="multiple" required class="w-full">
                                @foreach ($jobOptions as $jobOpt)
                                    <option value="{{ $jobOpt }}" @selected(in_array($jobOpt, $currentJobs))>{{ $jobOpt }}</option>
                                @endforeach
                            </select>
                            @error('job')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>

                        <div id="kepakaran-wrapper" class="{{ collect($currentJobs)->contains('Ustadz') ? '' : 'hidden' }}">
                            <label for="kepakaran-select" class="mui-label !text-emeraldMui">Bidang Kajian / Kepakaran</label>
                            <select name="kepakaran" id="kepakaran-select" class="mui-select">
                                <option value="">Pilih Kepakaran</option>
                                @foreach ($kepakaranOptions as $kOpt)
                                    <option value="{{ $kOpt }}" @selected(old('kepakaran', $user->kepakaran) == $kOpt)>{{ $kOpt }}</option>
                                @endforeach
                            </select>
                            @error('kepakaran')<p class="mui-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="pt-4 border-t border-line grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-email" class="mui-label">Alamat Email <span class="text-red-700">*</span></label>
                                <input id="edit-email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    @error('email') aria-invalid="true" @enderror class="mui-input">
                                @error('email')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="edit-password" class="mui-label">Kata Sandi Baru (Opsional)</label>
                                <input id="edit-password" type="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diganti"
                                    @error('password') aria-invalid="true" @enderror class="mui-input">
                                @error('password')<p class="mui-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="pt-4 border-t border-line flex flex-wrap items-center justify-end gap-3">
                            <a href="{{ route('user.profile') }}"
                                class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg border border-[#6B7A72] text-sm font-semibold text-ink hover:bg-sand">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>
            </div>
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
            $('#job').on('change', function () {
                const selected = $(this).val() || [];
                const wrap = document.getElementById('kepakaran-wrapper');
                if (wrap) {
                    wrap.classList.toggle('hidden', !selected.includes('Ustadz'));
                }
            });
        })();
    </script>
@endsection
