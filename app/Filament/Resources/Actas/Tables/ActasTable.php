<?php

namespace App\Filament\Resources\Actas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
              TextColumn::make('recinto.nombre')
                ->searchable(),
              TextColumn::make('mesa.numero'),
              TextColumn::make('total votos'),
              TextColumn::make('votos_validos'),
              TextColumn::make('votos_nulos'),
              TextColumn::make('votos_blancos'),
//              TextColumn::make('votosPartido')
//                ->label('votos por partido')
//                ->formatStateUsing(function($record){
//                  return $record->votosPartido
//                    ->map(fn ($votoPartido) => $votoPartido->partido->nombre_partido . ':' . $votoPartido->votos)
//                    ->join(', ');
//                })
//                ->wrap(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
