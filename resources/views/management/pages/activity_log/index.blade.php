@extends('management.app')
@section('content')
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <div class="card card-flush">
                <div class="card-header pt-6 pb-4">
                    <div class="card-title flex-column align-items-start">
                        <h2 class="fw-bold text-gray-900 mb-1">Riwayat Aktivitas Sistem</h2>
                        <span class="text-muted fs-7 fw-semibold">Catatan perubahan data pada seluruh modul portal MUI Kota Bukittinggi</span>
                    </div>
                </div>

                <div class="card-body pt-0">
                    {{-- Filter Server-Side --}}
                    <div class="row g-3 align-items-end mb-6">
                        <div class="col-md-4">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_search">Cari Aktivitas / Pelaku</label>
                            <input type="search" id="filter_search" class="form-control form-control-solid"
                                placeholder="Deskripsi, nama user, email..." />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_subject_type">Model / Modul</label>
                            <select id="filter_subject_type" class="form-select form-select-solid">
                                <option value="">Semua Model</option>
                                @foreach ($modelOptions as $modelClass => $modelLabel)
                                    <option value="{{ $modelClass }}">{{ $modelLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_causer_id">Pelaku / User</label>
                            <select id="filter_causer_id" class="form-select form-select-solid">
                                <option value="">Semua Pelaku</option>
                                <option value="system">Sistem / Tamu</option>
                                @foreach ($users as $userOption)
                                    <option value="{{ $userOption->id }}">{{ $userOption->name }} ({{ $userOption->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_event">Aksi</label>
                            <select id="filter_event" class="form-select form-select-solid">
                                <option value="">Semua Aksi</option>
                                <option value="created" @selected(request('event') === 'created')>Dibuat (Created)</option>
                                <option value="updated" @selected(request('event') === 'updated')>Diperbarui (Updated)</option>
                                <option value="deleted" @selected(request('event') === 'deleted')>Dihapus (Deleted)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_date_from">Dari Tanggal</label>
                            <input type="date" id="filter_date_from" class="form-control form-control-solid" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fs-7 fw-semibold text-muted" for="filter_date_to">Sampai Tanggal</label>
                            <input type="date" id="filter_date_to" class="form-control form-control-solid" />
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="btn_reset_filter" class="btn btn-light w-100">
                                <i class="ki-duotone ki-arrows-circle fs-3 me-1"><span class="path1"></span><span class="path2"></span></i>
                                Reset Filter
                            </button>
                        </div>
                    </div>

                    {{-- Tabel DataTables Server-Side --}}
                    <div class="table-responsive">
                        <table id="activity_log_table" class="table align-middle table-row-dashed fs-7 gy-4 w-100">
                            <thead>
                                <tr class="text-start text-muted fw-bold text-uppercase gs-0">
                                    <th class="min-w-150px">Waktu</th>
                                    <th class="min-w-180px">Pelaku</th>
                                    <th class="min-w-100px">Aksi</th>
                                    <th class="min-w-120px">Modul</th>
                                    <th class="min-w-130px">Model</th>
                                    <th class="min-w-220px">Deskripsi</th>
                                    <th class="text-end min-w-90px">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 fw-semibold"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Perubahan --}}
    <div class="modal fade" id="activity_detail_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fw-bold" id="activity_modal_title">Detail Perubahan</h3>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
                <div class="modal-body p-6" id="activity_modal_body">
                    <div class="text-center py-8 text-muted">Memuat detail aktivitas...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            const detailUrlTemplate = @json(route('management.activity-log.show', ['id' => '__ID__']));
            const detailModalEl = document.getElementById('activity_detail_modal');
            const detailModal = new bootstrap.Modal(detailModalEl);

            const table = $('#activity_log_table').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                dom: 'lrtip',
                pageLength: 20,
                lengthMenu: [10, 20, 50, 100],
                order: [[0, 'desc']],
                ajax: {
                    url: @json(route('management.activity-log.index')),
                    data: function(d) {
                        d.subject_type = $('#filter_subject_type').val();
                        d.causer_id = $('#filter_causer_id').val();
                        d.event = $('#filter_event').val();
                        d.date_from = $('#filter_date_from').val();
                        d.date_to = $('#filter_date_to').val();
                    }
                },
                columns: [
                    { data: 'created_at', name: 'created_at' },
                    { data: 'causer', name: 'causer', orderable: false, searchable: false },
                    { data: 'event', name: 'event' },
                    { data: 'log_name', name: 'log_name' },
                    { data: 'subject_type', name: 'subject_type' },
                    { data: 'description', name: 'description' },
                    { data: 'detail', name: 'detail', orderable: false, searchable: false, className: 'text-end' }
                ],
                language: {
                    processing: 'Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    zeroRecords: 'Belum ada catatan aktivitas yang sesuai dengan filter.',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ aktivitas',
                    infoEmpty: 'Tidak ada data aktivitas',
                    infoFiltered: '(disaring dari _MAX_ total aktivitas)',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });

            let searchTimer = null;
            $('#filter_search').on('input', function() {
                clearTimeout(searchTimer);
                const keyword = this.value;
                searchTimer = setTimeout(function() {
                    table.search(keyword).draw();
                }, 350);
            });

            $('#filter_subject_type, #filter_causer_id, #filter_event, #filter_date_from, #filter_date_to').on('change', function() {
                table.draw();
            });

            $('#btn_reset_filter').on('click', function() {
                $('#filter_search').val('');
                $('#filter_subject_type').val('');
                $('#filter_causer_id').val('');
                $('#filter_event').val('');
                $('#filter_date_from').val('');
                $('#filter_date_to').val('');
                table.search('').draw();
            });

            function createEl(tag, className, text) {
                const el = document.createElement(tag);
                if (className) el.className = className;
                if (text !== undefined && text !== null) el.textContent = text;
                return el;
            }

            $('#activity_log_table').on('click', '.btn-activity-detail', async function() {
                const id = $(this).data('id');
                const modalTitle = document.getElementById('activity_modal_title');
                const modalBody = document.getElementById('activity_modal_body');

                modalTitle.textContent = 'Detail Perubahan #' + id;
                modalBody.innerHTML = '<div class="text-center py-8 text-muted">Memuat detail aktivitas...</div>';
                detailModal.show();

                try {
                    const response = await fetch(detailUrlTemplate.replace('__ID__', encodeURIComponent(id)), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) {
                        throw new Error('Gagal memuat data');
                    }

                    const data = await response.json();
                    modalBody.innerHTML = '';

                    const metaBox = createEl('div', 'bg-light rounded p-4 mb-5');
                    const descLine = createEl('div', 'fw-bold text-gray-900 fs-6 mb-2', data.description);
                    const subMeta = createEl('div', 'd-flex flex-wrap gap-3 fs-8 text-muted');
                    subMeta.appendChild(createEl('span', '', 'Pelaku: ' + data.causer_name + ' (' + data.causer_email + ')'));
                    subMeta.appendChild(createEl('span', '', 'Modul: ' + data.log_name));
                    subMeta.appendChild(createEl('span', '', 'Subjek: ' + data.subject_type + (data.subject_id ? ' #' + data.subject_id : '')));
                    subMeta.appendChild(createEl('span', '', 'Waktu: ' + data.created_at));
                    metaBox.appendChild(descLine);
                    metaBox.appendChild(subMeta);
                    modalBody.appendChild(metaBox);

                    const tableWrap = createEl('div', 'table-responsive');
                    const tbl = createEl('table', 'table table-bordered table-row-dashed fs-7 align-middle mb-0');
                    const thead = document.createElement('thead');
                    const headRow = createEl('tr', 'fw-bold text-gray-800 bg-light');

                    if (Array.isArray(data.changes) && data.changes.length > 0) {
                        headRow.appendChild(createEl('th', 'w-150px', 'Kolom'));
                        headRow.appendChild(createEl('th', '', 'Nilai Lama'));
                        headRow.appendChild(createEl('th', '', 'Nilai Baru'));
                        thead.appendChild(headRow);
                        tbl.appendChild(thead);

                        const tbody = document.createElement('tbody');
                        data.changes.forEach(function(item) {
                            const tr = document.createElement('tr');
                            tr.appendChild(createEl('td', 'fw-bold text-gray-900', item.key));
                            tr.appendChild(createEl('td', 'text-danger text-break', item.old));
                            tr.appendChild(createEl('td', 'text-success text-break', item.new));
                            tbody.appendChild(tr);
                        });
                        tbl.appendChild(tbody);
                    } else if (Array.isArray(data.extra_properties) && data.extra_properties.length > 0) {
                        headRow.appendChild(createEl('th', 'w-180px', 'Properti'));
                        headRow.appendChild(createEl('th', '', 'Nilai'));
                        thead.appendChild(headRow);
                        tbl.appendChild(thead);

                        const tbody = document.createElement('tbody');
                        data.extra_properties.forEach(function(item) {
                            const tr = document.createElement('tr');
                            tr.appendChild(createEl('td', 'fw-bold text-gray-900', item.key));
                            tr.appendChild(createEl('td', 'text-gray-700 text-break', item.value));
                            tbody.appendChild(tr);
                        });
                        tbl.appendChild(tbody);
                    } else {
                        modalBody.appendChild(createEl('div', 'text-center text-muted py-4', 'Tidak ada detail perubahan atribut.'));
                        return;
                    }

                    tableWrap.appendChild(tbl);
                    modalBody.appendChild(tableWrap);
                } catch (err) {
                    modalBody.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat detail aktivitas. Silakan coba lagi.</div>';
                }
            });
        });
    </script>
@endsection
