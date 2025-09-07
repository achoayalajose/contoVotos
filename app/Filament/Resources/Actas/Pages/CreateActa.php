<?php

namespace App\Filament\Resources\Actas\Pages;

use App\Filament\Resources\Actas\ActaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActa extends CreateRecord
{
  protected static string $resource = ActaResource::class;

  protected function afterCreate() :void {
    $formState = $this->form->getState();
    foreach($formState['votosPartido'] as $partidoId => $voto) {
      $this->record->votosPartido()->create([
        'partido_id' => $partidoId,
        'votos' => $voto
      ]);
    }
  }
}
