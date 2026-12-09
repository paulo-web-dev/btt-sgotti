<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Textos iniciais da página inicial (Anexo A do briefing, literais).
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('home.seo_title', 'Betete e Sgotti Advogados | Previdenciário e Servidores Públicos – Monções/SP');
        $this->migrator->add('home.seo_description', 'Escritório de advocacia em Monções/SP especializado em Direito Previdenciário (INSS) e nos direitos dos servidores públicos. Atendimento presencial e online em todo o Brasil.');

        $this->migrator->add('home.faixa_itens', [
            ['icone' => 'globe-americas', 'texto' => 'Atendimento online em todo o Brasil'],
            ['icone' => 'map-pin', 'texto' => 'Escritório em Monções/SP'],
            ['icone' => 'chat-bubble-left-right', 'texto' => 'Atendimento pelo WhatsApp'],
            ['icone' => 'document-magnifying-glass', 'texto' => 'Análise inicial do seu caso'],
        ]);

        $this->migrator->add('home.apresentacao_titulo', 'Advocacia previdenciária e de servidores públicos');
        $this->migrator->add('home.apresentacao_texto', 'O Betete e Sgotti Advogados atua na defesa de segurados do INSS e de servidores públicos. Acompanhamos cada cliente de perto, do primeiro atendimento até o final do processo, com linguagem clara e informação sobre cada etapa. Atendemos presencialmente em Monções/SP e de forma online em todo o Brasil.');

        $this->migrator->add('home.quem_somos_titulo', 'Quem somos');
        $this->migrator->add('home.quem_somos_texto', "Somos um escritório dedicado a duas áreas do Direito: o Direito Previdenciário e o Direito dos Servidores Públicos. Essa dedicação nos permite conhecer a fundo as regras do INSS, os regimes próprios de previdência e o estatuto dos servidores.\n\nAcreditamos que cada pessoa tem o direito de entender a sua situação antes de tomar qualquer decisão. Por isso, analisamos documentos com cuidado, explicamos as possibilidades com transparência e mantemos o cliente informado sobre o andamento do seu caso.");

        $this->migrator->add('home.valores', [
            ['icone' => 'chat-bubble-bottom-center-text', 'titulo' => 'Clareza', 'texto' => 'explicamos o seu caso sem “juridiquês”.'],
            ['icone' => 'users', 'titulo' => 'Proximidade', 'texto' => 'atendimento direto com os advogados, presencial ou online.'],
            ['icone' => 'briefcase', 'titulo' => 'Dedicação', 'texto' => 'atuação concentrada em Previdenciário e Servidores Públicos.'],
        ]);

        $this->migrator->add('home.areas_titulo', 'Áreas de Atuação');
        $this->migrator->add('home.areas', [
            [
                'titulo' => 'Direito Previdenciário (INSS)',
                'texto' => 'Orientamos e representamos segurados do INSS em pedidos administrativos, recursos e ações judiciais.',
                'itens' => [
                    'Aposentadorias: por idade, por tempo de contribuição (regras de transição), especial, rural e híbrida',
                    'Benefício por incapacidade (auxílio-doença e aposentadoria por invalidez)',
                    'Auxílio-acidente',
                    'BPC/LOAS para idosos e pessoas com deficiência',
                    'Pensão por morte',
                    'Salário-maternidade',
                    'Revisão de benefícios',
                    'Planejamento de aposentadoria',
                ],
                'botao_label' => 'Conheça os serviços previdenciários',
                'botao_url' => '/outras-aposentadorias-e-beneficios',
            ],
            [
                'titulo' => 'Direito dos Servidores Públicos',
                'texto' => 'Defendemos os direitos de servidores públicos ativos, aposentados e pensionistas, municipais e estaduais.',
                'itens' => [
                    'Revisão de vencimentos e de aposentadoria',
                    'Professores da rede estadual de São Paulo',
                    'Adicionais, gratificações, quinquênios e sexta-parte',
                    'Licença-prêmio e sua conversão em dinheiro na aposentadoria',
                    'Aposentadoria no regime próprio (SPPREV e institutos municipais)',
                    'Abono de permanência',
                    'Processos administrativos e disciplinares',
                ],
                'botao_label' => 'Conheça os direitos dos servidores',
                'botao_url' => '/servidores-publicos',
            ],
        ]);

        $this->migrator->add('home.como_funciona_titulo', 'Como funciona o atendimento');
        $this->migrator->add('home.passos', [
            ['titulo' => 'Contato', 'texto' => 'você fala com a gente pelo WhatsApp, telefone ou no escritório.'],
            ['titulo' => 'Análise de documentos', 'texto' => 'avaliamos o seu caso (CNIS, holerites, carta do INSS, laudos, ato de aposentadoria).'],
            ['titulo' => 'Orientação', 'texto' => 'explicamos com clareza quais são as possibilidades.'],
            ['titulo' => 'Acompanhamento', 'texto' => 'cuidamos do pedido ou do processo e informamos você de cada etapa.'],
        ]);

        $this->migrator->add('home.equipe_titulo', 'Nossa equipe');
        $this->migrator->add('home.avaliacoes_titulo', 'O que nossos clientes escreveram');
        $this->migrator->add('home.avaliacoes_nota', 'Avaliações publicadas pelos próprios clientes no Google, sem edição.');
        $this->migrator->add('home.contato_titulo', 'Fale com a gente');
        $this->migrator->add('home.contato_texto', 'Atendimento presencial em Monções/SP e online para todo o Brasil.');
    }
};
