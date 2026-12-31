<?php

namespace App\Filament\Resources\AttendanceResource\RelationManagers;

use App\Models\AttendanceDetail;
use App\Models\MemberRegistration;
use App\Models\Staff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    protected static ?string $title = 'Daftar Hadir Siswa / Nonoman';

    public function updateAttendanceStatus(int $detailId, string $status): void
    {
        if (! in_array($status, ['Hadir', 'Tidak Hadir'], true)) {
            return;
        }

        $detail = $this->getOwnerRecord()->details()->whereKey($detailId)->first();

        if ($detail !== null) {
            $detail->update(['status' => $status]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Not needed for inline editing
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Nama Siswa / Nonoman')
                    ->state(fn (AttendanceDetail $record): string => $record->nonoman?->name ?? $record->memberRegistration?->name ?? '-')
                    ->searchable(query: function ($query, string $search): void {
                        $query->whereHas('nonoman', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('memberRegistration', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                    }),
                Tables\Columns\TextColumn::make('student_class')
                    ->label('Kelas')
                    ->state(fn (AttendanceDetail $record): string => $record->nonoman?->class_name ?: ($record->nonoman?->position ?: ($record->memberRegistration?->class_name ?? '-'))),
                Tables\Columns\ViewColumn::make('status')
                    ->label('Status Kehadiran')
                    ->view('filament.tables.columns.attendance-status-radio'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\Action::make('syncStudents')
                    ->label('Muat Siswa Nonoman')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->action(function (): void {
                        $attendance = $this->getOwnerRecord();
                        $className = trim((string) $attendance->class_name);

                        if ($className === '') {
                            return;
                        }

                        $existingStaffIds = $attendance->details()->whereNotNull('staff_id')->pluck('staff_id')->all();
                        $existingMemberIds = $attendance->details()->whereNotNull('member_registration_id')->pluck('member_registration_id')->all();
                        $seenNames = [];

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

                        $added = 0;

                        foreach ($nonoman as $student) {
                            $seenNames[mb_strtolower(trim($student->name))] = true;
                            if (in_array($student->id, $existingStaffIds, true)) {
                                continue;
                            }

                            AttendanceDetail::create([
                                'attendance_id' => $attendance->id,
                                'staff_id' => $student->id,
                                'status' => 'Hadir',
                            ]);
                            $added++;
                        }

                        $members = MemberRegistration::query()
                            ->where('status', 'Diterima')
                            ->where('class_name', $className)
                            ->get();

                        foreach ($members as $member) {
                            $key = mb_strtolower(trim($member->name));
                            if (isset($seenNames[$key]) || in_array($member->id, $existingMemberIds, true)) {
                                continue;
                            }

                            AttendanceDetail::create([
                                'attendance_id' => $attendance->id,
                                'member_registration_id' => $member->id,
                                'status' => 'Hadir',
                            ]);
                            $added++;
                        }

                        Notification::make()
                            ->title($added > 0 ? "{$added} siswa berhasil dimuat." : 'Daftar siswa sudah lengkap.')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                // 
            ])
            ->bulkActions([
                //
            ]);
    }
}
