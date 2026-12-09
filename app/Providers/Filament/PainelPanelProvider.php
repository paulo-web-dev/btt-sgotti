<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AtalhosWidget;
use App\Filament\Widgets\UltimosConteudosWidget;
use App\Http\Middleware\ExigirTrocaDeSenha;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PainelPanelProvider extends PanelProvider
{
    /**
     * Paleta sóbria derivada do azul-petróleo do site (#1F4E6B): o gerador
     * automático do Filament satura demais tons escuros.
     *
     * @return array<int, string>
     */
    private static function petroleo(): array
    {
        $tons = [
            50 => [0.97, 0.01], 100 => [0.94, 0.02], 200 => [0.88, 0.035], 300 => [0.80, 0.05],
            400 => [0.66, 0.065], 500 => [0.53, 0.075], 600 => [0.43, 0.072], 700 => [0.37, 0.066],
            800 => [0.32, 0.058], 900 => [0.27, 0.05], 950 => [0.21, 0.042],
        ];

        return array_map(fn (array $t): string => "oklch({$t[0]} {$t[1]} 238)", $tons);
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('painel')
            ->path('painel')
            ->login()
            ->passwordReset()
            ->profile(isSimple: false)
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->brandName('Betete e Sgotti Advogados')
                    ->recoverable(),
            ])
            ->requiresMultiFactorAuthentication(fn (): bool => (bool) config('site.painel_2fa_obrigatorio'))
            ->brandName('Betete e Sgotti Advogados')
            ->favicon(asset('favicon.svg'))
            ->darkMode(false)
            ->colors([
                'primary' => self::petroleo(),
                'gray' => Color::Slate,
                'warning' => Color::hex('#B08D57'),
            ])
            ->navigationGroups([
                NavigationGroup::make('Site'),
                NavigationGroup::make('Conteúdos'),
                NavigationGroup::make('Configurações'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                AccountWidget::class,
                AtalhosWidget::class,
                UltimosConteudosWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                ExigirTrocaDeSenha::class,
            ]);
    }
}
