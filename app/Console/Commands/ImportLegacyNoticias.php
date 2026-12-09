<?php

namespace App\Console\Commands;

use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

/**
 * Importa as notícias do site antigo (tabela `noticias` da conexão `legacy`).
 *
 * - Idempotente pelo legacy_id: rodar de novo atualiza, não duplica, e mantém o
 *   endereço (slug), a capa e o que foi ajustado no painel em categoria e situação.
 * - Notícias de saúde ou trabalhistas são importadas como "arquivadas" (fora do site).
 * - Cria os redirecionamentos 301 dos endereços antigos.
 * - Gera um relatório CSV em storage/app/import-noticias.csv para revisão manual.
 */
class ImportLegacyNoticias extends Command
{
    protected $signature = 'legacy:import-noticias
        {fotos? : Pasta com as fotos antigas (public/fotos-noticias do site antigo)}
        {--dump= : Arquivo .sql a carregar na conexão "legacy" antes de importar}
        {--dry-run : Só simula e gera o relatório, sem gravar nada}';

    protected $description = 'Importa as notícias do site antigo para Conteúdos, com redirecionamentos 301';

    /**
     * Palavras (sem acento, minúsculas) que indicam tema fora das áreas atuais.
     *
     * @var list<string>
     */
    public const ARQUIVAR = [
        'saude', 'plano de saude', 'planos de saude', 'erro medico', 'medicamento', 'cirurgia', 'ans ',
        'trabalhista', 'horas extras', 'hora extra', 'assedio', 'rescisao', 'clt', 'justa causa', 'fgts', 'verbas rescisorias',
    ];

    /**
     * Palavras que indicam o tema "Servidores Públicos"; o resto vai para "Direito Previdenciário".
     *
     * @var list<string>
     */
    public const SERVIDORES = ['servidor', 'servidora', 'servidores', 'professor', 'professora', 'professores', 'magisterio', 'spprev', 'estatuto', 'quinquenio', 'sexta-parte', 'licenca-premio'];

    public const RELATORIO = 'app/import-noticias.csv';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $fotos = $this->argument('fotos');

        if ($dump = $this->option('dump')) {
            if (! is_file($dump)) {
                $this->error("Arquivo {$dump} não encontrado.");

                return self::FAILURE;
            }

            DB::connection('legacy')->unprepared((string) file_get_contents($dump));
        }

        if ($fotos !== null && ! is_dir($fotos)) {
            $this->error("Pasta de fotos {$fotos} não encontrada.");

            return self::FAILURE;
        }

        $categorias = [
            'servidores' => Category::query()->firstOrCreate(['slug' => 'servidores-publicos'], ['name' => 'Servidores Públicos']),
            'previdenciario' => Category::query()->firstOrCreate(['slug' => 'previdenciario'], ['name' => 'Direito Previdenciário']),
        ];
        $admin = User::query()->where('role', UserRole::Admin)->orderBy('id')->first() ?? User::query()->orderBy('id')->first();

        if (! $admin) {
            $this->error('Nenhum usuário cadastrado para ser o autor padrão. Rode o seeder do administrador antes.');

            return self::FAILURE;
        }

        $noticias = DB::connection('legacy')->table('noticias')->orderBy('id')->get();
        $linhas = [];

        foreach ($noticias as $noticia) {
            $linhas[] = $this->importar($noticia, $categorias, $admin, $fotos, $dryRun);
        }

        if (! $dryRun) {
            Redirect::query()->updateOrCreate(['from_path' => '/noticias'], ['to_path' => '/conteudos', 'status_code' => 301]);
            Redirect::query()->updateOrCreate(['from_path' => '/home'], ['to_path' => '/', 'status_code' => 301]);
        }

        $this->relatorio($linhas);

        $publicadas = count(array_filter($linhas, fn (array $l): bool => $l['situacao'] === PostStatus::Published->value));
        $this->info(sprintf(
            '%s%d notícias lidas: %d publicadas, %d arquivadas. Relatório: storage/%s',
            $dryRun ? '[simulação] ' : '',
            count($linhas),
            $publicadas,
            count($linhas) - $publicadas,
            self::RELATORIO,
        ));

