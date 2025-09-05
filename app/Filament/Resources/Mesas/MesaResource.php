<?php

namespace App\Filament\Resources\Mesas;

use App\Filament\Resources\Mesas\Pages\CreateMesa;
use App\Filament\Resources\Mesas\Pages\EditMesa;
use App\Filament\Resources\Mesas\Pages\ListMesas;
use App\Filament\Resources\Mesas\Schemas\MesaForm;
use App\Filament\Resources\Mesas\Tables\MesasTable;
use App\Models\Mesa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MesaResource extends Resource
{
    protected static ?string $model = Mesa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'numero';

    public static function form(Schema $schema): Schema
    {
        return MesaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MesasTable::configure($table);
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
            'index' => ListMesas::route('/'),
            'create' => CreateMesa::route('/create'),
            'edit' => EditMesa::route('/{record}/edit'),
        ];
    }
}
