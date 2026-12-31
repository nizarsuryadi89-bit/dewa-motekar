<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Akun')
                    ->description('Perbarui nama, alamat email, atau kata sandi akun Anda.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        $this->getNameFormComponent()->label('Nama Lengkap'),
                        $this->getEmailFormComponent()->label('Alamat Email'),
                        $this->getPasswordFormComponent()->label('Kata Sandi Baru'),
                        $this->getPasswordConfirmationFormComponent()->label('Konfirmasi Kata Sandi Baru'),
                    ]),
                Section::make('Foto & Portofolio')
                    ->description('Lengkapi foto profil serta riwayat pengalaman Anda.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Foto Profil')
                            ->image()
                            ->directory('users/photos')
                            ->imagePreviewHeight('200')
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120),
                        RichEditor::make('portfolio')
                            ->label('Portofolio & Pengalaman')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'redo',
                                'undo',
                            ]),
                    ]),
            ]);
    }
}
