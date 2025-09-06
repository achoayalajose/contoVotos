<?php

namespace App\Filament\Resources\Mesas\Tables;

use App\Models\Departamento;
use App\Models\Recinto;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select as FormSelect;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MesasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recinto.nombre')
                    ->label('Recinto')
                    ->numeric()
                    ->sortable(),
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
              Filter::make('departamento_recinto')
                ->form([
                  FormSelect::make('departamento_id')
                    ->label('Departamento')
                    ->options(fn() => Departamento::pluck('departamento', 'id')->toArray())
                    ->reactive(),

                  FormSelect::make('recinto_id')
                    ->label('Recinto')
                    ->options(fn($get) => $get('departamento_id')
                      ? Recinto::where('departamento_id', $get('departamento_id'))->pluck('nombre', 'id')->toArray()
                      : Recinto::pluck('nombre', 'id')->toArray())
                    ->reactive(),
                ])
                ->query(function ($query, array $data) {
                  if (!empty($data['departamento_id'])) {
                    $query->whereHas('recinto', fn($q) => $q->where('departamento_id', $data['departamento_id']));
                  }
                  if (!empty($data['recinto_id'])) {
                    $query->where('recinto_id', $data['recinto_id']);
                  }
                })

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
