<?php

namespace App\Filament\Resources\FeaturedActionResource\Pages;

use App\Filament\Resources\FeaturedActionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFeaturedActions extends ListRecords
{
    protected static string $resource = FeaturedActionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
