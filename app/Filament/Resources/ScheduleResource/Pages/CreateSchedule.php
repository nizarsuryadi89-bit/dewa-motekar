<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use App\Models\Schedule;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSchedule extends CreateRecord
{
    protected static string $resource = ScheduleResource::class;

    protected ?Schedule $secondSchedule = null;

    protected function handleRecordCreation(array $data): Model
    {
        $firstSchedule = static::getModel()::create($data);

        $hasSecondDay = (bool) ($this->data['has_second_day'] ?? false);
        $secondDay = $this->data['second_day'] ?? null;
        $secondStart = $this->data['second_start_time'] ?? null;
        $secondEnd = $this->data['second_end_time'] ?? null;

        if ($hasSecondDay && filled($secondDay) && filled($secondStart) && filled($secondEnd)) {
            $this->secondSchedule = static::getModel()::create([
                'day' => $secondDay,
                'start_time' => $secondStart,
                'end_time' => $secondEnd,
                'activity' => $data['activity'],
                'activity_en' => $data['activity_en'] ?? null,
                'location' => $data['location'] ?? null,
                'location_en' => $data['location_en'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'user_id' => $data['user_id'] ?? null,
                'employee_id' => $data['employee_id'] ?? null,
            ]);
        }

        return $firstSchedule;
    }

    protected function afterCreate(): void
    {
        if ($this->secondSchedule === null) {
            return;
        }

        $coachIds = $this->record->coaches()->pluck('employees.id')->all();

        if ($coachIds !== []) {
            $this->secondSchedule->coaches()->sync($coachIds);
        }
    }
}
