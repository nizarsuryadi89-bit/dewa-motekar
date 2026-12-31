<?php

namespace App\Filament\Resources\MakeupArtistResource\Pages;

use App\Filament\Resources\MakeupArtistResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMakeupArtists extends ListRecords
{
    protected static string $resource = MakeupArtistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
