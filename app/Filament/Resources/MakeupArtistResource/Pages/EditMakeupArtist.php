<?php

namespace App\Filament\Resources\MakeupArtistResource\Pages;

use App\Filament\Resources\MakeupArtistResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMakeupArtist extends EditRecord
{
    protected static string $resource = MakeupArtistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
