<?php

namespace App\Filament\Resources\QuickServices;

use App\Filament\Resources\QuickServices\Pages\CreateQuickService;
use App\Filament\Resources\QuickServices\Pages\EditQuickService;
use App\Filament\Resources\QuickServices\Pages\ListQuickServices;
use App\Filament\Resources\QuickServices\Schemas\QuickServiceForm;
use App\Filament\Resources\QuickServices\Tables\QuickServicesTable;
use App\Models\QuickService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QuickServiceResource extends Resource
{
    protected static ?string $model = QuickService::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Edit Layanan';

    protected static ?string $pluralLabel = 'Layanan Pintas';

    protected static ?string $modelLabel = 'Layanan';

    protected static ?string $recordTitleAttribute = 'title';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return QuickServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuickServicesTable::configure($table);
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
            'index' => ListQuickServices::route('/'),
            'create' => CreateQuickService::route('/create'),
            'edit' => EditQuickService::route('/{record}/edit'),
        ];
    }
}
