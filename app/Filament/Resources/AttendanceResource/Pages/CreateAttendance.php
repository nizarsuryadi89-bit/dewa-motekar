<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use App\Models\AttendanceDetail;
use App\Models\MemberRegistration;
use App\Models\Staff;
use Filament\Resources\Pages\CreateRecord;

class CreateAttendance extends CreateRecord
{
    protected static string $resource = AttendanceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $attendance = $this->record;
        $seenNames = [];

        $className = trim((string) $attendance->class_name);

        if ($className === '') {
            return;
        }

        $nonoman = Staff::query()
            ->where('category', 'sanggar')
            ->where(function ($query) use ($className): void {
                $like = 'Anggota '.addcslashes($className, '%_\\').'%';

                $query->where('class_name', $className)
                    ->orWhere(function ($fallback) use ($like): void {
                        $fallback->where(function ($empty): void {
                            $empty->whereNull('class_name')->orWhere('class_name', '');
                        })->where('position', 'like', $like);
                    });
            })
            ->orderBy('name')
            ->get();

        foreach ($nonoman as $student) {
            $seenNames[mb_strtolower(trim($student->name))] = true;

            AttendanceDetail::create([
                'attendance_id' => $attendance->id,
                'staff_id' => $student->id,
                'status' => 'Hadir',
            ]);
        }

        $members = MemberRegistration::query()
            ->where('status', 'Diterima')
            ->where('class_name', $attendance->class_name)
            ->get();

        foreach ($members as $member) {
            $key = mb_strtolower(trim($member->name));
            if (isset($seenNames[$key])) {
                continue;
            }

            AttendanceDetail::create([
                'attendance_id' => $attendance->id,
                'member_registration_id' => $member->id,
                'status' => 'Hadir',
            ]);
        }
    }
}
