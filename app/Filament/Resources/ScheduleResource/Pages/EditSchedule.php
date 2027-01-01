<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use App\Models\Schedule;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSchedule extends EditRecord
{
    protected static string $resource = ScheduleResource::class;

    protected ?int $siblingScheduleId = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $sibling = Schedule::query()
            ->where('id', '!=', $this->record->id)
            ->where('activity', $this->record->activity)
            ->orderBy('id')
            ->first();

        if ($sibling !== null) {
            $this->siblingScheduleId = $sibling->id;
            $data['has_second_day'] = true;
            $data['second_day'] = $sibling->day;
            $data['second_start_time'] = $sibling->start_time;
            $data['second_end_time'] = $sibling->end_time;
        } else {
            $data['has_second_day'] = false;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $hasSecondDay = (bool) ($this->data['has_second_day'] ?? false);
        $secondDay = $this->data['second_day'] ?? null;
        $secondStart = $this->data['second_start_time'] ?? null;
        $secondEnd = $this->data['second_end_time'] ?? null;

        $sibling = $this->siblingScheduleId
            ? Schedule::query()->find($this->siblingScheduleId)
            : Schedule::query()
                ->where('id', '!=', $this->record->id)
                ->where('activity', $this->record->activity)
                ->orderBy('id')
                ->first();

        if (! $hasSecondDay) {
            if ($sibling !== null) {
                $sibling->delete();
            }

            return;
        }

        if (blank($secondDay) || blank($secondStart) || blank($secondEnd)) {
            return;
        }

        $payload = [
            'day' => $secondDay,
            'start_time' => $secondStart,
            'end_time' => $secondEnd,
            'activity' => $this->record->activity,
            'activity_en' => $this->record->activity_en,
            'location' => $this->record->location,
            'location_en' => $this->record->location_en,
            'is_active' => $this->record->is_active,
            'user_id' => $this->record->user_id,
            'employee_id' => $this->record->employee_id,
        ];

        if ($sibling !== null) {
            $sibling->update($payload);
        } else {
            $sibling = Schedule::query()->create($payload);
        }

        $coachIds = $this->record->coaches()->pluck('employees.id')->all();
        $sibling->coaches()->sync($coachIds);
    }
}
