<?php

namespace App\Filament\Resources\Olts;

use App\Filament\Resources\Concerns\AuthorizesNetworkPermission;
use App\Filament\Resources\Olts\Pages\EditOlt;
use App\Filament\Resources\Olts\Pages\ListOlts;
use App\Filament\Resources\Olts\Schemas\OltForm;
use App\Filament\Resources\Olts\Tables\OltsTable;
use App\Models\Olt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OltResource extends Resource
{
    use AuthorizesNetworkPermission;

    protected static string $requiredPermission = 'olts';

    protected static ?string $model = Olt::class;

    protected static ?string $navigationLabel = 'OLT Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'olt_name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

    public static function form(Schema $schema): Schema
    {
        return OltForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OltsTable::configure($table);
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
            'index' => ListOlts::route('/'),
            'edit' => EditOlt::route('/{record}/edit'),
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
