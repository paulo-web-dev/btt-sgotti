<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/*
| Os testes de Feature usam banco SQLite em memória com o conteúdo completo
| dos seeders (Anexo A). O disco "public" é falso para não gravar arquivos.
*/
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function (): void {
        Storage::fake('public');
        $this->seed();
    })
    ->in('Feature');

pest()->extend(TestCase::class)->in('Unit');
