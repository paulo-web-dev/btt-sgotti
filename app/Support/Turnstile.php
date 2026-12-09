<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Verificação do Cloudflare Turnstile (desligada quando não há chave secreta).
 */
class Turnstile
{
    public static function enabled(): bool
    {
        return filled(config('site.turnstile.secret_key')) && filled(config('site.turnstile.site_key'));
    }

    public static function verify(string $token, ?string $ip = null): bool
    {
        if (! self::enabled()) {
            return true;
        }

        try {
            $response = Http::asForm()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('site.turnstile.secret_key'),
                'response' => $token,
                'remoteip' => $ip,
            ]);

            return $response->ok() && $response->json('success') === true;
        } catch (Throwable) {
            return false;
        }
    }
}
