<?php

namespace App\Filament\Resources\Naps;

use App\Filament\Resources\Concerns\AuthorizesNetworkPermission;
use App\Filament\Resources\Naps\Pages\EditNap;
use App\Filament\Resources\Naps\Pages\ListNaps;
use App\Filament\Resources\Naps\Schemas\NapForm;
use App\Filament\Resources\Naps\Tables\NapsTable;
use App\Models\Nap;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NapResource extends Resource
{
    use AuthorizesNetworkPermission;

    protected static string $requiredPermission = 'naps';

    protected static ?string $model = Nap::class;

    protected static ?string $navigationLabel = 'NAP Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'NAP';

    protected static ?string $pluralModelLabel = 'NAPs';

    protected static ?string $recordTitleAttribute = 'nap_name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    public static function form(Schema $schema): Schema
    {
        return NapForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NapsTable::configure($table);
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
            'index' => ListNaps::route('/'),
            'edit' => EditNap::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
