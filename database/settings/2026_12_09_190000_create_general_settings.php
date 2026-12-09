<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Valores iniciais das configurações gerais (dados do briefing do escritório).
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.whatsapp_principal', '5517997190692');
        $this->migrator->add('general.whatsapp_secundario', '5517996329321');
        $this->migrator->add('general.whatsapp_mensagem_padrao', 'Olá! Vim pelo site e gostaria de falar com um advogado.');
        $this->migrator->add('general.telefones', '(17) 99719-0692 e (17) 99632-9321');
        $this->migrator->add('general.email', 'betetesgottiadvogados@gmail.com');
        $this->migrator->add('general.endereco', 'Rua Mato Grosso, nº 333, Centro, Monções/SP');
        $this->migrator->add('general.horario', null);
        $this->migrator->add('general.google_reviews_url', 'https://share.google/IGkWgW05LVoRImSa7');
        $this->migrator->add('general.maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2216.9821675486637!2d-50.09278797969531!3d-20.851697475134163!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9497d5a62cb176db%3A0xd6cad06c47fe7a09!2sBetete%20advocacia!5e0!3m2!1spt-BR!2sbr!4v1712867738078!5m2!1spt-BR!2sbr');
        $this->migrator->add('general.maps_link_url', 'https://www.google.com/maps/search/?api=1&query=Rua+Mato+Grosso+333+Mon%C3%A7%C3%B5es+SP');
        $this->migrator->add('general.oab_sociedade', null);
        $this->migrator->add('general.seo_title_padrao', 'Betete e Sgotti Advogados | Previdenciário e Servidores Públicos – Monções/SP');
        $this->migrator->add('general.seo_description_padrao', 'Escritório de advocacia em Monções/SP especializado em Direito Previdenciário (INSS) e nos direitos dos servidores públicos. Atendimento presencial e online em todo o Brasil.');
        $this->migrator->add('general.ga4_id', null);
        $this->migrator->add('general.reviews_widget_html', null);
    }
};
