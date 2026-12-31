<?php

namespace App\Filament\Resources\StaffResource\Pages;

use App\Filament\Resources\StaffResource;
use App\Filament\Resources\StaffResource\Widgets\NonomanSummaryWidget;
use App\Models\Staff;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListStaff extends ListRecords
{
    protected static string $resource = StaffResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            NonomanSummaryWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('syncClassAndSchool')
                ->label('Sinkronkan Kelas & Sekolah')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading('Sinkronkan Kelas & Sekolah Nonoman')
                ->modalDescription('Memperbarui kolom Kelas dan Sekolah pada Data Nonoman dari dataset sanggar.')
                ->action(function (): void {
                    $path = database_path('seeders/data/nonoman.json');

                    if (! is_file($path)) {
                        Notification::make()
                            ->title('Dataset nonoman.json tidak ditemukan.')
                            ->danger()
                            ->send();

                        return;
                    }

                    $items = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

                    if (! is_array($items)) {
                        return;
                    }

                    $updated = 0;

                    foreach ($items as $item) {
                        $name = trim((string) ($item['name'] ?? ''));
                        if ($name === '') {
                            continue;
                        }

                        $classGroup = trim((string) ($item['class_group'] ?? ''));
                        $school = trim((string) ($item['school'] ?? ''));

                        $staff = Staff::query()
                            ->where('category', 'sanggar')
                            ->where('name', $name)
                            ->first();

                        if ($staff === null) {
                            continue;
                        }

                        $changes = [];
                        if ($classGroup !== '' && $staff->class_name !== $classGroup) {
                            $changes['class_name'] = $classGroup;
                        }
                        if ($school !== '' && $staff->school !== $school) {
                            $changes['school'] = $school;
                        }

                        if ($changes !== []) {
                            $staff->update($changes);
                            $updated++;
                        }
                    }

                    Notification::make()
                        ->title($updated > 0 ? "{$updated} data nonoman berhasil diperbarui." : 'Semua data kelas & sekolah sudah sinkron.')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
