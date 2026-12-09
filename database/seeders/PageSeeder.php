<?php

namespace Database\Seeders;

use App\Enums\MenuGroup;
use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Páginas internas com o conteúdo do briefing (Anexo A).
 *
 * Textos marcados com review_note foram redigidos a partir do briefing
 * (o briefing pedia "2 ou 3 linhas por item" sem fornecer o texto) e
 * aparecem com aviso no painel para revisão do escritório.
 */
class PageSeeder extends Seeder
{
    /**
     * Ícone (Lucide) de cada card, pelo título.
     *
     * @var array<string, string>
     */
    private const CARD_ICONS = [
        // Servidores
        'Revisão de vencimentos e de aposentadoria' => 'calculator',
        'Professores da rede estadual de São Paulo' => 'graduation-cap',
        'Adicionais, gratificações, quinquênios e sexta-parte' => 'wallet',
        'Licença-prêmio e sua conversão em dinheiro na aposentadoria' => 'clock',
        'Aposentadoria no regime próprio (SPPREV e institutos municipais)' => 'landmark',
        'Abono de permanência' => 'badge-check',
        'Processos administrativos e disciplinares' => 'file-text',
        // Benefício por incapacidade
        'Auxílio por incapacidade temporária' => 'activity',
        'Aposentadoria por incapacidade permanente' => 'shield-check',
        'Auxílio-acidente' => 'bone',
        // Auxílio-acidente
        'Mãos e dedos' => 'hand',
        'Braços, pernas e joelhos' => 'bone',
        'Coluna e ombros' => 'activity',
        'Visão e audição' => 'eye',
        // Aposentadoria híbrida
        'Trabalhou na roça quando jovem' => 'sprout',
        'Tem pouca ou nenhuma contribuição' => 'calculator',
        'Já recebe pensão do marido' => 'heart-handshake',
        'Teve o pedido negado' => 'file-search',
        // Outras aposentadorias
        'Aposentadoria por idade' => 'clock',
        'Aposentadoria por tempo de contribuição (regras de transição)' => 'calculator',
        'Aposentadoria especial' => 'shield-check',
        'Pensão por morte' => 'heart-handshake',
        'Salário-maternidade' => 'users',
        'Revisão de benefícios' => 'file-search',
        'Planejamento de aposentadoria' => 'target',
    ];

