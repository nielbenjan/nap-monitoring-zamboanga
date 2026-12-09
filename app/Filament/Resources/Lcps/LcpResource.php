<?php

namespace App\Filament\Resources\Lcps;

use App\Filament\Resources\Concerns\AuthorizesNetworkPermission;
use App\Filament\Resources\Lcps\Pages\EditLcp;
use App\Filament\Resources\Lcps\Pages\ListLcps;
use App\Filament\Resources\Lcps\Schemas\LcpForm;
use App\Filament\Resources\Lcps\Tables\LcpsTable;
use App\Models\Lcp;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LcpResource extends Resource
{
    use AuthorizesNetworkPermission;

    protected static string $requiredPermission = 'lcps';

    protected static ?string $model = Lcp::class;

    protected static ?string $navigationLabel = 'LCP Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'LCP';

    protected static ?string $pluralModelLabel = 'LCPs';

    protected static ?string $recordTitleAttribute = 'lcp_name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    public static function form(Schema $schema): Schema
    {
        return LcpForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LcpsTable::configure($table);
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
            'index' => ListLcps::route('/'),
            'edit' => EditLcp::route('/{record}/edit'),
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
