<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * O mapa incorporado passa a apontar para o perfil BETETE SGOTTI ADVOGADOS no Google.
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->update('general.maps_embed_url', fn (): string => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2908.064932452746!2d-50.091333999999996!3d-20.850381100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9497d5d62a52f327%3A0xdd2b34965862e3b!2sBETETE%20SGOTTI%20ADVOGADOS!5e0!3m2!1spt-BR!2sbr!4v1796935389823!5m2!1spt-BR!2sbr');
    }
};