        return self::SUCCESS;
    }

    /**
     * @param  array{servidores: Category, previdenciario: Category}  $categorias
     * @return array<string, string|int>
     */
    private function importar(stdClass $noticia, array $categorias, User $admin, ?string $fotos, bool $dryRun): array
    {
        $titulo = trim((string) $noticia->titulo);
        $corpo = HtmlSanitizer::clean(self::limparCrases((string) $noticia->noticia));
        $texto = $this->normalizar($titulo.' '.strip_tags($corpo));

        $motivo = $this->encontrar($texto, self::ARQUIVAR);
        $status = $motivo ? PostStatus::Archived : PostStatus::Published;
        $categoria = $this->encontrar($texto, self::SERVIDORES) ? $categorias['servidores'] : $categorias['previdenciario'];

        $autor = $this->autor((string) $noticia->autor) ?? $admin;
        // O site antigo gravava as datas em UTC; o novo trabalha no fuso de São Paulo.
        $data = $noticia->created_at ? Carbon::parse($noticia->created_at, 'UTC')->setTimezone(config('app.timezone')) : now();
        $atualizado = $noticia->updated_at ? Carbon::parse($noticia->updated_at, 'UTC')->setTimezone(config('app.timezone')) : $data;

        $post = Post::withTrashed()->where('legacy_id', $noticia->id)->first() ?? new Post;
        $nova = ! $post->exists;
        $post->legacy_id = (int) $noticia->id;

        $post->fill([
            'title' => $titulo,
            'body' => $corpo,
            'excerpt' => Post::excerptFrom($corpo),
            'user_id' => $autor->id,
            'published_at' => $data,
        ]);

        // Na reimportação, categoria e situação ajustadas no painel são preservadas.
        if ($nova) {
            $post->status = $status;
            $post->category_id = $categoria->id;
        }

        $post->slug = $post->slug ?: Post::uniqueSlug($titulo, $post->id);
        $foto = $this->foto($noticia->foto, $fotos);

        if (! $dryRun) {
            $post->created_at = $data;
            $post->updated_at = $atualizado;
            $post->timestamps = false;
            $post->save();
            $post->timestamps = true;

            if ($foto['caminho'] && ! $post->hasMedia('cover')) {
                $post->addMedia($foto['caminho'])->preservingOriginal()->toMediaCollection('cover');
                $post->forceFill(['cover_alt' => $titulo])->saveQuietly();
            }

            Redirect::query()->updateOrCreate(
                ['from_path' => '/noticia/'.$noticia->id],
                ['to_path' => $post->status === PostStatus::Published ? '/conteudos/'.$post->slug : '/', 'status_code' => 301],
            );
        }

        return [
            'legacy_id' => (int) $noticia->id,
            'titulo' => $titulo,
            'situacao' => $post->status->value,
            'motivo' => $motivo ? 'palavra-chave: '.trim($motivo) : '',
            'categoria' => $post->category_id === $categorias['servidores']->id ? $categorias['servidores']->name : $categorias['previdenciario']->name,
            'slug' => $post->slug,
            'autor_antigo' => (string) $noticia->autor,
            'autor_novo' => $autor->name.($autor->is($admin) && ! $this->autor((string) $noticia->autor) ? ' (padrão)' : ''),
            'publicado_em' => $data->format('d/m/Y H:i'),
            'foto' => $foto['situacao'],
            'redirect' => '/noticia/'.$noticia->id.' -> '.($post->status === PostStatus::Published ? '/conteudos/'.$post->slug : '/'),
            'acao' => $nova ? 'criada' : 'atualizada',
        ];
    }

    /**
     * Bug do editor antigo: cada edição acrescentava uma crase no início do texto,
     * às vezes solta, às vezes dentro de um parágrafo criado pelo CKEditor.
     */
    public static function limparCrases(string $html): string
    {
        $html = (string) preg_replace('/^[\s`´]+/u', '', $html);
        $html = (string) preg_replace('/^(\s*<p>[\s`´]*<\/p>)+/u', '', $html);

        return (string) preg_replace('/^(\s*<p[^>]*>)[\s`´]+/u', '$1', $html);
    }

    private function autor(string $nome): ?User
    {
        $nome = trim($nome);

        if ($nome === '') {
            return null;
        }

        return User::query()->whereRaw('LOWER(name) = ?', [mb_strtolower($nome)])->first();
    }

    /**
     * @return array{caminho: ?string, situacao: string}
     */
    private function foto(?string $arquivo, ?string $pasta): array
    {
        if (blank($arquivo)) {
            return ['caminho' => null, 'situacao' => 'sem foto'];
        }

        if ($pasta === null) {
            return ['caminho' => null, 'situacao' => 'pasta de fotos não informada'];
        }

        // basename(): o nome vem do banco antigo; nunca seguir caminhos relativos.
        $caminho = rtrim($pasta, '/\\').DIRECTORY_SEPARATOR.basename($arquivo);

        if (! is_file($caminho)) {
            return ['caminho' => null, 'situacao' => 'arquivo ausente: '.basename($arquivo)];
        }

        if (! @getimagesize($caminho)) {
            return ['caminho' => null, 'situacao' => 'não é imagem: '.basename($arquivo)];
        }

        return ['caminho' => $caminho, 'situacao' => 'ok'];
    }

    private function normalizar(string $texto): string
    {
        return ' '.Str::lower(Str::ascii(html_entity_decode($texto))).' ';
    }

    /**
     * @param  list<string>  $palavras
     */
    private function encontrar(string $texto, array $palavras): ?string
    {
        foreach ($palavras as $palavra) {
            if (preg_match('/\b'.preg_quote(trim($palavra), '/').'\b/', $texto)) {
                return $palavra;
            }
        }

        return null;
    }

    /**
     * @param  list<array<string, string|int>>  $linhas
     */
    private function relatorio(array $linhas): void
    {
        $arquivo = storage_path(self::RELATORIO);
        $handle = fopen($arquivo, 'w');

        if ($handle === false) {
            $this->warn("Não foi possível gravar o relatório em {$arquivo}.");

            return;
        }

        // BOM para o Excel abrir os acentos corretamente; ";" é o separador do Excel em pt-BR.
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, ['id antigo', 'título', 'situação', 'motivo', 'categoria', 'endereço novo', 'autor antigo', 'autor novo', 'publicado em', 'foto', 'redirecionamento', 'ação'], ';', '"', '');

        foreach ($linhas as $linha) {
            fputcsv($handle, array_values($linha), ';', '"', '');
        }

        fclose($handle);
    }
}
