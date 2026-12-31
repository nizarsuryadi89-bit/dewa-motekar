<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\Employee;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $employeeId = $this->data['employee_id'] ?? null;

        Employee::query()
            ->where('user_id', $this->record->id)
            ->when($employeeId, fn ($q) => $q->where('id', '!=', $employeeId))
            ->update(['user_id' => null]);

        if ($employeeId) {
            Employee::query()
                ->whereKey($employeeId)
                ->update(['user_id' => $this->record->id]);
        }
    }
}
