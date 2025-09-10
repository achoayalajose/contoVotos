<?php

namespace App\Filament\Resources\RecintoAsignados;

use App\Filament\Resources\RecintoAsignados\Pages\CreateRecintoAsignado;
use App\Filament\Resources\RecintoAsignados\Pages\EditRecintoAsignado;
use App\Filament\Resources\RecintoAsignados\Pages\ListRecintoAsignados;
use App\Filament\Resources\RecintoAsignados\Pages\ViewRecintoAsignado;
use App\Filament\Resources\RecintoAsignados\Schemas\RecintoAsignadoForm;
use App\Filament\Resources\RecintoAsignados\Schemas\RecintoAsignadoInfolist;
use App\Filament\Resources\RecintoAsignados\Tables\RecintoAsignadosTable;
use App\Models\RecintoAsignado;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RecintoAsignadoResource extends Resource
{
    protected static ?string $model = RecintoAsignado::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BugAnt;

    public static function form(Schema $schema): Schema
    {
        return RecintoAsignadoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RecintoAsignadoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RecintoAsignadosTable::configure($table);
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
            'index' => ListRecintoAsignados::route('/'),
            'create' => CreateRecintoAsignado::route('/create'),
            'view' => ViewRecintoAsignado::route('/{record}'),
            'edit' => EditRecintoAsignado::route('/{record}/edit'),
        ];
    }
}
