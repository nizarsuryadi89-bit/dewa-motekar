<?php

namespace App\Http\Controllers;

use App\Models\Service;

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

    public function makeupTari()
    {
        return $this->renderServicePage(
            'makeup-tari',
            __('Jasa MakeUP Tari'),
            __('messages.makeup_service_content'),
            'https://picsum.photos/seed/makeup/1200/600',
        );
    }

    private function renderServicePage(string $slug, string $fallbackTitle, string $fallbackContent, string $fallbackImage)
    {
        $service = Service::query()->where('slug', $slug)->first();

        return view('page', [
            'title' => $service?->getTranslation('name') ?: $fallbackTitle,
            'content' => $service?->getTranslation('description') ?: $fallbackContent,
            'image' => $service?->image ?: $fallbackImage,
        ]);
    }
}
