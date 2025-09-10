<?php

namespace App\Filament\Resources\RecintoAsignados\Schemas;

use App\Models\Departamento;
use App\Models\Mesa;
use App\Models\Recinto;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RecintoAsignadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('responsable_id')
                    ->label('Responsable')
                    ->options(User::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('departamento_id')
                    ->label('Departamento')
                    ->options(Departamento::all()->pluck('departamento', 'id'))
                    ->reactive(),

                Select::make('recinto_id')
                    ->label('Recinto')
                    ->options(function($get){
                      $departamentoId = $get('departamento_id');
                      if(!$departamentoId) return [];
                      return Recinto::where('departamento_id', $departamentoId)
                        ->pluck('nombre', 'id');
                    })
                    ->searchable()
                    ->reactive()
                    ->required(),

                Select::make('mesa_id')
                    ->label('Mesa')
                    ->options(function ($get){
                      $recintoId = $get('recinto_id');
                      if(!$recintoId) return [];
                      return Mesa::where('recinto_id', $recintoId)
                        ->pluck('numero', 'id');
                    })
                    ->searchable()
                    ->required(),

                TextInput::make('recomendaciones')
                    ->default('Recoger la copia de Acta'),
            ]);
    }
}
