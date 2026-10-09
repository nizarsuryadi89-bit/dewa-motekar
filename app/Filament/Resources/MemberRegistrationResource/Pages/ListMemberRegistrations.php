<?php

namespace App\Filament\Resources\MemberRegistrationResource\Pages;

use App\Filament\Resources\MemberRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMemberRegistrations extends ListRecords
{
    protected static string $resource = MemberRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
