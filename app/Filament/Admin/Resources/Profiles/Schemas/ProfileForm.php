<?php

namespace App\Filament\Admin\Resources\Profiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('Profile')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('headline')
                            ->label('Detail / title')
                            ->maxLength(255)
                            ->placeholder('e.g. Product Designer & Front-End Developer'),
                        Textarea::make('description')
                            ->rows(4)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->placeholder('you@example.com'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Fieldset::make('Profile image & CV')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Profile image')
                            ->image()
                            ->imageEditor()
                            ->disk('images')
                            ->directory('profile')
                            ->maxSize(10240)
                            ->helperText('Shown on the homepage hero and the profile page. Uploading a new one replaces the old image.'),
                        FileUpload::make('cv')
                            ->label('CV / Resume')
                            ->disk('images')
                            ->directory('cv')
                            ->maxSize(20480)
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->helperText('PDF recommended. Made available as a download from the profile page. Syncs with the CV button on the homepage.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Fieldset::make('Social links')
                    ->schema([
                        TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->helperText('Leave a field blank to hide that social icon from the website.')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://www.linkedin.com/in/...'),
                        TextInput::make('behance_url')
                            ->label('Behance')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://www.behance.net/...'),
                        TextInput::make('dribbble_url')
                            ->label('Dribbble')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://dribbble.com/...'),
                        TextInput::make('whatsapp_url')
                            ->label('WhatsApp')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://wa.me/0000000000'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
