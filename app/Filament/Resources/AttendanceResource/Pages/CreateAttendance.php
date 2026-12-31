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

        $nonoman = Staff::query()
            ->where('category', 'sanggar')
            ->where('class_name', $attendance->class_name)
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
