<?php

namespace App\Filament\Resources\Actas;

use App\Filament\Resources\Actas\Pages\CreateActa;
use App\Filament\Resources\Actas\Pages\EditActa;
use App\Filament\Resources\Actas\Pages\ListActas;
use App\Filament\Resources\Actas\Schemas\ActaForm;
use App\Filament\Resources\Actas\Tables\ActasTable;
use App\Models\Acta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActaResource extends Resource
{
    protected static ?string $model = Acta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;

    public static function form(Schema $schema): Schema
    {
        return ActaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActasTable::configure($table);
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
            'index' => ListActas::route('/'),
            'create' => CreateActa::route('/create'),
            'edit' => EditActa::route('/{record}/edit'),
        ];
    }


}