    public function run(): void
    {
        foreach ($this->pages() as $sort => $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + ['sort' => $sort + 1, 'is_published' => true]);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function pages(): array
    {
        return [
            $this->professores(),
            $this->servidores(),
            $this->aposentadoriaRural(),
            $this->aposentadoriaHibrida(),
            $this->beneficioIncapacidade(),
            $this->auxilioAcidente(),
            $this->bpcLoas(),
            $this->outras(),
            $this->escritorio(),
            $this->politica(),
        ];
    }

    /**
     * @param  list<string>  $itens
     * @return array{type: string, data: array<string, mixed>}
     */
    private function lista(?string $titulo, array $itens, ?string $intro = null): array
    {
        return ['type' => 'lista', 'data' => ['titulo' => $titulo, 'intro' => $intro, 'itens' => $itens]];
    }

    /**
     * @param  list<string>  $itens
     * @return array{type: string, data: array<string, mixed>}
     */
    private function documentos(string $titulo, array $itens): array
    {
        return ['type' => 'documentos', 'data' => ['titulo' => $titulo, 'intro' => null, 'itens' => $itens]];
    }

    /**
     * @param  list<array{0: string, 1: string|null, 2?: string}>  $itens  [título, texto, ícone opcional]
     * @return array{type: string, data: array<string, mixed>}
     */
    private function cards(?string $titulo, array $itens, ?string $intro = null, ?string $icone = null): array
    {
        return ['type' => 'cards', 'data' => [
            'titulo' => $titulo,
            'intro' => $intro,
            'itens' => array_map(fn (array $item): array => ['titulo' => $item[0], 'texto' => $item[1], 'icone' => $item[2] ?? self::CARD_ICONS[$item[0]] ?? $icone], $itens),
        ]];
    }

    /**
     * @param  list<array{0: string, 1: string}>  $itens  [pergunta, resposta]
     * @return array{type: string, data: array<string, mixed>}
     */
    private function faq(array $itens): array
    {
        return ['type' => 'faq', 'data' => [
            'titulo' => 'Perguntas frequentes',
            'itens' => array_map(fn (array $item): array => ['pergunta' => $item[0], 'resposta' => $item[1]], $itens),
        ]];
    }

    /**
     * @param  list<string>  $cabecalho
     * @param  list<list<string>>  $linhas
     * @return array{type: string, data: array<string, mixed>}
     */
    private function tabela(string $titulo, array $cabecalho, array $linhas, ?string $nota = null): array
    {
        return ['type' => 'tabela', 'data' => [
            'titulo' => $titulo,
            'cabecalho' => $cabecalho,
            'linhas' => array_map(fn (array $celulas): array => ['celulas' => $celulas], $linhas),
            'nota' => $nota,
        ]];
    }

    /**
     * @return array{type: string, data: array<string, mixed>}
     */
    private function destaque(string $texto, ?string $linkLabel = null, ?string $linkUrl = null): array
    {
        return ['type' => 'destaque', 'data' => ['texto' => $texto, 'link_label' => $linkLabel, 'link_url' => $linkUrl]];
    }

    /**
     * @return array{type: string, data: array<string, mixed>}
     */
    private function texto(?string $titulo, string $html): array
    {
        return ['type' => 'texto', 'data' => ['titulo' => $titulo, 'conteudo' => $html]];
    }

    /**
     * @return array<string, mixed>
     */
    private function professores(): array
    {
        return [
            'slug' => 'professores-estaduais-sp',
            'illustration' => 'livro',
            'menu_group' => MenuGroup::Servidores,
            'menu_label' => 'Professores Estaduais de SP',
            'eyebrow' => 'Servidores Públicos · Magistério Estadual',
            'title' => 'Direitos dos Professores da Rede Estadual de São Paulo',
            'intro' => 'Professores ativos, aposentados e pensionistas da rede estadual paulista podem ter diferenças a receber no salário ou na aposentadoria. Muitas vezes o erro está no cálculo de adicionais, na base usada para os quinquênios e a sexta-parte ou nas regras aplicadas na aposentadoria. Analisamos o seu caso e explicamos, com clareza, se há algo a revisar.',
            'blocks' => [
                $this->lista('Quem pode ter direito', [
                    'Professores efetivos em atividade (PEB I e PEB II)',
                    'Professores aposentados pela SPPREV',
                    'Pensionistas de professores',
                    'Professores que estão perto de se aposentar e querem conferir as regras',
                ]),
                $this->cards('Situações que analisamos', [
                    ['Revisão salarial', 'Cálculo de quinquênios e sexta-parte, incorporação de gratificações e adicionais.', 'wallet'],
                    ['Revisão de aposentadoria', 'Paridade, integralidade e regras de transição.', 'calculator'],
                    ['Licença-prêmio', 'Licença-prêmio não usufruída, convertida em dinheiro na aposentadoria.', 'clock'],
                    ['Abono de permanência', null, 'badge-check'],
                    ['Descontos previdenciários', 'Descontos previdenciários sobre a aposentadoria.', 'file-text'],
                ]),
                $this->documentos('Documentos para a análise', [
                    'Holerites recentes (e, se possível, antigos)',
                    'Ato de aposentadoria publicado no Diário Oficial',
                    'Certidão de tempo de serviço/contribuição',
                    'RG e CPF',
                ]),
                $this->faq([
                    ['Já sou aposentado(a). Ainda posso pedir revisão?', 'Depende do caso e dos prazos; analisamos o seu ato de aposentadoria e os holerites.'],
                    ['Preciso ir até o escritório?', 'Não; o atendimento pode ser todo online.'],
                    ['Corro algum risco ao pedir a análise?', 'A análise serve para você entender a sua situação antes de decidir qualquer coisa.'],
                ]),
            ],
            'cta_label' => 'Quero que analisem o meu caso',
            'whatsapp_message' => 'Olá! Sou professor(a) da rede estadual de SP e gostaria de saber sobre revisão salarial/aposentadoria.',
            'seo_title' => 'Professores da Rede Estadual de SP: revisão salarial e de aposentadoria',
            'seo_description' => 'Professores ativos, aposentados e pensionistas da rede estadual paulista: análise de quinquênios, sexta-parte, licença-prêmio e aposentadoria pela SPPREV.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function servidores(): array
    {
        return [
            'slug' => 'servidores-publicos',
            'menu_group' => MenuGroup::Servidores,
            'menu_label' => 'Direitos dos Servidores',
            'eyebrow' => 'Servidores Públicos',
            'title' => 'Direitos dos Servidores Públicos',
            'intro' => 'Servidores públicos municipais e estaduais, ativos ou aposentados, têm direitos previstos em estatutos e leis próprias que nem sempre são respeitados. Atuamos na via administrativa e judicial para revisar vencimentos, adicionais e aposentadorias.',
            'blocks' => [
                $this->cards('Em que podemos ajudar', [
                    ['Revisão de vencimentos e de aposentadoria', 'Conferência do cálculo do salário e dos proventos de aposentadoria, verificando se adicionais, reajustes e regras aplicadas estão de acordo com a lei e o estatuto do servidor.'],
                    ['Professores da rede estadual de São Paulo', 'Análise de holerites e do ato de aposentadoria de professores ativos, aposentados e pensionistas da rede estadual paulista.'],
                    ['Adicionais, gratificações, quinquênios e sexta-parte', 'Verificação da base de cálculo e do pagamento de adicionais por tempo de serviço, gratificações e sexta-parte previstos no estatuto.'],
                    ['Licença-prêmio e sua conversão em dinheiro na aposentadoria', 'Orientação sobre a licença-prêmio não usufruída e a possibilidade de recebê-la em dinheiro quando o servidor se aposenta.'],
                    ['Aposentadoria no regime próprio (SPPREV e institutos municipais)', 'Análise das regras de aposentadoria do regime próprio, incluindo paridade, integralidade e regras de transição.'],
                    ['Abono de permanência', 'Orientação ao servidor que já cumpriu os requisitos para se aposentar e continua trabalhando.'],
                    ['Processos administrativos e disciplinares', 'Acompanhamento do servidor em sindicâncias e processos administrativos disciplinares.'],
                ]),
                $this->destaque('É professor(a) da rede estadual de São Paulo? Veja a página com as situações que analisamos e os documentos necessários.', 'Direitos dos Professores da Rede Estadual de SP', '/professores-estaduais-sp'),
            ],
            'cta_label' => 'Sou servidor(a) e quero orientação',
            'whatsapp_message' => 'Olá! Sou servidor(a) público(a) e gostaria de orientação.',
            'seo_title' => 'Direitos dos Servidores Públicos',
            'seo_description' => 'Servidores públicos municipais e estaduais, ativos ou aposentados: revisão de vencimentos, adicionais, licença-prêmio, abono de permanência e aposentadoria no regime próprio.',
            'review_note' => 'As explicações de 2 ou 3 linhas de cada item foram redigidas pela equipe técnica a partir da lista do briefing. Revisar pelo escritório. A mensagem pronta do WhatsApp também não constava do briefing.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function aposentadoriaRural(): array
    {
        return [
            'slug' => 'aposentadoria-rural',
            'illustration' => 'sol-trigo',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'Aposentadoria Rural',
            'eyebrow' => 'Direito Previdenciário · INSS',
            'title' => 'Aposentadoria Rural: quem trabalhou no campo pode se aposentar mais cedo',
            'intro' => 'O trabalhador e a trabalhadora rural podem se aposentar com 5 anos a menos que o trabalhador urbano. Para isso, é preciso comprovar o trabalho no campo. Ajudamos você a reunir os documentos certos e a fazer o pedido no INSS, inclusive com recurso ou ação judicial quando o benefício é negado.',
            'blocks' => [
                $this->tabela('Requisitos principais', ['Quem', 'Idade mínima', 'Tempo de atividade rural'], [
                    ['Homem', '60 anos', '15 anos'],
                    ['Mulher', '55 anos', '15 anos'],
                ]),
                $this->destaque('Também existe a aposentadoria híbrida, que soma o tempo rural ao tempo urbano, para quem trabalhou nas duas situações.', 'Entenda a aposentadoria híbrida', '/aposentadoria-hibrida'),
                $this->lista('Quem pode ter direito', [
                    'Pequeno produtor em regime de economia familiar',
                    'Boia-fria/diarista',
                    'Meeiro',
                    'Parceiro',
                    'Arrendatário',
                    'Pescador artesanal',
                    'Seus familiares que trabalham juntos',
                ]),
                $this->documentos('Documentos que ajudam a comprovar', [
                    'Bloco de notas de produtor rural',
                    'Contratos de arrendamento ou parceria',
                    'ITR e CCIR',
                    'Declaração do sindicato rural',
                    'Certidões (casamento, nascimento dos filhos) com profissão de lavrador',
                    'Ficha de matrícula escolar dos filhos em escola rural',
                    'Carteira de trabalho com registro rural',
                ]),
                $this->faq([
                    ['Não tenho todos os documentos. Ainda assim posso pedir?', 'Muitas vezes sim; existem outros meios de prova, inclusive testemunhas no processo judicial.'],
                    ['Meu pedido foi negado. E agora?', 'É possível recorrer no INSS ou entrar com ação na Justiça Federal.'],
                ]),
            ],
            'cta_label' => 'Falar sobre aposentadoria rural',
            'whatsapp_message' => 'Olá! Gostaria de informações sobre aposentadoria rural.',
            'seo_title' => 'Aposentadoria Rural: requisitos e documentos',
            'seo_description' => 'Trabalhador e trabalhadora rural podem se aposentar com 5 anos a menos. Veja requisitos, quem tem direito e documentos que ajudam a comprovar o trabalho no campo.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function aposentadoriaHibrida(): array
    {
        return [
            'slug' => 'aposentadoria-hibrida',
            'illustration' => 'trigo-predio',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'Aposentadoria Híbrida',
            'eyebrow' => 'Direito Previdenciário · Mulher do Campo',
            'title' => 'Aposentadoria Híbrida: o tempo na roça conta para a sua aposentadoria',
            'intro' => 'Muitas mulheres trabalharam na roça na juventude, com os pais ou com o marido, e depois foram para a cidade, cuidaram da casa ou trabalharam pouco tempo com carteira assinada. A aposentadoria híbrida permite somar o tempo de trabalho rural, mesmo sem contribuição, ao tempo de contribuição urbana, para alcançar o mínimo exigido pelo INSS.',
            'blocks' => [
                $this->tabela('Requisitos principais', ['Quem', 'Idade mínima', 'Tempo total (rural + urbano)'], [
                    ['Mulher', '62 anos', '15 anos'],
                    ['Homem', '65 anos', '15 anos'],
                ], 'O tempo de roça pode ser de qualquer época da vida, mesmo muito antigo, e não precisa ter contribuição. A pessoa também não precisa estar trabalhando na roça quando fizer o pedido.'),
                $this->cards('Situações comuns', [
                    ['Trabalhou na roça quando jovem', 'Com os pais, com o marido ou como boia-fria, e depois mudou para a cidade.'],
                    ['Tem pouca ou nenhuma contribuição', 'O tempo de roça pode completar o que falta para chegar aos 15 anos.'],
                    ['Já recebe pensão do marido', 'Receber pensão por morte não impede a aposentadoria híbrida.'],
                    ['Teve o pedido negado', 'É possível recorrer no INSS ou entrar com ação na Justiça Federal.'],
                ]),
                $this->lista('Quem recebe pensão também pode se aposentar', [
                    'A pensão por morte e a aposentadoria podem ser recebidas ao mesmo tempo',
                    'Pelas regras da Reforma da Previdência, o benefício de menor valor sofre uma redução proporcional, mas continua sendo pago',
                    'Fazemos a conta para mostrar quanto você passaria a receber no total',
                ]),
                $this->documentos('Documentos que ajudam a comprovar o tempo na roça', [
                    'Certidão de casamento com a profissão de lavrador(a)',
                    'Certidões de nascimento dos filhos e documentos de escola rural',
                    'Documentos da terra da família (ITR, CCIR, escritura, contrato de arrendamento ou parceria)',
                    'Notas de produtor rural e declaração do sindicato rural',
                    'Carteira de trabalho, extrato do CNIS e carta de concessão da pensão, se tiver',
                ]),
                $this->faq([
                    ['Nunca contribuí para o INSS. Mesmo assim posso pedir?', 'Depende de quanto tempo de roça pode ser comprovado. Analisamos os seus documentos e explicamos as possibilidades.'],
                    ['Recebo pensão do meu marido. Vou perder a pensão?', 'Não. Você pode receber a pensão e a aposentadoria juntas, com a redução prevista pela Reforma em um dos benefícios.'],
                    ['Trabalhei na roça há mais de 30 anos. Esse tempo ainda vale?', 'Sim. O tempo rural antigo pode ser somado, mesmo que você não trabalhe mais no campo.'],
                ]),
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => 'Olá! Trabalhei na roça e gostaria de saber sobre a aposentadoria híbrida.',
            'seo_title' => 'Aposentadoria Híbrida: o tempo na roça conta',
            'seo_description' => 'A aposentadoria híbrida soma o tempo de trabalho rural, mesmo sem contribuição, ao tempo urbano. Veja requisitos, situações comuns e documentos.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function beneficioIncapacidade(): array
    {
        return [
            'slug' => 'beneficio-por-incapacidade',
            'illustration' => 'prancheta',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'Benefício por Incapacidade',
            'eyebrow' => 'Direito Previdenciário · INSS',
            'title' => 'Benefício por Incapacidade: auxílio-doença e aposentadoria por invalidez',
            'intro' => 'Quem não consegue trabalhar por causa de doença ou acidente pode ter direito a um benefício do INSS. Hoje eles se chamam auxílio por incapacidade temporária (antigo auxílio-doença) e aposentadoria por incapacidade permanente (antiga aposentadoria por invalidez). Atuamos quando o benefício é negado, cortado após perícia ou concedido por prazo menor que o necessário.',
            'blocks' => [
                $this->cards('Tipos de benefício', [
                    ['Auxílio por incapacidade temporária', 'Para quem fica afastado por mais de 15 dias.'],
                    ['Aposentadoria por incapacidade permanente', 'Quando não há possibilidade de voltar a trabalhar.'],
                    ['Auxílio-acidente', 'Indenização para quem fica com sequela que reduz a capacidade de trabalho.'],
                ]),
                $this->lista('Requisitos em geral', [
                    'Qualidade de segurado',
                    'Carência de 12 contribuições (dispensada em acidentes e em doenças graves previstas em lei)',
                    'Incapacidade comprovada em perícia',
                ]),
                $this->documentos('Documentos importantes', [
                    'Laudos e atestados com CID',
                    'Exames',
                    'Receitas',
                    'Relatórios médicos atualizados',
                    'Carta de indeferimento ou de cessação do INSS',
                    'Carteira de trabalho',
                    'Extrato do CNIS',
                ]),
                $this->faq([
                    ['O INSS cortou meu benefício, mas continuo sem condições de trabalhar. O que fazer?', 'É possível pedir prorrogação, recorrer ou entrar com ação judicial com nova perícia.'],
                    ['Posso pedir mesmo sem contribuir há algum tempo?', 'Depende de você ainda manter a qualidade de segurado; analisamos o seu CNIS.'],
                ]),
            ],
            'cta_label' => 'Falar sobre meu benefício',
            'whatsapp_message' => 'Olá! Tive meu benefício por incapacidade negado/cortado e gostaria de orientação.',
            'seo_title' => 'Benefício por Incapacidade: auxílio-doença e aposentadoria por invalidez',
            'seo_description' => 'Benefício por incapacidade negado, cortado após perícia ou concedido por prazo menor? Veja tipos de benefício, requisitos e documentos importantes.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function auxilioAcidente(): array
    {
        return [
            'slug' => 'auxilio-acidente',
            'illustration' => 'curativo',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'Auxílio-Acidente',
            'eyebrow' => 'Direito Previdenciário · INSS',
            'title' => 'Auxílio-Acidente: indenização mensal para quem ficou com sequela',
            'intro' => 'Quem sofreu um acidente, no trabalho, no trânsito, em casa ou em qualquer outra situação, e ficou com uma sequela que reduz a capacidade para o trabalho pode ter direito ao auxílio-acidente. É uma indenização paga todo mês pelo INSS, e a pessoa pode continuar trabalhando e recebendo o salário normalmente.',
            'blocks' => [
                $this->cards('Quem pode ter direito', [
                    ['Empregado com carteira assinada', 'Inclusive acidente fora do horário de trabalho.'],
                    ['Empregado(a) doméstico(a)', null],
                    ['Trabalhador avulso', null],
                    ['Trabalhador rural (segurado especial)', null],
                ], 'Autônomos (contribuinte individual) e contribuintes facultativos não têm direito ao auxílio-acidente.', 'users'),
                $this->lista('O que você precisa saber', [
                    'Vale para acidente de qualquer natureza: de trabalho, de trânsito, doméstico ou de lazer',
                    'Também pode valer para doença ligada ao trabalho que deixou sequela',
                    'Não exige número mínimo de contribuições (carência)',
                    'Pode trabalhar e receber o benefício ao mesmo tempo',
                    'É pago até a aposentadoria',
                    'Muitas vezes começa no dia seguinte ao fim do auxílio-doença',
                ]),
                $this->cards('Sequelas que podem dar direito', [
                    ['Mãos e dedos', 'Perda de movimento, de força ou de parte de um dedo.'],
                    ['Braços, pernas e joelhos', 'Limitação depois de fratura, cirurgia ou lesão de ligamento.'],
                    ['Coluna e ombros', 'Dor ou limitação permanente depois do acidente.'],
                    ['Visão e audição', 'Perda parcial da visão ou da audição.'],
                ]),
                $this->documentos('Documentos', [
                    'Boletim de ocorrência ou CAT (Comunicação de Acidente de Trabalho), se houver',
                    'Prontuário do hospital, laudos, exames e raio-x',
                    'Relatório médico atual descrevendo a sequela',
                    'Carta do INSS sobre o auxílio-doença',
                    'Carteira de trabalho e extrato do CNIS',
                ]),
                $this->faq([
                    ['Recebi auxílio-doença e o INSS me deu alta. Posso pedir o auxílio-acidente?', 'Sim, se ficou alguma sequela. É uma das situações mais comuns, e muitas vezes o INSS não concede automaticamente.'],
                    ['O acidente foi há alguns anos. Ainda dá para pedir?', 'Pode ser possível. Os valores atrasados costumam ficar limitados aos últimos 5 anos; analisamos o seu caso.'],
                    ['Vou perder o benefício se continuar trabalhando?', 'Não. O auxílio-acidente é justamente para quem continua trabalhando, mesmo com a sequela.'],
                ]),
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => 'Olá! Fiquei com sequela de um acidente e gostaria de saber sobre o auxílio-acidente.',
            'seo_title' => 'Auxílio-Acidente: indenização mensal para quem ficou com sequela',
            'seo_description' => 'Ficou com sequela de um acidente e trabalha com mais dificuldade? Veja quem tem direito ao auxílio-acidente, sequelas, documentos e perguntas frequentes.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function bpcLoas(): array
    {
        return [
            'slug' => 'bpc-loas',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'BPC/LOAS',
            'eyebrow' => 'Direito Previdenciário · Assistência Social',
            'title' => 'BPC/LOAS: benefício para pessoa idosa ou com deficiência',
            'intro' => 'Precisa solicitar o BPC/LOAS ou teve o pedido negado pelo INSS? A pessoa idosa ou com deficiência de baixa renda pode receber até 1 salário mínimo por mês, mesmo sem ter contribuído com o INSS.',
            'blocks' => [
                $this->lista('Quem pode ter direito', [
                    'Pessoa idosa (a partir de 65 anos)',
                    'Pessoa com deficiência',
                ], 'Para ter direito ao benefício, é necessário ter baixa renda e se enquadrar em uma das seguintes hipóteses:'),
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => 'Olá! Gostaria de informações sobre o BPC/LOAS.',
            'seo_title' => 'BPC/LOAS para idosos e pessoas com deficiência',
            'seo_description' => 'Pessoa idosa (65 anos ou mais) ou com deficiência de baixa renda pode ter direito ao BPC/LOAS. Orientação no pedido e quando o INSS nega o benefício.',
            'review_note' => 'Texto da página antiga revisado (acentos, "até 1 salário mínimo", requisitos idoso 65+ e PcD). A mensagem pronta do WhatsApp e o número desta página não constam do briefing: confirmar com o escritório (o site antigo usava (17) 99614-1870 aqui).',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function outras(): array
    {
        return [
            'slug' => 'outras-aposentadorias-e-beneficios',
            'menu_group' => MenuGroup::Previdenciario,
            'menu_label' => 'Outras aposentadorias e benefícios',
            'eyebrow' => 'Direito Previdenciário · INSS',
            'title' => 'Outras aposentadorias e benefícios do INSS',
            'intro' => 'Orientamos e representamos segurados do INSS em pedidos administrativos, recursos e ações judiciais.',
            'blocks' => [
                $this->cards('Aposentadorias e benefícios', [
                    ['Aposentadoria por idade', 'Para quem atingiu a idade mínima e o tempo mínimo de contribuição exigidos pelo INSS. Conferimos o tempo registrado no CNIS e os períodos que podem ser incluídos.'],
                    ['Aposentadoria por tempo de contribuição (regras de transição)', 'Quem já contribuía antes da Reforma da Previdência de 2019 pode se aposentar por uma das regras de transição. Comparamos as regras aplicáveis ao seu caso.'],
                    ['Aposentadoria especial', 'Para quem trabalhou exposto a agentes nocivos, como ruído, produtos químicos ou agentes biológicos. A comprovação costuma ser feita pelo PPP e por laudos técnicos.'],
                    ['Pensão por morte', 'Benefício pago aos dependentes do segurado que faleceu. Orientamos sobre quem tem direito, prazos e documentos.'],
                    ['Salário-maternidade', 'Pago em caso de nascimento, adoção ou guarda judicial para adoção, inclusive para trabalhadoras rurais e contribuintes individuais.'],
                    ['Revisão de benefícios', 'Análise do cálculo de benefícios já concedidos, para verificar se há erros ou períodos que não foram considerados, observados os prazos legais.'],
                    ['Planejamento de aposentadoria', 'Estudo do histórico de contribuições para indicar quando e por qual regra a aposentadoria pode ser pedida.'],
                ]),
                $this->lista('Veja também', [
                    'Aposentadoria rural',
                    'Aposentadoria híbrida',
                    'Benefício por incapacidade (auxílio-doença e aposentadoria por invalidez)',
                    'Auxílio-acidente',
                    'BPC/LOAS para idosos e pessoas com deficiência',
                ], 'Estes temas têm páginas próprias, no menu Áreas de Atuação.'),
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => null,
            'seo_title' => 'Aposentadorias e benefícios do INSS',
            'seo_description' => 'Aposentadoria por idade, por tempo de contribuição, especial, pensão por morte, salário-maternidade, revisão e planejamento de aposentadoria.',
            'review_note' => 'Textos informativos de 2 ou 3 linhas redigidos pela equipe técnica a partir da lista do Bloco 1 do briefing. Revisar pelo escritório antes de publicar em produção.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function escritorio(): array
    {
        return [
            'slug' => 'o-escritorio',
            'menu_group' => MenuGroup::Institucional,
            'menu_label' => 'O Escritório',
            'eyebrow' => 'O Escritório',
            'title' => 'Quem somos',
            'intro' => 'O Betete e Sgotti Advogados atua na defesa de segurados do INSS e de servidores públicos. Acompanhamos cada cliente de perto, do primeiro atendimento até o final do processo, com linguagem clara e informação sobre cada etapa. Atendemos presencialmente em Monções/SP e de forma online em todo o Brasil.',
            'blocks' => [
                $this->texto(null, '<p>Somos um escritório dedicado a duas áreas do Direito: o Direito Previdenciário e o Direito dos Servidores Públicos. Essa dedicação nos permite conhecer a fundo as regras do INSS, os regimes próprios de previdência e o estatuto dos servidores.</p><p>Acreditamos que cada pessoa tem o direito de entender a sua situação antes de tomar qualquer decisão. Por isso, analisamos documentos com cuidado, explicamos as possibilidades com transparência e mantemos o cliente informado sobre o andamento do seu caso.</p>'),
                $this->cards(null, [
                    ['Clareza', 'Explicamos o seu caso sem “juridiquês”.', 'message-square-text'],
                    ['Proximidade', 'Atendimento direto com os advogados, presencial ou online.', 'users'],
                    ['Dedicação', 'Atuação concentrada em Previdenciário e Servidores Públicos.', 'target'],
                ]),
                $this->cards('Como funciona o atendimento', [
                    ['1. Contato', 'Você fala com a gente pelo WhatsApp, telefone ou no escritório.'],
                    ['2. Análise de documentos', 'Avaliamos o seu caso (CNIS, holerites, carta do INSS, laudos, ato de aposentadoria).'],
                    ['3. Orientação', 'Explicamos com clareza quais são as possibilidades.'],
                    ['4. Acompanhamento', 'Cuidamos do pedido ou do processo e informamos você de cada etapa.'],
                ]),
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => null,
            'seo_title' => 'O Escritório',
            'seo_description' => 'Escritório dedicado ao Direito Previdenciário e ao Direito dos Servidores Públicos, com atendimento presencial em Monções/SP e online em todo o Brasil.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function politica(): array
    {
        $html = <<<'HTML'
<p><strong>Modelo em revisão.</strong> Este texto é um modelo e deve ser revisado pelo escritório antes da publicação definitiva.</p>
<h2>1. Quem é o controlador dos dados</h2>
<p>Betete e Sgotti Advogados, com escritório na Rua Mato Grosso, nº 333, Centro, Monções/SP, é o controlador dos dados pessoais tratados neste site. Contato para assuntos de privacidade: betetesgottiadvogados@gmail.com.</p>
<h2>2. Quais dados coletamos</h2>
<ul>
<li><strong>Formulário de contato:</strong> nome, telefone, e-mail (opcional) e a mensagem que você escrever.</li>
<li><strong>WhatsApp:</strong> ao clicar nos botões do WhatsApp, a conversa acontece no aplicativo do WhatsApp, sob a política de privacidade dele.</li>
<li><strong>Dados técnicos:</strong> endereço IP e informações do navegador, registrados nos logs do servidor por segurança.</li>
<li><strong>Cookies:</strong> veja a seção 6.</li>
</ul>
<p>Pedimos que você não envie pelo formulário documentos ou informações de saúde. Esses dados serão solicitados, quando necessários, durante o atendimento.</p>
<h2>3. Para que usamos os dados</h2>
<ul>
<li>Responder ao seu contato e prestar o atendimento solicitado.</li>
<li>Proteger o site e evitar abusos (por exemplo, envio automatizado de mensagens).</li>
<li>Com o seu consentimento, medir a audiência do site de forma agregada.</li>
</ul>
<h2>4. Bases legais</h2>
<p>Tratamos os dados com base no procedimento preliminar a pedido do titular (art. 7º, V, da LGPD) para responder ao contato, no legítimo interesse para a segurança do site (art. 7º, IX) e no consentimento para cookies de estatística e serviços de terceiros (art. 7º, I).</p>
<h2>5. Compartilhamento</h2>
<p>Os dados podem ser tratados por fornecedores necessários ao funcionamento do site, como o provedor de hospedagem e o provedor de envio de e-mails. Não vendemos dados pessoais. Serviços de terceiros (Google Maps, avaliações do Google e Google Analytics) só são carregados após o seu consentimento.</p>
<h2>6. Cookies</h2>
<ul>
<li><strong>Necessários:</strong> mantêm a sessão e a segurança do site (por exemplo, proteção de formulários). Não podem ser desativados.</li>
<li><strong>Estatística e terceiros:</strong> carregam o mapa, as avaliações do Google e a medição de audiência. Só são ativados se você aceitar no aviso de cookies, e você pode mudar a escolha a qualquer momento pelo link "Preferências de cookies" no rodapé.</li>
</ul>
<h2>7. Por quanto tempo guardamos</h2>
<p>As mensagens do formulário são recebidas por e-mail e não ficam gravadas no banco de dados do site. Elas são mantidas pelo tempo necessário ao atendimento e ao cumprimento de obrigações legais e profissionais.</p>
<h2>8. Seus direitos</h2>
<p>Você pode pedir confirmação do tratamento, acesso, correção, anonimização, eliminação, portabilidade, informação sobre compartilhamento e revogação do consentimento, nos termos do art. 18 da LGPD, pelo e-mail informado acima. Você também pode reclamar à Autoridade Nacional de Proteção de Dados (ANPD).</p>
<h2>9. Atualizações</h2>
<p>Esta política pode ser atualizada. A versão vigente estará sempre nesta página.</p>
HTML;

        return [
            'slug' => 'politica-de-privacidade',
            'menu_group' => MenuGroup::Institucional,
            'menu_label' => 'Política de Privacidade',
            'eyebrow' => 'LGPD',
            'title' => 'Política de Privacidade',
            'intro' => 'Como o Betete e Sgotti Advogados trata os dados pessoais de quem visita este site e entra em contato com o escritório.',
            'blocks' => [
                $this->texto(null, $html),
            ],
            'cta_label' => null,
            'whatsapp_message' => null,
            'seo_title' => 'Política de Privacidade',
            'seo_description' => 'Como o Betete e Sgotti Advogados trata dados pessoais, cookies e os direitos do titular conforme a LGPD.',
            'review_note' => 'MODELO: revisar pelo escritório (controlador, canal do titular, retenção, fornecedores).',
        ];
    }
}
