<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ilustração SVG do topo das páginas internas (usada quando não há foto).
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->string('illustration', 40)->nullable()->after('intro');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn('illustration');
        });
    }
};
