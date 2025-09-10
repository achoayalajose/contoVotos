<?php

namespace App\Filament\Resources\RecintoAsignados\Pages;

use App\Filament\Resources\RecintoAsignados\RecintoAsignadoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRecintoAsignado extends EditRecord
{
    protected static string $resource = RecintoAsignadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
