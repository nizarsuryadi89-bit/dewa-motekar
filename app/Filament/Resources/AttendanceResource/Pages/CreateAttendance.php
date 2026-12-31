<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use App\Models\AttendanceDetail;
use App\Models\MemberRegistration;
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

        $members = MemberRegistration::where('division_id', $attendance->division_id)
            ->where('status', 'Diterima')
            ->get();

        foreach ($members as $member) {
            AttendanceDetail::create([
                'attendance_id' => $attendance->id,
                'member_registration_id' => $member->id,
                'status' => 'Hadir',
            ]);
        }
    }
}
