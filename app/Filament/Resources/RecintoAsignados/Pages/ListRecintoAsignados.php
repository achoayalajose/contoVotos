<?php

namespace App\Filament\Resources\RecintoAsignados\Pages;

use App\Filament\Resources\RecintoAsignados\RecintoAsignadoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRecintoAsignados extends ListRecords
{
    protected static string $resource = RecintoAsignadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
