<?php

namespace App\Filament\Resources\Actas\Schemas;

use App\Models\Candidato;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              Section::make('ACTA')
                ->schema([
                  TextInput::make('recinto_id')
                    ->label('Recinto')
                    ->numeric()
                    ->required(),

                  TextInput::make('mesa_id')
                    ->label('Mesa')
                    ->numeric()
                    ->required(),

                  TextInput::make('total_votos')
                    ->label('Total Votos')
                    ->numeric()
                    ->required(),

                  TextInput::make('votos_validos')
                    ->label('Votos Validos')
                    ->numeric()
                    ->required(),

                  TextInput::make('votos_nulos')
                    ->label('Votos Nulos')
                    ->default(0)
                    ->numeric()
                    ->required(),

                  TextInput::make('votos_blancos')
                    ->label('Votos Blancos')
                    ->default(0)
                    ->numeric()
                    ->required(),
                ]),
              Section::make('votos por partido')
                ->description('Introduce votos de partido')
                ->schema(
                  Candidato::all()->map(function ($candidato){
                    return TextInput::make("votosPartido.{$candidato->id}")
                      ->label($candidato->nombre_partido)
                      ->numeric()
                      ->default(0)
                      ->required()
                      ->formatStateUsing(function ($state, $record) use ($candidato){
                        if($record){
                          return optional($record->votosPartido
                            ->where('partido_id', $candidato->id)
                            ->first())->votos ?? 0;
                        }
                        return $state;
                      });
                  })->toArray()
                )
            ]);
    }
}
