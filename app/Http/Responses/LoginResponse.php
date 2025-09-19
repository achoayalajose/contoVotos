<?php
namespace App\Http\Responses;

use App\Filament\Resources\Actas\ActaResource;
use App\Models\Acta;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;


class LoginResponse implements LoginResponseContract {
  public function toResponse($request) : RedirectResponse|Redirector {
    $user = $request->user();
    if($user->roles->first()->rol === 'tecnico'){
      $recinto_asignado = $user->recintoAsignados->first();

      if(!$recinto_asignado){
        return redirect()->to(ActaResource::getUrl('create'));
      }

      $acta = Acta::where('recinto_id', $recinto_asignado->recinto_id)
                    ->where('mesa_id', $recinto_asignado->mesa_id)
                    ->first();

      return $acta
        ? redirect()->to(ActaResource::getUrl('edit', ['record'=> $acta->id]))
        : redirect()->to(ActaResource::getUrl('create'));

    }

    return redirect()->to(Filament::getPanel('admin')->getUrl());
  }
}
