<?php

namespace App\Http\Middleware;

use App\Filament\Pages\TrocarSenha;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Com senha temporária, o usuário só acessa a tela de troca de senha (e o logout).
 */
class ExigirTrocaDeSenha
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->must_change_password) {
            return $next($request);
        }

        $destino = TrocarSenha::getUrl();
        $livre = $request->is(trim((string) parse_url($destino, PHP_URL_PATH), '/'))
            || $request->routeIs('filament.*.auth.logout')
            || $request->is('livewire*');

        return $livre ? $next($request) : redirect()->to($destino);
    }
}
