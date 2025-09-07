<?php

namespace App\Filament\Resources\Actas\Pages;

use App\Filament\Resources\Actas\ActaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActa extends EditRecord
{
  protected static string $resource = ActaResource::class;

  protected function getHeaderActions(): array
  {
      return [
          DeleteAction::make(),
      ];
  }

  protected function mutateFormDataBeforeFill(array $data): array
  {
    $votos = $this->record->votosPartido()->pluck('votos', 'partido_id')->toArray();
    foreach ($votos as $partidoId => $cantidad){
      $data["votosPartido.$partidoId"] = $cantidad;
    }
    return $data;
  }

  protected function afterSave(): void
  {
    $formState = $this->form->getState();
    foreach($formState['votosPartido'] as $partidoId => $voto) {
      $this->record->votosPartido()->updateOrCreate(
        ['partido_id' => $partidoId],
        ['votos' => $voto]
      );
    }
  }
}
