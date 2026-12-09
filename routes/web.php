<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/equipe', TeamController::class)->name('team');

Route::get('/contato', [ContactController::class, 'show'])->name('contact');
Route::post('/contato', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

Route::get('/conteudos', [PostController::class, 'index'])->name('posts.index');
Route::get('/conteudos/categoria/{category}', [PostController::class, 'category'])->name('posts.category');
Route::get('/conteudos/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Páginas internas cadastradas no painel (deve ser a última rota).
Route::get('/{page}', [PageController::class, 'show'])
    ->where('page', '^(?!(painel|livewire|filament|storage|build|up)$)[a-z0-9\-]+$')
    ->name('pages.show');
