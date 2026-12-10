<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Valores iniciais das configurações gerais (dados do briefing do escritório).
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.whatsapp_principal', '5517996160692');
        $this->migrator->add('general.whatsapp_secundario', null);
        $this->migrator->add('general.whatsapp_mensagem_padrao', 'Olá! Vim pelo site e gostaria de falar com um advogado.');
        $this->migrator->add('general.telefones', '(17) 99616-0692');
        $this->migrator->add('general.email', 'betetesgottiadvogados@gmail.com');
        $this->migrator->add('general.endereco', 'Rua Mato Grosso, nº 333, Centro, Monções/SP');
        $this->migrator->add('general.horario', null);
        $this->migrator->add('general.google_reviews_url', 'https://share.google/3dIbvXBJCDREqfusW');
        $this->migrator->add('general.maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2908.064932452746!2d-50.091333999999996!3d-20.850381100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9497d5d62a52f327%3A0xdd2b34965862e3b!2sBETETE%20SGOTTI%20ADVOGADOS!5e0!3m2!1spt-BR!2sbr!4v1796935389823!5m2!1spt-BR!2sbr');
        $this->migrator->add('general.maps_link_url', 'https://www.google.com/maps/search/?api=1&query=Rua+Mato+Grosso+333+Mon%C3%A7%C3%B5es+SP');
        $this->migrator->add('general.oab_sociedade', null);
        $this->migrator->add('general.seo_title_padrao', 'Betete e Sgotti Advogados | Previdenciário e Servidores Públicos – Monções/SP');
        $this->migrator->add('general.seo_description_padrao', 'Escritório de advocacia em Monções/SP especializado em Direito Previdenciário (INSS) e nos direitos dos servidores públicos. Atendimento presencial e online em todo o Brasil.');
        $this->migrator->add('general.ga4_id', null);
        $this->migrator->add('general.reviews_widget_html', null);
    }
};
