<?php

namespace App\Filament\Admin\Resources\Profiles\Pages;

use App\Filament\Admin\Resources\Profiles\ProfileResource;
use App\Models\Profile;
use Filament\Resources\Pages\EditRecord;

class EditProfile extends EditRecord
{
    protected static string $resource = ProfileResource::class;

    /**
     * The profile is a single row; existing records are reused and a default
     * record is created the first time the page is opened.
     */
    public function mount(int|string $record): void
    {
        $profile = Profile::query()->orderBy('id')->first() ?? Profile::create(['name' => 'Your Name']);

        parent::mount($profile->getKey());
    }

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
