@extends('layouts.frontend')

@section('title', $title)
@section('meta_description', $metaDescription)

@section('content')
    @php
        $siteName = $setting?->site_name ?? 'Dewa Motekar';
        $contactEmail = $setting?->email ?: 'info@dewamotekar.zarnizar.com';
        $contactPhone = $setting?->whatsapp_number ?: '+62 812-2463-2720';
        $contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
        $contactAddress = $setting?->address ?: 'Tasikmalaya, Jawa Barat, Indonesia';
    @endphp

    <section class="py-16 md:py-24 bg-ivory dark:bg-obsidian transition-colors duration-300">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="editorial-card rounded-3xl p-8 sm:p-12">
                <div class="editorial-eyebrow text-gold mb-3">
                    <span>{{ $siteName }}</span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-stone-900 dark:text-white mb-6">
                    {{ $title }}
                </h1>
                <div aria-hidden="true" class="gold-divider-left w-24 mb-8"></div>

                @if($pageType === 'about')
                    <div class="space-y-6 text-stone-700 dark:text-stone-300 leading-relaxed">
                        <p class="text-base sm:text-lg">
                            {{ $setting?->getTranslation('about_us') ? strip_tags($setting->getTranslation('about_us')) : __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.') }}
                        </p>

                        @if($setting?->getTranslation('vision'))
                            <div>
                                <h2 class="font-display text-2xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Visi') }}</h2>
                                <p>{{ strip_tags($setting->getTranslation('vision')) }}</p>
                            </div>
                        @endif

                        @if($setting?->getTranslation('mission'))
                            <div>
                                <h2 class="font-display text-2xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Misi') }}</h2>
                                <p>{{ strip_tags($setting->getTranslation('mission')) }}</p>
                            </div>
                        @endif

                        <div class="pt-4 flex flex-wrap gap-3">
                            <a href="{{ route('profile.index') }}" class="site-button site-button--wine px-6 py-2.5 text-sm">{{ __('Profil Dewa Motekar') }}</a>
                            <a href="{{ route('contact') }}" class="site-button site-button--gold px-6 py-2.5 text-sm">{{ __('Kontak Kami') }}</a>
                        </div>
                    </div>
                @elseif($pageType === 'contact')
                    <div class="space-y-8 text-stone-700 dark:text-stone-300">
                        <p class="leading-relaxed">
                            {{ __('Hubungi kami untuk informasi pendaftaran anggota sanggar, pemesanan pertunjukan seni, upacara adat, maupun penyewaan kostum tradisional.') }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="rounded-2xl border border-gold/20 bg-ivory dark:bg-white/5 p-5">
                                <h2 class="text-xs font-bold uppercase tracking-widest text-gold mb-2">{{ __('messages.official_email') }}</h2>
                                <a href="mailto:{{ $contactEmail }}" class="text-base font-semibold text-upi-red dark:text-gold-light hover:underline break-all">
                                    {{ $contactEmail }}
                                </a>
                            </div>

                            <div class="rounded-2xl border border-gold/20 bg-ivory dark:bg-white/5 p-5">
                                <h2 class="text-xs font-bold uppercase tracking-widest text-gold mb-2">{{ __('messages.phone_whatsapp') }}</h2>
                                <a href="tel:{{ $contactPhoneHref }}" class="text-base font-semibold text-upi-red dark:text-gold-light hover:underline">
                                    {{ $contactPhone }}
                                </a>
                            </div>

                            <div class="rounded-2xl border border-gold/20 bg-ivory dark:bg-white/5 p-5 sm:col-span-2">
                                <h2 class="text-xs font-bold uppercase tracking-widest text-gold mb-2">{{ __('messages.physical_address') }}</h2>
                                <p class="text-base font-medium text-stone-900 dark:text-white">{{ $contactAddress }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('registration.create') }}" class="site-button site-button--gold px-6 py-2.5 text-sm">{{ __('Daftar Member') }}</a>
                            <a href="{{ route('costumes.index') }}" class="site-button site-button--wine px-6 py-2.5 text-sm">{{ __('Rental Kostum') }}</a>
                        </div>
                    </div>
                @elseif($pageType === 'privacy')
                    <div class="space-y-6 text-stone-700 dark:text-stone-300 leading-relaxed text-sm sm:text-base">
                        <p>
                            {{ $siteName }} berkomitmen melindungi privasi pengunjung situs web, calon anggota sanggar, dan pelanggan layanan seni kami.
                        </p>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Data yang Kami Kumpulkan') }}</h2>
                            <p>Kami hanya mengumpulkan informasi yang Anda kirimkan secara sukarela melalui formulir pendaftaran anggota atau komunikasi langsung (nama, nomor telepon/WhatsApp, email, alamat, divisi minat, serta bukti pembayaran administrasi).</p>
                        </div>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Penggunaan Data') }}</h2>
                            <p>Data digunakan semata-mata untuk verifikasi keanggotaan sanggar, koordinasi jadwal latihan, dan layanan pertunjukan atau penyewaan kostum. Kami tidak menjual atau membagikan data pribadi Anda kepada pihak ketiga tanpa persetujuan Anda.</p>
                        </div>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Kontak Privasi') }}</h2>
                            <p>
                                Untuk permintaan pembaruan atau penghapusan data pribadi, hubungi kami melalui email
                                <a href="mailto:{{ $contactEmail }}" class="text-upi-red dark:text-gold-light underline">{{ $contactEmail }}</a>
                                atau telepon <a href="tel:{{ $contactPhoneHref }}" class="text-upi-red dark:text-gold-light underline">{{ $contactPhone }}</a>.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="space-y-6 text-stone-700 dark:text-stone-300 leading-relaxed text-sm sm:text-base">
                        <p>
                            Dengan mengakses situs web dan menggunakan layanan {{ $siteName }}, Anda menyetujui syarat dan ketentuan berikut.
                        </p>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Keanggotaan & Pelatihan') }}</h2>
                            <p>Calon anggota wajib mengisi data pendaftaran secara benar dan melampirkan bukti pembayaran yang sah. Jadwal latihan dapat disesuaikan mengikuti agenda pementasan sanggar.</p>
                        </div>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Layanan Pertunjukan & Sewa Kostum') }}</h2>
                            <p>Pemesanan layanan upacara adat, bintang tamu, maupun penyewaan kostum dikonfirmasi melalui kontak resmi kami. Penyewa kostum bertanggung jawab menjaga keutuhan dan kebersihan kostum hingga dikembalikan tepat waktu.</p>
                        </div>
                        <div>
                            <h2 class="font-display text-xl font-bold text-stone-900 dark:text-white mb-2">{{ __('Hak Kekayaan Intelektual') }}</h2>
                            <p>Seluruh foto, dokumentasi karya tari, materi publikasi, dan identitas visual pada situs ini dimiliki oleh {{ $siteName }} kecuali dinyatakan lain.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
