<?php

namespace App\Filament\Resources\Actas\Schemas;

use App\Models\Candidato;
use App\Models\Mesa;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ActaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              Section::make('ACTA')
                ->schema([
                  Select::make('recinto_id')
                    ->label('Recinto')
                    ->options(fn () => \App\Models\Recinto::pluck('nombre', 'id'))
                    ->reactive()
                    ->placeholder('Seleccione un Recinto')
                    ->default(fn () => Auth::user()->recintoAsignados->first()?->recinto_id)
                    ->disabled(fn () => Auth::user()->hasRole('tecnico'))
                    ->dehydrated()
                    ->searchable()
                    ->required()
                    ->afterStateUpdated(fn ($state, $set) => $set('mesa_id', null)),

                  Select::make('mesa_id')
                    ->label('Mesa')
                    ->options(function ($get){
                      $recintoId = $get('recinto_id');
                      if(!$recintoId) return [];
                      return Mesa::where('recinto_id', $recintoId)->pluck('numero', 'id')->toArray();
                    })
                    ->default(function($get){
                      $user = Auth::user();
                      if($user->hasRole('tecnico')){
                        $recintoAsignado = $user->recintoAsignados?->first();
                        return $recintoAsignado?->mesa_id;
                      }
                      return null;
                    })
                    ->placeholder('Seleccione una Mesa')
                    ->disabled(fn () => Auth::user()->hasRole('tecnico'))
                    ->dehydrated()
                    ->searchable()
                    ->required(),

//                  TextInput::make('mesa_id')
//                    ->label('Mesa')
//                    ->numeric()
//                    ->required()
//                    ->default(function () {
//                      $user = Auth::user();
//                      if($user->hasRole('tecnico')){
//                        $recintoAsignado = $user->recintoAsignados->first();
//                        //numero
//                        return $recintoAsignado?->mesa_id;
//                      }
//                      return null;
//                    })
//                    ->disabled(fn () => Auth::user()->hasRole('tecnico')),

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
