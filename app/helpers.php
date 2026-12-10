<?php

use App\Settings\GeneralSettings;

if (! function_exists('wa')) {
    /**
     * Gera o link do WhatsApp (wa.me) com a mensagem pronta.
     *
     * @param  string|null  $mensagem  Texto pré-preenchido; usa a mensagem padrão das configurações se vazio.
     * @param  string|null  $numero  Número com DDI e DDD; usa o WhatsApp principal das configurações se vazio.
     */
    function wa(?string $mensagem = null, ?string $numero = null): string
    {
        $settings = app(GeneralSettings::class);

        $digits = preg_replace('/\D+/', '', (string) ($numero ?: $settings->whatsapp_principal));
        if ($digits !== '' && ! str_starts_with($digits, '55')) {
            $digits = '55'.$digits;
        }

        $mensagem = trim((string) ($mensagem ?: $settings->whatsapp_mensagem_padrao));

        return 'https://wa.me/'.$digits.($mensagem !== '' ? '?text='.rawurlencode($mensagem) : '');
    }
}

if (! function_exists('formata_telefone')) {
    /**
     * Formata dígitos (com ou sem 55) como "(17) 99616-0692".
     */
    function formata_telefone(?string $numero): string
    {
        $digits = preg_replace('/\D+/', '', (string) $numero);
        if (strlen($digits) > 11 && str_starts_with($digits, '55')) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 11) {
            return sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 5), substr($digits, 7));
        }

        if (strlen($digits) === 10) {
            return sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 4), substr($digits, 6));
        }

        return (string) $numero;
    }
}
