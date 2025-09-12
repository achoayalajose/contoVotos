<?php

namespace App\Filament\Resources\RecintoAsignados\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecintoAsignadosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('responsable.name')
                    ->label('Responsable')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recinto.nombre')
                    ->label('Recinto')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('mesa.numero')
                    ->label('Mesa')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recomendaciones')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
