<?php

namespace App\Filament\Resources\Recintos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RecintoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('numero')
                    ->default(null),
                Textarea::make('datos_extra')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('departamento_id')
                    ->label('Departamento')
                    ->relationship('departamento', 'departamento')
                    ->required(),
            ]);
    }
}
