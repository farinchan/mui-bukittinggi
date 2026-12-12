@extends('front.app')

@section('seo')
    <title>Kajian Saya | {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}</title>
    <meta name="description" content="Daftar kajian yang ditulis oleh anggota MUI Kota Bukittinggi.">
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.4/css/dataTables.dataTables.css" />
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                @include('front.pages.user.__sidebar')
            </div>

            <div class="lg:col-span-8">
                <section class="bg-white border border-line rounded-2xl p-6 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-line">
                        <div>
                            <h1 class="font-serif font-bold text-2xl text-ink">Daftar Kajian Saya</h1>
                            <p class="text-xs text-muted mt-0.5">Kelola tulisan kajian yang Anda publikasikan.</p>
                        </div>
                        <a href="{{ route('user.kajian.create') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold hover:bg-emeraldMui-dark transition-colors">
                            + Buat Kajian
                        </a>
                    </div>

                    <div class="mt-6 overflow-x-auto">
                        @if ($list_kajian->isNotEmpty())
                            <table id="datatable" class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="border-b border-line text-xs uppercase text-muted">
                                        <th class="py-3 px-3">No</th>
                                        <th class="py-3 px-3">Kajian</th>
                                        <th class="py-3 px-3 w-36 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line">
                                    @foreach ($list_kajian as $kajian)
                                        <tr class="align-top">
                                            <td class="py-4 px-3 font-semibold text-muted">{{ $loop->iteration }}</td>
                                            <td class="py-4 px-3">
                                                <a href="{{ route('kajian.detail', $kajian->slug) }}" class="font-serif font-bold text-base text-ink hover:text-emeraldMui">
                                                    {{ $kajian->title }}
                                                </a>
                                                <p class="mt-1 text-xs text-muted">
                                                    {{ $kajian->kajianComment->count() }} Komentar &bull;
                                                    {{ $kajian->kajianViewer->count() }} Dilihat &bull;
                                                    {{ $kajian->created_at->format('d M Y') }}
                                                </p>
                                                <p class="mt-1.5 text-sm text-muted">
                                                    {{ Str::limit(strip_tags($kajian->content), 140) }}
                                                </p>
                                            </td>
                                            <td class="py-4 px-3">
                                                <div class="flex items-center justify-end gap-2">
                                                    <a href="{{ route('user.kajian.edit', $kajian->id) }}"
                                                        class="inline-flex items-center justify-center min-h-[40px] px-3 rounded-lg border border-line text-xs font-semibold text-ink hover:border-emeraldMui hover:text-emeraldMui">
                                                        Edit
                                                    </a>
                                                    <button type="button"
                                                        data-delete-url="{{ route('user.kajian.destroy', $kajian->id) }}"
                                                        data-delete-title="{{ $kajian->title }}"
                                                        class="inline-flex items-center justify-center min-h-[40px] px-3 rounded-lg border border-red-300 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="py-10 text-center bg-paper border border-line rounded-xl">
                                <h2 class="font-serif font-bold text-lg text-ink">Belum ada kajian</h2>
                                <p class="mt-1 text-sm text-muted">Mulai bagikan tulisan kajian pertama Anda untuk jamaah MUI Kota Bukittinggi.</p>
                                <a href="{{ route('user.kajian.create') }}"
                                    class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-emeraldMui text-white text-sm font-semibold">
                                    Buat Kajian Pertama
                                </a>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>

        {{-- Delete Confirmation Dialog --}}
        <dialog id="delete-kajian-dialog" class="p-0 rounded-2xl border border-line bg-white max-w-md w-full backdrop:bg-ink/60 shadow-xl">
            <div class="p-6">
                <h2 class="font-serif font-bold text-xl text-ink">Hapus Kajian</h2>
                <p class="mt-2 text-sm text-muted">
                    Apakah Anda yakin ingin menghapus kajian <strong id="delete-kajian-title" class="text-ink"></strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="button" id="cancel-delete-kajian"
                        class="min-h-[44px] px-4 rounded-lg border border-[#6B7A72] text-sm font-semibold text-ink hover:bg-sand">
                        Batal
                    </button>
                    <form id="delete-kajian-form" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="min-h-[44px] px-4 rounded-lg bg-red-700 text-white text-sm font-semibold hover:bg-red-800">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </dialog>
    </main>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.1.4/js/dataTables.js"></script>
    <script>
        (function () {
            if (document.getElementById('datatable')) {
                $('#datatable').DataTable({
                    paging: true,
                    ordering: true,
                    info: true,
                    searching: true,
                    order: [[0, 'asc']],
                    columnDefs: [{ orderable: false, targets: 2 }],
                    language: {
                        lengthMenu: 'Tampilkan _MENU_ data',
                        zeroRecords: 'Data tidak ditemukan',
                        info: 'Halaman _PAGE_ dari _PAGES_',
                        infoEmpty: 'Tidak ada data',
                        infoFiltered: '(disaring dari _MAX_ total data)',
                        search: 'Cari:',
                    },
                    lengthMenu: [5, 10, 25, 50]
                });
            }

            const dialog = document.getElementById('delete-kajian-dialog');
            const titleEl = document.getElementById('delete-kajian-title');
            const formEl = document.getElementById('delete-kajian-form');
            const cancelBtn = document.getElementById('cancel-delete-kajian');
            let lastTrigger = null;

            if (!dialog) return;

            document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    lastTrigger = btn;
                    formEl.action = btn.getAttribute('data-delete-url');
                    titleEl.textContent = btn.getAttribute('data-delete-title') || '';
                    dialog.showModal();
                });
            });

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function () { dialog.close(); });
            }
            dialog.addEventListener('click', function (e) {
                if (e.target === dialog) dialog.close();
            });
            dialog.addEventListener('close', function () {
                if (lastTrigger) lastTrigger.focus();
            });
        })();
    </script>
@endsection
