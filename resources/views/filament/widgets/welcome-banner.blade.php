<x-filament-widgets::widget>
    <div class="dm-welcome-banner p-6 sm:p-8 text-white">
        <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-2.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#e5cfa0]/35 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-[#e5cfa0]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e5cfa0]"></span>
                        {{ $isAdmin ? 'Administrator' : 'Pelatih Sanggar' }}
                    </span>
                    <span class="text-xs font-medium text-stone-200/80">
                        {{ $todayLabel }}
                    </span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                    {{ $greeting }}, {{ $user?->name ?? 'Admin' }}
                </h2>

                <p class="max-w-2xl text-sm text-stone-200/85 leading-relaxed">
                    @if($isAdmin)
                        @if($pendingRegistrations > 0 || $unreadInboxes > 0)
                            Ada
                            @if($pendingRegistrations > 0)
                                <strong class="text-[#e5cfa0]">{{ $pendingRegistrations }} pendaftar</strong> menunggu verifikasi
                            @endif
                            @if($pendingRegistrations > 0 && $unreadInboxes > 0)
                                dan
                            @endif
                            @if($unreadInboxes > 0)
                                <strong class="text-[#e5cfa0]">{{ $unreadInboxes }} pesan masuk</strong> belum dibaca
                            @endif
                            hari ini.
                        @else
                            Semua pendaftaran dan pesan masuk sudah tertangani. Pantau operasional sanggar dan publikasi website dari sini.
                        @endif
                    @else
                        Kelola jadwal mengajar, catat absensi latihan anggota, dan dokumentasikan prestasi binaan Anda di sini.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($isAdmin)
                    <a href="{{ $urls['registrations'] }}" class="dm-banner-action dm-banner-action--gold">
                        <span>Tinjau Pendaftar</span>
                        @if($pendingRegistrations > 0)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#741223] px-1.5 text-[11px] font-bold text-[#f8edd1]">
                                {{ $pendingRegistrations }}
                            </span>
                        @endif
                    </a>
                    @if($urls['createArticle'])
                        <a href="{{ $urls['createArticle'] }}" class="dm-banner-action dm-banner-action--glass">
                            <span>+ Tulis Artikel</span>
                        </a>
                    @endif
                    <a href="{{ $urls['createAttendance'] }}" class="dm-banner-action dm-banner-action--glass">
                        <span>+ Catat Absensi</span>
                    </a>
                @else
                    <a href="{{ $urls['createAttendance'] }}" class="dm-banner-action dm-banner-action--gold">
                        <span>+ Catat Absensi</span>
                    </a>
                    <a href="{{ $urls['createAchievement'] }}" class="dm-banner-action dm-banner-action--glass">
                        <span>+ Catat Prestasi</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
