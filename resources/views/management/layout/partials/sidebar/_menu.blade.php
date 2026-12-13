<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
        <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true"
            data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
            <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.welcome')) active @endif"
                        href="{{ route('management.welcome') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-home-2 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Welcome</span>
                    </a>
                </div>

                @role('admin')
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.dashboard') || request()->routeIs('management.dashboard.*')) here show @endif"><span
                        class="menu-link"><span class="menu-icon"><i class="ki-duotone ki-element-11 fs-2"><span
                                    class="path1"></span><span class="path2"></span><span class="path3"></span><span
                                    class="path4"></span></i></span><span class="menu-title">Dashboards</span><span
                            class="menu-arrow"></span></span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.dashboard')) active @endif"
                                href="{{ route('management.dashboard') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Default</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.dashboard.news')) active @endif"
                                href="{{ route('management.dashboard.news') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Berita</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endrole

                <div class="menu-item pt-5">
                    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Post</span>
                    </div>
                </div>

                @role('admin')
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.pengumuman.index')) active @endif"
                        href="{{ route('management.pengumuman.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-information fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">Pengumuman</span>
                    </a>
                </div>

                <div class= "menu-item">
                    <a class="menu-link @if (request()->routeIs('management.event.*')) active @endif"
                        href=" {{ route('management.event.index') }} ">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-pin fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Agenda</span>
                    </a>
                </div>
                @endrole

                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.news.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-book fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Berita</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @role('admin')
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.news.category')) active @endif"
                                href="{{ route('management.news.category') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Kategori</span>
                            </a>
                        </div>
                        @endrole
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.news.index')) active @endif"
                                href="{{ route('management.news.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">List Berita</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.news.comment')) active @endif"
                                href="{{ route('management.news.comment') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Komentar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.kajian.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-award fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">Kajian</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.kajian.index')) active @endif"
                                href="{{ route('management.kajian.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">List Kajian</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.kajian.comment')) active @endif"
                                href="{{ route('management.kajian.comment') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Komentar</span>
                            </a>
                        </div>
                    </div>
                </div>

                @role('admin')
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.gallery.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-picture fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Galeri</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.gallery.album')) active @endif"
                                href="{{ route('management.gallery.album') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Album</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.gallery.index')) active @endif"
                                href="{{ route('management.gallery.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Foto & Video</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class= "menu-item">
                    <a class="menu-link @if (request()->routeIs('management.welcomeSpeech.index')) active @endif"
                        href="{{ route('management.welcomeSpeech.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-star fs-2"></i>
                        </span>
                        <span class="menu-title">Kata Sambutan</span>
                    </a>
                </div>

                {{-- <div class="menu-item pt-5">
                    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Asset</span>
                    </div>
                </div>
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.asset.type')) active @endif"
                        href="{{ route('management.asset.type') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-size fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Tipe Asset</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.asset.create')) active @endif"
                        href="{{ route('management.asset.create') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-add-item fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">Tambah Aset</span>
                    </a>
                </div>

                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.asset.index')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-copy-success fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Aset</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @php
                            $asset_types = \App\Models\AssetType::all();
                        @endphp
                        @foreach ($asset_types as $asset_type)
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('management.asset.index', $asset_type->slug) }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title text-capitalize">{{ $asset_type->name }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div> --}}

                <div class="menu-item pt-5">
                    <div class="menu-content"><span
                            class="menu-heading fw-bold text-uppercase fs-7">Administrasi</span>
                    </div>
                </div>
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.letter.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-directbox-default fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Persuratan</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.letter.in')) active @endif"
                                href="{{ route('management.letter.in') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Surat Masuk</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.letter.out')) active @endif"
                                href="{{ route('management.letter.out') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Surat keluar</span>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="menu-item pt-5">
                    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Menu</span>
                    </div>
                </div>
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.profile.index')) active @endif"
                        href="{{ route('management.profile.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-setting-3 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>
                        </span>
                        <span class="menu-title">Profile Menu</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.ortom.index')) active @endif"
                        href="{{ route('management.ortom.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-setting-3 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>
                        </span>
                        <span class="menu-title">Komisi Menu</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.personalia.index')) active @endif"
                        href="{{ route('management.personalia.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-setting-3 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>
                        </span>
                        <span class="menu-title">MUI Kecamatan</span>
                    </a>
                </div>

                <div class="menu-item pt-5">
                    <div class="menu-content"><span
                            class="menu-heading fw-bold text-uppercase fs-7">Administrator</span>
                    </div>
                </div>

                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.user.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-profile-user fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Anggota</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link" href="{{ route('management.user.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title @if (request()->routeIs('management.user.index')) active @endif">Anggota
                                    Aktif</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.user.register')) active @endif"
                                href="{{ route('management.user.register') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Pendaftaran</span>
                                <span class="menu-badge">
                                    <span class="badge badge-secondary">
                                        @php
                                            $users = \App\Models\User::where('status', 0)->get();
                                            echo $users->count();
                                        @endphp
                                    </span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="menu-item">
                    <a class="menu-link @if (request()->routeIs('management.inbox.index')) active @endif"
                        href="{{ route('management.inbox.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-sms fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Inbox</span>
                    </a>
                </div>

                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.setting.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-setting-2 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Pengaturan</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.setting.website')) active @endif"
                                href="{{ route('management.setting.website') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Website</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.setting.banner')) active @endif"
                                href="{{ route('management.setting.banner') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Banner</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion @if (request()->routeIs('management.activity-log.*')) here show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-security-user fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Logs</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link @if (request()->routeIs('management.activity-log.*')) active @endif"
                                href="{{ route('management.activity-log.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Activity</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endrole


                {{-- <div class="menu-item">
                    <a class="menu-link" href="{{ route('management.inbox.index') }}">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-calendar-8 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                                <span class="path6"></span>
                            </i>
                        </span>
                        <span class="menu-title">Subscriber</span>
                    </a>
                </div> --}}

            </div>
        </div>
    </div>
</div>
