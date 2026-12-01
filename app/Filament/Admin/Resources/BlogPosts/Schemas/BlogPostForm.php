<?php

namespace App\Filament\Admin\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Used in the article URL. Leave blank to generate it from the title.'),
                DateTimePicker::make('published_at')
                    ->seconds(false)
                    ->helperText('Leave blank for a draft date.'),
                Toggle::make('is_published')
                    ->default(true),
                Textarea::make('excerpt')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('cover_image')
                    ->image()
                    ->disk('images')
                    ->imageEditor()
                    ->columnSpanFull(),
                RichEditor::make('body')
                    ->columnSpanFull(),
            ]);
    }
}
