<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(['slug' => 'previdenciario'], ['name' => 'Direito Previdenciário']);
        Category::updateOrCreate(['slug' => 'servidores-publicos'], ['name' => 'Servidores Públicos']);
    }
}
