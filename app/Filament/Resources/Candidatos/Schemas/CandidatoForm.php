<?php

namespace App\Filament\Resources\Candidatos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CandidatoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              TextInput::make('nombre_partido')
                ->label('Nombre del Partido')
                ->required()
                ->maxLength(255),

              TextInput::make('nombre_candidato')
                ->label('Nombre del Candidato')
                ->required()
                ->maxLength(255),

              TextInput::make('nombre_sub_candidato')
                ->label('Nombre del Subcandidato')
                ->maxLength(255),

              Textarea::make('logo_imagen_base64')
                ->label('Logo (Base64)')
                ->columnSpanFull(),
            ]);
    }
}
