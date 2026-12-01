<?php

namespace App\Filament\Admin\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('role')
                    ->required()
                    ->maxLength(255),
                TextInput::make('company')
                    ->maxLength(255),
                TextInput::make('period')
                    ->maxLength(255)
                    ->placeholder('e.g. Jan 2020 - Present'),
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
