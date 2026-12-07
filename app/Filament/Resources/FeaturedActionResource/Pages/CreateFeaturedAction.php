<?php

namespace App\Filament\Resources\FeaturedActionResource\Pages;

use App\Filament\Resources\FeaturedActionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFeaturedAction extends CreateRecord
{
    protected static string $resource = FeaturedActionResource::class;
}
