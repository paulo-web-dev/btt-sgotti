<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Deixa o site completo com o conteúdo do briefing (Anexo A).
     * As configurações (contato, textos da home) vêm das migrations em database/settings.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            PageSeeder::class,
            SlideSeeder::class,
            TeamMemberSeeder::class,
        ]);

        // As fotos geram conversões WebP (lento): nos testes, só os que precisam chamam o FotosSeeder.
        if (! app()->runningUnitTests()) {
            $this->call(FotosSeeder::class);
        }
    }
}
