<?php

namespace App\Filament\Resources\MemberRegistrationResource\Pages;

use App\Filament\Resources\MemberRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMemberRegistration extends EditRecord
{
    protected static string $resource = MemberRegistrationResource::class;

    public function getTitle(): string
    {
        return 'Tinjau Pendaftar';
    }

    public function getSubheading(): ?string
    {
        return $this->record->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('whatsapp')
                ->label('Hubungi WhatsApp')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('success')
                ->visible(fn (): bool => filled($this->record->phone))
                ->url(function (): string {
                    $phone = preg_replace('/[^0-9]/', '', (string) $this->record->phone);

                    if (str_starts_with($phone, '0')) {
                        $phone = '62'.substr($phone, 1);
                    }

                    $message = "Halo {$this->record->name}, kami dari admin Dewa Motekar terkait pendaftaran anggota Anda.";

                    return "https://wa.me/{$phone}?text=".urlencode($message);
                }, shouldOpenInNewTab: true),
            Actions\DeleteAction::make()
                ->label('Hapus'),
        ];
    }
}
