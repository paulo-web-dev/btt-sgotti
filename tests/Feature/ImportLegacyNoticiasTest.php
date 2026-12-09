<?php

use App\Console\Commands\ImportLegacyNoticias;
use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    // Banco antigo de mentira: SQLite em memória carregado pelo próprio comando (--dump).
    config(['database.connections.legacy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    DB::purge('legacy');

    $this->fotos = storage_path('framework/testing/legacy-fotos');
    File::ensureDirectoryExists($this->fotos);
    $imagem = imagecreatetruecolor(800, 450);
    imagepng($imagem, $this->fotos.'/prova-vida.png');
    imagejpeg($imagem, $this->fotos.'/WhatsApp Image 2024-04-17.jpeg');

    $this->dump = base_path('tests/fixtures/legacy_noticias.sql');
});

afterEach(function (): void {
    File::deleteDirectory($this->fotos);
    File::delete(storage_path(ImportLegacyNoticias::RELATORIO));
});

it('importa as notícias, classifica, sanitiza e cria os redirecionamentos', function (): void {
    $this->artisan('legacy:import-noticias', ['fotos' => $this->fotos, '--dump' => $this->dump])
        ->expectsOutputToContain('3 notícias lidas: 2 publicadas, 1 arquivadas')
        ->assertSuccessful();

    $prev = Post::query()->where('legacy_id', 1)->firstOrFail();
    $saude = Post::query()->where('legacy_id', 2)->firstOrFail();
    $prof = Post::query()->where('legacy_id', 3)->firstOrFail();

    // Classificação
    expect($prev->status)->toBe(PostStatus::Published)
        ->and($prev->category->slug)->toBe('previdenciario')
        ->and($saude->status)->toBe(PostStatus::Archived)
        ->and($prof->status)->toBe(PostStatus::Published)
        ->and($prof->category->slug)->toBe('servidores-publicos');

    // Crases do editor antigo removidas e HTML sanitizado
    expect($prof->body)
        ->toStartWith('<p>Professores')
        ->not->toContain('`')
        ->not->toContain('<script')
        ->not->toContain('onclick');
    expect($prof->excerpt)->toBe('Professores podem ter diferenças no cálculo da sexta-parte. Veja os documentos.');

    // Autor por nome (sem diferenciar maiúsculas); desconhecido vira o administrador
    $admin = User::query()->where('email', 'admin@teste.test')->firstOrFail();
    expect($prof->user_id)->toBe($admin->id)->and($saude->user_id)->toBe($admin->id);

    // Data antiga tratada como UTC (19:30 UTC = 16:30 em São Paulo)
    expect($prev->published_at->format('Y-m-d H:i'))->toBe('2024-04-17 16:30');

    // Capas copiadas para a media library (WebP)
    expect($prev->getFirstMedia('cover'))->not->toBeNull()
        ->and($prev->getFirstMedia('cover')->hasGeneratedConversion('card'))->toBeTrue()
        ->and($prev->cover_alt)->toBe('INSS muda regra de prova de vida')
        ->and($saude->hasMedia('cover'))->toBeFalse();

    // Redirecionamentos 301
    $this->get('/noticia/1')->assertStatus(301)->assertRedirect('/conteudos/'.$prev->slug);
    $this->get('/noticia/2')->assertStatus(301)->assertRedirect('/');
    $this->get('/noticias')->assertStatus(301)->assertRedirect('/conteudos');

    // Site: publicada aparece, arquivada não
    $this->get('/conteudos')->assertSee('INSS muda regra de prova de vida')->assertDontSee('Plano de saúde');

    // Relatório CSV
    $csv = file_get_contents(storage_path(ImportLegacyNoticias::RELATORIO));
    expect($csv)->toContain('palavra-chave: saude')->toContain('Pessoa Que Saiu')->toContain('(padrão)');
});

it('é idempotente e preserva ajustes feitos no painel', function (): void {
    $this->artisan('legacy:import-noticias', ['fotos' => $this->fotos, '--dump' => $this->dump])->assertSuccessful();

    $post = Post::query()->where('legacy_id', 2)->firstOrFail();
    $post->update(['status' => PostStatus::Published]);
    $slug = Post::query()->where('legacy_id', 1)->value('slug');

    // Segunda rodada sem --dump: o banco "antigo" continua carregado
    $this->artisan('legacy:import-noticias', ['fotos' => $this->fotos])->assertSuccessful();

    expect(Post::withTrashed()->whereNotNull('legacy_id')->count())->toBe(3)
        ->and(Post::query()->where('legacy_id', 1)->value('slug'))->toBe($slug)
        ->and($post->fresh()->status)->toBe(PostStatus::Published)
        ->and(Redirect::query()->where('from_path', 'like', '/noticia/%')->count())->toBe(3)
        ->and(Post::query()->where('legacy_id', 1)->firstOrFail()->getMedia('cover'))->toHaveCount(1);
});

it('não grava nada em --dry-run, mas gera o relatório', function (): void {
    $this->artisan('legacy:import-noticias', ['fotos' => $this->fotos, '--dump' => $this->dump, '--dry-run' => true])
        ->expectsOutputToContain('[simulação]')
        ->assertSuccessful();

    expect(Post::query()->whereNotNull('legacy_id')->count())->toBe(0)
        ->and(Redirect::query()->count())->toBe(0)
        ->and(storage_path(ImportLegacyNoticias::RELATORIO))->toBeFile();
});

it('avisa quando a foto não existe na pasta', function (): void {
    File::delete($this->fotos.'/prova-vida.png');

    $this->artisan('legacy:import-noticias', ['fotos' => $this->fotos, '--dump' => $this->dump])->assertSuccessful();

    expect(file_get_contents(storage_path(ImportLegacyNoticias::RELATORIO)))->toContain('arquivo ausente: prova-vida.png');
});

it('remove as crases acumuladas pelo editor antigo', function (string $antes, string $depois): void {
    expect(ImportLegacyNoticias::limparCrases($antes))->toBe($depois);
})->with([
    'soltas' => ['```<p>Texto</p>', '<p>Texto</p>'],
    'em parágrafo vazio' => ['<p>`</p><p>``</p><p>Texto</p>', '<p>Texto</p>'],
    'no início do parágrafo' => ['<p>`` Texto com `crase` no meio</p>', '<p>Texto com `crase` no meio</p>'],
    'sem crase' => ['<p>Texto</p>', '<p>Texto</p>'],
]);
