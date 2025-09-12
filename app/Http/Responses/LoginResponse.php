<?php
namespace App\Http\Responses;

use App\Filament\Resources\Actas\ActaResource;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;


class LoginResponse implements LoginResponseContract {
  public function toResponse($request) : RedirectResponse|Redirector {
    $user = $request->user();
    if($user->roles->first()->rol === 'tecnico'){
      return redirect()->to(ActaResource::getUrl('create'));
    }

    return redirect()->intended();
  }
}
