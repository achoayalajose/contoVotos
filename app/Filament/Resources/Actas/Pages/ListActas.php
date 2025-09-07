<?php

namespace App\Filament\Resources\Actas\Pages;

use App\Filament\Resources\Actas\ActaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActas extends ListRecords
{
    protected static string $resource = ActaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
