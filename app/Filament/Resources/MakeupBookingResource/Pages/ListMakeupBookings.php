<?php

namespace App\Filament\Resources\MakeupBookingResource\Pages;

use App\Filament\Resources\MakeupBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMakeupBookings extends ListRecords
{
    protected static string $resource = MakeupBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
