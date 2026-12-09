<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Slide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Anexa as fotos de database/seeders/fotos/ aos slides, páginas e blocos.
 *
 * Idempotente: não substitui uma foto já existente (por exemplo, trocada pelo
 * painel). Para substituir tudo: FOTOS_FORCE=1 php artisan db:seed --class=FotosSeeder
 *
 * Fotos do Unsplash+ (licença do escritório, sem exigência de crédito).
 */
class FotosSeeder extends Seeder
{
    /**
     * Texto alternativo de cada foto (nome do arquivo sem .webp).
     *
     * @var array<string, string>
     */
    public const ALT = [
        'professor-sala' => 'Professor em sala de aula com alunos',
        'rural-produtor' => 'Produtor rural no campo ao entardecer',
        'incapacidade-cuidadora' => 'Senhora sendo atendida por uma cuidadora',
        'acidente-gesso' => 'Braço engessado recebendo cuidados',
        'hibrida-mulher-campo' => 'Mulher sorrindo em uma plantação',
        'professora-quadro' => 'Professora escrevendo no quadro',
        'rural-maos-enxada' => 'Mãos de trabalhador rural segurando uma enxada',
        'incapacidade-medica' => 'Médica conversando com paciente idoso',
        'acidente-fisioterapia' => 'Paciente em sessão de fisioterapia',
        'bpc-idosa' => 'Senhora idosa sorrindo',
        'servidores-atendimento' => 'Atendimento em escritório',
        'escritorio-reuniao' => 'Advogado em reunião com cliente',
        'professores-sala-alunos' => 'Turma de alunos em sala de aula',
        'rural-plantacao' => 'Plantação no interior',
        'bpc-cadeirante' => 'Pessoa em cadeira de rodas ao ar livre',
        'bpc-idosos-xadrez' => 'Idosos jogando xadrez em uma praça',
    ];

    /**
     * Foto de fundo de cada slide, pela página para a qual o slide aponta.
     *
     * @var array<string, string>
     */
    public const SLIDES = [
        'professores-estaduais-sp' => 'professor-sala',
        'aposentadoria-rural' => 'rural-produtor',
        'beneficio-por-incapacidade' => 'incapacidade-cuidadora',
        'auxilio-acidente' => 'acidente-gesso',
        'aposentadoria-hibrida' => 'hibrida-mulher-campo',
    ];

    /**
     * Fotos de cada página: topo, ao lado de um bloco (pelo título ou pelo
     * primeiro bloco de um tipo) e fundo da faixa final.
     *
     * @var array<string, array{hero: string, bloco?: array{titulo?: string, tipo?: string, foto: string}, cta?: string}>
     */
    public const PAGINAS = [
        'professores-estaduais-sp' => [
            'hero' => 'professora-quadro',
            'bloco' => ['titulo' => 'Quem pode ter direito', 'foto' => 'professores-sala-alunos'],
            'cta' => 'professor-sala',
        ],
        'aposentadoria-rural' => [
            'hero' => 'rural-maos-enxada',
            'bloco' => ['titulo' => 'Quem pode ter direito', 'foto' => 'rural-plantacao'],
            'cta' => 'rural-produtor',
        ],
        'beneficio-por-incapacidade' => [
            'hero' => 'incapacidade-cuidadora',
            'bloco' => ['titulo' => 'Documentos importantes', 'foto' => 'incapacidade-medica'],
        ],
        'auxilio-acidente' => [
            'hero' => 'acidente-fisioterapia',
            'bloco' => ['titulo' => 'O que você precisa saber', 'foto' => 'acidente-gesso'],
        ],
        'aposentadoria-hibrida' => [
            'hero' => 'hibrida-mulher-campo',
            'bloco' => ['titulo' => 'Quem recebe pensão também pode se aposentar', 'foto' => 'rural-plantacao'],
            'cta' => 'rural-produtor',
        ],
        'bpc-loas' => [
            'hero' => 'bpc-idosa',
            'bloco' => ['titulo' => 'Quem pode ter direito', 'foto' => 'bpc-cadeirante'],
        ],
        'servidores-publicos' => [
            'hero' => 'servidores-atendimento',
            'bloco' => ['tipo' => 'cards', 'foto' => 'escritorio-reuniao'],
        ],
        'outras-aposentadorias-e-beneficios' => [
            'hero' => 'bpc-idosos-xadrez',
        ],
        // A foto do topo de "O Escritório" também aparece na seção "Quem somos" da home.
        'o-escritorio' => [
            'hero' => 'escritorio-reuniao',
        ],
    ];

