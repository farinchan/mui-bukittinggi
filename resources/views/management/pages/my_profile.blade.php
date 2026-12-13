@extends('management.app')
@section('content')
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <form class="form d-flex flex-column flex-lg-row"
                action="{{ route('management.my-profile.update') }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Foto Profil</h2>
                            </div>
                        </div>
                        <div class="card-body text-center pt-0">
                            <style>
                                .image-input-placeholder {
                                    background-image: url('{{ $user->getPhoto() }}');
                                }

                                [data-bs-theme="dark"] .image-input-placeholder {
                                    background-image: url('{{ $user->getPhoto() }}');
                                }
                            </style>
                            <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                data-kt-image-input="true">
                                <div class="image-input-wrapper w-150px h-150px"></div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Ubah Foto">
                                    <i class="ki-duotone ki-pencil fs-7">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="file" name="photo" accept=".png, .jpg, .jpeg" />
                                    <input type="hidden" name="avatar_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Batalkan">
                                    <i class="ki-duotone ki-cross fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Hapus">
                                    <i class="ki-duotone ki-cross fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                            </div>
                            <div class="text-muted fs-7">Format: PNG, JPG, JPEG. Maksimal 2MB.</div>
                            @error('photo')
                                <div class="text-danger fs-7 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Status Akun</h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="mb-3">
                                <span class="text-muted fs-7 d-block">Role</span>
                                <span class="fw-bold text-gray-900 text-capitalize">
                                    {{ $user->getRoleNames()->implode(', ') ?: '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-muted fs-7 d-block">Keanggotaan</span>
                                <span class="badge badge-light-success text-capitalize mt-1">
                                    {{ $user->keanggotaan ?? 'anggota' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Biodata Diri</h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="mb-5 fv-row">
                                <label class="required form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control mb-2"
                                    placeholder="Nama lengkap" value="{{ old('name', $user->name) }}" required />
                                @error('name')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5 fv-row">
                                <label class="required form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-select mb-2" required>
                                    <option value="" disabled>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" @selected(old('gender', $user->gender) == 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('gender', $user->gender) == 'Perempuan')>Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-5">
                                <div class="col-md-6 fv-row">
                                    <label class="required form-label">Tempat Lahir</label>
                                    <input type="text" name="place_of_birth" class="form-control mb-2"
                                        placeholder="Tempat lahir" value="{{ old('place_of_birth', $user->place_of_birth) }}" required />
                                    @error('place_of_birth')
                                        <div class="text-danger fs-7">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="required form-label">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" class="form-control mb-2"
                                        value="{{ old('birth_date', $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '') }}" required />
                                    @error('birth_date')
                                        <div class="text-danger fs-7">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-5 fv-row">
                                <label class="required form-label">No. Telepon</label>
                                <input type="text" name="phone" class="form-control mb-2"
                                    placeholder="Nomor telepon / WhatsApp" value="{{ old('phone', $user->phone) }}" required />
                                @error('phone')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5 fv-row">
                                <label class="required form-label">Alamat</label>
                                <textarea name="address" class="form-control mb-2" rows="3"
                                    placeholder="Alamat lengkap" required>{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            @php
                                $selectedJobs = old('job', is_array(json_decode($user->job ?? '[]', true)) ? json_decode($user->job ?? '[]', true) : []);
                            @endphp
                            <div class="mb-5 fv-row">
                                <label class="form-label">Pekerjaan</label>
                                <select class="form-select mb-2" name="job[]" data-control="select2"
                                    data-close-on-select="false" data-placeholder="Pilih pekerjaan"
                                    data-allow-clear="true" multiple="multiple">
                                    @foreach (['Ustadz', 'Ustadzah', 'Dosen', 'Guru', 'Pengurus', 'Penulis', 'Pegawai Negeri', 'Pegawai Swasta', 'Wiraswasta', 'Lainnya'] as $jobOpt)
                                        <option value="{{ $jobOpt }}" @selected(in_array($jobOpt, $selectedJobs))>{{ $jobOpt }}</option>
                                    @endforeach
                                </select>
                                @error('job')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5 fv-row">
                                <label class="form-label">Bidang Kajian / Kepakaran</label>
                                <input type="text" name="kepakaran" class="form-control mb-2"
                                    placeholder="Contoh: Fiqih, Tafsir, Hadits"
                                    value="{{ old('kepakaran', is_array(json_decode($user->kepakaran ?? '', true)) ? implode(', ', json_decode($user->kepakaran, true)) : $user->kepakaran) }}" />
                                @error('kepakaran')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Akun &amp; Kata Sandi</h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="mb-5 fv-row">
                                <label class="required form-label">Email</label>
                                <input type="email" name="email" class="form-control mb-2"
                                    placeholder="Email" value="{{ old('email', $user->email) }}" required />
                                @error('email')
                                    <div class="text-danger fs-7">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-5 fv-row">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-control mb-2"
                                        placeholder="Kosongkan jika tidak ingin mengubah" />
                                    @error('password')
                                        <div class="text-danger fs-7">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-5 fv-row">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control mb-2"
                                        placeholder="Ulangi password baru" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('management.welcome') }}" class="btn btn-light">Kembali</a>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">Simpan Profil</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
