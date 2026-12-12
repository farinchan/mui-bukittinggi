<aside aria-label="Menu Akun Anggota" class="space-y-4">
    <div class="bg-white border border-line rounded-2xl p-6 text-center">
        <img src="{{ Auth::user()->getPhoto() }}" alt="Foto {{ Auth::user()->name }}" width="112" height="112"
            class="w-28 h-28 mx-auto rounded-full object-cover border border-line bg-sand">
        <h2 class="mt-4 font-serif font-bold text-lg text-ink">{{ Auth::user()->name }}</h2>
        <span class="mt-1 inline-block px-2.5 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark text-xs font-semibold capitalize">
            {{ Auth::user()->keanggotaan ?? 'Anggota' }}
        </span>
    </div>

    <nav class="bg-white border border-line rounded-2xl p-3 space-y-1 text-sm font-medium">
        <a href="{{ route('user.dashboard') }}"
            class="flex items-center min-h-[44px] px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.dashboard') ? 'bg-emeraldMui text-white font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
            Ringkasan Akun
        </a>
        <a href="{{ route('user.profile') }}"
            class="flex items-center min-h-[44px] px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.profile*') ? 'bg-emeraldMui text-white font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
            Data Pribadi
        </a>
        <a href="{{ route('user.kajian*') }}"
            class="flex items-center min-h-[44px] px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.kajian*') ? 'bg-emeraldMui text-white font-semibold' : 'text-ink hover:bg-sand hover:text-emeraldMui' }}">
            Kajian Saya
        </a>
        <div class="pt-2 mt-2 border-t border-line">
            <a href="{{ route('logout') }}"
                class="flex items-center min-h-[44px] px-3.5 rounded-xl text-red-700 hover:bg-red-50 font-semibold transition-colors">
                Keluar
            </a>
        </div>
    </nav>
</aside>
