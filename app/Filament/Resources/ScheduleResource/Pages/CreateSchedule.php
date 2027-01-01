<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use App\Models\Schedule;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSchedule extends CreateRecord
{
    protected static string $resource = ScheduleResource::class;

    /** @var array<int, Schedule> */
    protected array $extraSchedules = [];

    protected function handleRecordCreation(array $data): Model
    {
        $days = array_values(array_unique((array) ($data['days'] ?? [])));
        unset($data['days']);

        if ($days === []) {
            return static::getModel()::create($data);
        }

        $firstSchedule = static::getModel()::create($data + ['day' => $days[0]]);

        foreach (array_slice($days, 1) as $day) {
            $this->extraSchedules[] = static::getModel()::create($data + ['day' => $day]);
        }

        return $firstSchedule;
    }

    protected function afterCreate(): void
    {
        if ($this->extraSchedules === []) {
            return;
        }

        $coachIds = $this->record->coaches()->pluck('employees.id')->all();

        if ($coachIds === []) {
            return;
        }

        foreach ($this->extraSchedules as $schedule) {
            $schedule->coaches()->sync($coachIds);
        }
    }
}
