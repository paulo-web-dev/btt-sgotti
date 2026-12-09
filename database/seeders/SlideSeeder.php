<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Slide;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    /**
     * Os 5 slides do carrossel (Anexo A, literais).
     */
    public function run(): void
    {
        $slides = [
            [
                'eyebrow' => 'Servidores Públicos · Magistério Estadual',
                'title' => 'Professor(a) da rede estadual de São Paulo',
                'subtitle' => 'Seu salário e sua aposentadoria podem estar sendo calculados de forma incorreta. Analisamos o seu holerite e o seu ato de aposentadoria.',
                'illustration' => 'livro',
                'primary_label' => 'Saiba se você tem direito',
                'page' => 'professores-estaduais-sp',
                'whatsapp_message' => 'Olá! Sou professor(a) da rede estadual de SP e gostaria de saber sobre revisão salarial/aposentadoria.',
            ],
            [
                'eyebrow' => 'Direito Previdenciário · INSS',
                'title' => 'Aposentadoria Rural',
                'subtitle' => 'Trabalhou na roça, como boia-fria, meeiro, parceiro ou em regime de economia familiar? Ajudamos a reunir as provas e a pedir o seu benefício no INSS.',
                'illustration' => 'sol-trigo',
                'primary_label' => 'Entenda os requisitos',
                'page' => 'aposentadoria-rural',
                'whatsapp_message' => 'Olá! Gostaria de informações sobre aposentadoria rural.',
            ],
            [
                'eyebrow' => 'Direito Previdenciário · INSS',
                'title' => 'Benefício por Incapacidade',
                'subtitle' => 'Doença ou acidente impedem você de trabalhar? Auxílio negado ou cortado pelo INSS? Orientamos você no pedido, no recurso e na Justiça.',
                'illustration' => 'prancheta',
                'primary_label' => 'Saiba mais',
                'page' => 'beneficio-por-incapacidade',
                'whatsapp_message' => 'Olá! Tive meu benefício por incapacidade negado/cortado e gostaria de orientação.',
            ],
            [
                'eyebrow' => 'Direito Previdenciário · INSS',
                'title' => 'Auxílio-Acidente',
                'subtitle' => 'Ficou com sequela de um acidente, no trabalho ou fora dele, e trabalha com mais dificuldade? Você pode ter direito a uma indenização mensal do INSS, mesmo continuando a trabalhar.',
                'illustration' => 'curativo',
                'primary_label' => 'Saiba se você tem direito',
                'page' => 'auxilio-acidente',
                'whatsapp_message' => 'Olá! Fiquei com sequela de um acidente e gostaria de saber sobre o auxílio-acidente.',
            ],
            [
                'eyebrow' => 'Direito Previdenciário · Mulher do Campo',
                'title' => 'Trabalhou na roça? Esse tempo conta.',
                'subtitle' => 'Mesmo com pouca ou nenhuma contribuição ao INSS, o tempo na roça, de qualquer época da vida, pode ser somado para a aposentadoria híbrida. Receber pensão do marido não impede.',
                'illustration' => 'trigo-predio',
                'primary_label' => 'Entenda a aposentadoria híbrida',
                'page' => 'aposentadoria-hibrida',
                'whatsapp_message' => 'Olá! Trabalhei na roça e gostaria de saber sobre a aposentadoria híbrida.',
            ],
        ];

        foreach ($slides as $index => $data) {
            $page = Page::where('slug', $data['page'])->first();
            unset($data['page']);

            Slide::updateOrCreate(
                ['title' => $data['title']],
                $data + ['page_id' => $page?->id, 'sort' => $index + 1, 'is_active' => true],
            );
        }
    }
}
