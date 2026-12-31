@extends('layouts.frontend')

@section('title', $title)

@section('content')
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ $title }}</h1>
        <p class="text-base md:text-lg text-gray-300 max-w-2xl mx-auto">{{ __('Pilih tanggal acara dan booking MakeUP Artis pilihan Anda secara langsung (siapa cepat dia dapat).') }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300" x-data="{ bookingModal: false, selectedArtistId: null, selectedArtistName: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Filter Tanggal Booking -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Cek Ketersediaan Tanggal') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('MUA yang sudah di-booking pada tanggal ini tidak dapat dipesan lagi oleh orang lain.') }}</p>
            </div>
            <form method="GET" action="{{ route('services.makeup-tari') }}" class="flex items-center gap-3">
                <input
                    type="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    min="{{ now()->toDateString() }}"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-4 py-2 text-sm text-gray-900 dark:text-white focus:border-upi-red focus:outline-none"
                >
                <button type="submit" class="site-button site-button--wine px-4 py-2 text-sm">
                    {{ __('Cek Tanggal') }}
                </button>
            </form>
        </div>

        @if(session('booking_success'))
            @php($bookingInfo = session('booking_success'))
            <div class="rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-emerald-900 dark:text-emerald-200">
                        {{ __('Slot Berhasil Dikunci!') }} — {{ $bookingInfo['artist_name'] }} ({{ $bookingInfo['booking_date'] }})
                    </h3>
                    <p class="text-sm text-emerald-700 dark:text-emerald-300 mt-1">
                        {{ __('Silakan lanjutkan konfirmasi pembayaran & detail acara melalui WhatsApp.') }}
                    </p>
                </div>
                <a href="{{ $bookingInfo['wa_url'] }}" target="_blank" rel="noopener noreferrer" class="site-button site-button--gold px-5 py-2.5 text-sm whitespace-nowrap">
                    {{ __('Konfirmasi via WhatsApp') }} &rarr;
                </a>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 p-4 text-sm text-rose-800 dark:text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Katalog MakeUP Artis -->
        @if($artists->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($artists as $artist)
                    @php($isBooked = in_array($artist->id, $bookedArtistIds, true))
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col">
                        <div class="h-64 relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                            @if($artist->photo)
                                <img src="{{ Storage::url($artist->photo) }}" alt="{{ $artist->name }}" loading="lazy" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3">
                                @if($isBooked)
                                    <span class="bg-rose-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                        {{ __('Sudah Di-booking') }}
                                    </span>
                                @else
                                    <span class="bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                        {{ __('Tersedia') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $artist->name }}</h3>
                                    @if($artist->getTranslation('specialty'))
                                        <p class="text-xs font-semibold text-upi-red dark:text-gold-light mt-0.5">{{ $artist->getTranslation('specialty') }}</p>
                                    @endif
                                </div>
                                @if($artist->price)
                                    <span class="text-sm font-extrabold text-gray-900 dark:text-white whitespace-nowrap">Rp {{ number_format($artist->price, 0, ',', '.') }}</span>
                                @endif
                            </div>

                            @if($artist->getTranslation('bio'))
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6 flex-grow">{{ $artist->getTranslation('bio') }}</p>
                            @else
                                <div class="flex-grow"></div>
                            @endif

                            @if($isBooked)
                                <button type="button" disabled class="site-button site-button--muted w-full px-4 py-2.5 text-sm cursor-not-allowed">
                                    {{ __('Penuh pada Tanggal Ini') }}
                                </button>
                            @else
                                <button
                                    type="button"
                                    @click="selectedArtistId = {{ $artist->id }}; selectedArtistName = @js($artist->name); bookingModal = true"
                                    class="site-button site-button--wine w-full px-4 py-2.5 text-sm">
                                    {{ __('Booking via WhatsApp') }}
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ __('Katalog MakeUP Artis belum tersedia') }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Tambahkan data MakeUP Artis dari panel admin untuk mulai menerima booking.') }}</p>
            </div>
        @endif
    </div>

    <!-- Modal Booking MakeUP Artis -->
    <div x-show="bookingModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div @click.away="bookingModal = false" class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ __('Booking MakeUP Artis') }}: <span x-text="selectedArtistName" class="text-upi-red dark:text-gold-light"></span>
                </h3>
                <button type="button" @click="bookingModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('services.makeup-tari.book') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="makeup_artist_id" :value="selectedArtistId">
                <input type="hidden" name="booking_date" value="{{ $selectedDate }}">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('Tanggal Booking') }}</label>
                    <input type="text" value="{{ \Illuminate\Support\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }}" readonly class="w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('Nama Pemesan') }} *</label>
                    <input type="text" name="customer_name" required class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('Nomor WhatsApp') }} *</label>
                    <input type="text" name="customer_phone" required placeholder="08..." class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('Catatan Acara (Opsional)') }}</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="bookingModal = false" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">{{ __('Batal') }}</button>
                    <button type="submit" class="site-button site-button--wine px-5 py-2 text-sm">{{ __('Kunci Jadwal & Lanjut WA') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
