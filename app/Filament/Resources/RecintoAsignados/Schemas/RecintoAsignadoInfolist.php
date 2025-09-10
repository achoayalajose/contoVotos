<?php

namespace App\Filament\Resources\RecintoAsignados\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RecintoAsignadoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('responsable_id')
                    ->numeric(),
                TextEntry::make('recinto_id')
                    ->numeric(),
                TextEntry::make('mesa_id')
                    ->numeric(),
                TextEntry::make('recomendaciones'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
