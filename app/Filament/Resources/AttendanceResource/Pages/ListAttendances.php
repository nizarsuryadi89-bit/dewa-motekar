<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use Database\Seeders\AttendanceSeeder;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('importDataset')
                ->label('Impor Absensi Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                ->requiresConfirmation()
                ->modalHeading('Impor Data Kehadiran Sanggar')
                ->modalDescription('Mengimpor seluruh sesi & status kehadiran (Hadir / Tidak Hadir) dari dataset Daftar_Hadir_Sanggar.xlsx tanpa menduplikasi data yang sudah ada.')
                ->action(function (): void {
                    $result = AttendanceSeeder::importFromDataset(auth()->id());

                    Notification::make()
                        ->title("Impor selesai: {$result['sessions']} sesi baru & {$result['details']} baris kehadiran.")
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
