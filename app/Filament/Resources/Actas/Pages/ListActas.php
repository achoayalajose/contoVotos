<?php

namespace App\Filament\Resources\Actas\Pages;

use App\Filament\Resources\Actas\ActaResource;
use App\Models\Acta;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActas extends ListRecords
{
  public function mount(): void
  {
    parent::mount();
    if(auth()->user()->hasRole('tecnico')){
      $recintoAsignado = auth()->user()->recintoAsignados->first();
      $actaCompletada = Acta::where('recinto_id', $recintoAsignado->recinto_id)
        ->where('mesa_id', $recintoAsignado->mesa_id)
        ->first();
      if($actaCompletada){
        $this->redirect(ActaResource::getUrl('edit', ['record'=>$actaCompletada->id]));
      }else{
        $this->redirect(ActaResource::getUrl('create'));
      }
    }
  }

  protected static string $resource = ActaResource::class;


  protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

}
