<?php

namespace App\Providers;

use App\Settings\GeneralSettings;
use App\Support\Navigation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Navigation::class);
    }

    public function boot(): void
    {
        // Atrás do proxy, o X-Forwarded-Proto já gera URLs https; isto garante o mesmo
        // também em comandos e filas (sem requisição), só em produção.
        if ($this->app->isProduction() && config('site.force_https')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('components.site.pagination');

        View::composer(['components.layouts.site', 'components.site.*', 'home', 'contact', 'pages.show', 'team', 'posts.*'], function (ViewInstance $view): void {
            $view->with('site', app(GeneralSettings::class));
        });

        View::composer('components.site.header', function (ViewInstance $view): void {
            $view->with('areas', app(Navigation::class)->areas());
        });

        View::composer('components.site.footer', function (ViewInstance $view): void {
            $view->with('areas', app(Navigation::class)->areas());
        });
    }
}
