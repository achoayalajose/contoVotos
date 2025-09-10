<?php

namespace App\Filament\Resources\RecintoAsignados\Pages;

use App\Filament\Resources\RecintoAsignados\RecintoAsignadoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRecintoAsignado extends ViewRecord
{
    protected static string $resource = RecintoAsignadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
