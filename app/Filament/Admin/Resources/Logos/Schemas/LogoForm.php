<?php

namespace App\Filament\Admin\Resources\Logos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LogoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Used as alt text for the logo.'),
                FileUpload::make('image')
                    ->label('Logo image')
                    ->image()
                    ->disk('images')
                    ->directory('logos')
                    ->maxSize(2048)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('url')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://... (optional)'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers are shown first. Use the table drag handle to reorder.'),
                Toggle::make('is_active')
                    ->label('Visible on the website')
                    ->default(true),
            ]);
    }
}
