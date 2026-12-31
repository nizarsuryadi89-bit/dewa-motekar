<?php

namespace App\Filament\Resources\MakeupBookingResource\Pages;

use App\Filament\Resources\MakeupBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMakeupBooking extends EditRecord
{
    protected static string $resource = MakeupBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
