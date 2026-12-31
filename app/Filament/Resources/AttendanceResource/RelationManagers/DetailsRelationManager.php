<?php

namespace App\Filament\Resources\AttendanceResource\RelationManagers;

use App\Models\AttendanceDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    protected static ?string $title = 'Daftar Hadir Siswa / Nonoman';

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
                    ->state(fn (AttendanceDetail $record): string => $record->nonoman?->class_name ?? $record->memberRegistration?->class_name ?? '-'),
                Tables\Columns\SelectColumn::make('status')
                    ->label('Status Kehadiran')
                    ->options([
                        'Hadir' => 'Hadir',
                        'Sakit' => 'Sakit',
                        'Izin' => 'Izin',
                        'Alpa' => 'Alpa',
                    ])
                    ->selectablePlaceholder(false),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                // 
            ])
            ->bulkActions([
                //
            ]);
    }
}
