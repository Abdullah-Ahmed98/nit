<?php

namespace App\Filament\Admin\Resources\Profiles\Pages;

use App\Filament\Admin\Resources\Profiles\ProfileResource;
use App\Models\Profile;
use Filament\Resources\Pages\ListRecords;

class ListProfiles extends ListRecords
{
    protected static string $resource = ProfileResource::class;

    /**
     * The profile is a single record managed from one edit screen, so the
     * list page immediately sends the admin to that form instead.
     */
    public function mount(): void
    {
        $profile = Profile::query()->orderBy('id')->first() ?? Profile::create(['name' => 'Your Name']);

        $this->redirect(ProfileResource::getUrl('edit', ['record' => $profile->getKey()]));
    }
}