    private bool $force = false;

    /** @var array<string, true> */
    private array $usadas = [];

    public function run(): void
    {
        $this->force = filter_var(getenv('FOTOS_FORCE') ?: false, FILTER_VALIDATE_BOOL);

        foreach (self::SLIDES as $slug => $foto) {
            $this->slide($slug, $foto);
        }

        foreach (self::PAGINAS as $slug => $fotos) {
            $page = Page::query()->firstWhere('slug', $slug);

            if (! $page) {
                $this->aviso("Página \"{$slug}\" não encontrada: fotos dela foram ignoradas.");

                continue;
            }

            $this->anexar($page, 'hero_image', $fotos['hero'], 'hero_image_alt');

            if (isset($fotos['cta'])) {
                $this->anexar($page, 'cta_background', $fotos['cta']);
            }

            if (isset($fotos['bloco'])) {
                $this->bloco($page, $fotos['bloco']);
            }
        }

        $sobrando = array_diff(array_keys(self::ALT), array_keys($this->usadas));
        if ($sobrando !== []) {
            $this->command?->info('Fotos sem uso: '.implode(', ', $sobrando));
        }
    }

    private function slide(string $slug, string $foto): void
    {
        $slide = Slide::query()->whereRelation('page', 'slug', $slug)->first();

        if (! $slide) {
            $this->aviso("Nenhum slide aponta para \"{$slug}\": foto {$foto} ignorada.");

            return;
        }

        $this->anexar($slide, 'background', $foto, 'background_alt');
    }

    private function anexar(Page|Slide $model, string $colecao, string $foto, ?string $campoAlt = null): void
    {
        $caminho = $this->caminho($foto);

        if (! $caminho) {
            return;
        }

        $this->usadas[$foto] = true;

        if ($model->hasMedia($colecao) && ! $this->force) {
            return;
        }

        $model->addMedia($caminho)
            ->preservingOriginal()
            ->usingFileName($foto.'.webp')
            ->toMediaCollection($colecao);

        if ($campoAlt) {
            $model->forceFill([$campoAlt => self::ALT[$foto]])->saveQuietly();
        }
    }

    /**
     * @param  array{titulo?: string, tipo?: string, foto: string}  $alvo
     */
    private function bloco(Page $page, array $alvo): void
    {
        $caminho = $this->caminho($alvo['foto']);

        if (! $caminho) {
            return;
        }

        $blocks = $page->blocks ?? [];

        foreach ($blocks as $i => $block) {
            $titulo = $block['data']['titulo'] ?? null;
            $confere = isset($alvo['titulo']) ? $titulo === $alvo['titulo'] : $block['type'] === ($alvo['tipo'] ?? null);

            if (! $confere || ! in_array($block['type'], ['lista', 'cards', 'documentos'], true)) {
                continue;
            }

            $this->usadas[$alvo['foto']] = true;

            if (filled($block['data']['imagem'] ?? null) && ! $this->force) {
                return;
            }

            $destino = 'paginas/blocos/'.$alvo['foto'].'.webp';
            Storage::disk('public')->put($destino, (string) file_get_contents($caminho));

            $blocks[$i]['data']['imagem'] = $destino;
            $blocks[$i]['data']['imagem_alt'] = self::ALT[$alvo['foto']];
            $blocks[$i]['data']['posicao_imagem'] ??= null;

            $page->blocks = $blocks;
            $page->saveQuietly();

            return;
        }

        $descricao = $alvo['titulo'] ?? 'primeiro bloco do tipo '.($alvo['tipo'] ?? '?');
        $this->aviso("Bloco \"{$descricao}\" não encontrado em \"{$page->slug}\": foto {$alvo['foto']} ignorada.");
    }

    private function caminho(string $foto): ?string
    {
        $caminho = __DIR__.'/fotos/'.$foto.'.webp';

        if (! is_file($caminho)) {
            $this->aviso("Arquivo database/seeders/fotos/{$foto}.webp não encontrado.");

            return null;
        }

        return $caminho;
    }

    private function aviso(string $mensagem): void
    {
        $this->command?->warn($mensagem);
    }
}
