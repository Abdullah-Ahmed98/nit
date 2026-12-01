<?php

namespace App\Filament\Admin\Resources\CaseCategories\Pages;

use App\Filament\Admin\Resources\CaseCategories\CaseCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCaseCategory extends CreateRecord
{
    protected static string $resource = CaseCategoryResource::class;
}
