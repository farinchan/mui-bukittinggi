@extends('front.app')

@section('seo')
    <title>Buat Kajian Baru | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Buat publikasi kajian baru di portal MUI Kota Bukittinggi.">
@endsection

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
    <style>
        .tagify { border: 1px solid #85948C; border-radius: 0.625rem; background: #FFFFFF; padding: 0.35rem 0.5rem; box-shadow: 0 1px 2px rgba(15, 26, 20, 0.03); }
        .tagify--focus { outline: none; border-color: #0A5C43; box-shadow: 0 0 0 3px rgba(10, 92, 67, 0.14); }
    </style>
@endsection

@section('content')
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="bg-white border border-line rounded-2xl p-6 sm:p-8">
            <div class="pb-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="font-serif font-bold text-2xl sm:text-3xl text-ink">Buat Kajian Baru</h1>
                    <p class="text-xs text-muted mt-1">Tulis artikel kajian keislaman Anda dengan lengkap dan jelas.</p>
                </div>
                <a href="{{ route('user.kajian') }}" class="text-sm font-semibold text-emeraldMui hover:underline">
                    Kembali ke Daftar
                </a>
            </div>

            <form action="{{ route('user.kajian.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf

                <div>
                    <label for="thumbnail-input" class="block text-sm font-semibold text-ink mb-2">
                        Gambar Sampul (Thumbnail) <span class="text-red-700">*</span>
                    </label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <img src="{{ asset('images/default.png') }}" alt="Pratinjau sampul kajian" id="preview"
                            width="240" height="150"
                            class="w-full sm:w-60 h-36 object-cover rounded-xl border border-line bg-sand">
                        <div>
                            <input id="thumbnail-input" type="file" name="thumbnail" accept="image/*" required
                                class="block text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#6B7A72] file:bg-paper file:text-sm file:font-semibold file:text-ink hover:file:bg-sand">
                            <p class="mt-1.5 text-xs text-muted">Format JPG, PNG, GIF, atau SVG. Maksimal 2 MB.</p>
                        </div>
                    </div>
                    @error('thumbnail')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="kajian-title" class="mui-label">
                        Judul Kajian <span class="text-red-700">*</span>
                    </label>
                    <input id="kajian-title" type="text" name="title" value="{{ old('title') }}" required autocomplete="off" autofocus
                        placeholder="Contoh: Adab Bermuamalah dalam Islam"
                        @error('title') aria-invalid="true" @enderror class="mui-input">
                    @error('title')<p class="mui-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="my-editor" class="block text-sm font-semibold text-ink mb-1.5">
                        Isi Kajian <span class="text-red-700">*</span>
                    </label>
                    <textarea name="content" id="my-editor" class="w-full rounded-lg border border-[#6B7A72]">{!! old('content') !!}</textarea>
                    @error('content')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="tags" class="mui-label">Tag Topik (Opsional)</label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags') }}" autocomplete="off"
                        placeholder="fiqih, akhlak, muamalah" class="mui-input">
                    <p class="mui-hint">Pisahkan dengan koma atau tekan Enter untuk menambahkan kata kunci.</p>
                    @error('tags')<p class="mui-error">{{ $message }}</p>@enderror
                </div>

                <div class="pt-4 border-t border-line flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ route('user.kajian') }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg border border-[#6B7A72] text-sm font-semibold text-ink hover:bg-sand">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark">
                        Simpan Kajian
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('back/plugins/custom/tinymce/tinymce.bundle.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.min.js"></script>
    <script>
        (function () {
            const thumbInput = document.getElementById('thumbnail-input');
            const previewImg = document.getElementById('preview');
            if (thumbInput && previewImg) {
                thumbInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) { previewImg.src = e.target.result; };
                    reader.readAsDataURL(file);
                });
            }

            if (typeof tinymce !== 'undefined') {
                tinymce.init({
                    selector: '#my-editor',
                    height: 460,
                    menubar: true,
                    file_picker_types: 'image',
                    file_picker_callback: function (cb) {
                        const input = document.createElement('input');
                        input.type = 'file';
                        input.accept = 'image/*';
                        input.onchange = function () {
                            const file = this.files[0];
                            const reader = new FileReader();
                            reader.onload = function () {
                                const id = 'blobid' + Date.now();
                                const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                                const base64 = reader.result.split(',')[1];
                                const blobInfo = blobCache.create(id, file, base64);
                                blobCache.add(blobInfo);
                                cb(blobInfo.blobUri(), { title: file.name });
                            };
                            reader.readAsDataURL(file);
                        };
                        input.click();
                    },
                    plugins: 'image imagetools media link code',
                    toolbar: 'undo redo | formatselect | bold italic backcolor | media image | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link code',
                    automatic_uploads: true
                });
            }

            const tagInput = document.querySelector('input[name="tags"]');
            if (tagInput && typeof Tagify !== 'undefined') {
                new Tagify(tagInput);
            }
        })();
    </script>
@endsection
