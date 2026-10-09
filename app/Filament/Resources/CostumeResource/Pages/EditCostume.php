<?php

namespace App\Filament\Resources\CostumeResource\Pages;

use App\Filament\Resources\CostumeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCostume extends EditRecord
{
    protected static string $resource = CostumeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
