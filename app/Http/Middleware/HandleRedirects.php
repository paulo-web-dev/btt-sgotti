<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Aplica os redirecionamentos cadastrados no painel (tabela redirects, em cache)
 * antes de o roteamento devolver 404.
 */
class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        try {
            $map = Redirect::map();
        } catch (Throwable) {
            // Banco indisponível (ex.: antes das migrations): segue sem redirecionar.
            return $next($request);
        }

        $path = Redirect::normalizePath($request->getPathInfo());

        if (! isset($map[$path])) {
            return $next($request);
        }

        [$id, $to, $status] = $map[$path];

        Redirect::whereKey($id)->increment('hits');

        return redirect($to, in_array($status, [301, 302, 307, 308], true) ? $status : 301);
    }
}
