<?php

namespace App\Filament\Resources\Mesas\Schemas;

use App\Models\Departamento;
use App\Models\Recinto;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MesaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('numero')
                    ->required()
                    ->numeric(),

                //seleccionar departamento
                Select::make('departamento_id')
                  ->label('Departamento')
                  ->options(Departamento::all()->pluck('departamento', 'id'))
                  ->reactive()
                  ->required(),

                //seleccionar recinto segun departamento
                Select::make('recinto_id')
                  ->label('Recinto')
                  ->options(function ($get){
                    $departamentoId = $get('departamento_id');
                    if(!$departamentoId) return [];
                    return Recinto::where('departamento_id', $departamentoId)
                      ->pluck('nombre', 'id');
                  })
                  ->required(),

                Textarea::make('datos_extra')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
