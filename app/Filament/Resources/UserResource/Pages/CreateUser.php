<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\Employee;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        $employeeId = $this->data['employee_id'] ?? null;

        if ($employeeId) {
            Employee::query()
                ->whereKey($employeeId)
                ->update(['user_id' => $this->record->id]);
        }
    }
}
