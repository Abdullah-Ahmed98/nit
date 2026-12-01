<?php

namespace App\Filament\Admin\Resources\CaseStudies;

use App\Filament\Admin\Resources\CaseStudies\Pages\CreateCaseStudy;
use App\Filament\Admin\Resources\CaseStudies\Pages\EditCaseStudy;
use App\Filament\Admin\Resources\CaseStudies\Pages\ListCaseStudies;
use App\Filament\Admin\Resources\CaseStudies\Pages\ViewCaseStudy;
use App\Filament\Admin\Resources\CaseStudies\Schemas\CaseStudyForm;
use App\Filament\Admin\Resources\CaseStudies\Schemas\CaseStudyInfolist;
use App\Filament\Admin\Resources\CaseStudies\Tables\CaseStudiesTable;
use App\Models\CaseStudy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CaseStudyResource extends Resource
{
    protected static ?string $model = CaseStudy::class;

    protected static ?string $navigationLabel = 'Case Studies';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CaseStudyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CaseStudyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CaseStudiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCaseStudies::route('/'),
            'create' => CreateCaseStudy::route('/create'),
            'view' => ViewCaseStudy::route('/{record}'),
            'edit' => EditCaseStudy::route('/{record}/edit'),
        ];
    }
}
