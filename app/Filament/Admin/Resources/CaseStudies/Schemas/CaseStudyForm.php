<?php

namespace App\Filament\Admin\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CaseStudyForm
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
                    ->helperText('Used in the page URL. Leave blank to generate it from the title.'),
                TextInput::make('subtitle')
                    ->maxLength(255),
                Select::make('category_id')
                    ->label('Category')
                    ->relationship(
                        'category',
                        'name',
                        modifyQueryUsing: fn ($query) => $query->orderBy('sort_order')->orderBy('name'),
                    )
                    ->searchable()
                    ->preload()
                    ->placeholder('No category')
                    ->helperText('Used by the filter bar on the Case Studies page.'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers are shown first.'),
                Toggle::make('is_published')
                    ->default(true),
                Textarea::make('excerpt')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('cover_image')
                    ->label('Featured image (card + hero)')
                    ->image()
                    ->disk('images')
                    ->imageEditor()
                    ->helperText('Shown on the homepage and Case Studies cards.')
                    ->columnSpanFull(),
                Repeater::make('images')
                    ->relationship('images')
                    ->label('Lead images (hero gallery)')
                    ->helperText('The images shown as the lead media above the case study content. The first image is the featured lead image; it becomes a carousel as soon as more than one image is added.')
                    ->defaultItems(0)
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->addActionLabel('Add image')
                    ->schema([
                        FileUpload::make('file')
                            ->label('Image')
                            ->image()
                            ->imageEditor()
                            ->disk('images')
                            ->directory('case-studies')
                            ->maxSize(10240)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('caption')
                            ->maxLength(255)
                            ->placeholder('Optional caption / alt text'),
                        Toggle::make('is_primary')
                            ->label('Featured image'),
                    ])
                    ->columnSpanFull(),
                Repeater::make('imageSections')
                    ->relationship('imageSections')
                    ->label('Image sections — carousels inside the content')
                    ->helperText('Each section becomes its own carousel at a position of your choice within the case study. One image renders as a plain picture; two or more become a swipeable carousel with arrows. Reorder the sections to control the flow.')
                    ->defaultItems(0)
                    ->reorderable()
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->collapsed()
                    ->itemLabel(fn ($state): ?string => trim((string) ($state['heading'] ?? '')) !== '' ? $state['heading'] : 'Image section')
                    ->schema([
                        TextInput::make('heading')
                            ->label('Heading (optional)')
                            ->maxLength(255),
                        Select::make('position')
                            ->label('Position')
                            ->options([
                                'full' => 'Full width',
                                'left' => 'Left — image left, text right',
                                'right' => 'Right — image right, text left',
                            ])
                            ->default('full')
                            ->required(),
                        Textarea::make('description')
                            ->label('Text beside the carousel (optional)')
                            ->rows(2),
                        Repeater::make('images')
                            ->relationship('images')
                            ->label('Images in this section')
                            ->defaultItems(0)
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->addActionLabel('Add image')
                            ->schema([
                                FileUpload::make('file')
                                    ->label('Image')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('images')
                                    ->directory('case-studies')
                                    ->maxSize(10240)
                                    ->required(),
                                TextInput::make('caption')
                                    ->maxLength(255)
                                    ->placeholder('Optional caption / alt text'),
                            ]),
                    ])
                    ->columnSpanFull(),
                RichEditor::make('body')
                    ->label('Content')
                    ->helperText('The main narrative of the case study. Image sections appear beneath this text.')
                    ->columnSpanFull(),
            ]);
    }
}