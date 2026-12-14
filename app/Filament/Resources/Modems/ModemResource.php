<?php

namespace App\Filament\Resources\Modems;

use App\Filament\Resources\Concerns\AuthorizesNetworkPermission;
use App\Filament\Resources\Modems\Pages\CreateModem;
use App\Filament\Resources\Modems\Pages\EditModem;
use App\Filament\Resources\Modems\Pages\ListArchivedModems;
use App\Filament\Resources\Modems\Pages\ListModems;
use App\Filament\Resources\Modems\Schemas\ModemForm;
use App\Filament\Resources\Modems\Tables\ModemsTable;
use App\Models\Modem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ModemResource extends Resource
{
    use AuthorizesNetworkPermission;

    protected static string $requiredPermission = 'lcps|naps|subscribers';

    protected static ?string $model = Modem::class;

    protected static ?string $navigationLabel = 'Modem Inventory';

    protected static ?int $navigationSort = -1;

    protected static ?string $modelLabel = 'Modem';

    protected static ?string $pluralModelLabel = 'Modems';

    protected static ?string $recordTitleAttribute = 'serial_number';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWifi;

    public static function form(Schema $schema): Schema
    {
        return ModemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ModemsTable::configure($table);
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
            'create' => CreateModem::route('/create'),
            'archive' => ListArchivedModems::route('/archive'),
            'index' => ListModems::route('/'),
            'edit' => EditModem::route('/{record}/edit'),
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
