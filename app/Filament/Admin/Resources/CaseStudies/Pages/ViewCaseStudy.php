<?php

namespace App\Filament\Admin\Resources\CaseStudies\Pages;

use App\Filament\Admin\Resources\CaseStudies\CaseStudyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCaseStudy extends ViewRecord
{
    protected static string $resource = CaseStudyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
