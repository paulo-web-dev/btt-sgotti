<?php

namespace App\Filament\Pages;

use App\Settings\HomeSettings;
use App\Support\Icons;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use UnitEnum;

class ManageHomeSettings extends SettingsPage
{
    protected static string $settings = HomeSettings::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationLabel = 'Página inicial';

    protected static ?string $title = 'Textos da página inicial';

    protected static ?string $slug = 'pagina-inicial';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Topo e apresentação')->schema([
                            Repeater::make('faixa_itens')
                                ->label('Faixa de ícones (abaixo do carrossel)')
                                ->schema([
                                    Select::make('icone')->label('Ícone')->options(Icons::OPTIONS)->required()->searchable(),
                                    TextInput::make('texto')->label('Texto')->required()->maxLength(80),
                                ])
                                ->columns(2)
                                ->maxItems(4)
                                ->reorderable(),
                            TextInput::make('apresentacao_titulo')->label('Título da apresentação (H1 da página)')->required(),
                            Textarea::make('apresentacao_texto')->label('Texto da apresentação')->rows(4)->required(),
                        ]),
                        Tab::make('Quem somos')->schema([
                            TextInput::make('quem_somos_titulo')->label('Título')->required(),
                            Textarea::make('quem_somos_texto')
                                ->label('Texto')
                                ->rows(8)
                                ->required()
                                ->helperText('Separe os parágrafos com uma linha em branco.'),
                            Repeater::make('valores')
                                ->label('Valores (cards)')
                                ->schema([
                                    Select::make('icone')->label('Ícone')->options(Icons::OPTIONS)->searchable(),
                                    TextInput::make('titulo')->label('Título')->required(),
                                    TextInput::make('texto')->label('Texto')->required(),
                                ])
                                ->columns(3)
                                ->reorderable(),
                        ]),
                        Tab::make('Áreas de atuação')->schema([
                            TextInput::make('areas_titulo')->label('Título da seção')->required(),
                            Repeater::make('areas')
                                ->label('Blocos')
                                ->schema([
                                    TextInput::make('titulo')->label('Título')->required(),
                                    Textarea::make('texto')->label('Texto')->rows(2),
                                    Repeater::make('itens')
                                        ->label('Itens')
                                        ->simple(TextInput::make('item')->required())
                                        ->reorderable(),
                                    TextInput::make('botao_label')->label('Texto do botão'),
                                    TextInput::make('botao_url')->label('Endereço do botão (ex.: /servidores-publicos)'),
                                ])
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['titulo'] ?? null)
                                ->maxItems(2),
                        ]),
                        Tab::make('Como funciona')->schema([
                            TextInput::make('como_funciona_titulo')->label('Título')->required(),
                            Repeater::make('passos')
                                ->label('Passos')
                                ->schema([
                                    TextInput::make('titulo')->label('Título')->required(),
                                    Textarea::make('texto')->label('Texto')->rows(2)->required(),
                                ])
                                ->columns(2)
                                ->reorderable(),
                        ]),
                        Tab::make('Equipe, avaliações e contato')->schema([
                            TextInput::make('equipe_titulo')->label('Título da seção Equipe')->required(),
                            TextInput::make('avaliacoes_titulo')->label('Título da seção Avaliações')->required(),
                            TextInput::make('avaliacoes_nota')->label('Frase abaixo das avaliações')->required(),
                            TextInput::make('contato_titulo')->label('Título da seção Contato')->required(),
                            Textarea::make('contato_texto')->label('Texto da seção Contato')->rows(2)->required(),
                        ]),
                        Tab::make('SEO')->schema([
                            TextInput::make('seo_title')->label('Título para o Google (completo)')->required()->maxLength(120),
                            Textarea::make('seo_description')->label('Descrição para o Google')->required()->rows(3)->maxLength(320),
                        ]),
                    ]),
            ]);
    }
}
