<div class="space-y-6">
    @if (!empty($setting_web?->facebook) || !empty($setting_web?->instagram) || !empty($setting_web?->twitter) || !empty($setting_web?->youtube))
        <aside class="bg-white border border-line rounded-xl p-6">
            <h3 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Kanal Resmi</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @if (!empty($setting_web?->facebook))
                    <li>
                        <a href="{{ $setting_web->facebook }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-between min-h-[44px] px-3.5 py-2 rounded-lg bg-paper border border-line hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            <span class="font-medium">Facebook</span>
                            <span class="text-xs text-muted">Kunjungi</span>
                        </a>
                    </li>
                @endif
                @if (!empty($setting_web?->instagram))
                    <li>
                        <a href="{{ $setting_web->instagram }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-between min-h-[44px] px-3.5 py-2 rounded-lg bg-paper border border-line hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            <span class="font-medium">Instagram</span>
                            <span class="text-xs text-muted">Kunjungi</span>
                        </a>
                    </li>
                @endif
                @if (!empty($setting_web?->twitter))
                    <li>
                        <a href="{{ $setting_web->twitter }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-between min-h-[44px] px-3.5 py-2 rounded-lg bg-paper border border-line hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            <span class="font-medium">X / Twitter</span>
                            <span class="text-xs text-muted">Kunjungi</span>
                        </a>
                    </li>
                @endif
                @if (!empty($setting_web?->youtube))
                    <li>
                        <a href="{{ $setting_web->youtube }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-between min-h-[44px] px-3.5 py-2 rounded-lg bg-paper border border-line hover:border-emeraldMui hover:text-emeraldMui transition-colors">
                            <span class="font-medium">YouTube</span>
                            <span class="text-xs text-muted">Kunjungi</span>
                        </a>
                    </li>
                @endif
            </ul>
        </aside>
    @endif

    <aside class="bg-emeraldMui-dark border-t-4 border-emeraldMui text-white rounded-xl p-6">
        <h3 class="font-serif font-bold text-lg text-[#FDE68A]">Langganan Kabar MUI</h3>
        <p class="mt-2 text-sm text-[#D1FAE5] leading-relaxed">
            Terima pembaruan fatwa, agenda kegiatan, dan kajian keislaman langsung ke email Anda.
        </p>
        <form action="{{ route('subscribe') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <label for="sidebar-subscribe-email" class="sr-only">Alamat Email</label>
            <input id="sidebar-subscribe-email" type="email" name="email" required placeholder="nama@email.com"
                class="mui-input-dark">
            <button type="submit"
                class="w-full min-h-[44px] px-4 py-2.5 rounded-lg bg-[#FDE68A] text-ink text-sm font-bold hover:bg-[#FCD34D] transition-colors">
                Langganan Sekarang
            </button>
        </form>
    </aside>
</div>
