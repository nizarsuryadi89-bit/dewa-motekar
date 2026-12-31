<?php

namespace App\Filament\Resources\ServiceResource\Pages;

use App\Filament\Resources\ServiceResource;
use App\Models\Service;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('syncMenuServices')
                ->label('Muat Layanan Menu')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $defaults = [
                        [
                            'slug' => 'sanggar-tari',
                            'name' => 'Sanggar Tari',
                            'name_en' => 'Dance Studio',
                            'description' => __('messages.dance_service_content', [], 'id'),
                            'description_en' => __('messages.dance_service_content', [], 'en'),
                        ],
                        [
                            'slug' => 'upacara-adat',
                            'name' => 'Upacara Adat',
                            'name_en' => 'Traditional Ceremony',
                            'description' => __('messages.ceremony_service_content', [], 'id'),
                            'description_en' => __('messages.ceremony_service_content', [], 'en'),
                        ],
                        [
                            'slug' => 'siraman',
                            'name' => 'Siraman',
                            'name_en' => 'Siraman Ceremony',
                            'description' => __('messages.siraman_service_content', [], 'id'),
                            'description_en' => __('messages.siraman_service_content', [], 'en'),
                        ],
                        [
                            'slug' => 'sisingaan',
                            'name' => 'Sisingaan',
                            'name_en' => 'Sisingaan Performance',
                            'description' => __('messages.sisingaan_service_content', [], 'id'),
                            'description_en' => __('messages.sisingaan_service_content', [], 'en'),
                        ],
                        [
                            'slug' => 'bintang-tamu',
                            'name' => 'Bintang Tamu / Penyambutan Pejabat',
                            'name_en' => 'Guest Star / VIP Welcome',
                            'description' => __('messages.guest_service_content', [], 'id'),
                            'description_en' => __('messages.guest_service_content', [], 'en'),
                        ],
                        [
                            'slug' => 'makeup-tari',
                            'name' => 'Jasa MakeUP Tari',
                            'name_en' => 'Dance Makeup Service',
                            'description' => __('messages.makeup_service_content', [], 'id'),
                            'description_en' => __('messages.makeup_service_content', [], 'en'),
                        ],
                    ];

                    $added = 0;

                    foreach ($defaults as $item) {
                        if (Service::query()->where('slug', $item['slug'])->exists()) {
                            continue;
                        }

                        Service::query()->create($item + ['is_available' => true]);
                        $added++;
                    }

                    Notification::make()
                        ->title($added > 0 ? "{$added} layanan menu berhasil ditambahkan." : 'Semua layanan menu sudah tersedia.')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
