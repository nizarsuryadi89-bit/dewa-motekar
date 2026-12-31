<?php

namespace App\Http\Controllers;

use App\Models\MakeupArtist;
use App\Models\MakeupBooking;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_available', true)->get();

        return view('services', compact('services'));
    }

    public function bintangTamu()
    {
        return $this->renderServicePage(
            'bintang-tamu',
            __('Bintang Tamu / Penyambutan Pejabat'),
            __('messages.guest_service_content'),
            'https://picsum.photos/seed/bintang/1200/600',
        );
    }

    public function upacaraAdat()
    {
        return $this->renderServicePage(
            'upacara-adat',
            __('Upacara Adat'),
            __('messages.ceremony_service_content'),
            'https://picsum.photos/seed/adat/1200/600',
        );
    }

    public function siraman()
    {
        return $this->renderServicePage(
            'siraman',
            __('Siraman'),
            __('messages.siraman_service_content'),
            'https://picsum.photos/seed/siraman/1200/600',
        );
    }

    public function sisingaan()
    {
        return $this->renderServicePage(
            'sisingaan',
            __('Sisingaan'),
            __('messages.sisingaan_service_content'),
            'https://picsum.photos/seed/sisingaan/1200/600',
        );
    }

    public function sanggarTari()
    {
        return $this->renderServicePage(
            'sanggar-tari',
            __('Sanggar Tari'),
            __('messages.dance_service_content'),
            'https://picsum.photos/seed/tari/1200/600',
        );
    }

    public function makeupTari(Request $request)
    {
        $rawDate = (string) $request->query('date', now()->toDateString());

        try {
            $selectedDate = Carbon::parse($rawDate)->toDateString();
        } catch (\Throwable) {
            $selectedDate = now()->toDateString();
        }

        $service = Service::query()->where('slug', 'makeup-tari')->first();
        $artists = MakeupArtist::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $bookedArtistIds = MakeupBooking::query()
            ->whereDate('booking_date', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->pluck('makeup_artist_id')
            ->all();

        $title = $service?->getTranslation('name') ?: __('Jasa MakeUP Tari');
        $description = $service?->getTranslation('description') ?: __('messages.makeup_service_content');

        return view('makeup_catalog', compact('title', 'description', 'artists', 'bookedArtistIds', 'selectedDate'));
    }

    public function bookMakeup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'makeup_artist_id' => 'required|exists:makeup_artists,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bookingDate = Carbon::parse($validated['booking_date'])->toDateString();

        $result = DB::transaction(function () use ($validated, $bookingDate): array {
            $artist = MakeupArtist::query()
                ->whereKey($validated['makeup_artist_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $alreadyBooked = MakeupBooking::query()
                ->where('makeup_artist_id', $artist->id)
                ->whereDate('booking_date', $bookingDate)
                ->where('status', '!=', 'cancelled')
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                return ['conflict' => true, 'artist' => $artist];
            }

            $booking = MakeupBooking::create([
                'makeup_artist_id' => $artist->id,
                'booking_date' => $bookingDate,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'booked',
            ]);

            return ['conflict' => false, 'artist' => $artist, 'booking' => $booking];
        });

        if ($result['conflict']) {
            return redirect()
                ->route('services.makeup-tari', ['date' => $bookingDate])
                ->withErrors(['booking' => __('Maaf, MakeUP Artis ini sudah di-booking pada tanggal tersebut. Silakan pilih tanggal atau MakeUP Artis lain.')])
                ->withInput();
        }

        /** @var MakeupArtist $artist */
        $artist = $result['artist'];
        $setting = Setting::query()->first();
        $rawWa = $artist->whatsapp_number ?: ($setting?->whatsapp_number ?? '6281224632720');
        $waNumber = preg_replace('/[^0-9]/', '', $rawWa);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }

        $formattedDate = Carbon::parse($bookingDate)->locale('id')->translatedFormat('d F Y');
        $waText = "Halo Dewa Motekar, saya ingin konfirmasi booking MakeUP Artis *{$artist->name}* untuk tanggal *{$formattedDate}*.\nNama: {$validated['customer_name']}\nNo. WA: {$validated['customer_phone']}";
        if (! empty($validated['notes'])) {
            $waText .= "\nCatatan: {$validated['notes']}";
        }

        return redirect()
            ->route('services.makeup-tari', ['date' => $bookingDate])
            ->with('booking_success', [
                'artist_name' => $artist->name,
                'booking_date' => $formattedDate,
                'wa_url' => "https://wa.me/{$waNumber}?text=".urlencode($waText),
            ]);
    }

    private function renderServicePage(string $slug, string $fallbackTitle, string $fallbackContent, string $fallbackImage)
    {
        $service = Service::query()->with('items')->where('slug', $slug)->first();

        return view('service_catalog', [
            'title' => $service?->getTranslation('name') ?: $fallbackTitle,
            'content' => $service?->getTranslation('description') ?: $fallbackContent,
            'image' => $service?->image ?: $fallbackImage,
            'items' => $service?->items ?? collect(),
        ]);
    }
}
