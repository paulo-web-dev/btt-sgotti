<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Corrige o WhatsApp (passa a ser um número só) e o link do Google Meu Negócio.
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->update('general.whatsapp_principal', fn (): string => '5517996160692');
        $this->migrator->update('general.whatsapp_secundario', fn (): ?string => null);
        $this->migrator->update('general.telefones', fn (): string => '(17) 99616-0692');
        $this->migrator->update('general.google_reviews_url', fn (): string => 'https://share.google/3dIbvXBJCDREqfusW');
    }
};
